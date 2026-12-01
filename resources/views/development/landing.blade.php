@extends('development.layout')
@php($landing = $copy['performance_confidence_landing'])
@section('title',$landing['browser_title'])
@section('content')
<section class="hero"><div><p class="eyebrow">{{ $landing['eyebrow'] }}</p><h1>{{ $landing['heading'] }}<br>&amp; <em>{{ $landing['heading_accent'] }}</em></h1><p>{{ $landing['introduction'] }}</p><a class="button" href="{{ auth()->check()?route('development.child'):route('development.register') }}">{{ $landing['find_support'] }}</a><a class="button secondary" href="{{ route('development.sample') }}">{{ $landing['view_sample'] }}</a></div><img src="{{ asset($landing['image_path']) }}" alt="{{ $landing['image_description'] }}"></section>
<div class="section-heading"><div><p class="eyebrow">{{ $landing['support_eyebrow'] }}</p><h2>{{ $landing['support_heading'] }}</h2><p>{{ $landing['support_description'] }}</p></div><span class="pill">{{ $landing['ages'] }}</span></div>
<div class="grid four">@foreach([
 ['◎',$landing['mindset_title'],[$landing['mindset_growth'],$landing['mindset_identity'],$landing['mindset_beliefs'],$landing['mindset_confidence']]],
 ['◉',$landing['habits_title'],[$landing['habits_concentration'],$landing['habits_time'],$landing['habits_consistency'],$landing['habits_distractions']]],
 ['↗',$landing['motivation_title'],[$landing['motivation_purpose'],$landing['motivation_goals'],$landing['motivation_persistence'],$landing['motivation_action']]],
 ['♧',$landing['relationships_title'],[$landing['relationships_communication'],$landing['relationships_family'],$landing['relationships_teamwork'],$landing['relationships_confidence']]]
] as [$icon,$title,$items])<article class="card tint tint-{{ $loop->index }}"><span class="icon">{{ $icon }}</span><h3>{{ $title }}</h3><ul class="checks">@foreach($items as $item)<li>{{ $item }}</li>@endforeach</ul></article>@endforeach</div>
<section class="callout"><div><h2>{{ $landing['callout_heading'] }}</h2><p>{{ $landing['callout_description'] }}</p></div><a class="button" href="{{ auth()->check()?route('development.child'):route('development.register') }}">{{ $landing['get_connected'] }}</a></section>
<div class="grid four trust">@foreach([$landing['trust_support'],$landing['trust_guidance'],$landing['trust_stages'],$landing['trust_future']] as $text)<strong>✓ {{ $text }}</strong>@endforeach</div>
@endsection
