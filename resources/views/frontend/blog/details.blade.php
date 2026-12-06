@extends('frontend.layouts.app')
@section('page_title', $blog->meta_title ?: $blog->title)

@section('page_meta')
{!! generateMetaTags($blog) !!}
@endsection

@section('content')
@php
    $heroBgImage = !empty($blog->page_bg_image)
        ? asset('storage/' . $blog->page_bg_image)
        : getImageByType(request()->segment(1), $setting ?? null);

    $featuredImg = !empty($blog->banner_image)
        ? asset('storage/' . $blog->banner_image)
        : (!empty($blog->image) ? asset('storage/' . $blog->image) : null);

    $rawBlogTags = $blog->tags;
    if (is_array($rawBlogTags)) {
        $blogTags = array_values(array_filter(array_map('trim', $rawBlogTags), fn ($t) => $t !== ''));
    } else {
        $blogTags = array_values(array_filter(array_map('trim', explode(',', (string) $rawBlogTags)), fn ($t) => $t !== ''));
    }

    $wordCount = str_word_count(strip_tags((string) ($blog->content ?? '')));
    $readMinutes = max(1, (int) ceil($wordCount / 200));

    $rawPhone = $setting->phone ?? '+917006338617';
    $cleanPhoneHref = preg_replace('/[^0-9+]/', '', (string) $rawPhone) ?: '+917006338617';
    $cleanWaDigits = preg_replace('/[^0-9]/', '', (string) $rawPhone);
    if (strlen($cleanWaDigits) === 10) {
        $cleanWaDigits = '91' . $cleanWaDigits;
    }
    if (empty($cleanWaDigits)) {
        $cleanWaDigits = '917006338617';
    }

    $blogShareUrl = urlencode(url()->current());
    $blogShareTitle = urlencode((string) $blog->title);
    $blogWaMsg = urlencode("Hi Love Link, I just read '{$blog->title}' and would like help planning my trip.");

    $normTitle = strtolower((string) preg_replace('/[^a-z0-9]/i', '', (string) ($blog->title ?? '')));
    $normCategory = strtolower((string) preg_replace('/[^a-z0-9]/i', '', (string) ($blog->category ?? '')));
    $hasDistinctCategory = $normCategory !== '' && $normCategory !== $normTitle;
@endphp

<!--==============================
    1. CINEMATIC KZ BLOG HERO
==============================-->
<section class="kz-blogd-hero" @if(!empty($heroBgImage)) style="--kz-blogd-bg: url('{{ $heroBgImage }}');" @endif>
    <div class="container">
        <div class="kz-blogd-hero-inner">
            <nav class="kz-blogd-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> Home</a>
                <i class="fa-solid fa-chevron-right kz-crumb-sep"></i>
                <a href="{{ route('home.blogs') }}">Blogs</a>
                <i class="fa-solid fa-chevron-right kz-crumb-sep"></i>
                <span class="active-crumb">{{ $blog->title }}</span>
            </nav>

            @if($hasDistinctCategory)
                <div>
                    <a href="{{ route('home.blogs', ['search' => $blog->category]) }}" class="kz-blogd-hero-cat">
                        <i class="ti ti-compass"></i> {{ $blog->category }}
                    </a>
                </div>
            @endif

            <h1 class="kz-blogd-hero-title">{{ $blog->title }}</h1>

            <div class="kz-blogd-hero-meta">
                @if(!empty($blog->author))
                    <a href="{{ route('home.blogs', ['search' => $blog->author]) }}" class="kz-blogd-meta-pill">
                        <i class="fa-regular fa-user text-warning"></i> By {{ $blog->author }}
                    </a>
                @endif
                @if(!empty($blog->published_at))
                    <span class="kz-blogd-meta-pill">
                        <i class="fa-regular fa-calendar text-warning"></i> {{ \Carbon\Carbon::parse($blog->published_at)->format('F d, Y') }}
                    </span>
                @endif
                <span class="kz-blogd-meta-pill">
                    <i class="fa-regular fa-clock text-warning"></i> {{ $readMinutes }} min read
                </span>
            </div>
        </div>
    </div>
</section>

<!--==============================
    2. ARTICLE CONTENT & SIDEBAR
==============================-->
<section class="kz-blogd-body">
    <div class="container">
        <div class="row g-4 align-items-start">
            <!-- Main Article Column -->
            <div class="col-lg-8 col-12 kz-blogd-main-col">
                <article class="kz-blogd-article-card">
                    @if(!empty($featuredImg))
                        <div class="kz-blogd-cover">
                            <img src="{{ $featuredImg }}" alt="{{ $blog->title }}" width="960" height="540" loading="eager" decoding="async">
                        </div>
                    @endif

                    <div class="kz-blogd-article-body">
                        <div class="kz-blogd-prose">
                            {!! $blog->content !!}
                        </div>

                        @if(!empty($blog->youtube_link))
                            @php $embedUrl = getYoutubeEmbedUrl($blog->youtube_link); @endphp
                            @if(!empty($embedUrl))
                                <div class="kz-blogd-video-wrap">
                                    <iframe src="{{ $embedUrl }}" title="{{ $blog->title }} Video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy"></iframe>
                                </div>
                            @endif
                        @endif

                        <!-- Trip Planning CTA Strip -->
                        <div class="kz-blogd-cta-strip">
                            <div class="kz-blogd-cta-text">
                                <span class="kz-blogd-cta-kicker">Plan Your Holiday</span>
                                <h3 class="kz-blogd-cta-heading">Want a Custom Itinerary for This Destination?</h3>
                                <p class="mb-0">Get personalised tour options, verified stays, and transparent quotes directly from our team.</p>
                            </div>
                            <div class="kz-blogd-cta-actions">
                                <a href="https://wa.me/{{ $cleanWaDigits }}?text={{ $blogWaMsg }}" target="_blank" rel="noopener noreferrer" class="kz-blogd-btn-wa">
                                    <i class="fab fa-whatsapp"></i> Enquire on WhatsApp
                                </a>
                                <button type="button" class="kz-blogd-btn-quote" data-bs-toggle="modal" data-bs-target="#globalContactModal">
                                    <i class="fa-regular fa-paper-plane"></i> Get a Quote
                                </button>
                            </div>
                        </div>

                        <!-- Tags & Share Row -->
                        <div class="kz-blogd-footer-meta">
                            @if(!empty($blogTags))
                                <div class="kz-blogd-tags-group">
                                    <span class="kz-blogd-meta-label">Tags:</span>
                                    <div class="kz-blogd-tagcloud">
                                        @foreach($blogTags as $tag)
                                            <a href="{{ route('home.blogs', ['search' => $tag]) }}">{{ ucfirst($tag) }}</a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="kz-blogd-share-group">
                                <span class="kz-blogd-meta-label">Share:</span>
                                <div class="kz-blogd-share-links">
                                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $blogShareUrl }}&quote={{ $blogShareTitle }}" target="_blank" rel="noopener noreferrer" aria-label="Share on Facebook" title="Share on Facebook">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                    <a href="https://twitter.com/intent/tweet?url={{ $blogShareUrl }}&text={{ $blogShareTitle }}" target="_blank" rel="noopener noreferrer" aria-label="Share on X" title="Share on X">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $blogShareUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Share on LinkedIn" title="Share on LinkedIn">
                                        <i class="fab fa-linkedin-in"></i>
                                    </a>
                                    <a href="https://api.whatsapp.com/send?text={{ $blogShareTitle }}%20{{ $blogShareUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Share on WhatsApp" title="Share on WhatsApp">
                                        <i class="fab fa-whatsapp"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Right Sidebar -->
            <div class="col-lg-4 col-12 kz-blogd-side-col">
                <aside class="kz-blogd-sidebar">
                    <!-- Search Widget -->
                    <div class="kz-blogd-widget">
                        <h3 class="kz-blogd-widget-title">Search Travel Guides</h3>
                        <form class="kz-blogd-search-form" method="GET" action="{{ route('home.blogs') }}">
                            <input type="text" name="search" placeholder="Search destinations, tips..." aria-label="Search blog articles">
                            <button type="submit" aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
                        </form>
                    </div>

                    <!-- Categories Widget -->
                    @if(isset($categories) && $categories->isNotEmpty())
                    <div class="kz-blogd-widget">
                        <h3 class="kz-blogd-widget-title">Categories</h3>
                        <ul class="kz-blogd-cat-list">
                            @foreach($categories as $category)
                                @if(!empty($category->category))
                                <li>
                                    <a href="{{ route('home.blogs', ['search' => $category->category]) }}">
                                        <span><i class="fa-regular fa-compass me-2 text-warning"></i>{{ $category->category }}</span>
                                        <span class="kz-blogd-cat-count">{{ $category->count }}</span>
                                    </a>
                                </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <!-- Recent Posts Widget -->
                    @if(isset($recentBlogs) && $recentBlogs->isNotEmpty())
                    <div class="kz-blogd-widget">
                        <h3 class="kz-blogd-widget-title">Recent Travel Guides</h3>
                        <div class="kz-blogd-recent-list">
                            @foreach($recentBlogs as $recentBlog)
                                <a href="{{ route('blog.details', $recentBlog->slug) }}" class="kz-blogd-recent-item">
                                    <div class="kz-blogd-recent-thumb">
                                        @if(!empty($recentBlog->image))
                                            <img src="{{ asset('storage/' . $recentBlog->image) }}" alt="{{ $recentBlog->title }}" width="76" height="76" loading="lazy">
                                        @else
                                            <div class="kz-blogd-recent-thumb-fallback"><i class="fa-regular fa-image"></i></div>
                                        @endif
                                    </div>
                                    <div class="kz-blogd-recent-info">
                                        <h4>{{ $recentBlog->title }}</h4>
                                        @if(!empty($recentBlog->published_at))
                                            <span><i class="fa-regular fa-calendar me-1 text-warning"></i>{{ \Carbon\Carbon::parse($recentBlog->published_at)->format('M d, Y') }}</span>
                                        @endif
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Popular Tags Widget -->
                    @if(!empty($uniqueTags))
                    <div class="kz-blogd-widget">
                        <h3 class="kz-blogd-widget-title">Popular Tags</h3>
                        <div class="kz-blogd-tagcloud">
                            @foreach($uniqueTags as $tag)
                                <a href="{{ route('home.blogs', ['search' => $tag]) }}">{{ ucfirst($tag) }}</a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Help / Contact Support Card -->
                    <div class="kz-blogd-support-card">
                        @if(!empty($setting->header_logo))
                            <img src="{{ asset('storage/' . $setting->header_logo) }}" alt="{{ $setting->name ?? 'Love Link' }}" class="kz-blogd-support-logo" width="140" height="42" loading="lazy">
                        @endif
                        <span class="kz-blogd-support-kicker">Travel Assistance Desk</span>
                        <h4>Need Help Planning Your Trip?</h4>
                        <p>Speak directly with our local destination specialists for packages, hotels &amp; cabs.</p>
                        <a href="tel:{{ $cleanPhoneHref }}" class="kz-blogd-support-phone">
                            <i class="fa-solid fa-phone-volume me-2"></i>{{ $rawPhone }}
                        </a>
                        <div class="kz-blogd-support-btns">
                            <a href="https://wa.me/{{ $cleanWaDigits }}?text={{ $blogWaMsg }}" target="_blank" rel="noopener noreferrer" class="kz-blogd-support-wa">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                            <a href="{{ route('home.contact') }}" class="kz-blogd-support-contact">
                                Contact Us <i class="ti ti-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</section>
@endsection
