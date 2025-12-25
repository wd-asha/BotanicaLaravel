@extends('layouts.post')
@section('title', 'Botanica | Post')
@section('content')

    <main>
        <div class="post__caption">POST</div>
        <div class="container">
            <div class="post_page">
                <div class="post_page__resents">
                    <div class="search__box">
                        <div class="search__form">
                            <input type="text" name="search-word" value="" class="search-word"
                                   placeholder="Inter Your Keyword" id="searchKeyword">
                            <button type="submit" name="searchWord-submit" class="searchWord-submit">
                                <img src="{{ asset('images/glass.png') }}" alt="search">
                            </button>
                        </div>
                    </div>
                    <div class="recent__posts">
                        <div class="recent__posts_title">Recent Posts</div>
                        <div class="recent__post">
                            <div class="recent__image">
                                <img src="{{ asset('media/images/posts/recent1.jpg') }}" alt="">
                            </div>
                            <div class="recent__content">
                                <a href="" class="recent__title">Maecenas ultrices fermentum tincidunt nunc leon sagittis erat</a>
                                <p class="recent__date">MARCH 14, 2024</p>
                            </div>
                        </div>
                        <div class="recent__post">
                            <div class="recent__image">
                                <img src="{{ asset('media/images/posts/recent2.jpg') }}" alt="">
                            </div>
                            <div class="recent__content">
                                <a href="" class="recent__title">Preparation The Best of Vegetables and Starches</a>
                                <p class="recent__date">MARCH 14, 2024</p>
                            </div>
                        </div>
                        <div class="recent__post">
                            <div class="recent__image">
                                <img src="{{ asset('media/images/posts/recent3.jpg') }}" alt="">
                            </div>
                            <div class="recent__content">
                                <a href="" class="recent__title">Eleifend augue volutpat tincidunt nislat dum facilisis vivamus</a>
                                <p class="recent__date">MARCH 14, 2024</p>
                            </div>
                        </div>
                        <div class="recent__post">
                            <div class="recent__image">
                                <img src="{{ asset('media/images/posts/recent4.jpg') }}" alt="">
                            </div>
                            <div class="recent__content">
                                <a href="" class="recent__title">Maecenas ultrices purus fermentu tincidunt nunc sagittis erat</a>
                                <p class="recent__date">MARCH 14, 2024</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="post_page__post">
                    <div class="post">
                        <div class="post__image">
                            <img src="/media/images/posts/{{ $post->image }}" alt="">
                        </div>
                        <div class="post__title">{{ $post->title }}</div>
                        <div class="post__options">
                            <div class="post__author">by {{ $post->author }}</div>
                            <div class="post__date">{{ $post->created_at }}</div>
                        </div>
                        <h4 class="post__subtitle">Duis commodo faucibus lectus, et accumsan quam egestas at. Praesent eros mi, condimentum sit amet felis quis, hendrerit ullamcorper turpis vehicula nibh mauris</h4>
                        <p class="post__text">Gravida odio in sem laoreet tempus. Nunc vehicula nibh mauris, id bibendum metus facilisis iaculis. Phasellus suscipit dictum lacus eu auctor. Duis commodo faucibus lectus, et accumsan quam egestas at. Praesent eros mi, condimentum sit amet felis quis, hendrerit ullamcorper turpis. Etiam vel cursus elit, ut semper velit. Aenean sagittis leo massa, fermentum sollicitudin sem facilisis vel. Suspendisse potenti. Fusce porta tincidunt interdum.</p>
                        <p class="post__text">Praesent nec diam eleifend, vestibulum justo aliquet, aliquam ipsum. Curabitur egestas, augue a pellentesque ornare, tellus velit pulvinar nisl, sit amet placerat enim sem vel elit. Duis a mi metus. Suspendisse vulputate velit tempus efficitur lacus sit amet nunc ultricies ac gravida ante tempor.</p>
                        <p class="post__text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Amet id enim, libero sit. Est donec lobortis cursus amet cras elemen tum libero convallis feugiat. Nulla faucibus facilisi tincidunt a arcu, sem donec sed sed.</p>
                        <p class="post__text">Donec dapibus tellus sem, quis aliquam libero pharetra non. Nam vitae fermentum leo. Pellentesque bibendum dui eu mi tempor sodales. Integer gravida odio in sem laoreet tempus. Nunc vehicula nibh mauris, id bibendum metus facilisis iaculis. Phasellus suscipit dictum lacus eu auctor. Duis commodo faucibus lectus, et accumsan quam egestas at. Praesent eros mi, condimentum sit amet felis quis, hendrerit ullamcorper turpis. Etiam vel cursus elit, ut semper velit. Aenean sagittis leo massa, fermentum sollicitudin sem facilisis vel. Suspendisse potenti. Fusce porta tincidunt interdum.</p>
                        <p class="post__text">Donec dapibus tellus sem, quis aliquam libero pharetra non. Nam vitae fermentum leo. Pellentesque bibendum dui eu mi tempor sodales. Integer gravida odio in sem laoreet tempus. Nunc vehicula nibh mauris, id bibendum metus facilisis iaculis. Phasellus suscipit dictum lacus eu auctor. Duis commodo faucibus lectus, et accumsan quam egestas at. Praesent eros mi, condimentum sit amet felis quis, hendrerit ullamcorper turpis. Etiam vel cursus elit, ut semper velit. Aenean sagittis leo massa, fermentum sollicitudin sem facilisis vel. Suspendisse potenti. Fusce porta tincidunt interdum.</p>
                        <div class="post__pics">
                            <div class="post__pic">
                                <img src="{{ asset('media/images/posts/post1.jpg') }}" alt="">
                            </div>
                            <div class="post__pic">
                                <img src="{{ asset('media/images/posts/post2.jpg') }}" alt="">
                            </div>
                        </div>
                        <h4 class="post__subtitle">Libero vitae accumsan mollis, enim risus faucibus augue, quis ullamcorper velit est eu lorem Curabitur id risus dapibus iaculis nunc sit amet facilisis purus</h4>
                        <p class="post__text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Amet id enim, libero sit. Est donec lobortis cursus amet cras elemen tum libero convallis feugiat. Nulla faucibus facilisi tincidunt a arcu, sem donec sed sed.</p>
                        <p class="post__text">
                            <li class="post__text_li">Phasellus vitae imperdiet felis. Nam non condimentum erat.</li>
                            <li class="post__text_li">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</li>
                            <li class="post__text_li">Nulla tortor arcu, consectetur eleifend commodo at, consectetur eu justo.</li>
                            <li class="post__text_li">Sed viverra consectetur risus nec ultricies.</li>
                            <li class="post__text_li">Curabitur tincidunt tincidunt urna id maximus. Nam non laoreet mi, ut ultrices nibh.</li>
                        </p>
                        <p class="post__text">Donec dapibus tellus sem, quis aliquam libero pharetra non. Nam vitae fermentum leo. Pellentesque bibendum dui eu mi tempor sodales. Integer gravida odio in sem laoreet tempus. Nunc vehicula nibh mauris, id bibendum metus facilisis iaculis. Phasellus suscipit dictum lacus eu auctor. Duis commodo faucibus lectus, et accumsan quam egestas at. Praesent eros mi, condimentum sit amet felis quis, hendrerit ullamcorper turpis. Etiam vel cursus elit, ut semper velit. Aenean sagittis leo massa, fermentum sollicitudin sem facilisis vel. Suspendisse potenti. Fusce porta tincidunt interdum.</p>

                    </div>
                </div>
            </div>

        </div>
    </main>

@endsection
