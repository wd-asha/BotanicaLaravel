<!-- PRODUCT PAGE -->
@extends('layouts.product')
@section('title', 'Botanica | Product')
@section('content')

    <main>
        <div class="product__caption">PRODUCT</div>
        <div class="container">
            <div class="product">
                <div class="product__images">
                    <!-- Swiper -->
                    <div class="swiper3 mySwiper2">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <img src="/media/images/products/{{ $product->image1 }}" alt=""/>
                            </div>
                            <div class="swiper-slide">
                                <img src="/media/images/products/{{ $product->image2 }}" alt=""/>
                            </div>
                            <div class="swiper-slide">
                                <img src="/media/images/products/{{ $product->image3 }}" alt=""/>
                            </div>
                            <div class="swiper-slide">
                                <img src="/media/images/products/{{ $product->image4 }}" alt=""/>
                            </div>
                            <div class="swiper-slide">
                                <img src="/media/images/products/{{ $product->image5 }}" alt=""/>
                            </div>
                        </div>
                    </div>
                    <div class="swiper3 mySwiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <img src="/media/images/products/{{ $product->image1 }}" class="mini" alt=""/>
                            </div>
                            <div class="swiper-slide">
                                <img src="/media/images/products/{{ $product->image2 }}" class="mini" alt=""/>
                            </div>
                            <div class="swiper-slide">
                                <img src="/media/images/products/{{ $product->image3 }}" class="mini" alt=""/>
                            </div>
                            <div class="swiper-slide">
                                <img src="/media/images/products/{{ $product->image4 }}" class="mini" alt=""/>
                            </div>
                            <div class="swiper-slide">
                                <img src="/media/images/products/{{ $product->image5 }}" class="mini" alt=""/>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="product__content">
                    <div class="product__title">{{ $product->name }}</div>
                    <div class="product__price">${{ $product->price }}</div>
                    <div class="product__anons">
                        Full of flavour but with palate cleansing acidity, our apple fruit are rich in fibre and packed with the enzyme actinidin which are brilliant for digestion
                    </div>
                    <div class="product__btns">
                        <!-- to Cart -->
                        <a href="#"
                           class="product__btn"
                           onclick='event.preventDefault(); addToCart(this, {{ $product->id }}, @json($product->name), {{ $product->price }}, @json(asset("media/images/products/{$product->image1}")))'
                        >add to cart
                        </a>
                        <!-- end to cart-->
                        {{--<button class="product__btn">add to cart</button>--}}
                        <div class="product__qty">
                            <div id="product__qty_minus">–</div>
                            <input type="number" id="product__qty_number" value="1">
                            <div id="product__qty_plus">+</div>
                        </div>
                        <button class="product__btn">buy it now</button>
                    </div>
                    <div class="product__options">
                        <div class="product__sku">SKU: {{ $product->sku }}</div>
                        <div class="product__category">Category: {{ $product->category->name }}</div>
                        <div class="product__tags">Tags: {{ $product->tags }}</div>
                    </div>
                    <div class="product__payCards">
                        <div class="payCards__title">Guarantee safe & secure checkout</div>
                        <div class="payCards">
                            <span class="payCard"><img src="{{ asset('images/master-card.png') }}" alt=""></span>
                            <span class="payCard"><img src="{{ asset('images/visa.png') }}" alt=""></span>
                            <span class="payCard"><img src="{{ asset('images/paypal.png') }}" alt=""></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="product__desc-spec">
                <div class="product__desc">
                    <h4 class="desc__title">Description</h4>
                    <p class="desc__text">
                        Donec dapibus tellus sem, quis aliquam libero pharetra non. Nam vitae fermentum leo. Pellentesque bibendum dui eu mi tempor sodales. Integer gravida odio in sem laoreet tempus. Nunc vehicula nibh mauris, id bibendum metus facilisis iaculis. Phasellus suscipit dictum lacus eu auctor. Duis commodo faucibus lectus, et accumsan quam egestas at. Praesent eros mi, condimentum sit amet felis quis, hendrerit ullamcorper turpis. Etiam vel cursus elit, ut semper velit. Aenean sagittis leo massa, fermen sollicitudin sem facilisis vel. Suspendisse potenti. Fusce porta tincidunt interdum.
                    </p>
                    <p class="desc__text">
                        Praesent nec diam eleifend, vestibulum justo aliquet, aliquam ipsum. Curabitur egestas, augue a pellentesque ornare, tellus velit pulvinar nisl, sit amet placerat enim sem vel elit. Duis a mi metus. Suspendisse vulputate velit tempus efficitur lacus sit amet nunc ultricies ac gravida ante tempor
                    </p>
                </div>
                <div class="product__spec">
                    <h4 class="spec__title">Specifics</h4>
                    <p class="spec__item"><span>Origin :</span> New zealand</p>
                    <p class="spec__item"><span>Packing :</span> 1000g pack</p>
                    <p class="spec__item"><span>Storage way :</span> Storing fruits in refrigerator compartment</p>
                    <p class="spec__item"><span>Nutritional value :</span> Over 20 vitamins, Fiber, Kali, enzyme Actinidin</p>
                    <p class="spec__item"><span>Season :</span> Spring to Late Fall</p>
                    <p class="spec__item"><span>Claims :</span> 100% Organic, Guaranteed Fresh</p>
                    <p class="spec__item"><span>Certificate :</span> Food safety certificate</p>
                    <p class="spec__item"><span>Expiry date :</span> 1 week</p>
                </div>
            </div>
        </div>
    </main>

@endsection
