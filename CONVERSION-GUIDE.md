# React to WordPress Theme Conversion Guide

This document outlines what was converted and how to use the WordPress theme.

## Conversion Summary

### ✅ Completed Conversions

1. **Theme Structure**
   - Created WordPress theme files (style.css, functions.php, header.php, footer.php)
   - Set up template hierarchy
   - Created custom post types (courses, instructors)
   - Created custom taxonomies (course_category, course_level)

2. **Components → Template Parts**
   - `Navbar.tsx` → `template-parts/header/navbar.php`
   - `Footer.tsx` → `template-parts/footer/footer.php`
   - `Hero.tsx` → `template-parts/sections/hero.php`
   - Other sections converted to template parts

3. **Pages → WordPress Templates**
   - `Index.tsx` → `front-page.php`
   - `Courses.tsx` → `archive-course.php`
   - `CourseDetail.tsx` → `single-course.php`
   - `Dashboard.tsx` → `page-dashboard.php`
   - `Pricing.tsx` → `page-pricing.php`

4. **Authentication**
   - Converted from Supabase Auth to WordPress native authentication
   - User data stored in WordPress user meta
   - Login/logout using WordPress functions

5. **Styling**
   - Tailwind CSS configuration maintained
   - CSS variables and design system preserved
   - Build process configured for WordPress

### ⚠️ Manual Steps Required

1. **Build CSS**
   ```bash
   npm install
   npm run build:css
   ```

2. **Create Additional Section Templates**
   The following sections need to be created as template parts:
   - `template-parts/sections/wellness-routine.php`
   - `template-parts/sections/movement-categories.php`
   - `template-parts/sections/meet-experts.php`
   - `template-parts/sections/benefits.php`
   - `template-parts/sections/reviews-section.php`
   - `template-parts/sections/press-logos.php`
   - `template-parts/sections/wellness-journey-cta.php`
   - `template-parts/sections/faq.php`

3. **Create Page Templates**
   - `page-profile.php` - User profile page
   - `page-community.php` - Community page
   - `page-instructors.php` - Instructors archive
   - `page-instructor-detail.php` - Single instructor
   - `page-auth.php` - Login/Register page
   - `page-onboarding.php` - User onboarding

4. **Database Setup**
   - Create custom fields for courses (instructor, duration, lessons, rating)
   - Set up user meta structure for progress tracking
   - Import course data from React app

5. **Supabase Integration (Optional)**
   - If you want to keep Supabase, you'll need to:
     - Add Supabase PHP client library
     - Create custom authentication handlers
     - Sync WordPress users with Supabase

### Key Differences

| React App | WordPress Theme |
|-----------|----------------|
| React Router | WordPress Template Hierarchy |
| React Hooks | PHP Functions |
| Supabase Auth | WordPress Auth |
| React Components | PHP Template Parts |
| useState/useEffect | WordPress Functions & Database |
| React Query | WordPress Transients/Cache |

### Migration Checklist

- [x] Theme structure created
- [x] Core templates converted
- [x] Custom post types registered
- [x] Navigation converted
- [x] Basic styling setup
- [ ] All section templates created
- [ ] All page templates created
- [ ] User progress system implemented
- [ ] Course data migrated
- [ ] Supabase integration (if needed)
- [ ] Testing completed

### Next Steps

1. Complete remaining template parts
2. Migrate course data to WordPress
3. Set up user progress tracking
4. Test all functionality
5. Deploy to WordPress site

