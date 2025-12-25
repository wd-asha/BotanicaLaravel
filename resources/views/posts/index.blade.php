@extends('layouts.posts')
@section('title', 'Botanica | Blog')
@section('content')

    <main>
        <div class="blog__caption">BLOG</div>
        <div class="container">
            <!-- Posts -->
            <div class="blog__posts">
                @foreach($posts as $post)
                    @if($post->published)
                        <!-- Post -->
                        <div class="blog_post">
                            <img src="media/images/posts/{{ $post->image }}" class="blog_post__image" alt="">
                            <div class="blog_post__content">
                                <div class="blog_post__options">
                                    <div class="blog_post__author">by {{ $post->author }}</div>
                                    <div class="blog_post__date">{{ $post->created_at }}</div>
                                </div>
                                <a href="{{ route('post', $post->id) }}" class="blog_post__title">{{ $post->title }}</a>
                                <div class="blog_post__text">{{ $post->description }}...</div>
                            </div>
                        </div>
                        <!-- end post -->
                   @endif
                @endforeach
            </div>
            <!-- end posts -->
        </div>
    </main>

@endsection
