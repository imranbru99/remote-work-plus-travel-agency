@extends('layouts.app')

@section('title', 'Hybridroute Travel Agency')
@section('meta_description', 'Boulder remote-work travel with meeting-zone boards, workation calendars, and deposit pathways on one chart - not a Slack thread that loses the next offsite hold.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Hybridroute<br>Travel Agency</h1>
        <p>Boulder remote-work travel with meeting-zone boards, workation calendars, and deposit pathways on one chart - not a Slack thread that loses the next offsite hold.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a workation</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse hybrid services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Hybridroute provides hybrid travel briefs, workation itineraries, offsite venue desks, team lodging stacks, meeting-zone planning, and trip-week support across the Colorado Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['hybrid-travel-brief','Hybrid Travel Brief','Focus needs captured first.','https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&w=1600&q=80'],
                ['workation-itinerary','Workation Itinerary','Quiet hours with explore blocks.','https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1600&q=80'],
                ['offsite-venue-desk','Offsite Venue Desk','AV and catering before deposit.','https://images.unsplash.com/photo-1517048676732-d65fc01fced5?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Front Range teams choose Hybridroute</h2>
        <p class="lede">A remote work + travel agency that treats offsites, workations, and trip-week support as one continuum distributed teams can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Hybrid calendars that stick</h3>
                <p>Focus blocks and meeting zones live with the trip.</p>
            </div>
            <div class="panel">
                <h3>Offsite holds that do not drift</h3>
                <p>Deposit dates sit beside venue notes.</p>
            </div>
            <div class="panel">
                <h3>ERP-run hybrid ops</h3>
                <p>Itineraries, supplier inventory, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Hybridroute ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>31</strong> Hybrid trips in pipeline</div>
                    <div class="metric"><strong>$295k</strong> Booking pipeline</div>
                    <div class="metric"><strong>12</strong> Open brief slots</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
