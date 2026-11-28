@extends('layouts.app')

@section('title', 'Sightline Home Inspect')
@section('meta_description', 'Triangle inspections with labeled defect photos, system summaries, and ERP-tracked appointments — so buyers and agents get clarity before negotiation day.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Sightline<br>Home Inspect</h1>
        <p>Triangle inspections with labeled defect photos, system summaries, and ERP-tracked appointments — so buyers and agents get clarity before negotiation day.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book an inspection</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View inspection services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Sightline inspects buyer, seller, new-construction, and rental properties across the Raleigh-Durham Triangle with optional radon, moisture, and re-inspection packages.</p>
        <div class="grid-3">
            @foreach([
                ['buyer-inspection','Buyer Inspection','Photo-labeled findings for negotiations.','https://images.unsplash.com/photo-1621905252507-b35492cc74b4?auto=format&fit=crop&w=1600&q=80'],
                ['pre-listing-inspection','Pre-Listing Inspection','Fix surprises before listing day.','https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1600&q=80'],
                ['radon-testing','Radon Testing','Add-on testing with tracked results.','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why the Triangle books Sightline</h2>
        <p class="lede">Inspectors who write for decision-making — not for burying critical items in jargon.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Labeled defect photos</h3>
                <p>Each finding has a clear photo and severity note agents can forward.</p>
            </div>
            <div class="panel">
                <h3>Same-day summaries</h3>
                <p>Major system highlights shared promptly after the walkthrough.</p>
            </div>
            <div class="panel">
                <h3>ERP-run schedule</h3>
                <p>Bookings, add-ons, invoices, and follow-ups live on one job.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Sightline ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>31</strong> Booked weeks</div>
                    <div class="metric"><strong>$64k</strong> Pipeline</div>
                    <div class="metric"><strong>18</strong> Add-ons</div>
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
