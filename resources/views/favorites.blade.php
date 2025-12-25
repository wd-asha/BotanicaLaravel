<!-- Favorites Page -->
@extends('layouts.favorites')
@section('title', 'Botanica | Favorites')
@section('content')

    <main>
        <div class="wishlist__caption">FAVORITES</div>
        <div class="container">
            <div class="wishlist__box">
                <section class="foods">
                    <div class="swiperBox">
                        <div class="swiper mySwiper5" id="mySwiper5">
                            <div class="swiper-wrapper">
                                @foreach($favorites as $favorite)
                                    @foreach($products as $product)
                                        @if($product->id === $favorite->product_id)
                                            @php $pr = $product @endphp
                                        @endif
                                    @endforeach
                                    <div class="swiper-slide">
                                        <a href="{{ route('product', $favorite->product_id) }}" class="swiper-slide__linkProduct">
                                            <div class="swiper-slide__image">
                                                <a href="{{ route('favorites.destroy', $favorite->id) }}" class="sweper-slide__delete">&times;</a>
                                                <img src="/media/images/products/{{ $pr->image1 }}" alt="" class="img1">
                                                <img src="/media/images/products/{{ $pr->image2 }}" alt="" class="img2">
                                            </div>
                                            <div class="swiper-slide__title">{{ $pr->name }}</div>
                                            <div class="swiper-slide__price">${{ $pr->price }}</div>
                                            <button class="swiper-slide__cart" onclick="addToCart(this, {{ $pr->id }}, '{{ $pr->name }}', {{ $pr->price }}, 'media/images/products/{{ $pr->image1 }}')">
                                                <img src="{{ asset('images/cart-dark.png') }}" alt="Cart" class="img3">
                                                <img src="{{ asset('images/cart.png') }}" alt="Cart" class="img4">
                                            </button>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                            <div class="swiper-pagination"></div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>

@endsection
