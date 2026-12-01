@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pharminstspan offers PharmD Readiness Diagnostic, Pharmacokinetics Coaching, Drug Interactions Literacy Block, Broadway Skills Lab, PharmD Prep Cohort, and Preceptor Progress Review across Denver, Aurora, Boulder, Lakewood & Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['pharmd-readiness-diagnostic','PharmD Readiness Diagnostic','https://images.unsplash.com/photo-1587854692152-67d5fe8ba258?auto=format&fit=crop&w=1600&q=80'],
                ['pharmacokinetics-coaching','Pharmacokinetics Coaching','https://images.unsplash.com/photo-1576091160474-e2d9d7003bfb?auto=format&fit=crop&w=1600&q=80'],
                ['drug-interactions-literacy-block','Drug Interactions Literacy Block','https://images.unsplash.com/photo-1559757142-5c350d11d9ad?auto=format&fit=crop&w=1600&q=80'],
                ['broadway-skills-lab','Broadway Skills Lab','https://images.unsplash.com/photo-1584036566595-45d4bf87b9aa?auto=format&fit=crop&w=1600&q=80'],
                ['pharmd-prep-cohort','PharmD Prep Cohort','https://images.unsplash.com/photo-1579684385120-5ec95e93f3ea?auto=format&fit=crop&w=1600&q=80'],
                ['preceptor-progress-review','Preceptor Progress Review','https://images.unsplash.com/photo-1609840114033-644790f42629?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
