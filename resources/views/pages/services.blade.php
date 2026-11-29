@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Hybridroute provides hybrid travel briefs, workation itineraries, offsite venue desks, team lodging stacks, meeting-zone planning, and trip-week support across the Colorado Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['hybrid-travel-brief','Hybrid Travel Brief','https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&w=1600&q=80'],
                ['workation-itinerary','Workation Itinerary','https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1600&q=80'],
                ['offsite-venue-desk','Offsite Venue Desk','https://images.unsplash.com/photo-1517048676732-d65fc01fced5?auto=format&fit=crop&w=1600&q=80'],
                ['team-lodging-stack','Team Lodging Stack','https://images.unsplash.com/photo-1516483638261-f4dbaf036d25?auto=format&fit=crop&w=1600&q=80'],
                ['meeting-zone-plan','Meeting-Zone Plan','https://images.unsplash.com/photo-1523906834658-6e24eeeee38b?auto=format&fit=crop&w=1600&q=80'],
                ['trip-week-support','Trip-Week Support','https://images.unsplash.com/photo-1488082567084-e0cfaa028f4e?auto=format&fit=crop&w=1600&q=80'],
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
