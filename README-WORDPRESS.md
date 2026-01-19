# Nourish Learn Engage - WordPress Theme

This is the WordPress theme version of the Nourish Learn Engage wellness platform.

## Installation

1. **Copy theme to WordPress themes directory:**
   ```bash
   cp -r nourish-learn-engage-main /path/to/wordpress/wp-content/themes/
   ```

2. **Install dependencies:**
   ```bash
   cd wp-content/themes/nourish-learn-engage-main
   npm install
   ```

3. **Build CSS:**
   ```bash
   npm run build:css
   ```

4. **Activate theme in WordPress:**
   - Go to Appearance > Themes
   - Activate "Nourish Learn Engage"

## Development

### Building Assets

```bash
# Build CSS once
npm run build:css

# Watch for changes
npm run watch:css
```

### Theme Structure

```
nourish-learn-engage-main/
├── style.css                 # Theme header (required)
├── functions.php             # Theme functions
├── index.php                 # Main template
├── header.php                # Header template
├── footer.php                # Footer template
├── front-page.php            # Front page template
├── archive-course.php        # Course archive
├── single-course.php         # Single course
├── page-*.php                # Page templates
├── template-parts/           # Reusable template parts
│   ├── header/
│   ├── footer/
│   └── sections/
├── inc/                      # PHP includes
│   ├── template-functions.php
│   ├── template-tags.php
│   ├── customizer.php
│   └── ajax-handlers.php
├── assets/                   # Static assets
│   ├── css/
│   ├── js/
│   └── images/
└── src/                      # Source files (for Tailwind)
    └── index.css
```

## Features

- **Custom Post Types:**
  - Courses (`course`)
  - Instructors (`instructor`)

- **Custom Taxonomies:**
  - Course Categories (`course_category`)
  - Course Levels (`course_level`)

- **WordPress Integration:**
  - Uses WordPress native authentication
  - Custom user meta for progress tracking
  - AJAX handlers for dynamic features

## Configuration

### Supabase Integration (Optional)

If you want to use Supabase instead of WordPress auth:

1. Go to Appearance > Customize > Supabase Settings
2. Enable Supabase Integration
3. Enter your Supabase URL and Anon Key

### Custom Fields

Courses support these custom fields:
- `instructor` - Instructor name
- `duration` - Course duration (e.g., "8 hours")
- `lessons` - Number of lessons
- `rating` - Course rating

## Converting from React

This theme has been converted from a React application. Key differences:

1. **Routing:** Uses WordPress template hierarchy instead of React Router
2. **State Management:** Uses WordPress functions and database instead of React hooks
3. **Components:** Converted to PHP template parts
4. **Styling:** Same Tailwind CSS, but built for WordPress

## Page Templates

- `front-page.php` - Homepage
- `page-dashboard.php` - User dashboard (requires login)
- `page-pricing.php` - Pricing page
- `archive-course.php` - Course listing
- `single-course.php` - Single course view

## Notes

- The theme uses WordPress native user system by default
- Supabase integration is optional and can be enabled in Customizer
- All React components have been converted to PHP templates
- Tailwind CSS is compiled from `src/index.css` to `assets/css/style.css`

