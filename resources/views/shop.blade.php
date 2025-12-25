<!-- TRACKING PAGE -->
@extends('layouts.shop')
@section('title', 'Botanica | Shop')
@section('content')

    <main>
        <div class="shop__caption">SHOP</div>
        <div class="container">
            <!-- Categories Products -->
            <div class="shop_menu">
                <a href="" class="shop_menu__link" data-kinds="all">
                    <div class="shop_menu__image">
                        <img src="{{ asset('images/bg-cate.png') }}" alt="" style="padding: .8rem">
                    </div>
                    <div class="shop_menu__text">All</div>
                    <div class="shop_menu__count">{{ $totalProducts }} products</div>
                </a>
                @foreach($categories as $category)
                    @if($category->id !== 1)
                        <a href="" class="shop_menu__link" data-kinds="{{ $category->name }}">
                            <div class="shop_menu__image">
                                <img src="/media/images/categories/{{ $category->image }}" alt="">
                            </div>
                            <div class="shop_menu__text">{{ $category->name }}</div>
                            <div class="shop_menu__count">{{ $category->products_count }} products</div>
                        </a>
                    @endif
                @endforeach
            </div>
            <!-- end categories products-->

            <div class="shop">

                <div class="shop__header">
                    <!-- Type sorting-->
                    <select class="select__products globo-dropdown-custom__options" onchange="changeSortBy(this.value);">
                        <option selected class="sorting-method" data-sort="title-ascending" value="title-ascending">Default sorting</option>
                        <option class="sorting-method" data-sort="price-ascending" value="price-ascending">Price: low to high</option>
                        <option class="sorting-method" data-sort="price-descending" value="price-descending">Price: high to low</option>
                    </select>
                    <!-- end type sorting -->
                </div>

                <!-- Products List -->
                <div class="shop__list">
                    @foreach($products as $product)
                        {{-- Product Card --}}
                        <div
                            class="list_item"
                            data-price="{{ $product->price }}"
                            data-name="{{ $product->name }}"
                            data-kind="{{ $product->category->name }}">

                            <a href="{{ route('product', $product->id) }}" class="toProduct">

                                {{-- Discount Label --}}
                                @if($product->discount !== 0)
                                    <div class="list_item__discount">-{{ $product->discount }}%</div>
                                @endif
                                {{-- New Label --}}
                                @if($product->new === 1)
                                    <div class="list_item__new">new</div>
                                @endif

                                <!-- Images -->
                                <div class="list_item__image">
                                    @auth
                                        @php $in_favorite = false; @endphp
                                        @foreach($wishlists as $wishlist)
                                            @if ( (int)$wishlist->product_id == $product->id AND (int)$wishlist->user_id == Auth::user()->id)
                                                @php $in_favorite = true @endphp
                                                @php $wishlist_id = $wishlist->id @endphp
                                            @endif
                                        @endforeach
                                        @if($in_favorite == false)
                                            <a href="{{ route('favorite', $product->id) }}" class="list_item__favorites">
                                                <img src="{{ asset('images/heart-dark.png') }}" alt="In favorites">
                                            </a>
                                        @endif
                                        @if($in_favorite == true)
                                            <a href="{{ route('favorites.destroy', $wishlist_id) }}" class="list_item__favorites">
                                                <img src="{{ asset('images/heart-red.png') }}" alt="From Favorites">
                                            </a>
                                        @endif
                                    @endauth
                                    @guest
                                            <a href="" class="list_item__favorites" style="opacity: 0;">
                                                <img src="{{ asset('images/heart-dark.png') }}" alt="In favorites">
                                            </a>
                                    @endguest
                                    <img src="/media/images/products/{{ $product->image1 }}" alt="" class="img5">
                                    <img src="/media/images/products/{{ $product->image2 }}" alt="" class="img6">
                                </div>
                                <!-- end images -->

                                <div class="list_item__title">{{ $product->name }}</div>
                                <div class="list_item__price">${{ $product->price }}</div>

                                <!-- to Cart -->
                                <button class="swiper-slide__cart" onclick="addToCart(this, {{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, 'media/images/products/{{ $product->image1 }}')">
                                    <img src="{{ asset('images/cart-dark.png') }}" alt="Cart" class="img3">
                                    <img src="{{ asset('images/cart.png') }}" alt="Cart" class="img4">
                                </button>
                                <!-- end to cart-->

                            </a>
                        </div>
                        {{-- end product card --}}
                    @endforeach
                </div>
                <!-- end products list -->

            </div>
        </div>
    </main>
@endsection
