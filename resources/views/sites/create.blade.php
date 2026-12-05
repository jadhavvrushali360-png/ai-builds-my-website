@extends('sites.layout')@section('body')
<h1>AI Builds My Website</h1>
<p>Share what you have, in any mix. We only use facts we can verify and ask you when unsure.</p>
<form method="post" action="{{ route('sites.store') }}" enctype="multipart/form-data">@csrf
<label>Business name *</label><input name="business_name" value="{{ old('business_name') }}" required>
<label>City</label><input name="city" value="{{ old('city') }}">
<label>Links (website, Instagram, Facebook, Google Business listing), one per line</label><textarea name="links" rows="3">{{ old('links') }}</textarea>
<label>Anything else you know (optional)</label><textarea name="notes" rows="3">{{ old('notes') }}</textarea>
<label>Files: PDF, price list (txt/csv), photos</label><input type="file" name="files[]" multiple>
<button>Build my website</button> <small>(takes ~30s)</small></form>
@if($sites->count())<h3>Recent</h3>@foreach($sites as $s)<div><a href="{{ route($s->status=='review'?'sites.review':'sites.edit', $s) }}">{{ $s->business_name }}</a> <small>{{ $s->status }}</small></div>@endforeach @endif
@endsection
