@extends('customer.components.layout')
@inject('masaya', 'App\Services\MasayaServices')
@section('title', 'Masaya Trip - Article')

@section('customPageCSS')
    <style>
        /* Your existing CSS here */

        .cover-image-main {
            height: 20rem;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }

        .cover-image-main::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }

        /* New Styles for Article Details */
        .article-header {
            position: relative;
            height: 400px;
            /* Adjust height as needed */
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            color: #fff;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            padding: 30px;
        }

        .article-title {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: white;
        }

        .article-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 20px;
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .article-meta .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .article-meta .meta-item i {
            font-size: 1.1rem;
        }

        .article-tags {
            display: flex;
            gap: 10px;
        }

        .article-tags span {
            background-color: #f614cd;
            color: #fff;
            padding: 4px 10px;
            border-radius: 5px;
            font-size: 0.8rem;
        }

        .article-content {
            padding: 40px 0;
        }

        .article-content p {
            line-height: 1.8;
            font-size: 1rem;
            color: #444;
            margin-bottom: 20px;
        }

        .article-content ol {
            padding-left: 20px;
        }

        .article-content li {
            font-size: 1rem;
            line-height: 1.8;
            margin-bottom: 15px;
        }

        .author-box {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 25px;
            background-color: #f9f9f9;
            border-radius: 10px;
            margin-top: 40px;
        }

        .author-box img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
        }

        .author-box-content h5 {
            font-weight: 700;
            margin-bottom: 5px;
        }

        .author-box-content p {
            margin-bottom: 0;
            font-size: 0.9rem;
            color: #666;
        }

        .author-box-content .bio {
            margin-top: 10px;
            line-height: 1.5;
        }
    </style>
@endsection

@section('content')
    @php
        $image = $blog->coverImage
            ? getImageResource($blog->coverImage->file_path)
            : asset('customer/images/post_default_image.png');
    @endphp

    <div class="article-header"
        style="background-image: url('{{ $image }}'); background-size: cover; background-position: center;">
        <div class="position-absolute container bottom-0 text-white mb-3">
            <a href="{{ route('community') }}" class="text-white pb-2" style="z-index: 2; position: relative;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" width="20">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 15.75 3 12m0 0 3.75-3.75M3 12h18" />
                </svg>
                {{ $masaya->translate('Back', 'community') }}
            </a>
            <h1 class="article-title">{{ $masaya->translateContent('post', $blog->id, 'title', $blog->title) }}</h1>
            <div class="article-meta">
                <div class="meta-item">
                    {{-- <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=2788&auto=format&fit=crop"
                        alt="Author" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;"> --}}
                    <span>{{ $masaya->translate('By', 'community') }} {{ $blog->user->firstName ?? 'Jane Doe' }}</span>
                </div>
                <div class="meta-item">
                    <i class="fa fa-calendar-alt"></i>
                    <span>{{ $masaya->translate('Published', 'community') }}:
                        {{ date('F d, Y', strtotime($blog->created_at)) }}</span>
                </div>
                <div class="meta-item">
                    <i class="fa fa-tags"></i>
                    <div class="article-tags">
                        <span>{{ $masaya->translate($blog->category->name, 'community') }}</span>
                    </div>
                </div>
            </div>
            <div class="article-meta mt-2">
                <div class="meta-item">
                    <i class="fa fa-globe"></i>
                    <span>{{ $masaya->translate('Country', 'community') }}:
                        {{ $masaya->translate($blog->country, 'community') }}</span>
                </div>
                <div class="meta-item">
                    <i class="fa fa-map-marker-alt"></i>
                    <span>{{ $masaya->translate('State', 'community') }}:
                        {{ $masaya->translate($blog->state, 'community') }}</span>
                </div>
            </div>
        </div>
    </div>


    <section class="article-content">
        <div class="container">
            {!! $masaya->translateContent('post', $blog->id, 'description', $blog->description) !!}
        </div>
    </section>
@endsection


@section('customPageJS')
@endsection
