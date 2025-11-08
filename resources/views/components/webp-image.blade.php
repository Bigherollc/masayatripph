@props([
    'src',           // Original image path (e.g., 'images/masaya-logo.png')
    'alt' => '',     // Alt text
    'class' => '',   // CSS classes
    'style' => '',   // Inline styles
    'width' => null, // Width attribute
    'height' => null,// Height attribute
    'loading' => 'lazy',      // Loading strategy: lazy, eager
    'fetchpriority' => 'auto' // Fetch priority: high, low, auto
])

@php
    // Extract path info
    $pathInfo = pathinfo($src);
    $webpPath = $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '.webp';
    
    // Check if WebP exists
    $webpExists = file_exists(public_path($webpPath));
    
    // Build attributes
    $imgAttributes = [
        'src' => asset($src),
        'alt' => $alt,
        'loading' => $loading,
        'fetchpriority' => $fetchpriority,
    ];
    
    if ($class) $imgAttributes['class'] = $class;
    if ($style) $imgAttributes['style'] = $style;
    if ($width) $imgAttributes['width'] = $width;
    if ($height) $imgAttributes['height'] = $height;
@endphp

@if($webpExists)
    <picture>
        <source srcset="{{ asset($webpPath) }}" type="image/webp">
        <img {{ $attributes->merge($imgAttributes) }}>
    </picture>
@else
    <img {{ $attributes->merge($imgAttributes) }}>
@endif
