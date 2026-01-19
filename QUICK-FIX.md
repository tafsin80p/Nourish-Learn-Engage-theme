# Quick Fix Guide

## Issue: Site Broken

The site was broken because:
1. Missing section template files that `front-page.php` was trying to load
2. CSS file might not be compiled yet

## What I Fixed

✅ Created all missing section templates:
- `template-parts/sections/wellness-routine.php`
- `template-parts/sections/movement-categories.php`
- `template-parts/sections/meet-experts.php`
- `template-parts/sections/benefits.php`
- `template-parts/sections/reviews-section.php`
- `template-parts/sections/press-logos.php`
- `template-parts/sections/wellness-journey-cta.php`
- `template-parts/sections/faq.php`

## Next Steps

1. **Build CSS** (if not done):
   ```bash
   npm install
   npm run build:css
   ```

2. **Clear WordPress cache** (if using caching plugin)

3. **Check browser console** for any JavaScript errors

4. **Verify file permissions** - make sure WordPress can read all theme files

## If Still Broken

Check WordPress debug log:
- Enable `WP_DEBUG` in `wp-config.php`
- Check `/wp-content/debug.log` for PHP errors

Common issues:
- Missing CSS file → Run `npm run build:css`
- PHP errors → Check debug log
- Permission issues → Check file permissions (644 for files, 755 for directories)

