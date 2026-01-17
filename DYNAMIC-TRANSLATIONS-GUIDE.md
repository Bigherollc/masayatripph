# Dynamic Database-Driven Translation System

## Overview
This system allows administrators to add new languages and translations through the admin panel, and those translations are automatically applied across the entire application without needing to modify code or deploy files.

## How It Works

### 1. **Architecture**
- **Languages Table**: Stores available languages with `is_active` flag
- **Translations Table**: Stores translation key-value pairs (`from` → `to`) per locale
- **Database Translation Loader**: Custom service that checks database first, then falls back to static files
- **Caching Layer**: Translations are cached for 24 hours for performance

### 2. **Translation Priority**
```
Database Translations (highest priority)
     ↓ (if not found)
Static Translation Files (resources/lang/{locale}/messages.php)
     ↓ (if not found)
Return original key
```

### 3. **Content Translations (Separate System)**
Hotel, Tour, Community, and Dining content (title and description) use a separate Gemini API translation system:
- Stored in `contents_translations` table
- Uses AI-powered translation
- NOT affected by this dynamic translation system

## For Administrators

### Adding a New Language
1. Go to Admin Panel → Preferences → Languages
2. Click "Add New Language"
3. Fill in:
   - Name (e.g., "Spanish")
   - Code (e.g., "es")
   - Country
   - Text Direction (LTR/RTL)
4. Toggle "Active" to enable the language

### Adding Translations
1. Go to Admin Panel → Preferences → Languages
2. Click "Translation List" icon next to a language
3. Add translations:
   - **From**: Translation key (e.g., "welcome_message")
   - **To**: Translated text (e.g., "Bienvenido")
4. Translations are immediately available (cache cleared automatically)

### Managing Translations
- **Edit**: Click edit icon to modify a translation
- **Delete**: Click delete icon to remove a translation
- **Search**: Use the search box to find specific translations

## For Developers

### Using Translations in Code

#### 1. **Blade Templates** (Recommended)

```blade
<!-- Using database translation helper -->
{{ trans_db('messages.welcome') }}

<!-- Using database translation directive -->
@trans_db('messages.welcome')

<!-- With replacements -->
{{ trans_db('messages.welcome_user', ['name' => $user->name]) }}

<!-- Fallback to standard Laravel translation -->
{{ __('messages.welcome') }}
```

#### 2. **PHP Code**

```php
// Use database translation
$translated = trans_db('messages.welcome');

// With replacements
$translated = trans_db('messages.welcome_user', ['name' => $userName]);

// Check if translation exists
$exists = app('translation.loader.database')->has('messages.welcome', 'en');
```

#### 3. **JavaScript/Vue Components**

Translations should be passed from Blade to JavaScript:

```php
// In Blade
<script>
window.translations = @json([
    'welcome' => trans_db('messages.welcome'),
    'goodbye' => trans_db('messages.goodbye'),
]);
</script>
```

```javascript
// In JavaScript
const welcomeText = window.translations.welcome;
```

### Adding New Translation Keys

#### Option 1: Admin Panel (Recommended)
1. Add the key-value pair through the admin panel
2. No code deployment needed
3. Immediately available

#### Option 2: Static File + Database Sync
1. Add to `resources/lang/en/messages.php`:
   ```php
   'new_key' => 'English text',
   ```

2. Run import command to sync to database:
   ```bash
   php artisan translations:import en messages
   ```

3. Repeat for other locales (fil, zh, etc.)

### Helper Functions

```php
// Get translation from database first, then fallback to file
trans_db($key, $replace = [], $locale = null)

// Get all active languages
get_active_languages()

// Clear translation cache (after bulk updates)
clear_translation_cache($locale = null) // null clears all
```

### Cache Management

**Automatic Cache Clearing:**
- When creating a translation (admin panel)
- When updating a translation (admin panel)
- When deleting a translation (admin panel)

**Manual Cache Clearing:**
```php
// Clear specific locale
clear_translation_cache('en');

// Clear all locales
clear_translation_cache();
```

**Cache Duration:**
- Default: 24 hours (1440 minutes)
- Can be modified in `DatabaseTranslationLoader::$cacheDuration`

### API Reference

#### DatabaseTranslationLoader Methods

```php
// Get single translation
$loader = app('translation.loader.database');
$translation = $loader->get('messages.welcome', 'en', ['name' => 'John']);

// Load all translations for a locale
$allTranslations = $loader->loadAll('en');

// Get active languages
$languages = $loader->getActiveLanguages();

// Check if translation exists
$exists = $loader->has('messages.welcome', 'en');

// Clear cache
$loader->clearCache('en'); // or clearCache() for all
```

## Translation Key Naming Convention

### Standard Format
```
{namespace}.{key}
```

**Examples:**
```
messages.welcome
messages.hotel_booking_title
messages.tour_description
common.save
common.cancel
```

### Namespaces
- `messages.*` - Main application messages
- `common.*` - Common/shared translations
- `validation.*` - Validation messages
- `auth.*` - Authentication messages

## Best Practices

### 1. **Use Descriptive Keys**
```php
// Good
'hotel_search_placeholder' => 'Where are you going?'

// Bad
'hs_ph' => 'Where are you going?'
```

### 2. **Group Related Translations**
```php
// Login page translations
'login_title'
'login_email_label'
'login_password_label'
'login_submit_button'
```

### 3. **Use Placeholders for Dynamic Content**
```php
'welcome_user' => 'Welcome, :name!'
trans_db('welcome_user', ['name' => $user->name])
```

### 4. **Keep Keys Organized**
- Use dot notation for hierarchy
- Group by feature/page
- Use consistent naming

### 5. **Performance Considerations**
- Translations are cached for 24 hours
- Database lookups only happen on cache miss
- Bulk updates? Clear cache after completion

## Troubleshooting

### Translation Not Showing
1. Check if language is active in admin panel
2. Verify translation exists in database for that locale
3. Clear cache: `clear_translation_cache()`
4. Check if key is correct (case-sensitive)

### Cache Not Clearing
1. Verify cache driver is configured correctly
2. Check file permissions (if using file cache)
3. Manually clear all cache: `php artisan cache:clear`

### Performance Issues
1. Ensure cache is enabled
2. Check database indexes on translations table
3. Consider increasing cache duration

## Migration from Static Files to Database

### Step 1: Export Existing Translations
```bash
# Import English translations
php artisan translations:import en messages

# Import Filipino translations
php artisan translations:import fil messages

# Import Chinese translations
php artisan translations:import zh messages
```

### Step 2: Update Code
Replace `__('key')` with `trans_db('key')` gradually or keep both (backward compatible)

### Step 3: Verify
1. Check admin panel shows all translations
2. Test switching languages
3. Verify translations display correctly

## Examples

### Example 1: Multi-language Welcome Message

**Admin Panel Setup:**
- English: `welcome_message` → `Welcome to Masaya Trip!`
- Filipino: `welcome_message` → `Maligayang pagdating sa Masaya Trip!`
- Chinese: `welcome_message` → `欢迎来到Masaya旅行！`

**Blade Usage:**
```blade
<h1>{{ trans_db('welcome_message') }}</h1>
```

**Result:**
- English user sees: "Welcome to Masaya Trip!"
- Filipino user sees: "Maligayang pagdating sa Masaya Trip!"
- Chinese user sees: "欢迎来到Masaya旅行！"

### Example 2: Dynamic Pricing Message

**Admin Panel:**
- EN: `room_price_per_night` → `:price per night`
- FIL: `room_price_per_night` → `:price bawat gabi`
- ZH: `room_price_per_night` → `每晚 :price`

**PHP Usage:**
```php
$message = trans_db('room_price_per_night', ['price' => '$150']);
```

## Important Notes

1. **Content Translations**: Hotel/Tour/Dining titles and descriptions use the Gemini API system and are NOT part of this dynamic translation system.

2. **Backward Compatibility**: The `__()` helper still works and will use database translations through the updated `TranslateTextHelper`.

3. **Real-time Updates**: Translations added in admin panel are available immediately (after cache clears automatically).

4. **No Code Deployment**: New languages and translations don't require code changes or deployments.

## Support

For issues or questions:
1. Check this guide first
2. Verify translation exists in admin panel
3. Clear cache and test again
4. Check Laravel logs for errors
