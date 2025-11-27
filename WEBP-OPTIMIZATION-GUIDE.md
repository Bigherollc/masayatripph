# WebP Image Optimization Guide

This guide explains how to use the WebP conversion script and helpers for optimizing images in your Laravel application.

## 🚀 Quick Start

### Step 1: Install WebP Tools (if not installed)

Download and install WebP tools from:
https://developers.google.com/speed/webp/download

**Important**: Add the `bin` directory to your Windows PATH (e.g., `C:\Tools\webp\bin`)

Verify installation:
```powershell
cwebp -version
```

### Step 2: Convert Images to WebP

Run the conversion script from the project root:

```powershell
.\convert-to-webp.ps1
```

**Optional parameters:**
```powershell
# Custom path
.\convert-to-webp.ps1 -Path "storage\app\public\hotel_images"

# Custom quality settings
.\convert-to-webp.ps1 -PngQuality 85 -JpgQuality 80

# Custom minimum file size (in bytes)
.\convert-to-webp.ps1 -MinFileSize 100000

# Specify cwebp path if not in PATH
.\convert-to-webp.ps1 -CwebpPath "C:\Tools\webp\bin\cwebp.exe"
```

**Default settings (based on project specs):**
- Minimum file size: 200KB (smaller files skipped)
- Max width: 1920px (auto-height)
- PNG quality: 80 with alpha quality: 85
- JPG quality: 75
- Compression method: 6 (best quality)

### Step 3: Use WebP in Your Views

## 📝 Usage Examples

### Method 1: Blade Component (Recommended)

```blade
{{-- Simple usage --}}
<x-webp-image src="storage/hotel_images/hotel1.jpg" alt="Hotel" />

{{-- With CSS classes --}}
<x-webp-image 
    src="storage/hotel_images/hotel1.jpg" 
    alt="Luxury Hotel" 
    class="img-fluid rounded"
/>

{{-- With dimensions --}}
<x-webp-image 
    src="storage/hotel_images/hotel1.jpg" 
    alt="Hotel Room" 
    class="hotel-image"
    width="800"
    height="600"
/>

{{-- Eager loading for above-the-fold images --}}
<x-webp-image 
    src="storage/banners/hero.jpg" 
    alt="Hero Banner" 
    loading="eager"
    class="hero-banner"
/>
```

### Method 2: Helper Functions

```blade
{{-- Get WebP URL if exists, otherwise original --}}
<img src="{{ webp_url('storage/hotel_images/hotel1.jpg') }}" alt="Hotel">

{{-- Storage helper with WebP support --}}
<img src="{{ storage_webp('hotel_images/hotel1.jpg') }}" alt="Hotel">

{{-- Generate complete picture tag --}}
{!! picture_tag('storage/hotel_images/hotel1.jpg', 'Hotel', 'img-fluid') !!}

{{-- With additional attributes --}}
{!! picture_tag('storage/hotel_images/hotel1.jpg', 'Hotel', 'img-fluid', [
    'width' => '800',
    'height' => '600',
    'data-gallery' => 'hotel-images'
]) !!}
```

### Method 3: In Controllers/Services

```php
use function storage_webp;
use function webp_url;

// Get optimized URL
$imageUrl = storage_webp('hotel_images/hotel1.jpg');

// In view data
return view('hotels.show', [
    'hotelImage' => storage_webp($hotel->image_path)
]);
```

## 📊 What the Script Does

1. ✅ **Scans recursively** - Finds all PNG/JPG/JPEG images in the specified directory
2. ✅ **Skips small files** - Only converts images > 200KB (configurable)
3. ✅ **Preserves originals** - Creates `.webp` copies, never deletes originals
4. ✅ **Skips existing** - Won't re-convert if `.webp` already exists
5. ✅ **Optimizes quality** - Uses appropriate settings for PNG vs JPG
6. ✅ **Resizes large images** - Limits width to 1920px (maintains aspect ratio)
7. ✅ **Logs everything** - Creates `webp-conversion.log` with detailed results

## 🎯 Performance Benefits

### Browser Support
- **Modern browsers** (Chrome, Edge, Firefox, Safari 14+): Load WebP (typically 25-35% smaller)
- **Older browsers**: Automatically fallback to original JPG/PNG

### Example Savings
```
Original JPG: 1.2 MB
WebP version: 450 KB
Savings: 62.5% reduction!
```

## 🔧 How It Works

### The Component
```blade
<x-webp-image src="storage/hotel.jpg" alt="Hotel" />
```

### Generated HTML
```html
<picture>
    <source srcset="storage/hotel.webp" type="image/webp">
    <img src="storage/hotel.jpg" alt="Hotel" loading="lazy" decoding="async">
</picture>
```

### Browser Behavior
1. **Modern browser**: Downloads `hotel.webp` (smaller, faster)
2. **Older browser**: Downloads `hotel.jpg` (original quality maintained)
3. **WebP missing**: Shows original JPG/PNG automatically

## 📁 File Structure After Conversion

```
storage/app/public/
├── hotel_images/
│   ├── hotel1.jpg          ← Original (preserved)
│   ├── hotel1.webp         ← WebP version (new)
│   ├── hotel2.png          ← Original (preserved)
│   ├── hotel2.webp         ← WebP version (new)
│   └── ...
└── ...
```

## 🔄 Scheduled Conversions

To automatically convert new uploads, add to your upload logic:

```php
// After storing image
$storedPath = Storage::disk('public')->put('hotel_images', $request->file('image'));

// Convert to WebP asynchronously
dispatch(function() use ($storedPath) {
    $fullPath = storage_path('app/public/' . $storedPath);
    $webpPath = preg_replace('/\.(jpg|jpeg|png)$/i', '.webp', $fullPath);
    
    exec("cwebp -q 75 -m 6 \"$fullPath\" -o \"$webpPath\"");
});
```

## 📋 Conversion Log Example

```
WebP Conversion Log - 2025-11-15 14:30:00

SUCCESS: storage\app\public\hotel_images\hotel1.jpg - Saved 58.3% (1234567 → 514321 bytes)
SKIP: storage\app\public\hotel_images\icon.png - Too small (45678 bytes)
SUCCESS: storage\app\public\hotel_images\hotel2.png - Saved 62.1% (2345678 → 888901 bytes)

========================================
SUMMARY
========================================
Total Images: 1250
Converted: 856
Skipped: 394
Errors: 0
Duration: 00:15:32
End Time: 2025-11-15 14:45:32
```

## 🛠️ Troubleshooting

### "cwebp not found"
- Verify installation: `cwebp -version`
- Check PATH includes the `bin` directory (not root)
- Restart PowerShell after adding to PATH

### Images not converting
- Check file size (must be > 200KB by default)
- Ensure file extensions are lowercase or uppercase (both supported)
- Check write permissions on `storage/app/public`

### WebP not loading in browser
- Verify `.webp` file exists next to original
- Check file permissions (should be readable)
- Clear browser cache
- Test in Chrome DevTools Network tab

### Performance issues
- Reduce `-Method` parameter (0-6, default 6 is slowest but best quality)
- Increase `-MinFileSize` to skip more files
- Run conversion in batches using `-Path` parameter

## 🎨 Best Practices

1. **Icons/Logos**: Use lossless mode (`-lossless` flag) - not in default script
2. **Photos**: Use default settings (quality 75-80)
3. **Transparent PNGs**: Use near-lossless with alpha quality 85 (default)
4. **Above-fold images**: Use `loading="eager"` in component
5. **Below-fold images**: Use `loading="lazy"` (default)
6. **Always preserve originals**: Never delete source images

## 🔗 Resources

- WebP Documentation: https://developers.google.com/speed/webp
- Can I Use WebP: https://caniuse.com/webp
- WebP Browser Support: 96%+ of global users (as of 2024)

---

Generated for Masaya Trip Laravel Application
