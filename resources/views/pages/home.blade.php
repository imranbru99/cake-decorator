@extends('layouts.app')

@section('title', 'Pipestitch Cakes')
@section('meta_description', 'Custom wedding tiers, birthday showpieces, and corporate dessert tables for Nashville — design consults, delivery windows, and sugar inventory tracked from sketch to set.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Pipestitch<br>Cakes</h1>
        <p>Custom wedding tiers, birthday showpieces, and corporate dessert tables for Nashville — design consults, delivery windows, and sugar inventory tracked from sketch to set.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a design consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View cake services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pipestitch designs wedding cakes, birthday showpieces, corporate dessert tables, cupcake towers, tasting flights, and venue delivery across Middle Tennessee.</p>
        <div class="grid-3">
            @foreach([
                ['wedding-cake','Wedding Cakes','Tiers with venue setup plans.','https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1600&q=80'],
                ['birthday-showpiece','Birthday Showpieces','Custom sculpted celebrations.','https://images.unsplash.com/photo-1464349095439-e5a9af89a5a4?auto=format&fit=crop&w=1600&q=80'],
                ['venue-delivery','Venue Delivery','Climate-aware setup windows.','https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Nashville chooses Pipestitch</h2>
        <p class="lede">A Villa Place studio that treats structure, timeline, and venue logistics as seriously as buttercream texture.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Design consults</h3>
                <p>Sketches and flavor boards locked before bake week.</p>
            </div>
            <div class="panel">
                <h3>Venue-ready delivery</h3>
                <p>Setup windows and stacked tier plans on every event job.</p>
            </div>
            <div class="panel">
                <h3>ERP sugar board</h3>
                <p>Fondant, florals, and invoices stay visible for the team.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Pipestitch ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>14</strong> Active cakes</div>
                    <div class="metric"><strong>$96k</strong> Pipeline</div>
                    <div class="metric"><strong>28</strong> Consults</div>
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
