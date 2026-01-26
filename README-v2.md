# AEO Schema Toolkit

**Version:** 2.1.0  
**WordPress Plugin** for managing SEO meta tags, social media tags, and custom schema markup with environment-aware canonical handling.

---

## 🎯 Overview

AEO Schema Toolkit is a Swiss army knife for on-site AEO/SEO tasks. It provides:

- **SEO Basics:** Meta title, description, canonical URLs, robots directives
- **Social Media:** Open Graph and Twitter Card tags
- **Custom Schema:** Paste your own JSON-LD schema markup
- **Environment Awareness:** Auto-detects production vs staging/dev and adjusts canonicals and robots tags accordingly

---

## ✨ Key Features

### Per-Page/Post Control
- Set custom meta tags for each page or post
- Override WordPress defaults
- Simple, clean interface

### Environment-Aware Handling
- **Production:** Uses your canonical URLs and robots settings as configured
- **Staging/Dev:** Automatically rewrites prod URLs to current domain and forces noindex/nofollow
- **Prevents SEO conflicts** when cloning production to development environments

### Custom Schema Markup
- Paste pre-generated JSON-LD schema directly into a textarea
- No complex form fields or auto-generation
- Full control over your structured data

### GitHub-Based Updates
- Automatic update notifications in WordPress admin
- One-click updates from GitHub releases
- Compatible with WP Rollback for easy version management

---

## 📦 Installation

### From GitHub Release (Recommended)

1. Download the latest release ZIP from [Releases](https://github.com/debug-decode/aeo-schema-toolkit/releases)
2. Go to WordPress Admin → Plugins → Add New → Upload Plugin
3. Upload the ZIP file and activate

### Manual Installation

1. Clone this repository or download as ZIP
2. Upload the `aeo-schema-toolkit` folder to `/wp-content/plugins/`
3. Activate the plugin through WordPress Admin → Plugins

**Important:** The plugin includes the `plugin-update-checker` library which is NOT in the repository. Download from releases for the complete package.

---

## 🔧 Configuration

### Environment Settings

Go to **WordPress Admin → Settings → AEO Schema** to configure:

1. **Production Domain** (optional)
   - Leave empty to auto-detect from WordPress site URL
   - Set manually if production domain differs (e.g., when on staging)
   - Example: `https://silentfreeway.com`

2. **Auto-Rewrite Canonicals** (default: enabled)
   - On non-production: rewrites canonical URLs to current domain
   - Prevents staging/dev canonicals from pointing to production

3. **Force Noindex on Non-Production** (default: enabled)
   - Forces `noindex, nofollow` on staging/dev regardless of page settings
   - Prevents accidental indexing of development sites

---

## 💡 Usage

### Setting Meta Tags

When editing any post or page, scroll down to the **AEO Schema Toolkit** meta box with three tabs:

**SEO Basics Tab:**
- Meta Title (50-60 characters recommended)
- Meta Description (150-160 characters recommended)
- Canonical URL (leave empty for self-referencing)
- Robots directives (noindex, nofollow)

**Social Media Tab:**
- Facebook/Open Graph title and description
- Social media image URL (1200x630px recommended)

**Schema Markup Tab:**
- Paste complete JSON-LD schema markup
- Do NOT include `<script>` tags - added automatically
- Validate at [validator.schema.org](https://validator.schema.org/)

### Example Schema

```json
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "Your Article Title",
  "description": "Article description here",
  "author": {
    "@type": "Person",
    "name": "Author Name"
  },
  "datePublished": "2026-01-25"
}
```

---

## 🔄 Development Workflow

### Typical Setup

- **Production:** `https://example.com` (canonical URLs and robots as configured)
- **Staging:** `https://staging.example.com` (auto-rewrites URLs, forces noindex)
- **Dev:** `https://dev.example.com` (auto-rewrites URLs, forces noindex)

### After Cloning Production to Dev/Staging

1. Go to **Settings → AEO Schema** on the cloned site
2. Set **Production Domain** to your production URL (e.g., `https://example.com`)
3. Verify **Detected Environment** shows "Staging/Development"
4. Clear all caches
5. Test - canonicals should now point to current domain, robots should be noindex

### Known Limitations

- **Custom schema URLs not auto-rewritten:** If you paste schema containing production URLs, they won't be automatically rewritten on dev/staging. This is safe because dev/staging are blocked by noindex + robots.txt. Update manually if testing schema validation on non-production.

---

## 🛠️ Requirements

- **WordPress:** 5.0 or higher
- **PHP:** 7.4 or higher
- **Tested up to:** WordPress 6.8

---

## 📝 Changelog

### Version 2.1.0 (2026-01-24)

**Added:**
- Environment-aware canonical and robots handling
- Settings page for production domain configuration
- Auto-rewrite canonicals on non-production environments
- Force noindex on non-production option
- GitHub-based automatic updates via Plugin Update Checker
- Self-referencing canonical fallback for empty fields

**Changed:**
- Replaced checkbox-based schema generation with simple textarea
- Simplified schema tab - paste custom JSON instead of form fields
- Removed WordPress default canonical output (prevents duplicates)
- Updated output logic to handle environment detection

**Fixed:**
- Duplicate canonical tags
- Schema tab now functional (was placeholder in 2.0.0)

### Version 2.0.0

- Initial modular architecture
- Basic SEO, social media, and schema placeholder tabs

---

## 🤝 Contributing

This is a private project but feedback and suggestions are welcome.

---

## 📄 License

GPL v2 or later

---

## 🔗 Links

- [Plugin Homepage](https://silentfreeway.com/aeo-schema-toolkit)
- [GitHub Repository](https://github.com/debug-decode/aeo-schema-toolkit)
- [Report Issues](https://github.com/debug-decode/aeo-schema-toolkit/issues)

---

## 👨‍💻 Author

**Silent Freeway**  
[https://silentfreeway.com](https://silentfreeway.com)

---

## 📚 Additional Documentation

For detailed setup guides and troubleshooting:
- See `/docs` folder in repository
- [WordPress Plugin Documentation](https://docs.claude.com/)
