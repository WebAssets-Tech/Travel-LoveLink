<?php

namespace App\Helpers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Str;
use App\Models\Setting;
use App\Models\Tour;
use App\Models\Hotel;
use App\Models\Houseboat;
use App\Models\Cab;
use App\Models\Blog;
use App\Models\Destination;
use App\Models\Activity;
use App\Models\Service;
use App\Models\Page;
use App\Models\DestinationWedding;
use App\Models\TourCategory;
use App\Models\DestinationCategory;
use App\Models\TouristGuide;
use App\Models\State;
use App\Models\Testimonial;

/**
 * Native Plugin-Free SEO & Full JSON-LD Structured Data Engine for Laravel
 *
 * Implements high-impact travel SEO strategy:
 * - Dynamic Context Resolver auto-detecting 13+ entity types
 * - Geo meta signals for local travel authority (Srinagar, Kashmir, Ladakh)
 * - Complete Open Graph & Twitter Cards with verified dimensions & image preloading
 * - Full JSON-LD Knowledge Graph (@id linked):
 *     * TravelAgency + LocalBusiness + WebSite (Sitelinks Search Box)
 *     * TouristTrip + Product + AggregateRating + Day-by-Day Itinerary ItemList
 *     * LodgingBusiness (Hotels)
 *     * Vehicle & Service (Cabs)
 *     * BlogPosting & Article (Travel Blogs)
 *     * TouristDestination (Destinations)
 *     * CollectionPage & ItemList (Archives & State listings)
 *     * FAQPage (Dynamic extraction from tour inclusions, policies & travel FAQs)
 *     * BreadcrumbList (Hierarchy-aligned)
 *     * SpeakableSpecification (Voice search readiness)
 * - Sitemap Index with sub-sitemaps & Google Image Sitemap extensions
 * - Optimized robots.txt with AI bot blocking & crawl-delay
 *
 * @package LoveLink_Travel_SEO
 */
class SeoEngine
{
    /**
     * Master render entry point for Blade views.
     *
     * @param mixed $context Array of view variables, Eloquent model, or null for auto-detect
     * @return string Safe HTML string containing meta tags & JSON-LD scripts
     */
    public static function render($context = null): string
    {
        try {
            $seoContext = self::resolveContext($context);
            $metaHtml = self::buildMetaTags($seoContext);
            $schemasHtml = self::buildSchemas($seoContext);

            return "\n<!-- === LoveLink Native Travel SEO Engine === -->\n" .
                $metaHtml . "\n" .
                $schemasHtml . "\n" .
                "<!-- === /LoveLink Native Travel SEO Engine === -->\n";
        } catch (\Throwable $e) {
            // Fail-safe: never break page rendering if an unexpected exception occurs
            return '<title>' . e(config('app.name', 'Love Link Tour & Travels')) . '</title>' .
                   '<meta name="description" content="Custom Kashmir & Ladakh holiday packages with private cabs, luxury houseboats & 24/7 local support team.">' .
                   '<link rel="canonical" href="' . e(url()->current()) . '">';
        }
    }

    /**
     * Sitewide Schema builder (Organization + WebSite + Sitelinks SearchBox).
     * Can be invoked independently or as part of render().
     */
    public static function renderSitewideSchemas($setting = null): string
    {
        $setting = $setting ?: self::getSetting();
        $schemas = [
            self::buildTravelAgencySchema($setting),
            self::buildWebSiteSchema($setting),
        ];

        $html = '';
        foreach ($schemas as $s) {
            if (!empty($s)) {
                $html .= '<script type="application/ld+json">' . json_encode($s, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
            }
        }
        return $html;
    }

    /* =========================================================================
     * 1. CONTEXT RESOLVER
     * ========================================================================= */

    /**
     * Auto-detect and resolve page context, active entity, and metadata.
     */
    protected static function resolveContext($rawContext): SeoContext
    {
        $context = new SeoContext();
        $setting = self::getSetting();
        $context->setting = $setting;
        $brandName = $setting->name ?? config('app.name', 'Love Link Tour & Travels');
        $baseUrl = rtrim(url('/'), '/');

        // Normalize input into an array
        $vars = [];
        if (is_array($rawContext)) {
            $vars = $rawContext;
        } elseif ($rawContext instanceof Model) {
            // Determine model type
            if ($rawContext instanceof Tour) $vars['tour'] = $rawContext;
            elseif ($rawContext instanceof Hotel) $vars['hotel'] = $rawContext;
            elseif ($rawContext instanceof Houseboat) $vars['houseboat'] = $rawContext;
            elseif ($rawContext instanceof Cab) $vars['cab'] = $rawContext;
            elseif ($rawContext instanceof Blog) $vars['blog'] = $rawContext;
            elseif ($rawContext instanceof Destination) $vars['destination'] = $rawContext;
            elseif ($rawContext instanceof Activity) $vars['activity'] = $rawContext;
            elseif ($rawContext instanceof Service) $vars['service'] = $rawContext;
            elseif ($rawContext instanceof Page) $vars['page'] = $rawContext;
            elseif ($rawContext instanceof DestinationWedding) $vars['destinationwedding'] = $rawContext;
            elseif ($rawContext instanceof TourCategory) $vars['tourcategory'] = $rawContext;
            elseif ($rawContext instanceof DestinationCategory) $vars['destinationcategory'] = $rawContext;
            elseif ($rawContext instanceof TouristGuide) $vars['touristguide'] = $rawContext;
            else $vars['entity'] = $rawContext;
        }

        $routeName = Route::currentRouteName();
        $customTitle = is_string($vars['title'] ?? null) ? trim($vars['title']) : null;
        $customTitleLower = strtolower((string)$customTitle);

        // Entity Detection Cascade
        if (isset($vars['tour']) && $vars['tour'] instanceof Tour) {
            $context->pageType = 'tour';
            $context->entity = $vars['tour'];
            self::populateFromTour($context, $vars['tour'], $brandName);
        } elseif (isset($vars['hotel']) && $vars['hotel'] instanceof Hotel) {
            $context->pageType = 'hotel';
            $context->entity = $vars['hotel'];
            self::populateFromHotel($context, $vars['hotel'], $brandName);
        } elseif (isset($vars['houseboat']) && $vars['houseboat'] instanceof Houseboat) {
            $context->pageType = 'houseboat';
            $context->entity = $vars['houseboat'];
            self::populateFromHouseboat($context, $vars['houseboat'], $brandName);
        } elseif (isset($vars['cab']) && $vars['cab'] instanceof Cab) {
            $context->pageType = 'cab';
            $context->entity = $vars['cab'];
            self::populateFromCab($context, $vars['cab'], $brandName);
        } elseif (isset($vars['blog']) && $vars['blog'] instanceof Blog) {
            $context->pageType = 'blog';
            $context->entity = $vars['blog'];
            self::populateFromBlog($context, $vars['blog'], $brandName);
        } elseif (isset($vars['destination']) && $vars['destination'] instanceof Destination) {
            $context->pageType = 'destination';
            $context->entity = $vars['destination'];
            self::populateFromDestination($context, $vars['destination'], $brandName);
        } elseif (isset($vars['activity']) && $vars['activity'] instanceof Activity) {
            $context->pageType = 'activity';
            $context->entity = $vars['activity'];
            self::populateFromActivity($context, $vars['activity'], $brandName);
        } elseif (isset($vars['service']) && $vars['service'] instanceof Service) {
            $context->pageType = 'service';
            $context->entity = $vars['service'];
            self::populateFromService($context, $vars['service'], $brandName);
        } elseif (isset($vars['page']) && $vars['page'] instanceof Page) {
            $context->pageType = 'page';
            $context->entity = $vars['page'];
            self::populateFromPage($context, $vars['page'], $brandName);
        } elseif (isset($vars['destinationwedding']) && $vars['destinationwedding'] instanceof DestinationWedding) {
            $context->pageType = 'destinationwedding';
            $context->entity = $vars['destinationwedding'];
            self::populateFromWedding($context, $vars['destinationwedding'], $brandName);
        } elseif (isset($vars['tourcategory']) && $vars['tourcategory'] instanceof TourCategory) {
            $context->pageType = 'tour_archive';
            $context->entity = $vars['tourcategory'];
            self::populateFromTourCategory($context, $vars['tourcategory'], $brandName);
        } elseif (isset($vars['destinationcategory']) && $vars['destinationcategory'] instanceof DestinationCategory) {
            $context->pageType = 'destination_archive';
            $context->entity = $vars['destinationcategory'];
            self::populateFromDestinationCategory($context, $vars['destinationcategory'], $brandName);
        } elseif (isset($vars['touristguide']) && $vars['touristguide'] instanceof TouristGuide) {
            $context->pageType = 'general';
            $context->entity = $vars['touristguide'];
            self::populateFromTouristGuide($context, $vars['touristguide'], $brandName);
        } elseif ($routeName === 'home' || $routeName === 'home.index' || $customTitleLower === 'home' || Request::path() === '/' || Request::path() === '') {
            $context->pageType = 'home';
            self::populateFromHome($context, $setting, $brandName);
        } elseif ($routeName === 'aboutus.index' || $customTitleLower === 'about us') {
            $context->pageType = 'about';
            self::populateFromAbout($context, $setting, $brandName);
        } elseif ($routeName === 'home.contact' || $customTitleLower === 'contact us') {
            $context->pageType = 'contact';
            self::populateFromContact($context, $setting, $brandName);
        } elseif ($routeName === 'home.photogallery' || $routeName === 'home.videogallery' || in_array($customTitleLower, ['photo gallery', 'video gallery'], true)) {
            $context->pageType = 'gallery';
            self::populateFromGallery($context, $routeName === 'home.videogallery' || $customTitleLower === 'video gallery', $setting);
        } elseif ($routeName === 'destinations.index' || $customTitleLower === 'destinations') {
            $context->pageType = 'destination_archive';
            self::populateFromDestinationArchive($context, $vars, $brandName);
        } elseif ($routeName === 'home.cabs' || $customTitleLower === 'cabs') {
            $context->pageType = 'cab_archive';
            self::populateFromCabArchive($context, $vars, $brandName);
        } elseif ($routeName === 'home.hotels' || $customTitleLower === 'hotels') {
            $context->pageType = 'hotel_archive';
            self::populateFromHotelArchive($context, $vars, $brandName);
        } elseif ($routeName === 'home.houseboats' || $customTitleLower === 'houseboats') {
            $context->pageType = 'hotel_archive';
            self::populateFromHouseboatArchive($context, $setting);
        } elseif ($routeName === 'home.blogs' || $customTitleLower === 'blogs') {
            $context->pageType = 'blog_archive';
            self::populateFromBlogArchive($context, $vars, $brandName);
        } elseif (in_array($routeName, ['home.tour', 'home.tour.state', 'CategoryByType'], true) || (isset($vars['tours']) && (isset($vars['state']) || isset($vars['categoryTour']) || isset($vars['category'])))) {
            $context->pageType = 'tour_archive';
            if ($routeName === 'home.tour.state' && empty($vars['state'])) {
                $slug = Request::route('stateSlug');
                if ($slug) {
                    $vars['state'] = State::where('slug', $slug)->first();
                }
            }
            self::populateFromTourArchive($context, $vars, $brandName);
        } elseif (isset($vars['hotels'])) {
            $context->pageType = 'hotel_archive';
            self::populateFromHotelArchive($context, $vars, $brandName);
        } elseif (isset($vars['cabs'])) {
            $context->pageType = 'cab_archive';
            self::populateFromCabArchive($context, $vars, $brandName);
        } elseif (isset($vars['destinations'])) {
            $context->pageType = 'destination_archive';
            self::populateFromDestinationArchive($context, $vars, $brandName);
        } elseif (isset($vars['blogs'])) {
            $context->pageType = 'blog_archive';
            self::populateFromBlogArchive($context, $vars, $brandName);
        } else {
            // General fallback
            $context->pageType = 'general';
            self::populateGeneral($context, $customTitle, $setting, $brandName);
        }

        // Canonical normalization (strip tracking query params, normalize trailing slashes)
        $currentUrl = url()->current();
        $resolvedCanonical = $context->canonical ?: strtok($currentUrl, '?');
        $baseRoot = rtrim(url('/'), '/');
        if ($resolvedCanonical !== $baseRoot && $resolvedCanonical !== $baseRoot . '/') {
            $resolvedCanonical = rtrim($resolvedCanonical, '/');
        }
        $context->canonical = $resolvedCanonical;

        // Robots directive: auto-noindex internal search or orderby filter pages to avoid duplicate crawl
        if (Request::has('orderby') || Request::has('search') || (Request::has('page') && (int)Request::get('page') > 1)) {
            $context->robots = 'noindex, follow';
        } else {
            $context->robots = 'index, follow';
        }

        return $context;
    }

    /* =========================================================================
     * 2. ENTITY POPULATORS
     * ========================================================================= */

    protected static function populateFromTour(SeoContext $ctx, Tour $tour, string $brand): void
    {
        $durationFormatted = !empty($tour->duration)
            ? (is_numeric($tour->duration) ? " ({$tour->duration} Days)" : (str_contains($tour->title, $tour->duration) ? "" : " ({$tour->duration})"))
            : "";
        $ctx->title = !empty($tour->meta_title) ? $tour->meta_title : "{$tour->title}{$durationFormatted} | {$brand}";
        $ctx->description = !empty($tour->meta_description)
            ? $tour->meta_description
            : (!empty($tour->short_description)
                ? Str::limit(strip_tags($tour->short_description), 155)
                : "Book {$tour->title} with {$brand}. Includes private sanitized cab, verified hotel/houseboat stays & 24/7 local support team in Kashmir.");
        $ctx->keywords = !empty($tour->meta_keywords)
            ? $tour->meta_keywords
            : "{$tour->title}, Kashmir tour package, Srinagar holiday package, Kashmir itinerary, {$brand}";
        $ctx->ogType = 'product';
        $ctx->ogImage = self::resolveImageUrl($tour->image ?? $tour->banner_image);
        $ctx->canonical = route('tour.details', $tour->slug);

        // Breadcrumb Chain
        $ctx->breadcrumbs = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Tour Packages', 'url' => url('/tours')],
        ];
        if (!empty($tour->state_id)) {
            $stateName = isset($tour->state->name) ? ucwords($tour->state->name) : 'Kashmir';
            $stateSlug = isset($tour->state->slug) ? $tour->state->slug : 'kashmir';
            $ctx->breadcrumbs[] = ['name' => "{$stateName} Tours", 'url' => url("/tours-by-state/{$stateSlug}")];
        }
        $ctx->breadcrumbs[] = ['name' => $tour->title, 'url' => $ctx->canonical];
    }

    protected static function populateFromHotel(SeoContext $ctx, Hotel $hotel, string $brand): void
    {
        $hotelName = $hotel->name ?: ($hotel->title ?: 'Hotel');
        $loc = !empty($hotel->location) ? " in {$hotel->location}" : " in Kashmir";
        $ctx->title = !empty($hotel->meta_title) ? $hotel->meta_title : "{$hotelName}{$loc} | Verified Stay | {$brand}";
        $ctx->description = !empty($hotel->meta_description)
            ? $hotel->meta_description
            : Str::limit(strip_tags($hotel->description ?? "Book {$hotelName}{$loc} with best price guarantee & local support through {$brand}."), 155);
        $ctx->keywords = !empty($hotel->meta_keywords)
            ? $hotel->meta_keywords
            : "{$hotelName}, hotels in {$hotel->location}, luxury resorts Kashmir, stay in Srinagar, {$brand}";
        $ctx->ogType = 'product';
        $ctx->ogImage = self::resolveImageUrl($hotel->image ?? $hotel->banner_image);
        $ctx->canonical = url('/hotel/' . $hotel->slug);

        $ctx->breadcrumbs = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Hotels & Resorts', 'url' => url('/hotels')],
            ['name' => $hotelName, 'url' => $ctx->canonical],
        ];
    }

    protected static function populateFromHouseboat(SeoContext $ctx, Houseboat $houseboat, string $brand): void
    {
        $title = $houseboat->name ?? $houseboat->title ?? 'Houseboat';
        $loc = !empty($houseboat->location) ? " in {$houseboat->location}" : " in Srinagar";
        $ctx->title = !empty($houseboat->meta_title) ? $houseboat->meta_title : "{$title}{$loc} | Luxury Houseboat | {$brand}";
        $ctx->description = !empty($houseboat->meta_description)
            ? $houseboat->meta_description
            : Str::limit(strip_tags($houseboat->description ?? "Book {$title}{$loc} with authentic cedarwood interiors, shikara rides & 24/7 local support through {$brand}."), 155);
        $ctx->keywords = !empty($houseboat->meta_keywords)
            ? $houseboat->meta_keywords
            : "{$title}, houseboats in {$houseboat->location}, Dal Lake houseboat, Nigeen Lake houseboat, {$brand}";
        $ctx->ogType = 'product';
        $ctx->ogImage = self::resolveImageUrl($houseboat->image ?? $houseboat->banner_image);
        $ctx->canonical = url('/houseboat/' . $houseboat->slug);

        $ctx->breadcrumbs = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Houseboats', 'url' => url('/houseboats')],
            ['name' => $title, 'url' => $ctx->canonical],
        ];
    }

    protected static function populateFromCab(SeoContext $ctx, Cab $cab, string $brand): void
    {
        $cabName = $cab->name ?: ($cab->title ?: 'Private Cab');
        $ctx->title = !empty($cab->meta_title) ? $cab->meta_title : "{$cabName} Taxi & Cab Rental with Driver in Kashmir | {$brand}";
        $ctx->description = !empty($cab->meta_description)
            ? $cab->meta_description
            : Str::limit(strip_tags($cab->description ?? "Hire {$cabName} with private verified driver in Srinagar, Gulmarg, Pahalgam & Sonamarg. Local travel support with {$brand}."), 155);
        $ctx->keywords = !empty($cab->meta_keywords)
            ? $cab->meta_keywords
            : "{$cabName}, cab rental Srinagar, Kashmir taxi service, car with driver Kashmir, {$brand}";
        $ctx->ogType = 'product';
        $ctx->ogImage = self::resolveImageUrl($cab->image ?? $cab->banner_image);
        $ctx->canonical = url('/cab/' . $cab->slug);

        $ctx->breadcrumbs = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Cab Rentals', 'url' => url('/cabs')],
            ['name' => $cabName, 'url' => $ctx->canonical],
        ];
    }

    protected static function populateFromBlog(SeoContext $ctx, Blog $blog, string $brand): void
    {
        $ctx->title = !empty($blog->meta_title) ? $blog->meta_title : "{$blog->title} | Travel Guide | {$brand}";
        $ctx->description = !empty($blog->meta_description)
            ? $blog->meta_description
            : Str::limit(strip_tags($blog->content ?? $blog->title), 155);
        $ctx->keywords = !empty($blog->meta_keywords)
            ? $blog->meta_keywords
            : "{$blog->title}, Kashmir travel guide, visit Srinagar, {$brand}";
        $ctx->ogType = 'article';
        $ctx->ogImage = self::resolveImageUrl($blog->image ?? $blog->banner_image);
        $ctx->canonical = url('/blog/' . $blog->slug);

        $ctx->breadcrumbs = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Travel Blogs & Guides', 'url' => url('/blogs')],
            ['name' => $blog->title, 'url' => $ctx->canonical],
        ];
    }

    protected static function populateFromDestination(SeoContext $ctx, Destination $destination, string $brand): void
    {
        $destName = $destination->name ?: ($destination->title ?: 'Destination');
        $ctx->title = !empty($destination->meta_title) ? $destination->meta_title : "{$destName} Tourism & Travel Guide | {$brand}";
        $ctx->description = !empty($destination->meta_description)
            ? $destination->meta_description
            : Str::limit(strip_tags($destination->description ?? "Explore {$destName} with complete sightseeing guides, tour packages, taxi fares & best seasons to visit with {$brand}."), 155);
        $ctx->keywords = !empty($destination->meta_keywords)
            ? $destination->meta_keywords
            : "{$destName}, visit {$destName}, {$destName} tourism, Kashmir travel, {$brand}";
        $ctx->ogType = 'website';
        $ctx->ogImage = self::resolveImageUrl($destination->image ?? $destination->banner_image);
        $ctx->canonical = url('/destinations/' . $destination->slug);

        $ctx->breadcrumbs = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Destinations', 'url' => url('/view-destination')],
            ['name' => $destName, 'url' => $ctx->canonical],
        ];
    }

    protected static function populateFromActivity(SeoContext $ctx, Activity $activity, string $brand): void
    {
        $ctx->title = !empty($activity->meta_title) ? $activity->meta_title : "{$activity->title} in Kashmir | Adventure & Experiences | {$brand}";
        $ctx->description = !empty($activity->meta_description)
            ? $activity->meta_description
            : Str::limit(strip_tags($activity->description ?? "Book {$activity->title} experience in Kashmir. Verified guides, transparent quotes & direct local assistance with {$brand}."), 155);
        $ctx->keywords = !empty($activity->meta_keywords)
            ? $activity->meta_keywords
            : "{$activity->title}, Kashmir activities, adventure sports Kashmir, Shikara ride, Gondola Gulmarg, {$brand}";
        $ctx->ogType = 'product';
        $ctx->ogImage = self::resolveImageUrl($activity->image ?? $activity->banner_image);
        $ctx->canonical = url('/activity/' . $activity->slug);

        $ctx->breadcrumbs = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Activities', 'url' => url('/activity')],
            ['name' => $activity->title, 'url' => $ctx->canonical],
        ];
    }

    protected static function populateFromService(SeoContext $ctx, Service $service, string $brand): void
    {
        $ctx->title = !empty($service->meta_title) ? $service->meta_title : "{$service->title} | Premium Travel Services | {$brand}";
        $ctx->description = !empty($service->meta_description)
            ? $service->meta_description
            : Str::limit(strip_tags($service->description ?? "{$service->title} by {$brand}. Dedicated native hospitality and bespoke assistance across Jammu, Kashmir & Ladakh."), 155);
        $ctx->keywords = !empty($service->meta_keywords) ? $service->meta_keywords : "{$service->title}, travel services Kashmir, {$brand}";
        $ctx->ogType = 'website';
        $ctx->ogImage = self::resolveImageUrl($service->image ?? $service->banner_image);
        $ctx->canonical = url('/service/' . $service->slug);

        $ctx->breadcrumbs = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Services', 'url' => url('/services')],
            ['name' => $service->title, 'url' => $ctx->canonical],
        ];
    }

    protected static function populateFromPage(SeoContext $ctx, Page $page, string $brand): void
    {
        $isPolicy = in_array(strtolower($page->slug ?? ''), ['privacy-policy', 'term-condition', 'terms-and-conditions', 'terms-of-service', 'cancellation-policy']);
        $tag = $isPolicy ? "Official Policy" : "Travel Service";
        $ctx->title = !empty($page->meta_title) ? $page->meta_title : "{$page->title} | {$tag} | {$brand}";
        $ctx->description = !empty($page->meta_description)
            ? $page->meta_description
            : Str::limit(strip_tags($page->content ?? "{$page->title} guidelines and verified travel information by {$brand}."), 155);
        $ctx->keywords = !empty($page->meta_keywords) ? $page->meta_keywords : "{$page->title}, {$brand}";
        $ctx->ogType = 'website';
        $ctx->ogImage = self::resolveImageUrl($page->banner_image ?? $ctx->setting->header_logo ?? null);
        $ctx->canonical = url('/page/' . $page->slug);

        $ctx->breadcrumbs = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => $isPolicy ? 'Policies' : 'Services', 'url' => url('/#')],
            ['name' => $page->title, 'url' => $ctx->canonical],
        ];
    }

    protected static function populateFromWedding(SeoContext $ctx, DestinationWedding $wedding, string $brand): void
    {
        $ctx->title = !empty($wedding->meta_title) ? $wedding->meta_title : "{$wedding->title} | Luxury Destination Weddings in Kashmir | {$brand}";
        $ctx->description = !empty($wedding->meta_description)
            ? $wedding->meta_description
            : Str::limit(strip_tags($wedding->description ?? "Plan unforgettable destination weddings in Kashmir at {$wedding->title} with {$brand}."), 155);
        $ctx->keywords = !empty($wedding->meta_keywords) ? $wedding->meta_keywords : "{$wedding->title}, destination wedding Kashmir, wedding venues Srinagar, {$brand}";
        $ctx->ogType = 'product';
        $ctx->ogImage = self::resolveImageUrl($wedding->image ?? $wedding->banner_image);
        $ctx->canonical = url('/destination-wedding/' . $wedding->slug);

        $ctx->breadcrumbs = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Destination Weddings', 'url' => url('/destination-weddings')],
            ['name' => $wedding->title, 'url' => $ctx->canonical],
        ];
    }

    protected static function populateFromTourCategory(SeoContext $ctx, TourCategory $category, string $brand): void
    {
        $slug = strtolower((string) ($category->slug ?? $category->name ?? ''));
        $isInternational = str_contains($slug, 'international');
        $isDomestic = str_contains($slug, 'domestic');

        if ($isInternational) {
            $ctx->title = 'International Tour Packages | Lovelink Tour & Travels';
            $ctx->description = 'Explore international holiday options with Lovelink Tour & Travels. Ask our team about destinations, itinerary planning and travel arrangements.';
            $ctx->keywords = 'international tour packages, overseas holiday packages, Sri Lanka tour packages';
        } elseif ($isDomestic) {
            $ctx->title = 'Domestic Tour Packages in India | Lovelink Tour & Travels';
            $ctx->description = 'Discover domestic tour packages across India, including Kashmir, Shimla, Manali and Ladakh. Enquire for itinerary options and travel arrangements.';
            $ctx->keywords = 'India domestic tour packages, Kashmir tour packages, Shimla Manali packages, Ladakh tours';
        } else {
            $catName = $category->name ?: 'Tour Category';
            $ctx->title = !empty($category->meta_title) && !self::isGenericPlaceholder($category->meta_title, $catName)
                ? $category->meta_title
                : "{$catName} Tour Packages | Lovelink Tour & Travels";
            $ctx->description = !empty($category->meta_description) && !self::isGenericPlaceholder($category->meta_description, $catName)
                ? $category->meta_description
                : "Browse {$catName} holiday packages with Lovelink Tour & Travels. Explore curated itineraries, hotels, private cabs and travel assistance.";
            $ctx->keywords = !empty($category->meta_keywords) && !self::isGenericPlaceholder($category->meta_keywords, $catName)
                ? $category->meta_keywords
                : "{$catName} tour packages, Kashmir tours, holiday packages, Lovelink Tour & Travels";
        }

        $ctx->ogType = 'website';
        $ctx->ogImage = self::resolveImageUrl($category->image ?? $category->banner_image ?? $ctx->setting->header_logo ?? null);
        $ctx->canonical = url('/tours/category/' . $category->slug);
        $ctx->breadcrumbs = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Tour Packages', 'url' => url('/tours')],
            ['name' => $category->name ?: 'Category', 'url' => $ctx->canonical],
        ];
    }

    protected static function populateFromDestinationCategory(SeoContext $ctx, DestinationCategory $category, string $brand): void
    {
        $catName = $category->name ?: 'Destinations';
        $ctx->title = !empty($category->meta_title) ? $category->meta_title : "{$catName} Holiday Destinations | Lovelink Tour & Travels";
        $ctx->description = !empty($category->meta_description)
            ? $category->meta_description
            : "Explore {$catName} destinations with Lovelink Tour & Travels. Compare sightseeing guides, tour packages and itinerary options.";
        $ctx->keywords = !empty($category->meta_keywords) ? $category->meta_keywords : "{$catName} destinations, holiday guides, Lovelink Tour & Travels";
        $ctx->ogType = 'website';
        $ctx->ogImage = self::resolveImageUrl($category->image ?? $category->banner_image ?? $ctx->setting->header_logo ?? null);
        $ctx->canonical = url('/destination/category/' . $category->slug);
        $ctx->breadcrumbs = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Destinations', 'url' => url('/view-destination')],
            ['name' => $catName, 'url' => $ctx->canonical],
        ];
    }

    protected static function populateFromTouristGuide(SeoContext $ctx, TouristGuide $guide, string $brand): void
    {
        $name = $guide->name ?: 'Travel Specialist';
        $ctx->title = !empty($guide->meta_title) ? $guide->meta_title : "{$name} | Travel Team | Lovelink Tour & Travels";
        $ctx->description = !empty($guide->meta_description)
            ? $guide->meta_description
            : Str::limit(strip_tags($guide->bio ?? "Meet {$name} at Lovelink Tour & Travels for local destination guidance and itinerary planning."), 155);
        $ctx->keywords = !empty($guide->meta_keywords) ? $guide->meta_keywords : "{$name}, Kashmir travel guide, Lovelink Tour & Travels";
        $ctx->ogType = 'website';
        $ctx->ogImage = self::resolveImageUrl($guide->image ?? $guide->banner_image ?? $ctx->setting->header_logo ?? null);
        $ctx->canonical = url('/guide/' . $guide->slug);
        $ctx->breadcrumbs = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'About Us', 'url' => url('/about-us')],
            ['name' => $name, 'url' => $ctx->canonical],
        ];
    }

    protected static function populateFromTourArchive(SeoContext $ctx, array $vars, string $brand): void
    {
        $stateName = isset($vars['state']->name) ? ucwords($vars['state']->name) : null;
        $catName = isset($vars['categoryTour']->name) ? $vars['categoryTour']->name : (isset($vars['category']->name) ? $vars['category']->name : null);
        $typeTitle = is_string($vars['title'] ?? null) ? trim($vars['title']) : '';
        $isInternational = str_contains(strtolower($typeTitle), 'international');
        $isDomestic = Request::input('domestic') === 'yes' || str_contains(strtolower($typeTitle), 'domestic');

        if ($stateName) {
            if (strtolower($stateName) === 'srilanka') {
                $stateName = 'Sri Lanka';
            }
            $ctx->title = "{$stateName} Tour Packages | Lovelink Tour & Travels";
            $ctx->description = "Explore {$stateName} tour packages with Lovelink Tour & Travels. Discover curated itineraries, hotel stays, transport options and personalised assistance.";
            $ctx->keywords = "{$stateName} tour packages, {$stateName} holiday packages, Lovelink Tour & Travels";
            $ctx->breadcrumbs = [
                ['name' => 'Home', 'url' => url('/')],
                ['name' => 'Tour Packages', 'url' => url('/tours')],
                ['name' => "{$stateName} Tours", 'url' => url()->current()],
            ];
        } elseif ($isInternational) {
            $ctx->title = 'International Tour Packages | Lovelink Tour & Travels';
            $ctx->description = 'Explore international holiday options with Lovelink Tour & Travels. Ask our team about destinations, itinerary planning and travel arrangements.';
            $ctx->keywords = 'international tour packages, overseas holiday packages, Sri Lanka tour packages';
            $ctx->breadcrumbs = [
                ['name' => 'Home', 'url' => url('/')],
                ['name' => 'Tour Packages', 'url' => url('/tours')],
                ['name' => 'International Tours', 'url' => url()->current()],
            ];
        } elseif ($catName) {
            $ctx->title = "{$catName} Tour Packages | Lovelink Tour & Travels";
            $ctx->description = "Book {$catName} tour packages with Lovelink Tour & Travels. Verified hotels, private transport and customized itineraries.";
            $ctx->keywords = "{$catName} packages, Kashmir tour packages, Lovelink Tour & Travels";
            $ctx->breadcrumbs = [
                ['name' => 'Home', 'url' => url('/')],
                ['name' => 'Tour Packages', 'url' => url('/tours')],
                ['name' => $catName, 'url' => url()->current()],
            ];
        } else {
            $ctx->title = 'Domestic Tour Packages in India | Lovelink Tour & Travels';
            $ctx->description = 'Discover domestic tour packages across India, including Kashmir, Shimla, Manali and Ladakh. Enquire for itinerary options and travel arrangements.';
            $ctx->keywords = 'India domestic tour packages, Kashmir tour packages, Shimla Manali packages, Ladakh tours';
            $ctx->breadcrumbs = [
                ['name' => 'Home', 'url' => url('/')],
                ['name' => $isDomestic ? 'Domestic Tours' : 'All Tour Packages', 'url' => url('/tours')],
            ];
        }

        $ctx->ogType = 'website';
        $ctx->ogImage = self::resolveImageUrl($ctx->setting->header_logo ?? null);
        $ctx->canonical = strtok(url()->current(), '?');
    }

    protected static function populateFromHotelArchive(SeoContext $ctx, array $vars, string $brand): void
    {
        $ctx->title = 'Hotel Booking & Stays | Lovelink Tour & Travels';
        $ctx->description = 'Find accommodation options for your trip with Lovelink Tour & Travels. Enquire about hotel categories, locations, availability and meal plans.';
        $ctx->keywords = 'hotel booking Kashmir, hotels in Srinagar, hotels in Pahalgam, holiday accommodation';
        $ctx->ogType = 'website';
        $ctx->ogImage = self::resolveImageUrl($ctx->setting->header_logo ?? null);
        $ctx->canonical = url('/hotels');
        $ctx->breadcrumbs = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Hotels & Resorts', 'url' => $ctx->canonical],
        ];
    }

    protected static function populateFromHouseboatArchive(SeoContext $ctx, Setting $setting): void
    {
        $ctx->title = 'Houseboat Stays in Kashmir | Lovelink Tour & Travels';
        $ctx->description = 'Explore traditional houseboat stays in Srinagar on Dal Lake and Nigeen Lake with Lovelink Tour & Travels. Enquire for availability and meal plans.';
        $ctx->keywords = 'Kashmir houseboat booking, Dal Lake houseboat, Nigeen Lake stays, Srinagar houseboats';
        $ctx->ogType = 'website';
        $ctx->ogImage = self::resolveImageUrl($setting->header_logo ?? null);
        $ctx->canonical = url('/houseboats');
        $ctx->breadcrumbs = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Houseboats', 'url' => $ctx->canonical],
        ];
    }

    protected static function populateFromCabArchive(SeoContext $ctx, array $vars, string $brand): void
    {
        $ctx->title = 'Car Rental & Cab Services | Lovelink Tour & Travels';
        $ctx->description = 'Arrange cab and vehicle services for holidays, airport transfers and sightseeing. Check vehicle options, seating capacity and route availability.';
        $ctx->keywords = 'Kashmir cab service, car rental Kashmir, tourist taxi, airport transfers';
        $ctx->ogType = 'website';
        $ctx->ogImage = self::resolveImageUrl($ctx->setting->header_logo ?? null);
        $ctx->canonical = url('/cabs');
        $ctx->breadcrumbs = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Cab Rentals', 'url' => $ctx->canonical],
        ];
    }

    protected static function populateFromDestinationArchive(SeoContext $ctx, array $vars, string $brand): void
    {
        $ctx->title = 'Explore Holiday Destinations | Lovelink Tour & Travels';
        $ctx->description = 'Explore holiday destinations including Kashmir, Himachal, Ladakh and other locations. Compare travel options and enquire about your preferred trip.';
        $ctx->keywords = 'holiday destinations, Kashmir destinations, Himachal destinations, Ladakh destinations';
        $ctx->ogType = 'website';
        $ctx->ogImage = self::resolveImageUrl($ctx->setting->header_logo ?? null);
        $ctx->canonical = url('/view-destination');
        $ctx->breadcrumbs = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Destinations', 'url' => $ctx->canonical],
        ];
    }

    protected static function populateFromBlogArchive(SeoContext $ctx, array $vars, string $brand): void
    {
        $ctx->title = 'Travel Guides & Holiday Tips | Lovelink Tour & Travels';
        $ctx->description = 'Read destination guides, travel tips and itinerary ideas for Kashmir, Himachal, Ladakh and other holiday destinations.';
        $ctx->keywords = 'Kashmir travel guide, Ladakh travel tips, Himachal travel blog, holiday planning tips';
        $ctx->ogType = 'website';
        $ctx->ogImage = self::resolveImageUrl($ctx->setting->header_logo ?? null);
        $ctx->canonical = url('/blogs');
        $ctx->breadcrumbs = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Travel Blogs', 'url' => $ctx->canonical],
        ];
    }

    protected static function populateFromAbout(SeoContext $ctx, Setting $setting, string $brand): void
    {
        $ctx->title = 'About Lovelink Tour & Travels | Travel Experiences in India';
        $ctx->description = 'Know Lovelink Tour & Travels, our travel services and destination expertise. Contact our team to plan a holiday suited to your travel needs.';
        $ctx->keywords = 'about Lovelink Tour & Travels, travel agency in Kashmir, India tour operator';
        $ctx->ogType = 'website';
        $ctx->ogImage = self::resolveImageUrl($setting->header_logo ?? null);
        $ctx->canonical = url('/about-us');
        $ctx->breadcrumbs = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'About Us', 'url' => $ctx->canonical],
        ];
    }

    protected static function populateFromContact(SeoContext $ctx, Setting $setting, string $brand): void
    {
        $ctx->title = 'Contact Lovelink Tour & Travels | Plan Your Holiday';
        $ctx->description = 'Contact Lovelink Tour & Travels for tour enquiries, itinerary planning and booking assistance. Reach our team using the verified contact details on this page.';
        $ctx->keywords = 'contact Lovelink Tour & Travels, tour enquiry, travel booking assistance';
        $ctx->ogType = 'website';
        $ctx->ogImage = self::resolveImageUrl($setting->header_logo ?? null);
        $ctx->canonical = url('/contact');
        $ctx->breadcrumbs = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Contact', 'url' => $ctx->canonical],
        ];
    }

    protected static function populateFromGallery(SeoContext $ctx, bool $isVideo, Setting $setting): void
    {
        $ctx->title = $isVideo
            ? 'Travel Videos & Guest Experiences | Lovelink Tour & Travels'
            : 'Travel Photos & Guest Experiences | Lovelink Tour & Travels';
        $ctx->description = 'View travel photos and guest experiences from destinations served by Lovelink Tour & Travels. Get inspiration for your next holiday.';
        $ctx->keywords = 'Lovelink travel gallery, Kashmir travel photos, Himachal travel photos, Ladakh travel photos';
        $ctx->ogType = 'website';
        $ctx->ogImage = self::resolveImageUrl($setting->header_logo ?? null);
        $ctx->canonical = url($isVideo ? '/video-gallery' : '/photo-gallery');
        $ctx->breadcrumbs = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => $isVideo ? 'Video Gallery' : 'Gallery', 'url' => $ctx->canonical],
        ];
    }

    protected static function populateFromHome(SeoContext $ctx, Setting $setting, string $brand): void
    {
        $ctx->title = !self::isGenericPlaceholder($setting->meta_title ?? null, $brand)
            ? $setting->meta_title
            : 'Lovelink Tour & Travels | Kashmir, Shimla Manali & Ladakh Tours';
        $ctx->description = !self::isGenericPlaceholder($setting->meta_description ?? null, $brand)
            ? $setting->meta_description
            : 'Plan Kashmir, Shimla Manali and Ladakh holidays with Lovelink Tour & Travels. Explore tour options, clear inclusions and personalised travel assistance.';
        $ctx->keywords = !self::isGenericPlaceholder($setting->meta_keywords ?? null, $brand)
            ? $setting->meta_keywords
            : 'Kashmir tour packages, Shimla Manali tour packages, Ladakh tour packages, Lovelink Tour & Travels';
        $ctx->ogType = 'website';
        $ctx->ogImage = self::resolveImageUrl($setting->header_logo ?? null);
        $ctx->canonical = url('/');
        $ctx->breadcrumbs = [
            ['name' => 'Home', 'url' => url('/')],
        ];
    }

    protected static function populateGeneral(SeoContext $ctx, ?string $customTitle, Setting $setting, string $brand): void
    {
        $resolvedTitle = !empty($customTitle) ? "{$customTitle} | {$brand}" : (!empty($setting->meta_title) ? $setting->meta_title : "{$brand} | Kashmir Tour & Travel Specialists");
        $ctx->title = $resolvedTitle;
        $ctx->description = !empty($setting->meta_description) ? $setting->meta_description : "Explore Kashmir with {$brand}. Personalized holiday packages, private transport & luxury stays.";
        $ctx->keywords = !empty($setting->meta_keywords) ? $setting->meta_keywords : "{$brand}, Kashmir travel, Srinagar tours";
        $ctx->ogType = 'website';
        $ctx->ogImage = self::resolveImageUrl($setting->header_logo ?? null);
        $ctx->canonical = strtok(url()->current(), '?');
        $ctx->breadcrumbs = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => $customTitle ?: 'Travel', 'url' => $ctx->canonical],
        ];
    }

    /* =========================================================================
     * 3. META TAG GENERATOR
     * ========================================================================= */

    protected static function buildMetaTags(SeoContext $ctx): string
    {
        $brand = $ctx->setting->name ?? config('app.name', 'Love Link Tour & Travels');
        $html = [];

        // Primary Title & Meta
        $html[] = '<title>' . e($ctx->title) . '</title>';
        $html[] = '<meta name="description" content="' . e($ctx->description) . '">';
        if (!empty($ctx->keywords)) {
            $html[] = '<meta name="keywords" content="' . e($ctx->keywords) . '">';
        }
        $html[] = '<meta name="robots" content="' . e($ctx->robots) . '">';
        $html[] = '<meta name="author" content="' . e($brand) . '">';
        $html[] = '<link rel="canonical" href="' . e($ctx->canonical) . '">';

        // Geo Meta Signals (Crucial for Local Travel SEO)
        $html[] = '<!-- Local Travel Authority Geo Signals -->';
        $html[] = '<meta name="geo.region" content="IN-JK">';
        $html[] = '<meta name="geo.placename" content="Srinagar, Kashmir, Jammu & Kashmir">';
        $html[] = '<meta name="geo.position" content="34.0836;74.7974">';
        $html[] = '<meta name="ICBM" content="34.0836, 74.7974">';
        $html[] = '<meta name="distribution" content="global">';
        $html[] = '<meta name="rating" content="general">';

        // Open Graph
        $html[] = '<!-- Open Graph (Facebook, WhatsApp, LinkedIn) -->';
        $html[] = '<meta property="og:locale" content="en_IN">';
        $html[] = '<meta property="og:type" content="' . e($ctx->ogType) . '">';
        $html[] = '<meta property="og:title" content="' . e($ctx->title) . '">';
        $html[] = '<meta property="og:description" content="' . e($ctx->description) . '">';
        $html[] = '<meta property="og:url" content="' . e($ctx->canonical) . '">';
        $html[] = '<meta property="og:site_name" content="' . e($brand) . '">';
        if (!empty($ctx->ogImage)) {
            $html[] = '<meta property="og:image" content="' . e($ctx->ogImage) . '">';
            $html[] = '<meta property="og:image:width" content="1200">';
            $html[] = '<meta property="og:image:height" content="630">';
            $html[] = '<meta property="og:image:alt" content="' . e($ctx->title) . '">';
        }

        // Article Specific OG
        if ($ctx->pageType === 'blog' && $ctx->entity instanceof Blog) {
            $createdIso = $ctx->entity->created_at ? $ctx->entity->created_at->toIso8601String() : date('c');
            $updatedIso = $ctx->entity->updated_at ? $ctx->entity->updated_at->toIso8601String() : $createdIso;
            $html[] = '<meta property="article:published_time" content="' . e($createdIso) . '">';
            $html[] = '<meta property="article:modified_time" content="' . e($updatedIso) . '">';
            $html[] = '<meta property="article:author" content="' . e($brand) . '">';
            $html[] = '<meta property="article:section" content="Travel Guide">';
        }

        // Twitter Cards
        $html[] = '<!-- Twitter Cards -->';
        $html[] = '<meta name="twitter:card" content="summary_large_image">';
        $html[] = '<meta name="twitter:title" content="' . e($ctx->title) . '">';
        $html[] = '<meta name="twitter:description" content="' . e($ctx->description) . '">';
        if (!empty($ctx->ogImage)) {
            $html[] = '<meta name="twitter:image" content="' . e($ctx->ogImage) . '">';
        }
        $html[] = '<meta name="twitter:site" content="@LoveLinkTravels">';

        // Search Engine Bot direct hints
        $html[] = '<meta name="googlebot" content="' . e($ctx->robots) . '">';
        $html[] = '<meta name="bingbot" content="' . e($ctx->robots) . '">';

        return implode("\n", $html);
    }

    /* =========================================================================
     * 4. JSON-LD SCHEMA FACTORY
     * ========================================================================= */

    protected static function buildSchemas(SeoContext $ctx): string
    {
        $schemas = [];
        $setting = $ctx->setting;

        // 1. Sitewide Schemas (Every Page)
        $schemas[] = self::buildTravelAgencySchema($setting);
        $schemas[] = self::buildWebSiteSchema($setting);

        // 2. Breadcrumbs Schema (Every Page with > 1 crumb)
        if (!empty($ctx->breadcrumbs) && count($ctx->breadcrumbs) > 1) {
            $schemas[] = self::buildBreadcrumbSchema($ctx->breadcrumbs);
        }

        // 3. Entity-Specific Schemas
        switch ($ctx->pageType) {
            case 'tour':
                if ($ctx->entity instanceof Tour) {
                    $schemas[] = self::buildTouristTripSchema($ctx->entity, $setting);
                    $faqSchema = self::buildTourFaqSchema($ctx->entity);
                    if ($faqSchema) $schemas[] = $faqSchema;
                    $schemas[] = self::buildSpeakableSchema(['.kaw-pkg-title', '.kz-day-title', '.kz-tour-header']);
                }
                break;

            case 'hotel':
                if ($ctx->entity instanceof Hotel) {
                    $schemas[] = self::buildHotelSchema($ctx->entity, $setting);
                }
                break;

            case 'houseboat':
                if ($ctx->entity instanceof Houseboat) {
                    $schemas[] = self::buildHouseboatSchema($ctx->entity, $setting);
                }
                break;

            case 'cab':
                if ($ctx->entity instanceof Cab) {
                    $schemas[] = self::buildCabSchema($ctx->entity, $setting);
                }
                break;

            case 'blog':
                if ($ctx->entity instanceof Blog) {
                    $schemas[] = self::buildBlogPostingSchema($ctx->entity, $setting);
                    $schemas[] = self::buildSpeakableSchema(['h1', '.blog-single-title', 'article p']);
                }
                break;

            case 'destination':
                if ($ctx->entity instanceof Destination) {
                    $schemas[] = self::buildDestinationSchema($ctx->entity, $setting);
                }
                break;

            case 'home':
                $schemas[] = self::buildHomeFaqSchema($setting);
                $schemas[] = self::buildSpeakableSchema(['h1', '.hero-title', '.kz-brand-tagline']);
                break;

            case 'tour_archive':
            case 'hotel_archive':
            case 'cab_archive':
            case 'destination_archive':
            case 'blog_archive':
            case 'gallery':
                $schemas[] = self::buildCollectionPageSchema($ctx);
                break;

            case 'about':
                $schemas[] = self::buildWebPageSchema($ctx, 'AboutPage');
                break;

            case 'contact':
                $schemas[] = self::buildWebPageSchema($ctx, 'ContactPage');
                break;
        }

        $html = [];
        foreach ($schemas as $s) {
            if (!empty($s)) {
                $html[] = '<script type="application/ld+json">' . json_encode($s, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
            }
        }

        return implode("\n", $html);
    }

    /**
     * Sitewide TravelAgency & LocalBusiness Schema
     */
    protected static function buildTravelAgencySchema(Setting $setting): array
    {
        $baseUrl = rtrim(url('/'), '/');
        $brand = $setting->name ?? config('app.name', 'Love Link Tour & Travels');
        $phone = $setting->phone ?: ($setting->phone1 ?: '917006338617');
        $phoneClean = '+' . preg_replace('/[^0-9]/', '', (string)$phone);
        $logoUrl = self::resolveImageUrl($setting->header_logo ?? null);

        $agency = [
            '@context' => 'https://schema.org',
            '@type' => ['TravelAgency', 'LocalBusiness'],
            '@id' => "{$baseUrl}#organization",
            'name' => $brand,
            'legalName' => 'Lovelink Tour & Travels',
            'url' => $baseUrl,
            'logo' => [
                '@type' => 'ImageObject',
                'url' => $logoUrl,
                'width' => 160,
                'height' => 48,
            ],
            'image' => $logoUrl,
            'description' => !self::isGenericPlaceholder($setting->meta_description ?? null, $brand)
                ? $setting->meta_description
                : 'Lovelink Tour & Travels is a tour operator based in Srinagar, offering customized Kashmir, Himachal, Ladakh and international tour packages, hotel & houseboat bookings, and private cab services.',
            'telephone' => $phoneClean,
            'email' => $setting->email ?: 'Lovelinktravels@gmail.com',
            'priceRange' => '₹₹ - ₹₹₹',
            'currenciesAccepted' => 'INR',
            'paymentAccepted' => 'Cash, Credit Card, Bank Transfer, UPI, Net Banking',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $setting->address ?: 'NH1, Near Power House',
                'addressLocality' => 'Srinagar',
                'addressRegion' => 'Jammu and Kashmir',
                'postalCode' => '191202',
                'addressCountry' => 'IN',
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => '34.0836',
                'longitude' => '74.7974',
            ],
            'areaServed' => [
                ['@type' => 'City', 'name' => 'Srinagar'],
                ['@type' => 'AdministrativeArea', 'name' => 'Kashmir'],
                ['@type' => 'AdministrativeArea', 'name' => 'Ladakh'],
                ['@type' => 'TouristAttraction', 'name' => 'Gulmarg'],
                ['@type' => 'TouristAttraction', 'name' => 'Pahalgam'],
                ['@type' => 'TouristAttraction', 'name' => 'Sonamarg'],
                ['@type' => 'TouristAttraction', 'name' => 'Gurez Valley'],
            ],
            'sameAs' => array_values(array_filter([
                'https://www.facebook.com/lovelinktravels',
                'https://www.instagram.com/lovelinktravels',
                'https://www.youtube.com/@lovelinktravels',
            ])),
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Kashmir & Ladakh Travel Packages & Fleet',
                'itemListElement' => [
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'TouristTrip', 'name' => 'Kashmir Holiday Tour Packages']],
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Private Cab & Taxi Rentals in Kashmir']],
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'LodgingBusiness', 'name' => 'Luxury Houseboats & Hotel Stays']],
                ]
            ]
        ];

        $testimonialCount = Testimonial::where('status', 1)->count();
        if ($testimonialCount > 0) {
            $avg = Testimonial::where('status', 1)->avg('rating') ?: 4.9;
            $agency['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => number_format((float) $avg, 1),
                'reviewCount' => (string) $testimonialCount,
                'bestRating' => '5',
                'worstRating' => '1',
            ];
        }

        return $agency;
    }

    /**
     * WebSite Schema with Sitelinks SearchBox
     */
    protected static function buildWebSiteSchema(Setting $setting): array
    {
        $baseUrl = rtrim(url('/'), '/');
        $brand = $setting->name ?? config('app.name', 'Love Link Tour & Travels');

        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => "{$baseUrl}#website",
            'url' => $baseUrl,
            'name' => $brand,
            'description' => $setting->meta_description ?? "{$brand} - Handcrafted Kashmir Tour Packages & Taxi Fleet",
            'publisher' => ['@id' => "{$baseUrl}#organization"],
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => [
                    '@type' => 'EntryPoint',
                    'urlTemplate' => "{$baseUrl}/tours?search={search_term_string}",
                ],
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    /**
     * BreadcrumbList Schema
     */
    protected static function buildBreadcrumbSchema(array $crumbs): array
    {
        $items = [];
        $pos = 1;
        foreach ($crumbs as $c) {
            $items[] = [
                '@type' => 'ListItem',
                'position' => $pos++,
                'name' => $c['name'],
                'item' => $c['url'],
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $items,
        ];
    }

    /**
     * TouristTrip + Product Schema for Tours
     */
    protected static function buildTouristTripSchema(Tour $tour, Setting $setting): array
    {
        $baseUrl = rtrim(url('/'), '/');
        $brand = $setting->name ?? config('app.name', 'Love Link Tour & Travels');
        $tourUrl = route('tour.details', $tour->slug);
        $phone = $setting->phone ?: '917006338617';
        $phoneClean = '+' . preg_replace('/[^0-9]/', '', (string)$phone);

        $priceClean = preg_replace('/[^0-9.]/', '', (string)$tour->price);
        $discountPriceClean = preg_replace('/[^0-9.]/', '', (string)$tour->discount_price);
        $finalPrice = !empty($discountPriceClean) && (float)$discountPriceClean > 0 ? $discountPriceClean : $priceClean;

        // Parse Itinerary ItemList
        $itineraryItems = [];
        $rawItinerary = $tour->itinerary;
        if (is_string($rawItinerary)) {
            $rawItinerary = json_decode($rawItinerary, true);
        }
        if (is_array($rawItinerary)) {
            $dayIdx = 1;
            foreach ($rawItinerary as $day) {
                $title = is_array($day) ? ($day['title'] ?? ($day['day'] ?? "Day {$dayIdx}")) : "Day {$dayIdx}";
                $body = is_array($day) ? ($day['description'] ?? ($day['body'] ?? '')) : (string)$day;
                $itineraryItems[] = [
                    '@type' => 'ListItem',
                    'position' => $dayIdx++,
                    'name' => "Day " . str_pad($dayIdx - 1, 2, '0', STR_PAD_LEFT) . ": " . strip_tags($title),
                    'description' => Str::limit(strip_tags($body), 250),
                ];
            }
        }

        // Images array
        $images = [self::resolveImageUrl($tour->image)];
        if (!empty($tour->banner_image)) {
            $images[] = self::resolveImageUrl($tour->banner_image);
        }

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => ['TouristTrip', 'Product'],
            '@id' => "{$tourUrl}#touristtrip",
            'name' => $tour->title . (!empty($tour->duration) ? " ({$tour->duration})" : ""),
            'url' => $tourUrl,
            'description' => !empty($tour->meta_description) ? $tour->meta_description : Str::limit(strip_tags($tour->short_description ?? $tour->description), 200),
            'image' => array_values(array_unique(array_filter($images))),
            'touristType' => ['Family', 'Couple', 'Honeymoon', 'Adventure', 'Leisure Group'],
            'provider' => ['@id' => "{$baseUrl}#organization"],
            'duration' => self::parseDurationToIso8601($tour->duration ?? '3N | 4D'),
            'inLanguage' => 'en-IN',
            'additionalProperty' => [
                ['@type' => 'PropertyValue', 'name' => 'Duration', 'value' => $tour->duration ?? 'Customized'],
                ['@type' => 'PropertyValue', 'name' => 'Vehicle', 'value' => 'Private Cab Included'],
                ['@type' => 'PropertyValue', 'name' => 'Stays', 'value' => 'Hotel & Houseboat Options'],
            ]
        ];

        if (!empty($itineraryItems)) {
            $schema['itinerary'] = [
                '@type' => 'ItemList',
                'name' => "{$tour->title} - Daily Itinerary",
                'itemListElement' => $itineraryItems,
            ];
        }

        if (!empty($finalPrice)) {
            $schema['offers'] = [
                '@type' => 'Offer',
                'priceCurrency' => 'INR',
                'price' => $finalPrice,
                'priceValidUntil' => (date('Y') + 1) . '-12-31',
                'availability' => 'https://schema.org/InStock',
                'url' => $tourUrl,
                'seller' => ['@id' => "{$baseUrl}#organization"],
            ];
        }

        return $schema;
    }

    /**
     * Tour FAQ extraction from Include/Exclude and Booking/Cancellation policies
     */
    protected static function buildTourFaqSchema(Tour $tour): ?array
    {
        $faqs = [];

        // 1. Inclusions FAQ
        $incExc = $tour->include_exclude;
        if (is_string($incExc)) $incExc = json_decode($incExc, true);
        if (!empty($incExc['included']) && is_array($incExc['included'])) {
            $items = array_map('strip_tags', $incExc['included']);
            $faqs[] = [
                '@type' => 'Question',
                'name' => "What is included in the {$tour->title} package?",
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => implode(', ', array_slice($items, 0, 8)) . '.'
                ]
            ];
        }

        // 2. Cancellation FAQ
        if (!empty($tour->cancellation)) {
            $cancelText = is_array($tour->cancellation) ? json_encode($tour->cancellation) : (string)$tour->cancellation;
            $faqs[] = [
                '@type' => 'Question',
                'name' => "What is the cancellation policy for {$tour->title}?",
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => Str::limit(strip_tags($cancelText), 250)
                ]
            ];
        }

        // 3. Cab & Driver FAQ
        $faqs[] = [
            '@type' => 'Question',
            'name' => "Is private transportation and sightseeing included in this tour?",
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => "Yes, all our Kashmir packages include a dedicated private cab with an experienced native driver for airport transfers, destination travel and all point-to-point sightseeing as per the itinerary."
            ]
        ];

        if (empty($faqs)) {
            return null;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqs,
        ];
    }

    /**
     * LodgingBusiness Schema for Hotels
     */
    protected static function buildHotelSchema(Hotel $hotel, Setting $setting): array
    {
        $baseUrl = rtrim(url('/'), '/');
        $hotelUrl = url('/hotel/' . $hotel->slug);
        $hotelName = $hotel->name ?: ($hotel->title ?: 'Hotel');
        $price = preg_replace('/[^0-9.]/', '', (string)$hotel->price);

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => ['LodgingBusiness', 'Hotel'],
            '@id' => "{$hotelUrl}#hotel",
            'name' => $hotelName,
            'url' => $hotelUrl,
            'image' => self::resolveImageUrl($hotel->image ?? $hotel->banner_image),
            'description' => !empty($hotel->meta_description) ? $hotel->meta_description : Str::limit(strip_tags($hotel->description ?? ''), 200),
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => $hotel->location ?: 'Srinagar',
                'addressRegion' => 'Jammu and Kashmir',
                'addressCountry' => 'IN',
            ],
            'priceRange' => !empty($price) ? "₹{$price} per night" : '₹₹ - ₹₹₹',
        ];

        if (!empty($hotel->star_rating)) {
            $schema['starRating'] = [
                '@type' => 'Rating',
                'ratingValue' => (string)$hotel->star_rating,
                'bestRating' => '5',
            ];
        }

        if (!empty($price)) {
            $schema['offers'] = [
                '@type' => 'Offer',
                'priceCurrency' => 'INR',
                'price' => $price,
                'availability' => 'https://schema.org/InStock',
                'url' => $hotelUrl,
                'seller' => ['@id' => "{$baseUrl}#organization"],
            ];
        }

        return $schema;
    }

    protected static function buildHouseboatSchema(Houseboat $houseboat, Setting $setting): array
    {
        $hbUrl = url('/houseboat/' . $houseboat->slug);
        $name = $houseboat->name ?? $houseboat->title ?? 'Houseboat';

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'LodgingBusiness',
            '@id' => "{$hbUrl}#houseboat",
            'name' => $name,
            'url' => $hbUrl,
            'image' => self::resolveImageUrl($houseboat->image ?? $houseboat->banner_image),
            'description' => !empty($houseboat->meta_description) ? $houseboat->meta_description : Str::limit(strip_tags($houseboat->description ?? ''), 200),
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => $houseboat->location ?: 'Dal Lake, Srinagar',
                'addressRegion' => 'Jammu and Kashmir',
                'addressCountry' => 'IN',
            ],
        ];

        if (!empty($houseboat->star_rating)) {
            $schema['starRating'] = [
                '@type' => 'Rating',
                'ratingValue' => (string)$houseboat->star_rating,
                'bestRating' => '5',
            ];
        }

        return $schema;
    }

    /**
     * Vehicle & Service Schema for Cabs
     */
    protected static function buildCabSchema(Cab $cab, Setting $setting): array
    {
        $baseUrl = rtrim(url('/'), '/');
        $cabUrl = url('/cab/' . $cab->slug);
        $cabName = $cab->name ?: ($cab->title ?: 'Private Cab');
        $price = preg_replace('/[^0-9.]/', '', (string)$cab->price);

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => ['Service', 'Product'],
            '@id' => "{$cabUrl}#service",
            'name' => "{$cabName} Car Rental with Driver",
            'serviceType' => 'Private Taxi & Sightseeing Cab Service',
            'description' => !empty($cab->meta_description) ? $cab->meta_description : Str::limit(strip_tags($cab->description ?? ''), 200),
            'image' => self::resolveImageUrl($cab->image ?? $cab->banner_image),
            'provider' => ['@id' => "{$baseUrl}#organization"],
            'areaServed' => [
                ['@type' => 'AdministrativeArea', 'name' => 'Kashmir'],
                ['@type' => 'City', 'name' => 'Srinagar'],
            ],
            'additionalProperty' => [
                ['@type' => 'PropertyValue', 'name' => 'Seating Capacity', 'value' => $cab->seating_capacity ?? 'As specified'],
                ['@type' => 'PropertyValue', 'name' => 'Cab Type', 'value' => $cab->cab_type ?? 'Private AC Vehicle'],
            ]
        ];

        if (!empty($price)) {
            $schema['offers'] = [
                '@type' => 'Offer',
                'priceCurrency' => 'INR',
                'price' => $price,
                'availability' => 'https://schema.org/InStock',
                'url' => $cabUrl,
                'seller' => ['@id' => "{$baseUrl}#organization"],
            ];
        }

        return $schema;
    }

    /**
     * BlogPosting Schema for Blogs
     */
    protected static function buildBlogPostingSchema(Blog $blog, Setting $setting): array
    {
        $baseUrl = rtrim(url('/'), '/');
        $blogUrl = url('/blog/' . $blog->slug);
        $brand = $setting->name ?? config('app.name', 'Love Link Tour & Travels');
        $logoUrl = self::resolveImageUrl($setting->header_logo ?? null);
        $createdIso = $blog->created_at ? $blog->created_at->toIso8601String() : date('c');
        $updatedIso = $blog->updated_at ? $blog->updated_at->toIso8601String() : $createdIso;
        $cleanContent = strip_tags($blog->content ?? '');

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            '@id' => "{$blogUrl}#article",
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $blogUrl],
            'headline' => $blog->title,
            'description' => !empty($blog->meta_description) ? $blog->meta_description : Str::limit($cleanContent, 180),
            'image' => [
                '@type' => 'ImageObject',
                'url' => self::resolveImageUrl($blog->image ?? $blog->banner_image),
                'width' => 1200,
                'height' => 630,
            ],
            'datePublished' => $createdIso,
            'dateModified' => $updatedIso,
            'author' => [
                '@type' => 'Organization',
                'name' => $brand,
                'url' => $baseUrl,
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => $brand,
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => $logoUrl,
                ],
            ],
            'wordCount' => str_word_count($cleanContent),
            'articleSection' => 'Travel Guide',
            'inLanguage' => 'en-IN',
            'about' => [
                '@type' => 'Place',
                'name' => 'Kashmir',
            ]
        ];
    }

    /**
     * TouristDestination Schema
     */
    protected static function buildDestinationSchema(Destination $dest, Setting $setting): array
    {
        $destUrl = url('/destinations/' . $dest->slug);
        $destName = $dest->name ?: ($dest->title ?: 'Destination');

        return [
            '@context' => 'https://schema.org',
            '@type' => 'TouristDestination',
            '@id' => "{$destUrl}#destination",
            'name' => $destName,
            'description' => !empty($dest->meta_description) ? $dest->meta_description : Str::limit(strip_tags($dest->description ?? ''), 200),
            'image' => self::resolveImageUrl($dest->image ?? $dest->banner_image),
            'touristType' => ['Family', 'Honeymoon', 'Adventure', 'Nature Lovers'],
            'containedInPlace' => [
                '@type' => 'AdministrativeArea',
                'name' => $dest->location ?: 'Jammu and Kashmir',
                'addressCountry' => 'IN',
            ],
        ];
    }

    /**
     * AboutPage / ContactPage Schema
     */
    protected static function buildWebPageSchema(SeoContext $ctx, string $type = 'WebPage'): array
    {
        $baseUrl = rtrim(url('/'), '/');

        return [
            '@context' => 'https://schema.org',
            '@type' => $type,
            '@id' => "{$ctx->canonical}#webpage",
            'name' => $ctx->title,
            'url' => $ctx->canonical,
            'description' => $ctx->description,
            'isPartOf' => ['@id' => "{$baseUrl}#website"],
            'about' => ['@id' => "{$baseUrl}#organization"],
        ];
    }

    /**
     * CollectionPage Schema for Archives
     */
    protected static function buildCollectionPageSchema(SeoContext $ctx): array
    {
        $baseUrl = rtrim(url('/'), '/');

        return [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            '@id' => "{$ctx->canonical}#collectionpage",
            'name' => $ctx->title,
            'url' => $ctx->canonical,
            'description' => $ctx->description,
            'provider' => ['@id' => "{$baseUrl}#organization"],
        ];
    }

    /**
     * Homepage General FAQ Schema
     */
    protected static function buildHomeFaqSchema(Setting $setting): array
    {
        $brand = $setting->name ?? config('app.name', 'Love Link Tour & Travels');

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => [
                [
                    '@type' => 'Question',
                    'name' => 'What is the best time to visit Kashmir?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Kashmir is a year-round destination: Spring (March–May) brings blossoming tulips and gardens; Summer (June–August) offers pleasant mountain weather; Autumn (September–November) features stunning golden Chinar leaves; and Winter (December–February) turns Gulmarg and Sonamarg into snow paradises.'
                    ]
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Are private cabs and native drivers included in tour packages?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => "Yes, {$brand} provides dedicated private vehicles (Sedans, SUVs like Innova Crysta, and Tempo Travellers) with verified, native chauffeurs who assist with sightseeing and airport transfers."
                    ]
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Is it safe to travel to Kashmir with family and kids?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => "Absolutely. Kashmir welcomes millions of domestic and international travelers each year. Our 24/7 on-ground support team and local driver network ensure a seamless, safe, and comfortable family vacation."
                    ]
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Can we customize our Kashmir tour itinerary?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => "Yes! Every traveler has unique preferences. You can customize the number of days, hotel tiers (3-star, 4-star, 5-star, or luxury houseboats on Dal Lake), destinations (Gulmarg, Pahalgam, Sonamarg, Gurez, Doodhpathri), and activities."
                    ]
                ],
            ]
        ];
    }

    /**
     * Speakable Schema Specification (Voice Search Optimization)
     */
    protected static function buildSpeakableSchema(array $selectors): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'SpeakableSpecification',
            'cssSelector' => $selectors,
        ];
    }

    /* =========================================================================
     * 5. SITEMAP GENERATOR (With Image Sitemap Extensions)
     * ========================================================================= */

    /**
     * Generate XML Sitemap Index or specific sub-sitemap.
     */
    public static function generateSitemapXml(?string $type = null)
    {
        $baseUrl = rtrim(url('/'), '/');
        $typeKey = $type ?: 'index';

        $xml = Cache::remember("seo_sitemap_xml_{$typeKey}", 43200, function () use ($baseUrl, $type) {
            // Master Sitemap Index
            if (empty($type) || $type === 'index') {
                $submaps = [
                    ['loc' => "{$baseUrl}/sitemap-static.xml", 'lastmod' => date('Y-m-d')],
                    ['loc' => "{$baseUrl}/sitemap-tours.xml", 'lastmod' => Tour::max('updated_at') ? (new \DateTime(Tour::max('updated_at')))->format('Y-m-d') : date('Y-m-d')],
                    ['loc' => "{$baseUrl}/sitemap-categories.xml", 'lastmod' => TourCategory::max('updated_at') ? (new \DateTime(TourCategory::max('updated_at')))->format('Y-m-d') : date('Y-m-d')],
                    ['loc' => "{$baseUrl}/sitemap-states.xml", 'lastmod' => State::max('updated_at') ? (new \DateTime(State::max('updated_at')))->format('Y-m-d') : date('Y-m-d')],
                    ['loc' => "{$baseUrl}/sitemap-hotels.xml", 'lastmod' => Hotel::max('updated_at') ? (new \DateTime(Hotel::max('updated_at')))->format('Y-m-d') : date('Y-m-d')],
                    ['loc' => "{$baseUrl}/sitemap-houseboats.xml", 'lastmod' => Houseboat::max('updated_at') ? (new \DateTime(Houseboat::max('updated_at')))->format('Y-m-d') : date('Y-m-d')],
                    ['loc' => "{$baseUrl}/sitemap-cabs.xml", 'lastmod' => Cab::max('updated_at') ? (new \DateTime(Cab::max('updated_at')))->format('Y-m-d') : date('Y-m-d')],
                    ['loc' => "{$baseUrl}/sitemap-destinations.xml", 'lastmod' => Destination::max('updated_at') ? (new \DateTime(Destination::max('updated_at')))->format('Y-m-d') : date('Y-m-d')],
                    ['loc' => "{$baseUrl}/sitemap-blogs.xml", 'lastmod' => Blog::max('updated_at') ? (new \DateTime(Blog::max('updated_at')))->format('Y-m-d') : date('Y-m-d')],
                    ['loc' => "{$baseUrl}/sitemap-pages.xml", 'lastmod' => Page::max('updated_at') ? (new \DateTime(Page::max('updated_at')))->format('Y-m-d') : date('Y-m-d')],
                ];

                $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
                $xml .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
                foreach ($submaps as $sm) {
                    $xml .= "  <sitemap>\n";
                    $xml .= "    <loc>" . htmlspecialchars($sm['loc']) . "</loc>\n";
                    $xml .= "    <lastmod>" . $sm['lastmod'] . "</lastmod>\n";
                    $xml .= "  </sitemap>\n";
                }
                $xml .= '</sitemapindex>';

                return $xml;
            }

        // Sub-Sitemaps with Image extensions
        $urls = [];
        switch ($type) {
            case 'static':
                $staticRoutes = [
                    ['url' => "{$baseUrl}/", 'priority' => '1.0', 'changefreq' => 'daily'],
                    ['url' => "{$baseUrl}/tours", 'priority' => '0.9', 'changefreq' => 'daily'],
                    ['url' => "{$baseUrl}/hotels", 'priority' => '0.9', 'changefreq' => 'daily'],
                    ['url' => "{$baseUrl}/houseboats", 'priority' => '0.9', 'changefreq' => 'daily'],
                    ['url' => "{$baseUrl}/cabs", 'priority' => '0.9', 'changefreq' => 'weekly'],
                    ['url' => "{$baseUrl}/view-destination", 'priority' => '0.8', 'changefreq' => 'weekly'],
                    ['url' => "{$baseUrl}/blogs", 'priority' => '0.8', 'changefreq' => 'weekly'],
                    ['url' => "{$baseUrl}/activity", 'priority' => '0.8', 'changefreq' => 'weekly'],
                    ['url' => "{$baseUrl}/services", 'priority' => '0.8', 'changefreq' => 'monthly'],
                    ['url' => "{$baseUrl}/photo-gallery", 'priority' => '0.7', 'changefreq' => 'weekly'],
                    ['url' => "{$baseUrl}/about-us", 'priority' => '0.7', 'changefreq' => 'monthly'],
                    ['url' => "{$baseUrl}/contact", 'priority' => '0.7', 'changefreq' => 'monthly'],
                    ['url' => "{$baseUrl}/faq", 'priority' => '0.7', 'changefreq' => 'monthly'],
                ];
                foreach ($staticRoutes as $r) {
                    $urls[] = [
                        'loc' => $r['url'],
                        'lastmod' => date('Y-m-d'),
                        'changefreq' => $r['changefreq'],
                        'priority' => $r['priority'],
                    ];
                }
                break;

            case 'tours':
                foreach (Tour::where('status', 1)->get() as $t) {
                    $img = self::resolveImageUrl($t->image ?? $t->banner_image);
                    $urls[] = [
                        'loc' => route('tour.details', $t->slug),
                        'lastmod' => $t->updated_at ? $t->updated_at->format('Y-m-d') : date('Y-m-d'),
                        'changefreq' => 'weekly',
                        'priority' => '0.9',
                        'image' => [
                            'loc' => $img,
                            'title' => $t->title,
                            'caption' => "Tour Package - {$t->title}"
                        ]
                    ];
                }
                break;

            case 'categories':
                foreach (TourCategory::where('status', 1)->get() as $cat) {
                    $img = self::resolveImageUrl($cat->image ?? $cat->banner_image);
                    $urls[] = [
                        'loc' => url('/tours/category/' . $cat->slug),
                        'lastmod' => $cat->updated_at ? $cat->updated_at->format('Y-m-d') : date('Y-m-d'),
                        'changefreq' => 'weekly',
                        'priority' => '0.8',
                        'image' => [
                            'loc' => $img,
                            'title' => $cat->name,
                            'caption' => "{$cat->name} Tour Packages"
                        ]
                    ];
                }
                break;

            case 'states':
                foreach (State::where('status', 1)->get() as $st) {
                    $img = self::resolveImageUrl($st->image ?? $st->banner_image);
                    $urls[] = [
                        'loc' => url('/tours-by-state/' . $st->slug),
                        'lastmod' => $st->updated_at ? $st->updated_at->format('Y-m-d') : date('Y-m-d'),
                        'changefreq' => 'weekly',
                        'priority' => '0.8',
                        'image' => [
                            'loc' => $img,
                            'title' => $st->name,
                            'caption' => "{$st->name} Tour Packages"
                        ]
                    ];
                }
                break;

            case 'hotels':
                foreach (Hotel::where('status', 1)->get() as $h) {
                    $hotelName = $h->name ?: ($h->title ?: 'Hotel');
                    $img = self::resolveImageUrl($h->image ?? $h->banner_image);
                    $urls[] = [
                        'loc' => url('/hotel/' . $h->slug),
                        'lastmod' => $h->updated_at ? $h->updated_at->format('Y-m-d') : date('Y-m-d'),
                        'changefreq' => 'weekly',
                        'priority' => '0.8',
                        'image' => [
                            'loc' => $img,
                            'title' => $hotelName,
                            'caption' => "Hotel & Resort Stay - {$hotelName}"
                        ]
                    ];
                }
                break;

            case 'houseboats':
                foreach (Houseboat::where('status', 1)->get() as $hb) {
                    $hbName = $hb->name ?: 'Houseboat';
                    $img = self::resolveImageUrl($hb->image ?? $hb->banner_image);
                    $urls[] = [
                        'loc' => url('/houseboat/' . $hb->slug),
                        'lastmod' => $hb->updated_at ? $hb->updated_at->format('Y-m-d') : date('Y-m-d'),
                        'changefreq' => 'weekly',
                        'priority' => '0.8',
                        'image' => [
                            'loc' => $img,
                            'title' => $hbName,
                            'caption' => "Houseboat Stay - {$hbName}"
                        ]
                    ];
                }
                break;

            case 'cabs':
                foreach (Cab::where('status', 1)->get() as $c) {
                    $cabName = $c->name ?: ($c->title ?: 'Cab');
                    $img = self::resolveImageUrl($c->image ?? $c->banner_image);
                    $urls[] = [
                        'loc' => url('/cab/' . $c->slug),
                        'lastmod' => $c->updated_at ? $c->updated_at->format('Y-m-d') : date('Y-m-d'),
                        'changefreq' => 'weekly',
                        'priority' => '0.8',
                        'image' => [
                            'loc' => $img,
                            'title' => $cabName,
                            'caption' => "Private Taxi Rental - {$cabName}"
                        ]
                    ];
                }
                break;

            case 'destinations':
                foreach (Destination::where('status', 1)->get() as $d) {
                    $destName = $d->name ?: ($d->title ?: 'Destination');
                    $img = self::resolveImageUrl($d->image ?? $d->banner_image);
                    $urls[] = [
                        'loc' => url('/destinations/' . $d->slug),
                        'lastmod' => $d->updated_at ? $d->updated_at->format('Y-m-d') : date('Y-m-d'),
                        'changefreq' => 'weekly',
                        'priority' => '0.8',
                        'image' => [
                            'loc' => $img,
                            'title' => $destName,
                            'caption' => "Destination Guide - {$destName}"
                        ]
                    ];
                }
                break;

            case 'blogs':
                foreach (Blog::where('status', 1)->get() as $b) {
                    $img = self::resolveImageUrl($b->image ?? $b->banner_image);
                    $urls[] = [
                        'loc' => url('/blog/' . $b->slug),
                        'lastmod' => $b->updated_at ? $b->updated_at->format('Y-m-d') : date('Y-m-d'),
                        'changefreq' => 'monthly',
                        'priority' => '0.7',
                        'image' => [
                            'loc' => $img,
                            'title' => $b->title,
                            'caption' => $b->title
                        ]
                    ];
                }
                break;

            case 'pages':
                foreach (Page::all() as $p) {
                    $urls[] = [
                        'loc' => url('/page/' . $p->slug),
                        'lastmod' => $p->updated_at ? $p->updated_at->format('Y-m-d') : date('Y-m-d'),
                        'changefreq' => 'yearly',
                        'priority' => '0.6',
                    ];
                }
                break;
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($u['loc']) . "</loc>\n";
            $xml .= "    <lastmod>" . $u['lastmod'] . "</lastmod>\n";
            $xml .= "    <changefreq>" . ($u['changefreq'] ?? 'weekly') . "</changefreq>\n";
            $xml .= "    <priority>" . ($u['priority'] ?? '0.7') . "</priority>\n";
            if (!empty($u['image']['loc'])) {
                $xml .= "    <image:image>\n";
                $xml .= "      <image:loc>" . htmlspecialchars($u['image']['loc']) . "</image:loc>\n";
                if (!empty($u['image']['title'])) {
                    $xml .= "      <image:title>" . htmlspecialchars($u['image']['title']) . "</image:title>\n";
                }
                if (!empty($u['image']['caption'])) {
                    $xml .= "      <image:caption>" . htmlspecialchars($u['image']['caption']) . "</image:caption>\n";
                }
                $xml .= "    </image:image>\n";
            }
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return $xml;
    });

    return Response::make($xml, 200)->header('Content-Type', 'application/xml');
}

    /* =========================================================================
     * 6. ROBOTS.TXT GENERATOR
     * ========================================================================= */

    /**
     * Generate optimized robots.txt output.
     */
    public static function generateRobotsTxt()
    {
        $baseUrl = rtrim(url('/'), '/');

        $lines = [
            "User-agent: *",
            "Allow: /",
            "Disallow: /admin",
            "Disallow: /admin/",
            "Disallow: /marina",
            "Disallow: /marina/",
            "Disallow: /login",
            "Disallow: /register",
            "Disallow: /*?*orderby=",
            "Disallow: /*?*page=",
            "Disallow: /api/",
            "",
            "# Allow core render assets",
            "Allow: /webassets/css/",
            "Allow: /webassets/js/",
            "Allow: /webassets/img/",
            "",
            "# Block unauthorized aggressive AI crawlers",
            "User-agent: GPTBot",
            "Disallow: /",
            "",
            "User-agent: CCBot",
            "Disallow: /",
            "",
            "User-agent: anthropic-ai",
            "Disallow: /",
            "",
            "Crawl-delay: 1",
            "",
            "# Master XML Sitemap Index",
            "Sitemap: {$baseUrl}/sitemap.xml",
        ];

        return Response::make(implode("\n", $lines) . "\n", 200)
            ->header('Content-Type', 'text/plain');
    }

    /* =========================================================================
     * 7. HELPERS & UTILITIES
     * ========================================================================= */

    protected static function getSetting(): Setting
    {
        return Cache::remember('global_setting_seo', 86400, function () {
            return Setting::find(1) ?: new Setting();
        });
    }

    protected static function isGenericPlaceholder(?string $value, string $brand): bool
    {
        $clean = strtolower(trim((string) $value));
        if ($clean === '') {
            return true;
        }
        $brandClean = strtolower(trim($brand));
        return in_array($clean, [$brandClean, 'love link', 'lovelink', 'love link tour & travels', 'lovelink tour & travels'], true);
    }

    protected static function resolveImageUrl(?string $path): string
    {
        if (empty($path)) {
            $setting = self::getSetting();
            if (!empty($setting->header_logo)) {
                return asset('storage/' . ltrim($setting->header_logo, '/'));
            }
            return asset('webassets/img/logo.svg');
        }
        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }
        return asset('storage/' . ltrim($path, '/'));
    }

    /**
     * Parse text durations like "3N | 4D", "4N 5D", "6 Days" into standard ISO 8601 duration (e.g. P4D)
     */
    protected static function parseDurationToIso8601(string $duration): string
    {
        $duration = trim($duration);
        if (preg_match('/^(\d+)$/', $duration, $m)) {
            return "P{$m[1]}D";
        }
        if (preg_match('/(\d+)\s*[Dd]/i', $duration, $m)) {
            $days = (int)$m[1];
            return "P{$days}D";
        }
        if (preg_match('/(\d+)\s*[Nn]/i', $duration, $m)) {
            $days = ((int)$m[1]) + 1;
            return "P{$days}D";
        }
        return "P4D";
    }
}

/**
 * Value Object DTO holding resolved SEO metadata for the current request
 */
class SeoContext
{
    public string $pageType = 'general';
    public ?Model $entity = null;
    public ?Setting $setting = null;
    public string $title = '';
    public string $description = '';
    public string $keywords = '';
    public string $canonical = '';
    public string $robots = 'index, follow';
    public string $ogType = 'website';
    public string $ogImage = '';
    public array $breadcrumbs = [];
}
