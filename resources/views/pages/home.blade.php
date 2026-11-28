@extends('layouts.app')

@section('title', 'Rigplatter Catering Gear')
@section('meta_description', 'Rent chafers, flatware, and beverage stations with Chicago delivery windows — sanitation logs, damage holds, and ERP-tracked returns for event weekend chaos.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Rigplatter<br>Catering Gear</h1>
        <p>Rent chafers, flatware, and beverage stations with Chicago delivery windows — sanitation logs, damage holds, and ERP-tracked returns for event weekend chaos.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Reserve catering gear</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse equipment packs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Rigplatter rents chafer packs, flatware sets, beverage stations, buffet risers, and venue delivery packages across Chicagoland.</p>
        <div class="grid-3">
            @foreach([
                ['chafer-pack','Chafer Pack','Hot buffet lines with fuel guidance.','https://images.unsplash.com/photo-1466978913421-dad2ebd01d17?auto=format&fit=crop&w=1600&q=80'],
                ['flatware-set','Flatware Set','Counted place settings by guest count.','https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=1600&q=80'],
                ['beverage-station','Beverage Station','Urns and dispensers for self-serve.','https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why caterers choose Rigplatter</h2>
        <p class="lede">Gear houses lose weekends when SKUs and truck routes disagree. We keep inventory, delivery, and invoices on one board.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Sanitized returns</h3>
                <p>Every chafer and tray gets a logged clean cycle.</p>
            </div>
            <div class="panel">
                <h3>Venue delivery</h3>
                <p>Loading docks and freight elevators share the schedule board.</p>
            </div>
            <div class="panel">
                <h3>ERP inventory</h3>
                <p>SKU counts, deposits, and damage notes stay visible for staff.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Rigplatter ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>210</strong> Active rentals</div>
                    <div class="metric"><strong>$124k</strong> Pipeline</div>
                    <div class="metric"><strong>1.8k</strong> Gear units</div>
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
