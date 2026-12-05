<?php
namespace App\Http\Controllers;
use App\Models\Site;
use App\Services\Ingest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SiteController extends Controller {
    public function __construct(private Ingest $ingest) {}

    public function create() { return view('sites.create', ['sites' => Site::latest()->take(10)->get()]); }

    public function store(Request $r) {
        $v = $r->validate([
            'business_name'=>'required|string|max:150','city'=>'nullable|string|max:100',
            'links'=>'nullable|string|max:3000','notes'=>'nullable|string|max:3000',
            'files.*'=>'file|max:10240|mimes:pdf,txt,csv,jpg,jpeg,png,webp',
        ]);
        $links = collect(preg_split('/\s+/', $v['links'] ?? '', -1, PREG_SPLIT_NO_EMPTY))
            ->filter(fn($u)=>filter_var($u, FILTER_VALIDATE_URL) && preg_match('#^https?://#i', $u))->values()->all();
        $site = Site::create(['slug'=>Str::slug($v['business_name'].' '.($v['city']??'')).'-'.Str::lower(Str::random(5)),
            'business_name'=>$v['business_name'],'city'=>$v['city']??null,'inputs'=>['links'=>$links,'notes'=>$v['notes']??'']]);
        foreach ($r->file('files', []) as $f) {
            $ext = strtolower($f->getClientOriginalExtension());
            if (in_array($ext, ['jpg','jpeg','png','webp'])) { $path = $f->store("sites/{$site->id}", 'public'); $kind = 'image'; }
            else { $path = $f->store("sites/{$site->id}", 'local'); $kind = $ext === 'pdf' ? 'pdf' : 'text'; }
            $site->sources()->create(['kind'=>$kind,'label'=>$f->getClientOriginalName(),'path'=>$path]);
        }
        try { $this->ingest->run($site); }
        catch (\Throwable $e) { return back()->withInput()->withErrors(['ai'=>$e->getMessage()]); }
        return redirect()->route('sites.review', $site);
    }

    public function review(Site $site) { return view('sites.review', compact('site')); }

    public function resolve(Request $r, Site $site) {
        $c = []; $services = []; $social = [];
        foreach ($site->extracted ?? [] as $i => $f) {
            $key = $f['key']; $vals = collect($f['values'] ?? [])->pluck('value')->unique()->values();
            if ($key === 'service') { $services = $vals->all(); continue; }
            if ($key === 'social')  { $social = $vals->all();   continue; }
            $choice = $r->input("fact.$i");
            if ($choice === '__skip') continue;
            if ($choice === '__custom') $c[$key] = $r->input("custom.$i");
            elseif ($choice !== null && $choice !== '') $c[$key] = $vals[(int)$choice] ?? null;
            elseif ($vals->count() === 1) $c[$key] = $vals[0];
        }
        foreach ($r->input('answers', []) as $q => $a) if (trim($a)) $c['owner_answer_'.($q+1)] = ['question'=>$site->questions[$q] ?? '', 'answer'=>trim($a)];
        if ($r->filled('extra')) $c['owner_extra'] = $r->input('extra');
        $extra = array_filter(array_map('trim', preg_split('/\R/', (string)$r->input('extra_services',''))));
        $c['service'] = array_values(array_merge($services, $extra));
        $c['social'] = $social;
        if ($r->input('pick') !== null) $c['chosen_business'] = $site->candidates[(int)$r->input('pick')] ?? null;
        $c = array_filter($c, fn($x)=>$x !== null && $x !== '' && $x !== []);
        $site->update(['confirmed'=>$c]);
        try { $site->update(['content'=>$this->ingest->generate($site), 'status'=>'draft']); }
        catch (\Throwable $e) { return back()->withErrors(['ai'=>$e->getMessage()]); }
        return redirect()->route('sites.edit', $site);
    }

    public function edit(Site $site) { return view('sites.edit', ['site'=>$site]); }

    public function update(Request $r, Site $site) {
        $c = $site->content;
        $c['hero'] = $r->input('hero', $c['hero'] ?? []);
        $c['about'] = $r->input('about', $c['about'] ?? []);
        $c['services'] = array_values(array_filter($r->input('services', []), fn($s)=>trim($s['name'] ?? '') !== ''));
        $c['contact'] = array_filter($r->input('contact', []));
        $site->update(['content'=>$c]);
        return back()->with('ok', 'Saved');
    }

    public function regenerate(Request $r, Site $site, string $section) {
        abort_unless(in_array($section, ['hero','about','services']), 404);
        $c = $site->content;
        try { $c[$section] = $this->ingest->generate($site, $section, $r->input('instruction')); }
        catch (\Throwable $e) { return back()->withErrors(['ai'=>$e->getMessage()]); }
        $site->update(['content'=>$c]);
        return back()->with('ok', ucfirst($section).' regenerated');
    }

    public function publish(Site $site) {
        $site->update(['status'=>'published','published_at'=>now()]);
        return back()->with('ok', 'Published: '.route('public', $site->slug));
    }

    public function show(string $slug) {
        $site = Site::where('slug', $slug)->where('status', 'published')->firstOrFail();
        return view('sites.public', ['site'=>$site, 'c'=>$site->content, 'images'=>$site->sources()->where('kind','image')->get()]);
    }
}
