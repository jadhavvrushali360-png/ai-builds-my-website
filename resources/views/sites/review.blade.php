@extends('sites.layout')@section('body')
<h1>Check before we build</h1><p>We never guess. Please confirm the items below.</p>
@foreach($site->sources as $s)@if($s->status!='ok')<div class="warn">⚠ {{ $s->label }}: {{ $s->note }} Please paste the key details below.</div>@endif @endforeach
<form method="post" action="{{ route('sites.resolve', $site) }}">@csrf
@if(count($site->candidates ?? []) > 1)
<div class="card"><b>Several businesses match this name. Which one is yours?</b>
@foreach($site->candidates as $i=>$c)<label class="r"><input type="radio" name="pick" value="{{ $i }}" required> {{ $c['name'] ?? '' }}, {{ $c['address'] ?? '' }}<br><small>{{ $c['evidence'] ?? '' }}</small></label>@endforeach
<label class="r"><input type="radio" name="pick" value="-1"> None of these (I'll add details below)</label></div>@endif
@foreach($site->extracted ?? [] as $i=>$f)
@php $vals = collect($f['values'] ?? [])->unique('value')->values(); @endphp
@if(!in_array($f['key'], ['service','social']) && $vals->count() > 1)
<div class="card"><b>Sources disagree on: {{ $f['key'] }}. Which is right?</b>
@foreach($vals as $j=>$v)<label class="r"><input type="radio" name="fact[{{ $i }}]" value="{{ $j }}" required> {{ $v['value'] }} <small>({{ $v['source'] }})</small></label>@endforeach
<label class="r"><input type="radio" name="fact[{{ $i }}]" value="__custom"> Other: <input name="custom[{{ $i }}]"></label>
<label class="r"><input type="radio" name="fact[{{ $i }}]" value="__skip"> Leave it out</label></div>@endif @endforeach
@if(count($site->questions ?? []))<div class="card"><b>We need a bit more info</b>@foreach($site->questions as $q=>$text)<label>{{ $text }}</label><input name="answers[{{ $q }}]">@endforeach</div>@endif
<div class="card"><b>Services found</b>
<ul>@foreach(collect($site->extracted)->where('key','service')->pluck('values')->flatten(1) as $v)<li>{{ $v['value'] }}</li>@endforeach</ul>
<label>Add services (one per line: Name | price | description)</label><textarea name="extra_services" rows="3"></textarea>
<label>Anything else we should know</label><textarea name="extra" rows="2"></textarea></div>
<button>Generate website</button></form>@endsection
