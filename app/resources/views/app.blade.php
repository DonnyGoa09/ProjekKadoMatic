<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $seo = $page['props']['seo'] ?? [];
        $isResultsPage = ($page['component'] ?? null) === 'Results';
        $headTitle = $seo['title'] ?? ($isResultsPage ? 'Hasil rekomendasi · KadoMatic' : 'Temukan ide hadiah · KadoMatic');
        $headDescription = $seo['description'] ?? 'Temukan hadiah sesuai momen, penerima, dan anggaran di KadoMatic.';
        $headRobots = $seo['robots'] ?? ($isResultsPage ? 'noindex,follow' : 'index,follow');
        $ssrResponse = app(\Inertia\Ssr\SsrState::class)->setPage($page)->dispatch();
    @endphp
    @vite('resources/js/app.jsx')
    @if ($ssrResponse)
        {!! $ssrResponse->head !!}
    @else
        <title data-inertia="">{{ $headTitle }}</title>
        <meta data-inertia="description" name="description" content="{{ $headDescription }}">
        <meta data-inertia="robots" name="robots" content="{{ $headRobots }}">
        @if (! empty($seo['canonical']))
            <link data-inertia="canonical" rel="canonical" href="{{ $seo['canonical'] }}">
            <meta data-inertia="og-type" property="og:type" content="product">
            <meta data-inertia="og-site-name" property="og:site_name" content="KadoMatic">
            <meta data-inertia="og-url" property="og:url" content="{{ $seo['canonical'] }}">
            <meta data-inertia="og-title" property="og:title" content="{{ $headTitle }}">
            <meta data-inertia="og-description" property="og:description" content="{{ $headDescription }}">
            @if (! empty($seo['price']))
                <meta data-inertia="product-price" property="product:price:amount" content="{{ $seo['price'] }}">
            @endif
            @if (! empty($seo['currency']))
                <meta data-inertia="product-currency" property="product:price:currency" content="{{ $seo['currency'] }}">
            @endif
            @if (! empty($seo['image']))
                <meta data-inertia="og-image" property="og:image" content="{{ $seo['image'] }}">
                <meta data-inertia="og-image-alt" property="og:image:alt" content="Foto {{ $page['props']['gift']['name'] ?? 'produk' }}">
                <meta data-inertia="twitter-image" name="twitter:image" content="{{ $seo['image'] }}">
            @endif
            <meta data-inertia="twitter-card" name="twitter:card" content="summary_large_image">
            <meta data-inertia="twitter-title" name="twitter:title" content="{{ $headTitle }}">
            <meta data-inertia="twitter-description" name="twitter:description" content="{{ $headDescription }}">
        @endif
    @endif
</head>
<body>
    @inertia
</body>
</html>
