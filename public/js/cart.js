function addToCart(button, id, name, price, image) {

    fetch('/cart/add', {
        method: 'POST',
        credentials: 'same-origin', // КРИТИЧНО для сессии
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute('content')
        },
        body: JSON.stringify({ id, name, price, image })
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // получаем элемент с количеством товаров в header
                const cartCount = document.getElementById('cart-count');
                if (cartCount) {
                    cartCount.innerText = data.count;
                }

                // визуальный эффект
                button.classList.add('swiper-slide__cart_click');
                button.addEventListener('animationend', () => {
                    button.classList.remove('swiper-slide__cart_click');
                }, { once: true });
            }
        })
        .catch(error => {
            console.error('Ошибка добавления в корзину', error);
        });
}
