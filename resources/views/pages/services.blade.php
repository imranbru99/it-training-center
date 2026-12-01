@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Netspan offers IT Training Admissions, Infrastructure Career Tracks, Cloud Lab Environments, CompTIA Certification Desk, Learner Services & Registrar, and Continuing IT Education pathways across Reston, Herndon, Tysons, Arlington & Northern Virginia Tech Corridor.</p>
        <div class="grid-3">
            @foreach([
                ['it-training-admissions','IT Training Admissions','https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=1600&q=80'],
                ['infrastructure-career-tracks','Infrastructure Career Tracks','https://images.unsplash.com/photo-1451187583697-71c0209495ee?auto=format&fit=crop&w=1600&q=80'],
                ['cloud-lab-environments','Cloud Lab Environments','https://images.unsplash.com/photo-1504384308090-c894fd50f36a?auto=format&fit=crop&w=1600&q=80'],
                ['comptia-certification-desk','CompTIA Certification Desk','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['learner-services-registrar','Learner Services & Registrar','https://images.unsplash.com/photo-1544197153-3e208e582498?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-it-education','Continuing IT Education','https://images.unsplash.com/photo-1516321490635-4b56d5ebf1c5?auto=format&fit=crop&w=1600&q=80'],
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
