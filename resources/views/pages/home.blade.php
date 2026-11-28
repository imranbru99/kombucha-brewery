@extends('layouts.app')

@section('title', 'Scobytrail Kombucha')
@section('meta_description', 'Living ferments, private-label runs, and wholesale kegs for Blue Ridge cafes — brew calendars and lot codes tracked like production, not guesswork.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Scobytrail<br>Kombucha</h1>
        <p>Living ferments, private-label runs, and wholesale kegs for Blue Ridge cafes — brew calendars and lot codes tracked like production, not guesswork.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a wholesale sample</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View brew programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Scobytrail provides custom flavor development, wholesale bottled kombucha, keg programs, private-label runs, brewery tours, and tasting events across Western North Carolina.</p>
        <div class="grid-3">
            @foreach([
                ['wholesale-bottles','Wholesale Bottles','Cold-shipped cases with lot codes.','https://images.unsplash.com/photo-1622597467836-f3285f2131b8?auto=format&fit=crop&w=1600&q=80'],
                ['keg-program','Keg Program','Draft rotations with shelf-life windows.','https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=1600&q=80'],
                ['private-label','Private Label','Custom brands with ferment plans.','https://images.unsplash.com/photo-1595981267035-7b04ca84a82d?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Western NC chooses Scobytrail</h2>
        <p class="lede">Brewers who publish ferment windows and acidity logs — so buyers know what lands on the shelf.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Lot-coded batches</h3>
                <p>Every SCOBY cycle and flavor run has a lot, Brix, and pH note before bottling.</p>
            </div>
            <div class="panel">
                <h3>Private-label clarity</h3>
                <p>Label art, sweetener choices, and case packs live on one production job.</p>
            </div>
            <div class="panel">
                <h3>ERP-run inventory</h3>
                <p>Bottles, kegs, tea leaf, and sugar stock stay visible for brew day planning.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Scobytrail ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>18</strong> Active lots</div>
                    <div class="metric"><strong>$128k</strong> Pipeline</div>
                    <div class="metric"><strong>42</strong> Kegs on hand</div>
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
