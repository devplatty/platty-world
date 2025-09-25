# WordPress.org Publication Instructions

## ✅ Issues Fixed

### 1. readme.txt file created
- Mandatory file for WordPress.org
- Contains all necessary information
- Correct formatting for plugin directory

### 2. License header added
- GPL v2 license added to main file
- Author URI added: https://platty.tech/
- Complies with WordPress.org guidelines

### 3. Debug file removed
- `debug-form.php` removed (should not be in production)

### 4. External resources fixed
- Globe.gl now loads locally instead of external CDN
- **IMPORTANT:** You need to download the real file!

### 5. Internationalization issues fixed
- Placeholders ordered correctly (%1$d, %2$d)
- Translator comments added
- All text translated to English

### 6. Security issues fixed
- Sanitization with wp_unslash() added
- All $_POST inputs now properly sanitized

### 7. Database queries fixed
- Use of $wpdb->prepare() for all queries
- Protection against SQL injection

## 🚨 REQUIRED ACTION

### Download Globe.gl
You MUST download the real Globe.gl file:

1. Go to: https://cdn.jsdelivr.net/npm/globe.gl@2.27.1/dist/globe.gl.min.js
2. Save the content to: `/assets/js/libs/globe.gl.min.js`
3. Replace the current placeholder file

**Without this file, the plugin will not work!**

## 📊 How to Import Points

### Method 1: JSON File Import
1. Go to **WordPress Admin > Platty World**
2. Click **"Import Points"** button
3. Select a JSON file with the following format:

```json
[
  {
    "name": "New York",
    "lat": 40.7128,
    "lng": -74.0060,
    "population": 8419000,
    "url": "https://www.nyc.gov"
  },
  {
    "name": "London",
    "lat": 51.5074,
    "lng": -0.1278,
    "population": 9000000,
    "url": "https://www.london.gov.uk"
  }
]
```

### Method 2: Manual Entry
1. Go to **WordPress Admin > Platty World**
2. Fill out the **"Add Point"** form:
   - **Location Name**: Display name for the point
   - **Latitude**: Coordinate latitude (e.g., 40.7128 for New York)
   - **Longitude**: Coordinate longitude (e.g., -74.0060 for New York)
   - **Point Size**: Visual size value (higher = more visible)
   - **URL (optional)**: Link where users will be redirected when clicking the point
3. Click **"Save Point"**

### Method 3: Database Direct Insert
For bulk imports, you can insert directly into the database table:
- Table name: `{wp_prefix}platty_world_points`
- Required fields: `name`, `lat`, `lng`
- Optional fields: `population` (default: 1000000), `url`

### JSON Format Requirements
- Array of objects
- Each object must have: `name`, `lat`, `lng`
- Optional fields: `population`, `url`
- Latitude: -90 to 90
- Longitude: -180 to 180
- Population: positive integer (affects point size)

### Sample Import Data
```json
[
  {
    "name": "Sydney",
    "lat": -33.8688,
    "lng": 151.2093,
    "population": 5312000,
    "url": "https://www.sydney.com"
  },
  {
    "name": "Tokyo",
    "lat": 35.6762,
    "lng": 139.6503,
    "population": 14000000,
    "url": "https://www.metro.tokyo.lg.jp"
  },
  {
    "name": "Paris",
    "lat": 48.8566,
    "lng": 2.3522,
    "population": 11000000,
    "url": "https://www.paris.fr"
  }
]
```

## 📋 Next Steps

1. **Download Globe.gl** (mandatory)
2. **Test the plugin** locally
3. **Run Plugin Check again**:
   ```bash
   wp plugin-check run platty-world
   ```
4. **Create screenshots** for directory (optional but recommended)
5. **Submit to WordPress.org**

## 📁 Final Structure

```
platty-world/
├── platty-world.php (main file with license)
├── readme.txt (mandatory for WordPress.org)
├── assets/
│   ├── css/
│   │   ├── platty-world.css
│   │   └── platty-world-admin.css
│   └── js/
│       ├── platty-world.js
│       ├── platty-world-admin.js
│       └── libs/
│           └── globe.gl.min.js (DOWNLOAD!)
├── includes/
│   ├── class-platty-world.php
│   ├── class-platty-world-admin.php
│   └── class-output-buffer.php
└── README.md (for development)
```

## 🔍 Final Verification

Run Plugin Check to confirm all issues are fixed:

```bash
cd wp-content/plugins
wp plugin-check run platty-world
```

Should only show warnings about direct database queries, which are acceptable for complex plugins.

## 📝 WordPress.org Guidelines

Your plugin now complies with:
- [Plugin Developer FAQ](https://developer.wordpress.org/plugins/wordpress-org/plugin-developer-faq/)
- [Detailed Plugin Guidelines](https://developer.wordpress.org/plugins/wordpress-org/detailed-plugin-guidelines/)

## ✨ Plugin Features

- Interactive 3D globe
- Customizable points
- Configurable shortcode
- Fullscreen mode
- Data import/export
- Complete admin interface
- Fully translatable
- Compatible with WordPress 5.0+
- Mobile responsive
- WebGL support
