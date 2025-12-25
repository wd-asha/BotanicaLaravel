<!-- Testimonial Page -->
@extends('layouts.testimonial')
@section('title', 'Botanica | Testimonial')
@section('content')

    <main>
        <div class="testimonials__caption">TESTIMONIAL</div>
        <div class="container">
            <div class="testimonials_header">
                <div class="testimonials_header__image">
                    <img src="{{ asset('images/testimonials/header.png') }}" alt="">
                </div>
                <div class="testimonials_header__content">
                    <div class="testimonials_header__icon">
                        <img src="{{ asset('images/testimonial-icon.png') }}" alt="">
                    </div>
                    <p>what's happy customers say</p>
                    <h4> See Why Thousands of Customer Love Us!</h4>
                </div>
            </div>
            <div class="testimonials">

                <div class="testimonial">
                    <div class="testimonial__icon">
                        <img src="{{ asset('images/testimonial-icon.png') }}" alt="">
                    </div>
                    <p class="testimonial__text">
                        Botanica rice crackers are a staple in my pantry. They are a healthier alternative to traditional crackers and chips, but still satisfy my craving for something spicy and crunchy. Chilli garlic flavor is my personal favorite – it’s so delicious
                    </p>
                    <div class="testimonial__user">
                        <div class="testimonial__photo">
                            <img src="{{ asset('images/testimonials/avatar1.jpg') }}" alt="">
                        </div>
                        <div class="testimonial__box">
                            <h4 class="testimonial__name">Jennifer</h4>
                            <p class="testimonial__location">From California</p>
                        </div>
                    </div>
                </div>

                <div class="testimonial">
                    <div class="testimonial__icon">
                        <img src="{{ asset('images/testimonial-icon.png') }}" alt="">
                    </div>
                    <p class="testimonial__text">
                        As a coffee lover, I was a bit skeptical about trying instant coffee, but Botanica’s range of instant coffees exceeded my expectations. The taste is so robust and full-bodied, and the convenience is unmatched. I’m definitely a convert now!
                    </p>
                    <div class="testimonial__user">
                        <div class="testimonial__photo">
                            <img src="{{ asset('images/testimonials/avatar9.webp') }}" alt="">
                        </div>
                        <div class="testimonial__box">
                            <h4 class="testimonial__name">Elizabeth</h4>
                            <p class="testimonial__location">From San Francisco</p>
                        </div>
                    </div>
                </div>

                <div class="testimonial">
                    <div class="testimonial__icon">
                        <img src="{{ asset('images/testimonial-icon.png') }}" alt="">
                    </div>
                    <p class="testimonial__text">
                        As a vegetarian, I always miss out on the classic breakfast staple of omelettes. But with Botanica Store’s Veg Omelette premix, I can finally enjoy a tasty and protein-packed breakfast option. The mix is easy to use and customize with my favorite veggies.
                    </p>
                    <div class="testimonial__user">
                        <div class="testimonial__photo">
                            <img src="{{ asset('images/testimonials/avatar5.jpg') }}" alt="">
                        </div>
                        <div class="testimonial__box">
                            <h4 class="testimonial__name">Jessica</h4>
                            <p class="testimonial__location">From Chicago</p>
                        </div>
                    </div>
                </div>

                <div class="testimonial">
                    <div class="testimonial__icon">
                        <img src="{{ asset('images/testimonial-icon.png') }}" alt="">
                    </div>
                    <p class="testimonial__text">
                        I had a problem with a feature of the website and the support team fixed it right away. The theme is awesome!
                    </p>
                    <div class="testimonial__user">
                        <div class="testimonial__photo">
                            <img src="{{ asset('images/testimonials/avatar10.webp') }}" alt="">
                        </div>
                        <div class="testimonial__box">
                            <h4 class="testimonial__name">Matthew</h4>
                            <p class="testimonial__location">From Charleston</p>
                        </div>
                    </div>
                </div>

                <div class="testimonial">
                    <div class="testimonial__icon">
                        <img src="{{ asset('images/testimonial-icon.png') }}" alt="">
                    </div>
                    <p class="testimonial__text">
                        I am so impressed with Botanica’s wheat pasta range. I appreciate that it’s made with high-quality, wheat that is both nutritious and tasty. Plus, there are so many different shapes to choose from, which keeps things interesting in the kitchen
                    </p>
                    <div class="testimonial__user">
                        <div class="testimonial__photo">
                            <img src="{{ asset('images/testimonials/avatar2.jpg') }}" alt="">
                        </div>
                        <div class="testimonial__box">
                            <h4 class="testimonial__name">Daniel</h4>
                            <p class="testimonial__location">From Seattle</p>
                        </div>
                    </div>
                </div>

                <div class="testimonial">
                    <div class="testimonial__icon">
                        <img src="{{ asset('images/testimonial-icon.png') }}" alt="">
                    </div>
                    <p class="testimonial__text">
                        Not only a great Shopify theme, Alex fixed our issue wihtin 24h. Thank you very much for help.
                    </p>
                    <div class="testimonial__user">
                        <div class="testimonial__photo">
                            <img src="{{ asset('images/testimonials/avatar6.jpg') }}" alt="">
                        </div>
                        <div class="testimonial__box">
                            <h4 class="testimonial__name">Rebecca</h4>
                            <p class="testimonial__location">From Nevada</p>
                        </div>
                    </div>
                </div>

                <div class="testimonial">
                    <div class="testimonial__icon">
                        <img src="{{ asset('images/testimonial-icon.png') }}" alt="">
                    </div>
                    <p class="testimonial__text">
                        I’m very satisfied with this theme, especially its design freedom for users choices: so many possibilities at any step you can imagine for your business. But beyond such qualities (that anyone can see just looking theme page/demo), I must to mention my satisfaction with the support team: very professional. They clarified many doubts, solved little problems in my configuration and made easier and safer all the process. Thank you!
                    </p>
                    <div class="testimonial__user">
                        <div class="testimonial__photo">
                            <img src="{{ asset('images/testimonials/avatar3.jpg') }}" alt="">
                        </div>
                        <div class="testimonial__box">
                            <h4 class="testimonial__name">Linda</h4>
                            <p class="testimonial__location">From Boston</p>
                        </div>
                    </div>
                </div>

                <div class="testimonial">
                    <div class="testimonial__icon">
                        <img src="{{ asset('images/testimonial-icon.png') }}" alt="">
                    </div>
                    <p class="testimonial__text">
                        Alex Nguyen who is the tech support for the theme settings. We have written 53 emails until now. He is helpful and effective, responsible. Theme is simple and just have basic function, but they can be customized and easy to learn. In all, good and professional.
                    </p>
                    <div class="testimonial__user">
                        <div class="testimonial__photo">
                            <img src="{{ asset('images/testimonials/avatar7.jpg') }}" alt="">
                        </div>
                        <div class="testimonial__box">
                            <h4 class="testimonial__name">Customer</h4>
                            <p class="testimonial__location">From Envato</p>
                        </div>
                    </div>
                </div>

                <div class="testimonial">
                    <div class="testimonial__icon">
                        <img src="{{ asset('images/testimonial-icon.png') }}" alt="">
                    </div>
                    <p class="testimonial__text">
                        Now i am really happy with My purchase. First of all sorry what i early say about theme.This theme is really good with excellent support.the team members are very helping and very fast to solve whatever issue i face.
                    </p>
                    <div class="testimonial__user">
                        <div class="testimonial__photo">
                            <img src="{{ asset('images/testimonials/avatar4.jpg') }}" alt="">
                        </div>
                        <div class="testimonial__box">
                            <h4 class="testimonial__name">Customer</h4>
                            <p class="testimonial__location">From Envato</p>
                        </div>
                    </div>
                </div>

                <div class="testimonial">
                    <div class="testimonial__icon">
                        <img src="{{ asset('images/testimonial-icon.png') }}" alt="">
                    </div>
                    <p class="testimonial__text">
                        Alex Nguyen who is the tech support for the theme settings. We have written 53 emails until now. He is helpful and effective, responsible. Theme is simple and just have basic function, but they can be customized and easy to learn. In all, good and professional.
                    </p>
                    <div class="testimonial__user">
                        <div class="testimonial__photo">
                            <img src="{{ asset('images/testimonials/avatar11.webp') }}" alt="">
                        </div>
                        <div class="testimonial__box">
                            <h4 class="testimonial__name">Customer</h4>
                            <p class="testimonial__location">From Envato</p>
                        </div>
                    </div>
                </div>

                <div class="testimonial">
                    <div class="testimonial__icon">
                        <img src="{{ asset('images/testimonial-icon.png') }}" alt="">
                    </div>
                    <p class="testimonial__text">
                        Customer service is really fast, and this developer makes great quality themes! I would recommend this theme for all Shopify platforms.
                    </p>
                    <div class="testimonial__user">
                        <div class="testimonial__photo">
                            <img src="{{ asset('images/testimonials/avatar12.webp') }}" alt="">
                        </div>
                        <div class="testimonial__box">
                            <h4 class="testimonial__name">Customer</h4>
                            <p class="testimonial__location">From Envato</p>
                        </div>
                    </div>
                </div>

                <div class="testimonial">
                    <div class="testimonial__icon">
                        <img src="{{ asset('images/testimonial-icon.png') }}" alt="">
                    </div>
                    <p class="testimonial__text">
                        I have been using Botanica’s personal care products for a while now, and I must say, I am impressed. The quality is top-notch, and the natural ingredients make me feel good about what I’m putting on my skin. Highly recommend
                    </p>
                    <div class="testimonial__user">
                        <div class="testimonial__photo">
                            <img src="{{ asset('images/testimonials/avatar13.webp') }}" alt="">
                        </div>
                        <div class="testimonial__box">
                            <h4 class="testimonial__name">Christopher</h4>
                            <p class="testimonial__location">From New Orleans</p>
                        </div>
                    </div>
                </div>

                <div class="testimonial">
                    <div class="testimonial__icon">
                        <img src="{{ asset('images/testimonial-icon.png') }}" alt="">
                    </div>
                    <p class="testimonial__text">
                        Truly elegant theme built with customer in mind, excellent design that facilitates navigation across the many categories of skin and hair care. Fancy looking with elegant animations and subtle touches here and there.
                        And the support is A class. I contacted them many many times and they always deliver, and they actually made some customizations for me for free! I think this theme is essential if you’re in the beauty industry with large collections and many categories.
                    </p>
                    <div class="testimonial__user">
                        <div class="testimonial__photo">
                            <img src="{{ asset('images/testimonials/avatar8.jpg') }}" alt="">
                        </div>
                        <div class="testimonial__box">
                            <h4 class="testimonial__name">Customer</h4>
                            <p class="testimonial__location">From Envato</p>
                        </div>
                    </div>
                </div>

                <div class="testimonial">
                    <div class="testimonial__icon">
                        <img src="{{ asset('images/testimonial-icon.png') }}" alt="">
                    </div>
                    <p class="testimonial__text">
                        This theme has an incredible amount of features to begin with, and the support team was even more impressive. I reached out regarding minor changes, and the team was fast and extremely helpful in solving my problems. I highly recommend this theme and any other themes from this team
                    </p>
                    <div class="testimonial__user">
                        <div class="testimonial__photo">
                            <img src="{{ asset('images/testimonials/avatar14.webp') }}" alt="">
                        </div>
                        <div class="testimonial__box">
                            <h4 class="testimonial__name">James</h4>
                            <p class="testimonial__location">From Miami</p>
                        </div>
                    </div>
                </div>

                <div class="testimonial">
                    <div class="testimonial__icon">
                        <img src="{{ asset('images/testimonial-icon.png') }}" alt="">
                    </div>
                    <p class="testimonial__text">
                        Customer service is really fast, and this developer makes great quality themes! I would recommend this theme for all Shopify platforms
                    </p>
                    <div class="testimonial__user">
                        <div class="testimonial__photo">
                            <img src="{{ asset('images/testimonials/avatar15.webp') }}" alt="">
                        </div>
                        <div class="testimonial__box">
                            <h4 class="testimonial__name">Customer</h4>
                            <p class="testimonial__location">From Envato</p>
                        </div>
                    </div>
                </div>

                <div class="testimonial">
                    <div class="testimonial__icon">
                        <img src="{{ asset('images/testimonial-icon.png') }}" alt="">
                    </div>
                    <p class="testimonial__text">
                        Great theme, support and help reply very quickly, thank you, cost-effective theme and service, thank you sincerely
                    </p>
                    <div class="testimonial__user">
                        <div class="testimonial__photo">
                            <img src="{{ asset('images/testimonials/avatar16.webp') }}" alt="">
                        </div>
                        <div class="testimonial__box">
                            <h4 class="testimonial__name">Christina M</h4>
                            <p class="testimonial__location">From Envato</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

@endsection
