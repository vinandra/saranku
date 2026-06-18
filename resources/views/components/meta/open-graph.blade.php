@props([
    'title' => config('app.name', 'SaranDinus'),
    'description' => 'Fasilitas saran dan keluhan kampus Universitas Dian Nuswantoro untuk seluruh sivitas akademika.',
    'image' => 'img/icon/UdinusLogo.png',
    'imageWidth' => 1200,
    'imageHeight' => 630,
    'url' => null,
    'type' => 'website',
    'siteName' => 'SaranDinus',
    'locale' => 'id_ID',
])

@php
    $pageUrl = $url ?? url()->current();
    $imageUrl = str_starts_with($image, 'http') ? $image : asset($image);
@endphp

<meta name="description" content="{{ $description }}">
<link rel="canonical" href="{{ $pageUrl }}">

<meta property="og:type" content="{{ $type }}">
<meta property="og:url" content="{{ $pageUrl }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:image" content="{{ $imageUrl }}">
<meta property="og:image:width" content="{{ $imageWidth }}">
<meta property="og:image:height" content="{{ $imageHeight }}">
<meta property="og:image:alt" content="{{ $title }}">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:locale" content="{{ $locale }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $imageUrl }}">
