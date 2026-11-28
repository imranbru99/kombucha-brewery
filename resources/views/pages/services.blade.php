@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Scobytrail provides custom flavor development, wholesale bottled kombucha, keg programs, private-label runs, brewery tours, and tasting events across Western North Carolina.</p>
        <div class="grid-3">
            @foreach([
                ['wholesale-bottles','Wholesale Bottled Kombucha','https://images.unsplash.com/photo-1622597467836-f3285f2131b8?auto=format&fit=crop&w=1600&q=80'],
                ['keg-program','Draft Keg Program','https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=1600&q=80'],
                ['private-label','Private-Label Runs','https://images.unsplash.com/photo-1595981267035-7b04ca84a82d?auto=format&fit=crop&w=1600&q=80'],
                ['flavor-rd','Flavor R&D Sessions','https://images.unsplash.com/photo-1571934811356-5cc061b6821f?auto=format&fit=crop&w=1600&q=80'],
                ['brewery-tour','Brewery Tours','https://images.unsplash.com/photo-1550507992-205951d6754a?auto=format&fit=crop&w=1600&q=80'],
                ['tasting-event','Tasting Events','https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=1600&q=80'],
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
