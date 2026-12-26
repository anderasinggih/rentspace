@php
    \Carbon\Carbon::setLocale('id');
    $currentTime = now()->hour;
    $greeting = 'Halo Bos!';
    
    if ($currentTime >= 5 && $currentTime < 11) {
        $greeting = \App\Models\Setting::getVal('greeting_morning', 'Pagi Bos! ⚡️ Semangat harinya, jangan lupa bawa iPhone RentSpace buat momen spesialmu.');
    } elseif ($currentTime >= 11 && $currentTime < 15) {
        $greeting = \App\Models\Setting::getVal('greeting_day', 'Siang Bos! ☀️ Panas ya? Tetep tampil kece & profesional bareng iPhone dari RentSpace.');
    } elseif ($currentTime >= 15 && $currentTime < 18) {
        $greeting = \App\Models\Setting::getVal('greeting_afternoon', 'Sore Bos! ☁️ Purwokerto mulai sejuk nih, asik banget buat bikin konten cinematic.');
    } elseif ($currentTime >= 18 && $currentTime < 24) {
        $greeting = \App\Models\Setting::getVal('greeting_evening', 'Malam Bos! ✨ Butuh iPhone buat dinner atau event keren malam ini? Kami ready!');
    } else {
        $greeting = \App\Models\Setting::getVal('greeting_night', 'Masih bangun Bos? 🌙 Lagi nyari unit buat dipake besok ya? Langsung sikat!');
    }

    $customerSession = session('customer_session');
    $isCustomerLoggedIn = $customerSession
        && isset($customerSession['expires_at'])
        && now()->timestamp < $customerSession['expires_at'];

    $pendingOrders = collect();
    $closestActiveRental = null;
    $onlinePendingTotal = 0;
    $cashPendingTotal = 0;

    if ($isCustomerLoggedIn) {
        $pendingOrders = \App\Models\Rental::with('units')
            ->where('no_wa', $customerSession['no_wa'])
            ->where('status', 'pending')
            ->latest()
            ->get();

        $onlinePendingTotal = $pendingOrders->where('metode_pembayaran', '!=', 'cash')->count();
        $cashPendingTotal = $pendingOrders->where('metode_pembayaran', 'cash')->count();

        $closestActiveRental = \App\Models\Rental::where('no_wa', $customerSession['no_wa'])
            ->whereIn('status', ['paid', 'renting'])
            ->where('waktu_selesai', '>', now())
            ->orderBy('waktu_selesai', 'asc')
            ->first();
    }

    $statsTotalRentals = \App\Models\Rental::count();
    $statsTotalUsers = \App\Models\Rental::distinct('no_wa')->count('no_wa');
    $statsTotalHours = round(\App\Models\Rental::whereNotNull('waktu_mulai')->whereNotNull('waktu_selesai')->get()->sum(function ($r) {
        return \Carbon\Carbon::parse($r->waktu_mulai)->diffInHours(\Carbon\Carbon::parse($r->waktu_selesai));
    }));

    $statsTotalRentals = $statsTotalRentals > 0 ? $statsTotalRentals : 1;
    $statsTotalUsers = $statsTotalUsers > 0 ? $statsTotalUsers : 1;
    $statsTotalHours = $statsTotalHours > 0 ? $statsTotalHours : 24;

    $customerLtv = 0;
    $customerTier = null;
    if ($isCustomerLoggedIn) {
        $customerLtv = \App\Helpers\CustomerHelper::getLtv($customerSession['no_wa']);
        $customerTier = \App\Helpers\CustomerHelper::getTier($customerLtv);
    }
    $cityName = \App\Services\SeoService::cityName();
    $seoSeriesCatalog = \App\Services\SeoService::unitSeriesCatalog();
    $seoRating = \App\Services\SeoService::ratingSummary();
    $homeTitle = "Sewa iPhone {$cityName} & Rental HP Terpercaya — Rent Space {$cityName}";
    $homeDescription = "Tempat sewa iPhone {$cityName} & rental HP harian/mingguan terpercaya. Cek stok real-time, harga mulai Rp 80.000/24 jam, QRIS Dinamis & bisa COD sekitar UNSOED, UMP, Alun-Alun, dan Banyumas.";
    $homeJsonLd = \App\Services\SeoService::encodeGraph([
        \App\Services\SeoService::localBusinessSchema($seoRating),
        \App\Services\SeoService::websiteSchema(),
        \App\Services\SeoService::catalogItemListSchema($seoSeriesCatalog, "Katalog Sewa iPhone & Rental HP {$cityName}"),
    ]);
@endphp

@component('layouts.app', [
    'title' => $homeTitle,
    'metaTitle' => $homeTitle,
    'metaDescription' => $homeDescription,
    'metaKeywords' => "sewa iphone {$cityName}, rental hp {$cityName}, rental iphone {$cityName}, sewa hp {$cityName}, sewa iphone dekat unsoed, sewa iphone banyumas, rent space {$cityName}",
    'canonical' => \App\Services\SeoService::canonical('/'),
    'jsonLd' => $homeJsonLd,
])
    {{-- Hero Section & Showcase Carousel --}}
    @include('front.home.hero', [
        'greeting' => $greeting,
        'isCustomerLoggedIn' => $isCustomerLoggedIn,
        'closestActiveRental' => $closestActiveRental
    ])

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 w-full">
        {{-- Customer Session / Status Banner --}}
        @include('front.home.customer-session', [
            'isCustomerLoggedIn' => $isCustomerLoggedIn,
            'pendingOrders' => $pendingOrders,
            'onlinePendingTotal' => $onlinePendingTotal,
            'closestActiveRental' => $closestActiveRental,
            'customerTier' => $customerTier
        ])

        {{-- Catalog & Pricing List (Primary for customers) --}}
        @include('front.home.catalog')

        {{-- Active Promos --}}
        @include('front.home.promos')

        {{-- Photo Grid Gallery --}}
        @include('front.home.gallery')

        {{-- How To Order & Testimonials --}}
        @include('front.home.features')

        {{-- Stats Counters --}}
        @include('front.home.stats', [
            'statsTotalRentals' => $statsTotalRentals,
            'statsTotalUsers' => $statsTotalUsers,
            'statsTotalHours' => $statsTotalHours
        ])

        {{-- FAQ Section --}}
        @include('front.home.faq')

        {{-- Store Location Map (Leaflet Satellite HD) --}}
        @include('front.home.location')
    </div>
@endcomponent