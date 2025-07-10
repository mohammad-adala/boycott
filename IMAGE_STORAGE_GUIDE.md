# 📸 Image Storage Guide for Boycutt

## 🎯 Quick Setup Summary

✅ **Storage Link Created**: `public/storage` → `storage/app/public`  
✅ **Directories Created**: Organized folders for different image types  
✅ **Helper Methods Added**: Easy URL generation in controllers  

## 📁 Directory Structure

### Storage Directory (Recommended for uploads)
```
storage/app/public/images/
├── brands/     → Brand logos uploaded via admin
├── banners/    → Dynamic banners
├── logos/      → Site logos/icons  
└── uploads/    → General user uploads
```

### Public Directory (For static assets)
```
public/images/
├── brands/     → Static brand logos
├── banners/    → Static website banners
└── logos/      → Static site logos/icons
```

## 🚀 How to Use

### 1. **Place Your Images**

**For Static Images (rarely change):**
```bash
# Place directly in public directory
public/images/logos/site-logo.png
public/images/banners/hero-banner.jpg
public/images/brands/static-brand-logo.png
```

**For Dynamic/Uploaded Images:**
```bash
# Place in storage directory  
storage/app/public/images/brands/apple-logo.png
storage/app/public/images/uploads/user-avatar.jpg
storage/app/public/images/banners/seasonal-banner.jpg
```

### 2. **Access Images in Views**

**Direct Asset URLs:**
```blade
<!-- Static images -->
<img src="{{ asset('images/logos/site-logo.png') }}" alt="Site Logo">
<img src="{{ asset('images/banners/hero-banner.jpg') }}" alt="Hero Banner">

<!-- Storage images -->
<img src="{{ asset('storage/images/brands/apple-logo.png') }}" alt="Apple">
<img src="{{ asset('storage/images/uploads/avatar.jpg') }}" alt="Avatar">
```

**Using Helper Methods (in controllers):**
```php
// In your controller
public function index() 
{
    $siteLogo = $this->publicImage('logos/site-logo.png');
    $brandLogo = $this->brandLogo('apple-logo.png'); // Smart lookup
    $banner = $this->bannerImage('hero-banner.jpg');
    
    return view('home', compact('siteLogo', 'brandLogo', 'banner'));
}
```

### 3. **In Blade Templates**

```blade
<!-- Using passed variables -->
<img src="{{ $siteLogo }}" alt="Site Logo">
<img src="{{ $brandLogo }}" alt="Brand Logo">

<!-- Direct asset calls -->
<img src="{{ asset('images/logos/favicon.png') }}" alt="Favicon">
<img src="{{ asset('storage/images/brands/' . $brand->logo) }}" alt="{{ $brand->name }}">
```

## 🎨 **Recommended Image Formats & Sizes**

### Brand Logos
- **Format**: PNG (with transparency) or SVG
- **Size**: 200x200px to 400x400px
- **Location**: `storage/app/public/images/brands/`

### Website Banners  
- **Format**: JPG or WebP
- **Size**: 1920x600px to 1920x1080px
- **Location**: `public/images/banners/`

### Site Logos/Icons
- **Format**: PNG or SVG
- **Size**: 64x64px to 200x200px  
- **Location**: `public/images/logos/`

## 💡 **Examples**

### Example 1: Add a Site Logo
```bash
# 1. Place image
public/images/logos/boycutt-logo.png

# 2. Use in layout
<img src="{{ asset('images/logos/boycutt-logo.png') }}" alt="Boycutt">
```

### Example 2: Upload Brand Logo via Admin
```php
// In BrandController store method
if ($request->hasFile('logo')) {
    $filename = time() . '_' . $request->file('logo')->getClientOriginalName();
    $request->file('logo')->storeAs('public/images/brands', $filename);
    
    // Save $filename to database
    $brand->logo = $filename;
}

// In view
<img src="{{ asset('storage/images/brands/' . $brand->logo) }}" alt="{{ $brand->name }}">
```

### Example 3: Dynamic Banner
```blade
<!-- Seasonal banner -->
<div class="hero-banner" style="background-image: url('{{ asset('images/banners/winter-sale.jpg') }}')">
    <h1>Winter Sale!</h1>
</div>
```

## 🔧 **Helper Methods Available**

```php
// In any controller extending Controller
$this->publicImage('brands/logo.png')       // public/images/brands/logo.png
$this->storageImage('uploads/file.jpg')     // storage/images/uploads/file.jpg  
$this->brandLogo('apple.png')               // Smart lookup with fallback
$this->bannerImage('hero.jpg')              // Banner with fallback
```

## 🛡️ **Security Notes**

- ✅ **Storage images** are served through Laravel (secure)
- ✅ **Public images** are served directly by web server (fast)
- ✅ **File validation** recommended for uploads
- ✅ **Symlink created** for storage access

## 📱 **Mobile & Performance**

- Use **WebP format** for better compression
- Implement **responsive images** with srcset
- Consider **lazy loading** for better performance
- **Optimize images** before uploading

---

## 🎯 **Quick Commands**

```bash
# Add placeholder images
copy your-logo.png public/images/logos/
copy brand-logo.png storage/app/public/images/brands/
copy hero-banner.jpg public/images/banners/

# Check storage link
php artisan storage:link

# Clear cache if needed  
php artisan config:clear
php artisan view:clear
``` 