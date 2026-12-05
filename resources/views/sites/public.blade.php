<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $site->business_name }}</title>
<style>body{margin:0;font:17px/1.6 system-ui,sans-serif;color:#1f2937}section{max-width:900px;margin:auto;padding:3rem 1.2rem}
.hero{background:#4f46e5;color:#fff;text-align:center}.hero a{background:#fff;color:#4f46e5;padding:.7rem 1.4rem;border-radius:8px;text-decoration:none;font-weight:600}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:1rem}.box{border:1px solid #e5e7eb;border-radius:10px;padding:1rem}
.gal img{width:100%;border-radius:8px}footer{text-align:center;color:#6b7280;padding:2rem}</style></head><body>
<div class="hero"><section><h1>{{ $c['hero']['headline'] ?? $site->business_name }}</h1><p>{{ $c['hero']['subheadline'] ?? '' }}</p>
@if(!empty($c['contact']['phone']))<a href="tel:{{ $c['contact']['phone'] }}">{{ $c['hero']['cta'] ?? 'Call us' }}</a>@endif</section></div>
@if(!empty($c['about']['text']))<section><h2>About us</h2><p>{{ $c['about']['text'] }}</p></section>@endif
@if(!empty($c['services']))<section><h2>Services</h2><div class="grid">@foreach($c['services'] as $s)<div class="box"><h3>{{ $s['name'] }}</h3><p>{{ $s['description'] ?? '' }}</p>@if(!empty($s['price']))<b>{{ $s['price'] }}</b>@endif</div>@endforeach</div></section>@endif
@if($images->count())<section class="gal"><h2>Gallery</h2><div class="grid">@foreach($images as $im)<img src="{{ Storage::disk('public')->url($im->path) }}" alt="{{ $site->business_name }}">@endforeach</div></section>@endif
@if(!empty($c['contact']))<section><h2>Contact</h2>@foreach($c['contact'] as $k=>$v)<p><b>{{ ucfirst($k) }}:</b> {{ $v }}</p>@endforeach
@foreach($c['social'] ?? [] as $l)@if(preg_match('#^https?://#',$l))<a href="{{ $l }}" rel="noopener">{{ $l }}</a><br>@endif @endforeach</section>@endif
<footer>© {{ date('Y') }} {{ $site->business_name }}</footer></body></html>
