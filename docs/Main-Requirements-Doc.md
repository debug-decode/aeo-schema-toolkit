# AEO Schema Toolkit WordPress Plugin - Complete Requirements Document

## Project Overview

**Plugin Name**: AEO Schema Toolkit  
**Purpose**: Swiss army knife for on-site AEO/SEO tasks with advanced schema markup capabilities  
**Target**: WordPress block themes with classic theme support  
**Decision**: Complete rebuild (existing plugin compromised during schema addition attempts)

---

## Core Features (✅ Confirmed)

### Basic SEO Controls

- Meta Title Field (with character count indicator)
- Meta Description Field (with character count indicator)
- Canonical URL Field
- Noindex / Nofollow Toggle
- Custom Robots Control (per post/page)

### Social Media Integration

- **Open Graph Controls**: OG Title, Description, Image
- **Twitter Card Support**: Summary card with large image
- **Automatic OG from Featured Image**: Fallback when no custom OG image defined

### Schema Markup System

- **JSON-LD Injection**: Via `wp_head` hook
- **Multi-Schema Support**: Up to 3 schema types per page (hard limit)
- **Dynamic Schema Generation**: Pull WordPress data automatically
- **Schema Validation**: Red star indicators for required fields

### Optional Features

- **Redirect Management**: Basic redirect options
- **IndexNow Ping**: Fast indexing for Bing & other engines
- **Dynamic Variables**: `%post_title%`, `%site_name%` support

---

## Schema Types (Priority Order)

### Phase 1 (Core Implementation)

1. **Article Schema**: Title, description, author, date, featured image
2. **FAQ Schema**: Question/answer pairs from custom fields
3. **LocalBusiness Schema**: Address, hours, contact, services
4. **Organization Schema**: Name, logo, contact, social profiles
5. **Review Schema**: Rating, review body, author, item reviewed

### Phase 2 (Future)

- **Service Schema**: Service descriptions, areas served
- ~~**Review Schema**: Rating and review markup~~ (Moved to Phase 1)
- **HowTo Schema**: Step-by-step instructions
- **Product Schema**: E-commerce integration

---

## Technical Architecture

### Database Strategy

- **JSON Storage**: All schema data stored as single JSON meta field per post
- **Performance**: Prevents meta table bloat (1 row vs 50+ rows)
- **Structure**: Easy serialization/deserialization
- **Backup**: Simple migration between environments

### Admin Interface

- **Location**: Bottom of post/page editor (below content)
- **Layout**: Single meta box with tabbed interface
  - Tab 1: SEO Basics (title, description, canonical, robots)
  - Tab 2: Social Media (OG tags, Twitter cards)
  - Tab 3: Schema Markup (schema type selection and fields)
- **Compatibility**: Works in both classic and block editors
- **Responsive**: 3-4 column checkbox layout for schema selection

### Field Management

- **Auto-population**: Schema fields pull from SEO fields with override capability
- **Conditional Display**: Only show fields relevant to selected schema types
- **Required Field Indicators**: Red star system based on Schema.org specifications
- **Basic Validation**: URL format, email format, phone patterns, numeric fields

### Schema Processing

- **Priority System**: Fixed order (Article > FAQ > Organization > LocalBusiness)
- **Global Defaults**: Organization/LocalBusiness data set once, used everywhere
- **Per-page Overrides**: Pre-populated fields with edit capability
- **Output Hook**: `wp_head` for all meta tags and JSON-LD

---

## Plugin Management System

### Custom Update Server

- **Server**: updates.silentfreeway.com
- **Check Frequency**: Every 12 hours
- **Update Method**: Forward updates only (no rollback v1)
- **Authentication**: None initially, license system ready for future
- **File Management**: Manual zip upload via file manager

### Compatibility & Conflicts

- **Detection**: Scan for other SEO plugins (Yoast, RankMath, etc.)
- **Warning System**: Alert users of potential conflicts
- **Priority Override**: Numeric priority system for meta tag conflicts
- **Compatible Plugins**: WP HFCM, Snippets, caching plugins

---

## User Interface Specifications

### Meta Box Design

- **WordPress Admin Styling**: Native admin appearance
- **Tabbed Interface**: Clean organization of features
- **Character Counters**: Real-time count for title/description fields
- **Field Grouping**: Related fields visually grouped (address fields together)
- **Tooltips**: Help text for complex schema fields

### Schema Selection Interface

- **Checkbox System**: Multiple selection allowed (max 3)
- **Context Awareness**: Suggest relevant schemas based on post type
- **Visual Feedback**: Selected schemas highlighted
- **Field Cascading**: Show/hide fields based on selections

### Validation & Feedback

- **Required Fields**: Red star indicators
- **Format Validation**: Basic pattern matching (URLs, emails, phone)
- **Save Feedback**: Success/error messages
- **Preview Options**: View generated JSON-LD before publish

---

## Performance & Optimization

### Loading Strategy

- **Conditional Loading**: Admin scripts/styles only on edit screens
- **Minification**: Compressed CSS/JS for production
- **Caching Compatibility**: Works with popular caching plugins
- **Database Queries**: Minimal impact on page load times

### Limits & Boundaries

- **Schema Limit**: Maximum 3 schema types per page
- **Field Validation**: Basic format checking only
- **JSON Size**: Monitor output size for large schemas
- **Memory Usage**: Efficient data structures

---

## Debug & Logging System

### Debug Levels

1. **Informational**: Field values, schema generation process
2. **Warning**: Missing fields, validation issues, plugin conflicts
3. **Critical**: Fatal errors, system conflicts

### Log Management

- **Storage**: WordPress debug.log (unified approach)
- **Access**: Admin-only initially
- **Toggle**: Checkbox to enable/disable debugging
- **Retention**: Follow WordPress debug log rotation

### Debug Features

- **Schema Preview**: View generated JSON-LD before output
- **Conflict Detection**: List conflicting plugins
- **Field Mapping**: Show auto-population sources
- **Output Verification**: Confirm meta tags in `wp_head`

---

## Development Phases

### Phase 1: Core Foundation

- Basic SEO fields (title, description, canonical, robots)
- Meta box interface with tabbed design
- Database JSON storage system
- Basic Article schema implementation

### Phase 2: Schema Expansion

- FAQ schema with dynamic question/answer fields
- LocalBusiness schema with full field set
- Organization schema implementation
- Global settings for reusable data

### Phase 3: Advanced Features

- Social media integration (OG tags, Twitter cards)
- Custom update server integration
- Conflict detection and priority system
- Debug logging and preview functionality
- Schema preview functionality (view JSON-LD before publishing)

### Phase 4: Polish & Optimization

- Character count indicators
- Advanced validation
- Performance optimization
- User experience refinements

---

## Code Standards & Practices

### WordPress Compliance

- **Coding Standards**: WordPress PHP Coding Standards
- **Security**: Nonce verification, data sanitization, capability checks
- **Hooks**: Proper use of WordPress hooks and filters
- **Internationalization**: Translation-ready strings

### Modern PHP Practices

- **Object-Oriented**: Class-based architecture
- **Namespacing**: Prevent conflicts with other plugins
- **Autoloading**: PSR-4 autoloading standards
- **Error Handling**: Graceful error handling and recovery

### File Structure

```
aeo-schema-toolkit/
├── aeo-schema-toolkit.php (main plugin file)
├── includes/
│   ├── class-admin.php
│   ├── class-schema-generator.php
│   ├── class-meta-handler.php
│   └── class-updater.php
├── assets/
│   ├── css/admin.css
│   └── js/admin.js
├── templates/
│   └── schema-templates/
└── languages/
```

---

## Future Considerations (v2+)

### Advanced Features

- **Drag-and-drop schema ordering**
- **Custom schema type support**
- **Google Search Console integration**
- **Advanced analytics integration**

### User Experience

- **Import/Export functionality**
- **Schema templates and presets**
- **Bulk editing capabilities**
- **Multi-site network support**

### Developer Features

- **API endpoints for external integration**
- **Webhook support for automation**
- **Custom field mapping**
- **Advanced debugging tools**

---

## Success Metrics

### Technical Goals

- Zero conflicts with major SEO plugins
- Page load impact < 50ms
- Admin interface loads < 2 seconds
- 99%+ Schema.org compliance

### User Experience Goals

- Intuitive interface requiring minimal training
- Clear error messages and guidance
- Reliable update system
- Comprehensive documentation

---

## License & Distribution

### License

- **GPL v2 or later**: WordPress.org compatibility
- **Commercial use**: Allowed while keeping code open
- **Future publishing**: WordPress.org submission ready

### Repository

- **GitHub**: `aeo-schema-toolkit-wp`
- **Private initially**: Public when ready for community
- **Documentation**: Comprehensive README and wiki

---

## CURRENT DEVELOPMENT STATUS

## Version Numbers:

- All files should now show: Version: 2.0.0 Current (updated 25-JUL-2025)

### 🎯 Development Approach

**User Skill Level**: Beginner (8th grade level instructions needed)
**Method**: Local development → ZIP upload via WordPress Admin

- Files created locally using VS Code editor
- Zipped and uploaded via `wp-admin` → `Plugins` → `Add New` → `Upload Plugin`
- Simple step-by-step instructions required for all implementation steps

### ✅ Completed Files

1. **`aeo-schema-toolkit.php`** - Main plugin file (v4 - clean version) ✅ COMPLETE

- Plugin header with metadata
- Constants definition
- Main class with singleton pattern
- Activation/deactivation hooks
- Dependency loading structure
- Admin and frontend initialization

2. **`includes/class-admin.php`** - Meta box interface for post/page editor ✅ COMPLETE

   - Tabbed interface (SEO, Social, Schema)
   - Form fields with basic styling
   - Schema selection checkboxes (max 3)
   - Save/load functionality with nonce security
   - Inline CSS and JavaScript for tabs

3. **`includes/class-meta-handler.php`** - Database operations ✅ COMPLETE

   - JSON storage system for single meta field
   - Meta field save/retrieve with auto-population
   - Data sanitization and validation
   - Default value handling and schema limits
   - Required field validation functions

4. **`includes/class-output.php`** - Frontend output ✅ COMPLETE
   - Meta tags in wp_head (SEO, canonical, robots)
   - Complete Open Graph and Twitter Card implementation
   - JSON-LD schema output for all 4 schema types
   - Document title filtering and priority handling

### ✅ Phase 1 Status: CORE FUNCTIONALITY COMPLETE & TESTED ✅

**Installation**: ✅ Plugin successfully installed and activated
**Admin Interface**: ✅ Meta box displays correctly in post/page editor
**Next Phase**: Testing and refinement

### 📝 File Header Standards (Starting with meta-handler class)

All new PHP files must include standardized headers with:

- **File name**: Exact filename
- **Location**: Full path within plugin structure
- **Version**: Starting at 1.0.0
- **Last Updated**: YYYYMMDD format with readable date
- **Purpose**: Plain English explanation of what the file does
- **Key Functions**: Numbered list of main responsibilities

**Header Template**:

```php
<?php
/**
 * File name: [filename.php]
 * Location: aeo-schema-toolkit/includes/[filename.php]
 * Version: 1.0.0
 * Last Updated: [YYYYMMDD] ([DD MMM YYYY])
 * DESC: [Brief description of file purpose]
 *
 * What this file does:
 * 1. [Primary function]
 * 2. [Secondary function]
 * 3. [Additional functions as needed]
 */

2. **`includes/class-meta-handler.php`** - Database operations

   - JSON storage system
   - Meta field save/retrieve
   - Data sanitization
   - Default value handling

3. **`includes/class-output.php`** - Frontend output
   - Meta tags in wp_head
   - JSON-LD schema output
   - Open Graph tags
   - Twitter Card tags

### 📁 Local Development Structure
aeo-schema-toolkit/                    ← Local development folder
├── aeo-schema-toolkit.php            ← Main file (v4 - active) ✅
├── aeo-schema-toolkit-v3.php         ← Backup with error checking
├── aeo-schema-toolkit-v4.php         ← Backup without error checking
└── includes/
├── class-admin.php               ← Admin interface ✅
├── class-meta-handler.php        ← Database operations ✅
└── class-output.php              ← Frontend output ✅

```

**Note**: Backup files (v3, v4) kept in development directory for version tracking. These get included in ZIP but don't affect functionality since WordPress only loads the main `aeo-schema-toolkit.php` file.

### 📋 Installation Workflow

1. **Create files locally** using VS Code editor
2. **Copy/paste code** into local PHP files
3. **ZIP the entire** `aeo-schema-toolkit/` folder
4. **Upload via WordPress**: `wp-admin` → `Plugins` → `Add New` → `Upload Plugin`
5. **Activate plugin** once all files are complete
6. **Test functionality** on post/page editor

### 🧪 Phase 2: Testing & Validation (CURRENT PHASE)

**Immediate Testing Goals**:

1. **Basic Functionality**: Verify meta box saves/loads data correctly
2. **Frontend Output**: Check meta tags and JSON-LD appear in page source
3. **Schema Validation**: Test all 4 schema types (Article, FAQ, LocalBusiness, Organization)
4. **Cross-browser Testing**: Ensure admin interface works in different browsers
5. **Conflict Testing**: Verify no conflicts with common themes/plugins

**Testing Checklist**:

- [x] Meta box displays on post/page editor
- [x] Tab switching works (SEO, Social, Schema)
- [x] Form data saves when clicking Update/Publish
- [x] Saved data displays when editing post/page again
- [x] Meta tags appear in frontend `<head>` section ✅ **WORKING**
- [x] JSON-LD schema outputs correctly ✅ ARTICLE & ORGANIZATION SCHEMAS WORKING
- [x] Schema selection limit (max 3) enforced ✅ **WORKING**
- [x] Social media tab functionality ✅ **WORKING**
- [ ] FAQ schema not outputting (needs FAQ items)
- [ ] Required field validation works
- [ ] Auto-population from post data functions
- [ ] Character count indicators for title/description ❌ **ATTEMPTED - Rolled back due to v1.0.7 crash**

### 📊 Test Results Log

### 🔧 Critical Fixes Applied

1. **Main Plugin File** (`aeo-schema-toolkit.php`):

   - Fixed class initialization from `new AEO_Schema_Toolkit_Output()` to `AEO_Output::init()`

2. **Meta Handler** (`class-meta-handler.php`):

   - Changed meta key from `_aeo_schema_data` to `_aeo_schema_toolkit_data`

3. **Admin File** (`class-admin.php`):

   - Added JSON encoding: `json_encode($meta_data)` before saving
   - Added JavaScript schema limit enforcement

4. **Output File** (`class-output.php`):
   - Added temporary debug lines (to be removed after testing complete)

#### Test Case 1: Basic Functionality Test

**Date**: 23 JUL 2025  
**Test Post**: AI Overviews blog post  
**URL**: https://silentfreeway.com/blog/ai-overviews-decoupling-clicks-impressions/

**Test Data Used**:

- **Internal Name**: AI Overviews: Overcoming the Great Decoupling of Clicks and Impressions
- **Meta Title**: Google AI Overviews: Why Impressions Soar, Clicks Crash
- **Meta Description**: AI Overviews is reshaping SEO. Learn why impressions spike while clicks stall—and what marketers must do to beat the Great Decoupling.
- **Canonical URL**: https://silentfreeway.com/blog/ai-overviews-decoupling-clicks-impressions/
- **Robots**: No Index = ON, No Follow = OFF
- **Schema**: Article selected
- **Schema**: Article, FAQ, Organization, Local Business selected
- **Facebook/Open Graph Title**: AI Overviews: Why Clicks and Impressions No Longer Tell the Full Story
- **Facebook/Open Graph Description**: Discover how AI-driven search changes the way clicks and impressions are measured. Learn why traditional metrics are losing value and what to track instead.
- **Social Media Image URL**: https://placehold.co/1200x630?text=Hello+World

**Results**:

- ✅ **Admin Interface**: Meta box displays correctly at bottom of editor
- ✅ **Tab Navigation**: All three tabs (SEO, Social, Schema) clickable and functional
- ✅ **Data Persistence**: All form data saves and reloads correctly on re-entry
- ❌ **Frontend Output**: Meta tags NOT rendering in page source (verified with cache clear)
- ❌ **Schema Output**: JSON-LD NOT appearing in page source (verified with cache clear)
- ⚠️ **Social Tab**: Visible but not tested

**Issues Identified**:

### 🐛 Known Issues & Debugging

- Open issues are listed elsewhere in this document.

### 🐛 Resolved Issues

**Issue #1: Frontend Output Not Rendering** ✅ FIXED

- **Problem**: Class name mismatch and data storage format mismatch
- **Solution**: Fixed AEO_Output::init() call and JSON encoding in admin save
- **Status**: Resolved - Meta tags and schema now rendering correctly

**Issue #2: Schema Limit Not Enforced** ✅ FIXED

- **Solution**: Added JavaScript validation to limit selection to 3
- **Status**: Resolved - Frontend enforcement working

### 🔄 Current Issues & Next Steps

**Issue #3: Social Media Tab Untested**

- **Status**: Minor - Functionality unknown
- **Next Test**: Fill out OG tags and verify frontend output

**Issue #4: FAQ Schema Not Outputting**

- **Status**: Expected - FAQ requires question/answer items to be added
- **Next**: Add FAQ item fields to admin interface

**Issue #5: Character Count Indicators**

- **Status**: Feature request - Add to SEO tab
- **Next**: Add JavaScript counters for title (50-60) and description (150-160)

**Debug Mode**: Removed/commented out (previously lines 55-58 in class-output.php)

**Next Steps**:

- Debug `wp_head` hook integration
- Verify `AEO_Output::init()` is being called
- Check for PHP errors in debug log

### 🎯 Immediate Goals

- Create minimal viable interface
- Ensure plugin activates without errors
- Test basic functionality (save/load data)
- Confirm meta box displays correctly

### ⚠️ Known Issues Resolved

- **Plugin Crash**: Fixed by removing dependency error checking from main file
- **Missing Files**: Will be resolved by creating the 3 required includes files
- **File Structure**: Confirmed as compatible with WordPress standards

# AEO Schema Toolkit - Gap Priority List

This document highlights features that are **not included** in the current requirements document or active development plan.

---

## ✅ Missing Features & Priorities

### 1. Schema Auto-Preview

- Ability to preview generated JSON-LD before publishing.
- Inline or modal preview in post editor.

### 2. Schema Templates for Additional Types

- HowTo and Product schema templates for future-proofing.

### 3. FAQ Question/Answer Input UI

- Dynamic fields for adding FAQ pairs in the admin interface.

### 4. Bulk Editing / Import-Export

- Ability to manage SEO/meta fields and schema data in bulk.

### 5. Dynamic OG Fallback Logic

- Automatic generation of OG title and description when custom fields are empty.

### 6. Advanced Schema Types

- Review Schema: Implemented in Phase 1, but needs robust UI.
- HowTo Schema: Planned, no development yet.
- Product Schema: Planned, no development yet.

### 7. Twitter OG Fallback & Image Handling

- Default fallback for Twitter cards and proper image sizing/cropping.

### 8. API/Webhooks for Automation

- External API endpoints and webhook support for automated integrations.

### 9. Podcast Schema (Series & Episode)

- Schema support for podcast series and individual episode pages.

### 10. Schema Markup Preview Window

- Real-time schema preview in the dashboard or inline with post editor.

### 11. Sitemap Generation

- Basic XML sitemap functionality (pages, posts, custom post types).
- Option to include/exclude based on noindex setting.

---

## Suggested Next Steps

- Prioritize Schema Auto-Preview and FAQ input UI in the next development phase.
- Add Podcast Schema and Sitemap Generation as high-value features for Phase 3.
- Consider API/Webhook support for long-term roadmap.

---

_Document Version: 1.1_
_Last Updated: July 23, 2025_
_Project Start: July 22, 2025 20:51 MST_
_Status: Phase 1 Core Foundation - 100% Complete | Phase 2 Testing - 70% Complete_

```
## Schema Implementation Status (28-JUL-2025)

### Working Schemas:
- ✅ Article Schema - Fully functional with all required fields
- ✅ Organization Schema - Basic implementation working

### In Development (feature/add-schema-faq-service branch):
- 🔄 Service Schema - Next priority (simpler implementation)
- 🔄 FAQ Schema - Requires dynamic Q&A field interface

### Future Schema Types (Phase 2):
- AggregateRating Schema - For review/rating display
- Podcast Schema (Series) - For podcast show pages
- Podcast Schema (Episode) - For individual episode pages

### Technical Notes:
- Schema output via JSON-LD confirmed working
- Priority ordering system functioning correctly
- Debug logging removed after successful testing
```
