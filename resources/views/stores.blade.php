<!-- STORES PAGE -->
@extends('layouts.stores')
@section('title', 'Botanica | Stores Locations')
@section('content')

    <main>
        <div class="stores__caption">STORE LOCATIONS</div>
        <div class="container">
            <div class="stores">

                <div class="store">
                    <div class="store__image">
                        <img src="{{ asset('images/store1.webp') }}" alt="">
                    </div>
                    <div class="store__content">
                        <h3 class="store__title">Store in New York</h3>
                        <div class="store__address">
                            <span>Address: </span>
                            <span>123 Suspendis matti, Visaosang Building VST District, NY Accums, North American</span>
                        </div>
                        <div class="store__email">
                            <span>EMail: </span>
                            <span> botanica-york@gmail.com</span>
                        </div>
                        <div class="store__phone">
                            <span>Call Us: </span>
                            <span>(012)-345-67890</span>
                        </div>
                        <div class="store__time">
                            <span>Opening time: </span>
                            <span>Our store has re-opened for shopping, exchanges every day 11am to 7pm</span>
                        </div>
                    </div>
                </div>

                <div class="store">
                    <div class="store__content">
                        <h3 class="store__title">Store in California</h3>
                        <div class="store__address">
                            <span>Address: </span>
                            <span>123 Suspendis matti, Visaosang Building VST District, NY Accums, North American</span>
                        </div>
                        <div class="store__email">
                            <span>EMail: </span>
                            <span> botanica-york@gmail.com</span>
                        </div>
                        <div class="store__phone">
                            <span>Call Us: </span>
                            <span>(012)-345-67890</span>
                        </div>
                        <div class="store__time">
                            <span>Opening time: </span>
                            <span>Our store has re-opened for shopping, exchanges every day 11am to 7pm</span>
                        </div>
                    </div>
                    <div class="store__image">
                        <img src="{{ asset('images/store2.webp') }}" alt="">
                    </div>
                </div>

                <div class="store">
                    <div class="store__image">
                        <img src="{{ asset('images/store3.webp') }}" alt="">
                    </div>
                    <div class="store__content">
                        <h3 class="store__title">Store in Chicago</h3>
                        <div class="store__address">
                            <span>Address: </span>
                            <span>123 Suspendis matti, Visaosang Building VST District, NY Accums, North American</span>
                        </div>
                        <div class="store__email">
                            <span>EMail: </span>
                            <span> botanica-york@gmail.com</span>
                        </div>
                        <div class="store__phone">
                            <span>Call Us: </span>
                            <span>(012)-345-67890</span>
                        </div>
                        <div class="store__time">
                            <span>Opening time: </span>
                            <span>Our store has re-opened for shopping, exchanges every day 11am to 7pm</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

@endsection
