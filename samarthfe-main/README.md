# Logo Image Instructions

## How to Add Your Logo

1. **Place your logo image** in this directory (`public/images/`)
2. **Name it** `logo.png` (or update the path in header.php and footer.php)
3. **Recommended dimensions**: 
   - Minimum: 80x80 pixels
   - Optimal: 160x160 pixels (for high DPI displays)
   - Maximum: 320x320 pixels
4. **File formats supported**: PNG, JPG, SVG, WebP

## Current Logo Path

The logo is referenced as: `public/images/logo.png`

If you use a different filename or format, update these files:
- `includes/header.php` (line 31)
- `includes/footer.php` (line 9)

## Example

If your logo is named `company-logo.svg`, change:
```html
<img src="public/images/logo.png" alt="FabElec Logo" class="logo-image" />
```

To:
```html
<img src="public/images/company-logo.svg" alt="FabElec Logo" class="logo-image" />
```

## Notes

- The logo will automatically scale to fit the container
- Transparent backgrounds work best
- SVG format is recommended for crisp display at all sizes

"# samarth" 
