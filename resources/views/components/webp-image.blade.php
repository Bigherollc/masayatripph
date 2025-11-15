@props([
    'src' => '',
    'alt' => '',
    'class' => '',
    'width' => null,
    'height' => null,
    'loading' => 'lazy',
    'decoding' => 'async'
])

@php
    // Get the original image path
    $originalPath = $src;
    
    // Generate WebP path by changing extension
    $webpPath = preg_replace('/\.(jpg|jpeg|png|JPG|JPEG|PNG)$/', '.webp', $originalPath);
    
    // Check if paths start with 'storage/' for local files
    $isLocalFile = str_starts_with($originalPath, 'storage/') || str_starts_with($originalPath, '/storage/');
    
    // For local files, check if WebP exists
    if ($isLocalFile) {
        $publicWebpPath = public_path(ltrim($webpPath, '/'));
        $webpExists = file_exists($publicWebpPath);
    } else {
        // For external URLs or asset() paths, assume WebP might exist
        $webpExists = true;
    }
@endphp

@if($webpExists && $webpPath !== $originalPath)
    {{-- Use picture element with WebP and fallback --}}
    <picture>
        <source srcset="{{ $webpPath }}" type="image/webp">
        <img 
            src="{{ $originalPath }}" 
            alt="{{ $alt }}"
            @if($class) class="{{ $class }}" @endif
            @if($width) width="{{ $width }}" @endif
            @if($height) height="{{ $height }}" @endif
            loading="{{ $loading }}"
            decoding="{{ $decoding }}"
            {{ $attributes }}
        >
    </picture>
@else
    {{-- No WebP available, use original image --}}
    <img 
        src="{{ $originalPath }}" 
        alt="{{ $alt }}"
        @if($class) class="{{ $class }}" @endif
        @if($width) width="{{ $width }}" @endif
        @if($height) height="{{ $height }}" @endif
        loading="{{ $loading }}"
        decoding="{{ $decoding }}"
        {{ $attributes }}
    >
@endif
