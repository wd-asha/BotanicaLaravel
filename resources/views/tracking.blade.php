<!-- TRACKING PAGE -->
@extends('layouts.track')
@section('title', 'Botanica | Tracking')
@section('content')

    <main>
        <div class="tracking__caption">ORDER TRACKING</div>
        <div class="container">
            <div class="tracking__box">
                <p>To track your order please enter your Order ID in the box below and press the “Track” button. This was given to you on your receipt and in the confirmation email you should have received.</p>
                <img src="{{ asset('images/order-tracking.png') }}" alt="">
                <form action="" method="post" class="tracking__form">
                    <input type="text" class="tracking__input" placeholder="Oder ID">
                    <input type="email" class="tracking__input" placeholder="Billing Email">
                    <button type="submit" class="tracking__submit">TRACK</button>
                </form>
            </div>
        </div>
    </main>

@endsection
