{{-- Шаблон страницы Account --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <title>@yield('title')</title>
    <link href="{{ asset('css/fonts.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('css/header.css') }}" rel="stylesheet">
    <link href="{{ asset('css/contacts.css') }}" rel="stylesheet">
    <link href="{{ asset('css/account.css') }}" rel="stylesheet">
    <link href="{{ asset('css/footer.css') }}" rel="stylesheet">
</head>
<body>
<!-- Header -->
<section class="header__container">
    <div class="container">
        <header class="header">
            <!-- Logo -->
            <a href="{{ route('welcome') }}" class="header__logo">
                <img src="{{ asset('images/botanica.png') }}" alt="Botanica">
            </a>
            <!-- end logo -->
            <!-- Navigation -->
            <div class="header__menu">
                <nav>
                    <a href="{{ route('shop') }}" class="nav__item">Shop</a>
                    <a href="{{ route('stores') }}" class="nav__item">Stores</a>
                    <a href="{{ route('faq') }}" class="nav__item">FAQ</a>
                    <a href="{{ route('testimonial') }}" class="nav__item">Testimonial</a>
                    <a href="{{ route('tracking') }}" class="nav__item">Tracking</a>
                    <a href="{{ route('posts') }}" class="nav__item">Blog</a>
                </nav>
            </div>
            <!-- end navigation -->
            <!-- Search -->
            <div class="header__search">
                <form class="header__form" id="searchForm">
                    <select id="selectCategory" class="select-category">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            @if($category->name !== 'All Categories')
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                    <input type="text"
                           id="searchCategory"
                           class="search-category"
                           placeholder="Enter your keyword">

                    <button type="submit" class="search-submit">
                        <img src="{{ asset('images/glass.png') }}" alt="search">
                    </button>
                </form>
                <div class="header__search_box" id="searchResults"></div>
            </div>
            <!-- end search -->
            <div class="header__items">
                <!-- Account Links -->
                <div class="header__account" id="headerAccount">
                    <img src="{{ asset('images/user.png') }}" alt="account">
                    <div class="header__account_links" id="headerAccountLinks">
                        @guest
                            <a href="{{ route('login') }}" class="header__account_link">Login</a>
                            <a href="{{ route('register') }}" class="header__account_link">Register</a>
                        @endguest
                        @auth
                            {{-- в личный кабинет --}}
                            <div class="logout_link">
                                <img src="{{ asset('images/account/settings.png') }}" alt="">
                                <a href="{{ route('dashboard') }}" class="header__account_link">My&nbsp;account</a>
                            </div>
                            {{-- на выход --}}
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                            <div class="logout_link">
                                <img src="{{ asset('images/account/logout.png') }}" alt="">
                                <a href="#" class="header__account_link"
                                   onclick="event.preventDefault();document.getElementById('logout-form').submit();">Logout
                                </a>
                            </div>
                        @endauth
                    </div>
                </div>
                <!-- end account links -->
                <!-- Favorites -->
                @auth
                    <a href="{{ route('favorites') }}" class="header__favorites">
                        <div class="favorites__count">{{ $totalFavorites }}</div>
                        <img src="{{ asset('images/heart.png') }}" alt="favorites">
                    </a>
                @endauth
                <!-- end favorites -->
                <!-- Cart -->
                <a href="{{ route('cart') }}" class="header__cart">
                    <div class="cart__count" id="cart-count">{{ $cartCount ?? 0 }}</div>
                    <img src="{{ asset('images/cart.png') }}" alt="cart">
                </a>
                <!-- end cart -->
            </div>
        </header>
    </div>
</section>
<!-- end header -->

<!-- Contacts Bar -->
<section class="contacts__bar">
    <div class="contacts">
        <div class="contacts__left">
            <span class="contacts__phone">+3 55420 64771</span>
            <span class="contacts__email">botanica@gmail.com</span>
        </div>
        <div class="contacts__right">
            <span class="contacts__address">PO Box 1622 Botanica Street West</span>
            <span class="contacts__shipping">Free shipping for order above $200.00</span>
        </div>
    </div>
</section>
<!-- end contacts bar -->

@yield('content')

<!-- Footer -->
<footer class="footer">
    <div class="footer__subscribe">
        <div class="subscribe__content">
            <div class="subscribe__title">Subscribe Newsletter </div>
            <div class="subscribe__text">Sign up for newsletter to receive special offers
                and exclusive news about Botanica products</div>
        </div>
        <!-- Subscribe Form -->
        <div class="subscribe__form_box">
            <form class="subscribe__form" method="post" action="" name="subscribe-form">
                <label for="subscribeInput"></label>
                <input type="email" name="email" placeholder="Your Email" id="subscribeInput" class="subscribe__input">
                <button type="submit" name="submit" class="subscribe__btn">SUBSCRIBE</button>
            </form>
        </div>
        <!-- end subscribe form -->
    </div>
    <div class="container">
        <div class="footer__items">
            <div class="footer__item">
                <div class="footer__logo">
                    <img src="{{ asset('images/botanica.png') }}" alt="Botanica">
                </div>
                <div class="footer__item_location">PO Box 1622 Bamboo Street West</div>
                <div class="footer__item_email">botanica@gmail.com</div>
            </div>
            <!-- Footer Navigation -->
            <div class="footer__item">
                <h4 class="footer__item_title">COMPANY</h4>
                <a href="" class="footer__link">About Us</a>
                <a href="" class="footer__link">Contact Us</a>
                <a href="" class="footer__link">Store Locations</a>
                <a href="" class="footer__link">FAQs</a>
            </div>
            <div class="footer__item">
                <h4 class="footer__item_title">ORDERS & RETURNS</h4>
                <a href="" class="footer__link">Help and advice</a>
                <a href="" class="footer__link">Shipping & Returns</a>
                <a href="" class="footer__link">Terms and conditions</a>
                <a href="" class="footer__link">Refund Policy</a>
            </div>
            <div class="footer__item">
                <h4 class="footer__item_title">MY ACCOUNT</h4>
                <a href="" class="footer__link">Login</a>
                <a href="" class="footer__link">Register Account</a>
                <a href="" class="footer__link">My Wishlist</a>
                <a href="" class="footer__link">My Compare</a>
            </div>
        </div>
        <!-- end footer navigation -->
        <!-- Author Link -->
        <a href="https://wd-asha.ru" class="copyRight">&copy; wd-asha.ru</a>
    </div>
</footer>
<!-- end footer -->

<script src="{{ asset('js/cart.js') }}"></script>

<script>
    let headerAccount = document.querySelector('#headerAccount');
    let headerAccountLinks = document.querySelector('#headerAccountLinks');
    headerAccount.addEventListener('mousemove', function () {
        headerAccountLinks.classList.add('headerAccountLinks__show');
    })
    headerAccount.addEventListener('mouseout', function () {
        headerAccountLinks.classList.remove('headerAccountLinks__show');
    })
    headerAccountLinks.addEventListener('mouseout', function () {
        headerAccountLinks.classList.remove('headerAccountLinks__show');
    })
</script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const menuItems = document.querySelectorAll('.account__item');
        const contents = document.querySelectorAll('.account__content > div');

        function activateTab(index) {
            menuItems.forEach(i => i.classList.remove('account__item_active'));
            contents.forEach(c => c.style.display = 'none');

            menuItems[index].classList.add('account__item_active');
            contents[index].style.display = 'block';

            localStorage.setItem('accountActiveTab', index);
        }

        menuItems.forEach((item, index) => {
            item.addEventListener('click', (e) => {
                e.preventDefault();

                // Убираем активные классы
                menuItems.forEach(i => i.classList.remove('account__item_active'));
                contents.forEach(c => c.style.display = 'none');

                // Активируем текущий пункт и контент
                item.classList.add('account__item_active');
                contents[index].style.display = 'block';

                localStorage.setItem('accountActiveTab', index);
            });
        });

        // Инициализация (показываем первый таб)
        contents.forEach((c, i) => {
            c.style.display = i === 0 ? 'block' : 'none';
        });

        // Восстановление активного таба
        const savedTab = localStorage.getItem('accountActiveTab');
        activateTab(savedTab !== null ? Number(savedTab) : 0);
    });
</script>

<script>
    /* Поиск в header */
    document.getElementById('searchForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const category = document.getElementById('selectCategory').value;
        const keyword  = document.getElementById('searchCategory').value;
        const results  = document.getElementById('searchResults');

        if (!keyword.trim()) {
            results.innerHTML = '';
            return;
        }

        fetch("{{ route('search.ajax') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                category: category,
                keyword: keyword
            })
        })
            .then(response => response.json())
            .then(data => {
                results.innerHTML = '';

                if (data.length === 0) {
                    results.innerHTML = '<div class="search-empty">Nothing found</div>';
                    return;
                }

                data.forEach(item => {
                    results.innerHTML += `<a href="/product/${item.id}" class="search-item">${item.name}</a>`;
                });
            });
    });

</script>

<script>
    /* счетчик товаров в корзине */
    document.addEventListener('DOMContentLoaded', function () {
        const cartCount = document.getElementById('cart-count');
        if (!cartCount) return;

        fetch('/cart/count', {
            method: 'GET',
            credentials: 'same-origin'
        })
            .then(response => response.json())
            .then(data => {
                cartCount.innerText = data.count ?? 0;
            })
            .catch(error => {
                console.error('Ошибка получения количества товаров', error);
            });
    });
</script>

</body>
</html>
