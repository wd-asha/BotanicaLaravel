@extends('layouts.app')
@section('title', 'Botanica | Main')
@section('content')

<main>
    <div class="container">
        <section class="frontpage">
            <div class="frontpage__categories">
                <div class="categories__title">Top Categories</div>
                <div class="categories__list">
                    <a href="" class="category">
                        <div class="category__image">
                            <img src="{{ asset('images/icon-vegetables.png') }}" alt="Vegetables">
                        </div>
                        <div class="category__content">
                            <h4 class="category__title">Organic Vegetables</h4>
                            <p class="category__text">More than 20 different types of vegetables</p>
                        </div>
                    </a>
                    <a href="" class="category">
                        <div class="category__image">
                            <img src="{{ asset('images/icon-fruits.png') }}" alt="Fruits">
                        </div>
                        <div class="category__content">
                            <h4 class="category__title">Fresh Fruits</h4>
                            <p class="category__text">More than 20 different types of fuits</p>
                        </div>
                    </a>
                    <a href="" class="category">
                        <div class="category__image">
                            <img src="{{ asset('images/icon-drinks.png') }}" alt="Drinks">
                        </div>
                        <div class="category__content">
                            <h4 class="category__title">Drinks & Juices</h4>
                            <p class="category__text">Fruit juices and carbonated soft drinks</p>
                        </div>
                    </a>
                    <a href="" class="category">
                        <div class="category__image">
                            <img src="{{ asset('images/icon-fish.png') }}" alt="Fish">
                        </div>
                        <div class="category__content">
                            <h4 class="category__title">Frozen Fish</h4>
                            <p class="category__text">Get the freshest salmon and ocean trout</p>
                        </div>
                    </a>
                    <a href="" class="category">
                        <div class="category__image">
                            <img src="{{ asset('images/icon-bee-products.png') }}" alt="Vegetables">
                        </div>
                        <div class="category__content">
                            <h4 class="category__title">Bee Products</h4>
                            <p class="category__text">Get the freshest salmon and ocean trout</p>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Slider -->
            <div class="frontpage__slider">
                <div class="slider">
                    <!-- Slide 1 -->
                    <div class="slide slide-active" id="slide1">
                        <img src="{{ asset('images/slide1.jpg') }}" alt="slide">
                        <div class="slide__content">
                            <h3 class="slide__aboveTitle" id="slideAboveTitle1">We Procive</h3>
                            <h3 class="slide__title" id="slideTitle1">Fresh Procey</h3>
                            <div class="slide__text" id="slideText1">
                                Good slogens for food delivery business are the key to attractive the more customers and earn money and especially food
                            </div>
                            <a href="" class="slide__link" id="slideLink1">Explore now
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                    <!-- Slide 2 -->
                    <div class="slide" id="slide2">
                        <img src="{{ asset('images/slide2.jpg') }}" alt="slide">
                        <div class="slide__content">
                            <h3 class="slide__aboveTitle" id="slideAboveTitle2">Organic Fruit</h3>
                            <h3 class="slide__title" id="slideTitle2">Strawberry</h3>
                            <div class="slide__text" id="slideText2">
                                Good slogens for food delivery business are the key to attractive the more customers and earn money and especially food
                            </div>
                            <a href="" class="slide__link" id="slideLink2">Explore now
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                    <!-- Slide 3 -->
                    <div class="slide" id="slide3">
                        <img src="{{ asset('images/slide3.jpg') }}" alt="slide">
                        <div class="slide__content">
                            <h3 class="slide__aboveTitle" id="slideAboveTitle3">Fresh Food</h3>
                            <h3 class="slide__title" id="slideTitle3">Salmon Fillet</h3>
                            <div class="slide__text" id="slideText3">
                                Good slogens for food delivery business are the key to attractive the more customers and earn money and especially food
                            </div>
                            <a href="" class="slide__link" id="slideLink3">Explore now
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                    <!-- Pagination -->
                    <div class="pagination">
                        <div class="pag pag-active" id="pag1"></div>
                        <div class="pag" id="pag2"></div>
                        <div class="pag" id="pag3"></div>
                    </div>
                    <!-- end pagination -->
                </div>
            </div>
            <!-- end slider-->
        </section>

        <!-- About Section -->
        <section class="about">
            <div class="about__item">
                <div class="container__image">
                    <div class="about__image">
                        <img src="{{ asset('images/about-icon1.png') }}" alt="">
                    </div>
                </div>
                <div class="about__title">Premium Quality</div>
                <div class="about__text">
                    The quality and safety of our products is our top priority. We continue to quest for even greater product quality
                </div>
            </div>
            <div class="about__item">
                <div class="container__image">
                    <div class="about__image about__image_down">
                        <img src="{{ asset('images/about-icon2.png') }}" alt="">
                    </div>
                </div>
                <div class="about__title">Always Fresh</div>
                <div class="about__text">
                    Botanica Shop is always committed to 100% fresh, organic food has a certificate of food safety certification
                </div>
            </div>
            <div class="about__item">
                <div class="container__image">
                    <div class="about__image">
                        <img src="{{ asset('images/about-icon3.png') }}" alt="">
                    </div>
                </div>
                <div class="about__title">Organic Farming</div>
                <div class="about__text">
                    Agricultural system that uses ecologically based pest controls and biological fertilizers derived largely from animal
                </div>
            </div>
        </section>
        <!-- end about section-->

        <!-- Fruits Section -->
        <section class="foods">
            <h3 class="foods__title">Organic Fruits</h3>
            <!-- Swiper Box -->
            <div class="swiperBox">
                <!-- Swiper -->
                <div class="swiper mySwiper" id="mySwiper">
                    <div class="swiper-wrapper">
                        @foreach($products as $product)
                            @if($product->category_id === 3)
                                <!-- Fruit Cart -->
                                <div class="swiper-slide">
                                    <a href="{{ route('product', $product->id) }}" class="swiper-slide__linkProduct">
                                        @if($product->discount !== 0)
                                            <div class="swiper-slide__discount">-{{ $product->discount }}%</div>
                                        @endif
                                        @if($product->new)
                                            <div class="swiper-slide__new">new</div>
                                        @endif
                                        <div class="swiper-slide__image">
                                            <a href="" class="sweper-slide__favorites">
                                                <img src="{{ asset('images/heart-dark.png') }}" alt="Favorites">
                                            </a>
                                            <img src="media/images/products/{{ $product->image1 }}" alt="" class="img1">
                                            <img src="media/images/products/{{ $product->image2 }}" alt="" class="img2">
                                        </div>
                                        <div class="swiper-slide__title">{{ $product->name }}</div>
                                        <div class="swiper-slide__price">${{ $product->price }}</div>
                                        <button class="swiper-slide__cart" onclick="addToCart(this, {{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, 'media/images/products/{{ $product->image1 }}')">
                                            <img src="{{ asset('images/cart-dark.png') }}" alt="Cart" class="img3">
                                            <img src="{{ asset('images/cart.png') }}" alt="Cart" class="img4">
                                        </button>
                                    </a>
                                </div>
                                <!-- end fruit card -->
                            @endif
                        @endforeach
                    </div>
                    <!-- Pagination -->
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-pagination"></div>
                    <!-- end pagination-->
                </div>
                <!-- end swiper -->
            </div>
            <!-- end swiper box -->
        </section>
        <!-- end fruits section -->

        <section class="differences">
            <div class="differences__items">
                <div class="differences__item item-active" id="differencesItem1">Authentisity Certification</div>
                <div class="differences__item" id="differencesItem2">Express Delivery</div>
                <div class="differences__item" id="differencesItem3">Payment Secure</div>
            </div>
            <div class="differences__images">
                <img src="{{ asset('images/differences1.png') }}" id="differencesImage1" alt="difference" class="image__show">
                <img src="{{ asset('images/differences2.png') }}" id="differencesImage2" alt="difference">
                <img src="{{ asset('images/differences3.png') }}" id="differencesImage3" alt="difference">
            </div>
            <div class="differences__content">
                <h3 class="differences__title">Who We Are<br>What We Do?</h3>
                <p class="differences__text">
                    Aspernatur aut exercitationem illo inventore molestiae natus, nihil nisi nobis non officiis quaerat temporibus voluptatum? Aut, et eum molestias sunt temporibus ut?
                </p>
                <div class="differences__phoneBox">
                    <div class="phoneBox__icon">
                        <img src="{{ asset('images/phone.png') }}" alt="phone">
                    </div>
                    <div class="phoneBox__phone">
                        <p class="phoneBox__text">How to order?</p>
                        <p class="phoneBox__number">Call Us: 0123-456-7890</p>
                    </div>
                </div>
            </div>
            <div class="differences__bgImage1">
                <img src="{{ asset('images/coconut.png') }}" alt="">
            </div>
            <div class="differences__bgImage2">
                <img src="{{ asset('images/watermelon.png') }}" alt="">
            </div>
        </section>
        <section class="cards">
            <div class="card">
                <img src="{{ asset('images/1.jpg') }}" alt="kiwi smoothie">
                <div class="card__content">
                    <h4 class="card__text">Fresh & Organic</h4>
                    <h4 class="card__text">Kiwi Smoothie</h4>
                    <div class="card__link">Learn moore <span>&rarr;</span></div>
                </div>
            </div>
            <div class="card">
                <img src="{{ asset('images/2.jpg') }}" alt="kiwi smoothie">
                <div class="card__content">
                    <h4 class="card__text">Fresh & Organic</h4>
                    <h4 class="card__text">Super Fruit</h4>
                    <a href="" class="card__link">Learn moore <span>&rarr;</span></a>
                </div>
            </div>
        </section>

        <!-- Products Section -->
        <section class="farms">
            <h3 class="foods__title">Farm Fresh Products</h3>
            <!-- Tabs -->
            <div class="farms__tabs">
                <a href="" class="farms__tab tab-active" id="farmsTab1">Vegetables</a>
                <a href="" class="farms__tab" id="farmsTab2">Drinks</a>
                <a href="" class="farms__tab" id="farmsTab3">Meat</a>
                <a href="" class="farms__tab" id="farmsTab4">Fish</a>
            </div>
            <div class="farms__panels">
                <!-- Vegetables -->
                <div class="farms__items farms-active" id="farmsVegetable">
                    @foreach($products as $product)
                        @if($product->category_id === 2)
                            <!-- Vegetable -->
                            <div class="farms__item">
                                <a href="{{ route('product', $product->id) }}" class="swiper-slide__linkProduct">
                                    @if($product->discount !== 0)
                                        <div class="farms__item__discount">-{{ $product->discount }}%</div>
                                    @endif
                                    @if($product->new)
                                        <div class="farms__item__new">new</div>
                                    @endif
                                    <div class="farms__item_image">
                                        <a href="" class="sweper-slide__favorites">
                                            <img src="{{ asset('images/heart-dark.png') }}" alt="Favorites">
                                        </a>
                                        <img src="media/images/products/{{ $product->image1 }}" alt="Vegetable" class="img5">
                                        <img src="media/images/products/{{ $product->image2 }}" alt="Vegetable" class="img6">
                                    </div>
                                    <div class="swiper-slide__title">{{ $product->name }}</div>
                                    <div class="swiper-slide__price">${{ $product->price }}</div>
                                    <button class="swiper-slide__cart" onclick="addToCart(this, {{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, 'media/images/products/{{ $product->image1 }}')">
                                        <img src="{{ asset('images/cart-dark.png') }}" alt="Cart" class="img3">
                                        <img src="{{ asset('images/cart.png') }}" alt="Cart" class="img4">
                                    </button>
                                </a>
                            </div>
                            <!-- end vegetable -->
                        @endif
                    @endforeach
                </div>
                <!-- end vegetables-->

                <!-- Drinks -->
                <div class="farms__items" id="farmsDrinks">
                    @foreach($products as $product)
                        @if($product->category_id === 5)
                            <!-- Drink -->
                            <div class="farms__item">
                                <a href="{{ route('product', $product->id) }}" class="swiper-slide__linkProduct">
                                    @if($product->discount !== 0)
                                        <div class="farms__item__discount">-{{ $product->discount }}%</div>
                                    @endif
                                    @if($product->new)
                                        <div class="farms__item__new">new</div>
                                    @endif
                                    <div class="farms__item_image">
                                        <a href="" class="sweper-slide__favorites">
                                            <img src="{{ asset('images/heart-dark.png') }}" alt="Favorites">
                                        </a>
                                        <img src="media/images/products/{{ $product->image1 }}" alt="Juice" class="img5">
                                        <img src="media/images/products/{{ $product->image2 }}" alt="Juice" class="img6">
                                    </div>
                                    <div class="swiper-slide__title">{{ $product->name }}</div>
                                    <div class="swiper-slide__price">${{ $product->price }}</div>
                                    <button class="swiper-slide__cart" onclick="addToCart(this, {{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, 'media/images/products/{{ $product->image1 }}')">
                                        <img src="{{ asset('images/cart-dark.png') }}" alt="Cart" class="img3">
                                        <img src="{{ asset('images/cart.png') }}" alt="Cart" class="img4">
                                    </button>
                                </a>
                            </div>
                            <!-- end drink-->
                        @endif
                    @endforeach
                </div>
                <!-- end drinks-->

                <!-- Meets -->
                    <div class="farms__items" id="farmsMeat">
                        @foreach($products as $product)
                            @if($product->category_id === 6)
                                <!-- Meet -->
                                <div class="farms__item">
                                    <a href="{{ route('product', $product->id) }}" class="swiper-slide__linkProduct">
                                        @if($product->discount !== 0)
                                            <div class="farms__item__discount">-{{ $product->discount }}%</div>
                                        @endif
                                        @if($product->new)
                                            <div class="farms__item__new">new</div>
                                        @endif
                                        <div class="farms__item_image">
                                            <a href="" class="sweper-slide__favorites">
                                                <img src="{{ asset('images/heart-dark.png') }}" alt="Favorites">
                                            </a>
                                            <img src="media/images/products/{{ $product->image1 }}" alt="Meet" class="img5">
                                            <img src="media/images/products/{{ $product->image2 }}" alt="Meet" class="img6">
                                        </div>
                                        <div class="swiper-slide__title">{{ $product->name }}</div>
                                        <div class="swiper-slide__price">${{ $product->price }}</div>
                                        <button class="swiper-slide__cart" onclick="addToCart(this, {{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, 'media/images/products/{{ $product->image1 }}')">
                                            <img src="{{ asset('images/cart-dark.png') }}" alt="Cart" class="img3">
                                            <img src="{{ asset('images/cart.png') }}" alt="Cart" class="img4">
                                        </button>
                                    </a>
                                </div>
                                <!-- end meet-->
                            @endif
                        @endforeach
                    </div>
                    <!-- end meets-->

                    <!-- Fishes -->
                    <div class="farms__items" id="farmsFish">
                        @foreach($products as $product)
                            @if($product->category_id === 9)
                                <!-- Fish -->
                                <div class="farms__item">
                                    <a href="{{ route('product', $product->id) }}" class="swiper-slide__linkProduct">
                                        @if($product->discount !== 0)
                                            <div class="farms__item__discount">-{{ $product->discount }}%</div>
                                        @endif
                                        @if($product->new)
                                            <div class="farms__item__new">new</div>
                                        @endif
                                        <div class="farms__item_image">
                                            <a href="" class="sweper-slide__favorites">
                                                <img src="{{ asset('images/heart-dark.png') }}" alt="Favorites">
                                            </a>
                                            <img src="media/images/products/{{ $product->image1 }}" alt="Fish" class="img5">
                                            <img src="media/images/products/{{ $product->image2 }}" alt="Fish" class="img6">
                                        </div>
                                        <div class="swiper-slide__title">{{ $product->name }}</div>
                                        <div class="swiper-slide__price">${{ $product->price }}</div>
                                        <button class="swiper-slide__cart" onclick="addToCart(this, {{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, 'media/images/products/{{ $product->image1 }}')">
                                            <img src="{{ asset('images/cart-dark.png') }}" alt="Cart" class="img3">
                                            <img src="{{ asset('images/cart.png') }}" alt="Cart" class="img4">
                                        </button>
                                    </a>
                                </div>
                                <!-- end fish-->
                            @endif
                        @endforeach
                    </div>
                <!-- end fishes-->
            </div>
        </section>
        <!-- end products section -->

        <!-- Delivery Section -->
        <section class="delivery" id="actions">
            <div class="delivery__bgImage">
                <img src="{{ asset('images/vegetables.png') }}" alt="">
            </div>
            <div class="delivery__title">Delivery Process</div>
            <div class="delivery__steps">
                <div class="delivery__step">
                    <div class="delivery__step_number">01</div>
                    <div class="delivery__step_text">Choose your products</div>
                </div>
                <div class="delivery__step">
                    <div class="delivery__step_number">02</div>
                    <div class="delivery__step_text">Order and make a payment</div>
                </div>
                <div class="delivery__step">
                    <div class="delivery__step_number">03</div>
                    <div class="delivery__step_text">Share your location</div>
                </div>
                <div class="delivery__step">
                    <div class="delivery__step_number">04</div>
                    <div class="delivery__step_text">Get delivered</div>
                </div>
            </div>
            <div class="delivery__line">
                <div class="delivery__line_color" id="autoColor"></div>
                <div class="delivery__point"></div>
                <div class="delivery__point"></div>
                <div class="delivery__point"></div>
                <div class="delivery__point"></div>
            </div>
            <img src="{{ asset('images/delivery.webp') }}" alt="" id="autoRotate">
        </section>
        <!-- end delivery section -->

        <!-- Blog Section -->
        <section class="frontpage_blog">
            <div class="frontpage_blog__title">Our Blog</div>
            <div class="frontpage_posts">
                @foreach($posts as $post)
                    <!-- Post -->
                    @if($post->published && $post->in_main)
                        <div class="frontpage_post">
                            <div class="frontpage_post__image">
                                <img src="media/images/posts/{{ $post->image }}" alt="post">
                            </div>
                            <div class="frontpage_post__property">
                                <div class="frontpage_post__author">by {{ $post->author }}</div>
                                <div class="frontpage_post__date">{{ $post->created_at }}</div>
                            </div>
                            <a href="{{ route('post', $post->id) }}" class="frontpage_post__title">{{ $post->title }}</a>
                            <a href="{{ route('post', $post->id) }}" class="frontpage_post__link">Read more <span>&rarr;</span></a>
                        </div>
                    @endif
                    <!-- end post -->
                @endforeach
            </div>
        </section>
        <!-- end blog section -->
    </div>
</main>

@endsection
