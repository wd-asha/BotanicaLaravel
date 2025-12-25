@extends('layouts.account')
@section('title', 'Botanica | Account')
@section('content')

    <main>
        <div class="account__caption">MY ACCOUNT</div>
        <div class="container">
            <div class="account">

                <!-- Account Links -->
                <div class="account__menu">
                    <a href="" class="account__item account__item_active">
                        <img src="{{ asset('images/account/settings.png') }}" alt="">
                        <h5 class="account__link">Dashboard</h5>
                    </a>
                    <a href="" class="account__item">
                        <img src="{{ asset('images/account/heart.png') }}" alt="">
                        <h5 class="account__link">Favorites</h5>
                    </a>
                    <a href="" class="account__item">
                        <img src="{{ asset('images/account/orders.png') }}" alt="">
                        <h5 class="account__link">Orders</h5>
                    </a>
                    <a href="" class="account__item">
                        <img src="{{ asset('images/account/location.png') }}" alt="">
                        <h5 class="account__link">Address & Phone</h5>
                    </a>
                    <a href="" class="account__item">
                        <img src="{{ asset('images/account/resume.png') }}" alt="">
                        <h5 class="account__link">Details</h5>
                    </a>
                </div>
                <!-- end account links -->

                <!-- Tabs -->
                <div class="account__content">

                    <!-- Tab Welcome -->
                    <div class="account__dashboard">
                        <p class="account__text">
                            Hello {{ Auth()->user()->name }}
                        </p>
                        <p class="account__text">
                            From your account dashboard you can view your recent orders , manage your shipping and billing addresses, and edit your password and account details
                        </p>
                    </div>
                    <!-- end tab welcome-->

                    {{-- Tab Favorites Products --}}
                    <div class="account__favorites">
                        @forelse($favorites as $favorite)
                            <div class="account__wishlist">
                                {{-- Favorite Product --}}
                                <a href="{{ route('favorites.destroy', $favorite->id) }}" class="wishlist__delete">&times;</a>
                                <div class="wishlist__image">
                                    <img src="/media/images/products/{{ $favorite->product->image1 }}" alt="">
                                </div>
                                <a href="" class="wishlist__title">{{ $favorite->product->name }}</a>
                                <div class="wishlist__stock">10 in stock<br>
                                    <span>{{ $favorite->created_at }}</span>
                                </div>
                                <div class="wishlist__price">${{ $favorite->product->price }}</div>
                                <div class="wishlist__link">
                                    <!-- to Cart -->
                                    <button class="swiper-slide__cart" onclick="addToCart(this, {{ $favorite->product_id }}, '{{ $favorite->product->name }}', {{ $favorite->product->price }}, 'media/images/products/{{ $favorite->product->image1 }}')">
                                        <img src="{{ asset('images/cart-dark.png') }}" alt="Cart" class="img3">
                                        <img src="{{ asset('images/cart.png') }}" alt="Cart" class="img4">
                                    </button>
                                    <!-- end to cart-->
                                </div>
                                {{-- end favorite product --}}
                            </div>
                        @empty
                            <p>You have no favorite products.</p>
                        @endforelse
                    </div>
                    <!-- end tab favorite products -->

                    <div class="account__orders">
                        <!-- нет заказов -->
                        @if($orders->isEmpty())
                            <p class="account__text">
                                No order has been made yet
                            </p>
                            <p class="account__text">
                                <a href="{{ route('shop') }}">Browse products</a>.
                            </p>
                        @else
                        <!-- есть заказы -->
                            <!-- выводим ошибки -->
                            @if(session('success'))
                                <div style="color: green">{{ session('success') }}</div>
                            @endif
                            @if(session('error'))
                                <div style="color: red">{{ session('error') }}</div>
                            @endif
                            <!-- заказ -->
                            @foreach($orders as $order)
                                <div class="order">
                                    <h3 class="order__title">Order №{{ $order->id }}</h3>
                                    <p class="order__total">Total: <span>${{ $order->total }}</span></p>
                                    <p class="order__status">Status: {{ $order->status ? 'Completed' : 'in processing' }}</p>
                                    <p class="order__date">Date: {{ $order->created_at->format('d.m.Y H:i') }}</p>
                                    <div class="order__cancel">
                                        @if(!$order->status)
                                            <form action="{{ route('orders.cancel', $order) }}" method="POST"
                                                  onsubmit="return confirm('Cancel order?');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit">&times;</button>
                                            </form>
                                        @endif
                                    </div>
                                    <table class="order__table">
                                        <tbody>
                                        @foreach($order->products as $product)
                                            <tr>
                                                <td>
                                                    <a href="{{ route('product', $product->product_id) }}">
                                                        <img src="{{ $product->image }}" alt="">
                                                    </a>
                                                </td>
                                                <td><a href="{{ route('product', $product->product_id) }}">{{ $product->name }}</a></td>
                                                <td>${{ $product->price }}</td>
                                                <td>{{ $product->quantity }} pcs.</td>
                                                <td>${{ $product->price * $product->quantity }}</td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endforeach
                            <!-- конец заказ -->
                            <!-- отмененные заказы -->
                            @foreach($cancelledOrders as $cancelledOrder)
                                <div class="order" style="opacity: .6">
                                    <h3 class="order__title">Order №{{ $cancelledOrder->id }}</h3>
                                    <p class="order__total">Total: <span>${{ $cancelledOrder->total }}</span></p>
                                    <p class="order__status">Status: canceled</p>
                                    <p class="order__date">Date: {{ $cancelledOrder->created_at->format('d.m.Y H:i') }}</p>
                                </div>
                            @endforeach
                            <!-- конец отмененые заказы -->
                        @endif
                        <!-- конец есть заказы -->
                    </div>


                    <!-- Tab Phone & Address -->
                    <div class="account__addresses">
                        <p class="account__text">
                            The following address and phone will be used on the checkout page by default
                        </p>
                        <!-- Сообщения -->
                        @if(session('success'))
                            <div style="color: green">{{ session('success') }}</div>
                        @endif
                        <!-- Форма обновления телефона и адреса -->
                        <form action="{{ route('updateAddress', Auth()->user()->id) }}" method="post" class="billing__address">
                            @csrf
                            <!-- Телефон -->
                            <div class="billing__region">
                                <label for="phone"></label>
                                <input type="text" name="phone" id="phone" placeholder="Phone" value="{{ Auth()->user()->phone }}">
                            </div>
                            <!-- Aдрес -->
                            <div class="billing__region">
                                <label for="address"></label>
                                <input type="text" name="address" id="address" placeholder="Address" value="{{ Auth()->user()->address }}">
                            </div>
                            <div class="billing__btn">
                                <button type="submit">Save change</button>
                            </div>
                        </form>
                    </div>
                    <!-- конец phone & address-->

                    <!-- Tab Details -->
                    <div class="account__details">
                        <p class="account__text">
                            Here you can change your name, email and password
                        </p>
                        <!-- Сообщения -->
                        @if(session('success'))
                            <div style="color: green">{{ session('success') }}</div>
                        @endif
                        <!-- Форма обновления имени, email и пароля -->
                        <form action="{{ route('updateProfile', Auth()->user()->id) }}" method="post" class="billing__address" autocomplete="off"> {{-- блокируем стандартное поведение браузера по автозаполнению полей --}}
                            @csrf
                            <!-- Имя -->
                            <div class="billing__region">
                                <label for="name"></label>
                                <input type="text" name="name" id="name" placeholder="Name" value="{{ old('name', Auth::user()->name) }}">
                                @error('name')
                                <div class="error">{{ $message }}</div>
                                @enderror
                            </div>
                            <!-- Email -->
                            <div class="billing__region">
                                <label for="email"></label>
                                <input type="text" name="email" id="email" placeholder="Email" value="{{ old('email', Auth::user()->email) }}">
                                @error('email')
                                <div class="error">{{ $message }}</div>
                                @enderror
                            </div>
                            <!-- Новый пароль -->
                            <div class="billing__region">
                                <label for="password"></label>
                                <input type="password" name="password" id="password" placeholder="New password" autocomplete="new-password">
                                @error('password')
                                <div class="error">{{ $message }}</div>
                                @enderror
                            </div>
                            <!-- Подтверждение нового пароля -->
                            <div class="billing__region">
                                <label for="password_confirmation"></label>
                                <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Confirm new password" autocomplete="new-password">
                            </div>

                            <div class="billing__btn">
                                <button type="submit">Save change</button>
                            </div>
                        </form>
                    </div>
                    <!-- end tab details -->

                </div>
                <!-- end tabs-->

            </div>
        </div>
    </main>

@endsection
