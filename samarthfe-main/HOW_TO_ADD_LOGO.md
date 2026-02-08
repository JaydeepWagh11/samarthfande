# How to Add Your Logo Image

## Quick Steps

1. **Place your logo file** in the `public/images/` folder
2. **Name it** `logo.png` (or update the path in the code)
3. **Recommended size**: 80x80 to 160x160 pixels
4. **Supported formats**: PNG, JPG, SVG, WebP

## Where Logo is Used

The logo appears in:
- Header (top navigation)
- Footer
- Login page

## Current Setup

The code is already configured to use: `public/images/logo.png`

## If Your Logo Has a Different Name

If your logo file has a different name (e.g., `my-logo.svg`), update these files:

### 1. `includes/header.php` (around line 31)
Change:
```html
<img src="public/images/logo.png" alt="FabElec Logo" class="logo-image" />
```
To:
```html
<img src="public/images/my-logo.svg" alt="FabElec Logo" class="logo-image" />
```

### 2. `includes/footer.php` (around line 9)
Make the same change as above.

### 3. `login.php` (around line 127)
Update the image source there as well.

## Fallback

If the logo image doesn't load, the system will automatically show "FE" text as a fallback.

## Tips

- **PNG with transparent background** works best
- **SVG format** is recommended for crisp display at all sizes
- Make sure the logo is square or close to square for best results
- The logo will automatically scale to fit

## Testing

After adding your logo:
1. Clear your browser cache (Ctrl+F5 or Cmd+Shift+R)
2. Refresh the page
3. Check header, footer, and login page

