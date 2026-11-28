@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Hopledger handles taproom pours, private brewery tours, release days, wholesale keg accounts, and brew-day experiences for Asheville beer fans.</p>
        <div class="grid-3">
            @foreach([
                ['taproom-service','Taproom Service','https://images.unsplash.com/photo-1555658636-6e4e9995ed23?auto=format&fit=crop&w=1600&q=80'],
                ['private-tour','Private Brewery Tour','https://images.unsplash.com/photo-1571613316887-6f8d5cbf7ef7?auto=format&fit=crop&w=1600&q=80'],
                ['release-day','Release Day Event','https://images.unsplash.com/photo-1608270586620-248524c67de9?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-keg','Wholesale Keg Account','https://images.unsplash.com/photo-1436076863939-06870fe779c2?auto=format&fit=crop&w=1600&q=80'],
                ['brew-day-experience','Brew Day Experience','https://images.unsplash.com/photo-1535958636474-b021ee887b13?auto=format&fit=crop&w=1600&q=80'],
                ['taproom-buyout','Private Taproom Buyout','https://images.unsplash.com/photo-1618885472179-5e474019f2a9?auto=format&fit=crop&w=1600&q=80'],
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
