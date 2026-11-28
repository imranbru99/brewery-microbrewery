@extends('layouts.app')

@section('title', 'Hopledger Brewing Co')
@section('meta_description', 'Asheville microbrews with batch notes on every release, taproom events that invoice cleanly, and grain-to-glass inventory that does not live in sticky notebooks.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Hopledger<br>Brewing Co</h1>
        <p>Asheville microbrews with batch notes on every release, taproom events that invoice cleanly, and grain-to-glass inventory that does not live in sticky notebooks.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a taproom visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse beers & events</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Hopledger handles taproom pours, private brewery tours, release days, wholesale keg accounts, and brew-day experiences for Asheville beer fans.</p>
        <div class="grid-3">
            @foreach([
                ['taproom-service','Taproom Service','Pours that match the bright tank.','https://images.unsplash.com/photo-1555658636-6e4e9995ed23?auto=format&fit=crop&w=1600&q=80'],
                ['release-day','Release Day Event','Counted drops before the hype.','https://images.unsplash.com/photo-1571613316887-6f8d5cbf7ef7?auto=format&fit=crop&w=1600&q=80'],
                ['private-tour','Private Brewery Tour','Tours that respect brew days.','https://images.unsplash.com/photo-1608270586620-248524c67de9?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Asheville trusts Hopledger</h2>
        <p class="lede">Brew days, releases, and taproom bookings share one ledger — so guests taste consistency and wholesale partners get real counts.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Batch memory</h3>
                <p>Recipes and gravity notes stay on the production ticket.</p>
            </div>
            <div class="panel">
                <h3>Release honesty</h3>
                <p>Crowler and keg counts sync before we announce drops.</p>
            </div>
            <div class="panel">
                <h3>ERP in the brewery</h3>
                <p>Grain, hops, and event deposits live in Filament.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Hopledger ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>6</strong> Active batches</div>
                    <div class="metric"><strong>$58k</strong> Month sales</div>
                    <div class="metric"><strong>112</strong> Brew SKUs</div>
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
