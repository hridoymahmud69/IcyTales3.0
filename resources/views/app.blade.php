<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        // Site settings: SEO + General (cached). The admin is never indexed.
        $siteContent = app(\App\Services\SiteContentService::class);
        $seo = $siteContent->group('seo');
        $shopName = \App\Support\Site::name();
        $indexable = $seo['allow_indexing'] && ! request()->is('admin', 'admin/*', 'admin-login');
        // A page's own description (admin > Content > Pages) wins over the site default.
        $description = data_get($page, 'props.content.meta_description') ?: $seo['meta_description'];
    @endphp
    <meta name="robots" content="{{ $indexable ? 'index, follow' : 'noindex, nofollow' }}">
    @if (filled($description))
        <meta name="description" content="{{ $description }}">
        <meta property="og:description" content="{{ $description }}">
    @endif
    <meta property="og:site_name" content="{{ $shopName }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    @if (filled($seo['og_image']))
        <meta property="og:image" content="{{ url($seo['og_image']) }}">
        <meta name="twitter:card" content="summary_large_image">
    @endif
    <link rel="icon" href="{{ $siteContent->get('general', 'favicon') ?: '/favicon.ico' }}">

    <title data-inertia>{{ $shopName }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Outfit:wght@100..900&family=Archivo:wght@400;500;600;700&family=Berkshire+Swash&family=Oswald:wght@500;600&display=swap"
        rel="stylesheet">


    <!-- Scripts -->
    @routes
    @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
    @inertiaHead
</head>

<body class="font-sans antialiased">
    @inertia
</body>

</html>
