@extends('sites.layout')@section('body')
@php $c=$site->content; @endphp
<h1>Edit: {{ $site->business_name }}</h1>
<p>Status: <b>{{ $site->status }}</b> @if($site->status=='published')· <a href="{{ route('public',$site->slug) }}" target="_blank">{{ route('public',$site->slug) }}</a>@endif</p>
<form method="post" action="{{ route('sites.update',$site) }}">@csrf @method('PUT')
<div class="card"><h3>Hero</h3>
<input name="hero[headline]" value="{{ $c['hero']['headline'] ?? '' }}" placeholder="Headline">
<input name="hero[subheadline]" value="{{ $c['hero']['subheadline'] ?? '' }}" placeholder="Subheadline">
<input name="hero[cta]" value="{{ $c['hero']['cta'] ?? '' }}" placeholder="Button text"></div>
<div class="card"><h3>About</h3><textarea name="about[text]" rows="5">{{ $c['about']['text'] ?? '' }}</textarea></div>
<div class="card"><h3>Services</h3>
@foreach(array_pad($c['services'] ?? [], count($c['services'] ?? [])+1, []) as $i=>$s)
<input name="services[{{ $i }}][name]" value="{{ $s['name'] ?? '' }}" placeholder="Name">
<input name="services[{{ $i }}][price]" value="{{ $s['price'] ?? '' }}" placeholder="Price (only if real)">
<textarea name="services[{{ $i }}][description]" rows="2" placeholder="Description">{{ $s['description'] ?? '' }}</textarea><hr>@endforeach</div>
<div class="card"><h3>Contact (from confirmed facts)</h3>
@foreach(['phone','email','address','hours'] as $k)<input name="contact[{{ $k }}]" value="{{ $c['contact'][$k] ?? '' }}" placeholder="{{ $k }}">@endforeach</div>
<button>Save changes</button></form>
<div class="card"><h3>Regenerate a section</h3>
@foreach(['hero','about','services'] as $sec)
<form method="post" action="{{ route('sites.regenerate',[$site,$sec]) }}" style="display:flex;gap:.5rem">@csrf
<input name="instruction" placeholder="{{ $sec }}: optional instruction (e.g. more friendly)"><button class="alt">Regenerate</button></form>@endforeach</div>
<form method="post" action="{{ route('sites.publish',$site) }}">@csrf<button>Publish to public URL</button></form>
<p><a href="{{ route('sites.create') }}">← New site</a></p>@endsection
