@extends('frontend.layouts.app')
@section('page_title', 'Photo Gallery')
@section('page_meta')  
{!! generateMetaTagsSimple('Photo Gallery', $setting) !!} 
@endsection 

@section('content')
<!--==============================
    Breadcrumb Header
============================== -->
<section class="kz-gallery-hero-sec py-5 text-center position-relative overflow-hidden" style="background: #f8fafc; border-bottom: 1px solid #eef2f6;">
    <div class="container position-relative" style="z-index: 2;">
        <span class="kz-about-eyebrow">CAPTURED MOMENTS</span>
        <h1 class="kz-about-sec-title mt-2 mb-2">Our Kashmir & Travel Gallery</h1>
        <p class="text-muted small mx-auto mb-0" style="max-width: 580px;">Glimpses of pristine snow valleys, shikara cruises, luxury stays, and unforgettable guest smiles across our destinations.</p>
    </div>
</section>

<!--==============================
    Photo Gallery Area
==============================-->
<section class="kz-gallery-sec py-5 position-relative overflow-hidden" id="gallery-sec" style="background: #ffffff;">
    <div class="container position-relative" style="z-index: 2;">

        <!-- Responsive Modern 4-Column Photo Grid -->
        <div class="kz-photo-grid" id="kzPhotoGrid">
            @foreach($galleries as $gallary)
            <div class="kz-photo-card-wrap">
                <div class="kz-photo-card">
                    <div class="kz-photo-media">
                        <img src="{{ asset('storage/' . $gallary->file) }}" alt="{{ $gallary->title ?? 'Gallery Photo' }}" loading="lazy">
                        <div class="kz-photo-overlay"></div>
                        <a href="{{ asset('storage/' . $gallary->file) }}" class="kz-photo-zoom-btn popup-image" title="{{ $gallary->title ?? 'View Photo' }}">
                            <i class="fa-solid fa-magnifying-glass-plus"></i>
                        </a>
                    </div>
                    @if(!empty($gallary->title))
                    <div class="kz-photo-info">
                        <h5 class="kz-photo-title">{{ $gallary->title }}</h5>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach 
        </div>

        @if(method_exists($galleries, 'links'))
        <div class="mt-4 pt-3 d-flex justify-content-center">
            {{ $galleries->links() }}
        </div>
        @endif

    </div>
</section>

@endsection
