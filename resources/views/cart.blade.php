<!-- CART PAGE -->
@extends('layouts.cart')
@section('title', 'Botanica | Cart')
@section('content')

    <main>
        <div class="cart__caption">CART</div>
        <div class="container">
            <div class="cart__box">
                <div class="cart">
                    <div class="cart__header">
                        <span></span>
                        <span>PRODUCT</span>
                        <span>PRICE</span>
                        <span>QUANTITY</span>
                        <span>SUBTOTAL</span>
                        <span></span>
                    </div>

                    @if (session('success'))
                        <p class="cart-success" style="text-align: center; padding-top: 2rem;">{{ session('success') }}</p>
                    @endif

                    <div id="cart-items" style="padding-top: 2rem">
                        <p id="cart-empty"
                           style="{{ empty($cart) ? '' : 'display:none' }}; text-align: center">Cart is empty
                        </p>
                        <div id="cart-list"
                             style="{{ empty($cart) ? 'display:none' : '' }}">
                            @foreach($cart as $item)
                                <div class="cart__body" data-id="{{ $item['id'] }}">
                                    <div class="cart__product_image">
                                        <img src="{{ $item['image'] }}" alt="">
                                    </div>
                                    <div class="cart__product_title">{{ $item['name'] }}</div>
                                    <div class="cart__product_price item-price"
                                         data-price="{{ $item['price'] }}">
                                        ${{ number_format($item['price'], 2) }}
                                    </div>

                                    <div class="cart__product_qty">
                                        <div class="cart__qty">
                                            <div class="cart__qty_minus quantity-decrease">–</div>
                                            <input type="number"
                                                   class="cart__qty_number quantity-input"
                                                   value="{{ $item['quantity'] }}"
                                                   readonly>
                                            <div class="cart__qty_plus quantity-increase">+</div>
                                        </div>
                                    </div>

                                    <div class="cart__product_subtotal item-total">
                                        ${{ number_format($item['price'] * $item['quantity'], 2) }}
                                    </div>

                                    <button class="cart__product_delete remove-item">X</button>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="cart__footer" id="cartFooter">
                        <div class="cart__coupon">
                            <input type="text" class="coupon__input" placeholder="Coupon code">
                            <button type="submit" class="coupon__btn">APPLY COUPON</button>
                        </div>
                        {{--<button type="submit" class="update__cart">UPDATE CART</button>--}}
                    </div>

                    <form method="POST" action="{{ route('checkout') }}" id="orderForm">
                        @csrf
                        <div class="billing" id="billing">
                            <div class="billing__header">BILLING DETAILS</div>
                            <div class="billing__inputs">

                                <div class="input-group">
                                    <input type="text" class="input__billing" placeholder="Your Name" value="{{ old('name', optional(auth()->user())->name) }}" name="name">
                                        @error('name')
                                        <span class="field-error">
                                            {{ $message }}
                                        </span>
                                        @enderror
                                </div>

                                <div class="input-group">
                                    <input type="email" class="input__billing" placeholder="Your Email" value="{{ old('email', optional(auth()->user())->email) }}" name="email">
                                        @error('email')
                                        <span class="field-error">
                                            {{ $message }}
                                        </span>
                                        @enderror
                                </div>

                                <div class="input-group">
                                    <input type="text" class="input__billing" placeholder="Your Phone" value="{{ old('email', optional(auth()->user())->phone) }}" name="phone">
                                        @error('phone')
                                        <span class="field-error">
                                            {{ $message }}
                                        </span>
                                        @enderror
                                </div>

                                <div class="input-group">
                                    <input type="text" class="input__billing" placeholder="Your Address" value="{{ old('email', optional(auth()->user())->address) }}" name="address">
                                        @error('address')
                                        <span class="field-error">
                                            {{ $message }}
                                        </span>
                                        @enderror
                                </div>

                            </div>
                        </div>
                        <button type="submit" class="checkout" id="checkout">CHECKOUT</button>
                    </form>
                </div>

                <div class="totals">
                    <h5 class="totals__header">CART TOTALS</h5>
                    <div class="total__body">
                        <div class="total__title">Subtotal</div>
                        <div class="total__number">$<span id="subtotal">{{ number_format($total, 2) }}</span></div>
                    </div>
                    <div class="total__body">
                        <div class="total__title">Shipping</div>
                        <div class="total__number">$<span id="shipping">0</span></div>
                    </div>
                    <div class="total__shipping" id="CalculateShipping">
                        <div class="shipping__title">Calculate shipping</div>
                        <input type="text" class="shipping__town" placeholder="Town/City">
                        <input type="text" class="shipping__street" placeholder="Street">
                        <button type="submit" class="shipping__update">Update</button>
                    </div>
                    <div class="total__body">
                        <div class="total__title">Total</div>
                        <div class="total__number">$<span id="total">{{ number_format($total, 2)}}</span></div>
                    </div>

                    <div class="cards">
                        <span class="card">
                            <img src="{{ asset('images/checkout/visa.svg') }}" alt="">
                        </span>
                            <span class="card">
                            <img src="{{ asset('images/checkout/mastercard.svg') }}" alt="">
                        </span>
                            <span class="card">
                            <img src="{{ asset('images/checkout/palpay.svg') }}" alt="">
                        </span>
                            <span class="card">
                            <img src="{{ asset('images/checkout/express.svg') }}" alt="">
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.getElementById('orderForm').addEventListener('submit', function () {
            const cart = localStorage.getItem('cart');

            if (cart) {
                document.getElementById('cartInput').value = cart;
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            function checkCartEmpty() {
                const hasItems = document.querySelectorAll('.cart__body').length > 0;

                document.getElementById('cart-empty').style.display =
                    hasItems ? 'none' : 'block';

                document.getElementById('shipping').innerHTML =
                    hasItems ? 10 : 0;

                if(!hasItems) document.getElementById('total').innerHTML = 0;

                document.getElementById('cart-list').style.display =
                    hasItems ? 'block' : 'none';

                document.getElementById('cartFooter').style.display =
                    hasItems ? 'block' : 'none';

                document.getElementById('checkout').style.display =
                    hasItems ? 'block' : 'none';


            }

            checkCartEmpty();

            function recalcTotals() {

                let subtotal = 0;

                document.querySelectorAll('.cart__body').forEach(item => {
                    const price = parseFloat(
                        item.querySelector('.item-price').dataset.price
                    );
                    const qty = parseInt(
                        item.querySelector('.quantity-input').value
                    );

                    subtotal += price * qty;
                });

                const shipping = parseFloat(
                    document.getElementById('shipping').innerText
                );

                document.getElementById('subtotal').innerText =
                    subtotal.toFixed(2);

                document.getElementById('total').innerText =
                    (subtotal + shipping).toFixed(2);
            }

            recalcTotals();

            const csrf = document.querySelector('meta[name="csrf-token"]').content;
            const cartCountEl = document.querySelector('#cart-count');

            function post(url, data, cb) {
                fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                })
                    .then(r => r.json())
                    .then(cb);
            }

            function recalcItem(block, quantity) {
                const price = parseFloat(
                    block.querySelector('.item-price').dataset.price
                );

                const total = price * quantity;
                block.querySelector('.item-total').innerText =
                    '$' + total.toFixed(2);
            }

            document.addEventListener('click', function (e) {

                const block = e.target.closest('.cart__body');
                if (!block) return;

                const id = block.dataset.id;
                const input = block.querySelector('.quantity-input');
                let qty = parseInt(input.value);

                // +
                if (e.target.classList.contains('quantity-increase')) {
                    qty++;
                }

                // –
                if (e.target.classList.contains('quantity-decrease')) {
                    qty = Math.max(1, qty - 1);
                }

                // удалить
                if (e.target.classList.contains('remove-item')) {
                    post('{{ route("cart.remove") }}', { id }, data => {
                        block.remove();
                        recalcTotals();
                        checkCartEmpty();
                        if (cartCountEl) cartCountEl.innerText = data.count;
                    });
                    return;
                }

                if (
                    e.target.classList.contains('quantity-increase') ||
                    e.target.classList.contains('quantity-decrease')
                ) {
                    post('{{ route("cart.update") }}', { id, quantity: qty }, data => {
                        input.value = qty;
                        recalcItem(block, qty);
                        recalcTotals();
                        if (cartCountEl) cartCountEl.innerText = data.count;
                    });
                }
            });

        });
    </script>

@endsection
