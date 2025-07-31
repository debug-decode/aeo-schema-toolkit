# AEO Schema Toolkit WordPress Plugin - Complete Requirements Document

## Project Overview

**Plugin Name**: AEO Schema Toolkit  
**Purpose**: Swiss army knife for on-site AEO/SEO tasks with advanced schema markup capabilities  
**Target**: WordPress block themes with classic theme support  
**Decision**: Complete rebuild (existing plugin compromised during schema addition attempts)

---

## Core Features (✅ Confirmed)

### Basic SEO Controls

- Meta Title Field (with character count indicator - planned)
- Meta Description Field (with character count indicator - planned)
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

1. **Article Schema**: ✅ WORKING - Title, description, author, date, featured image
2. **FAQ Schema**: 🔄 IN DEVELOPMENT - Question/answer pairs from custom fields (needs UI)
3. **LocalBusiness Schema**: Not started - Address, hours, contact, services
4. **Organization Schema**: ✅ WORKING - Name, logo, contact, social profiles
5. **Service Schema**: ✅ WORKING - Service descriptions, areas served
6. **Review Schema**: Not started - Rating, review body, author, item reviewed

### Phase 2 (Future)

- **HowTo Schema**: Step-by-step instructions
- **Product Schema**: E-commerce integration
- **AggregateRating Schema**: For review/rating display
- **Podcast Schema (Series)**: For podcast show pages
- **Podcast Schema (Episode)**: For individual episode pages

---

## Technical Architecture

### Database Strategy

- **Array Storage**: All schema data stored as PHP array in single meta field
- **JSON Output**: Only used for schema JSON-LD output, not storage
- **Migration Support**: Handles legacy JSON-stored data automatically
- **Performance**: Single row per post prevents meta table bloat

### Admin Interface

- **Location**: Bottom of post/page editor (below content)
- **Layout**: Single meta box with tabbed interface
  - Tab 1: SEO Basics (title, description, canonical, robots)
  - Tab 2: Social Media (OG tags, Twitter cards)
  - Tab 3: Schema Markup (schema type selection and preview - in development)
- **Compatibility**: Works in both classic and block editors
- **Responsive**: 3-column checkbox layout for schema selection

### Field Management

- **Auto-population**: Schema fields pull from post data when empty
- **Conditional Display**: Only show fields relevant to selected schemas (planned)
- **Required Field Indicators**: Red star system based on Schema.org specifications (planned)
- **Basic Validation**: URL format, email format, phone patterns, numeric fields

### Schema Processing

- **Priority System**: Fixed order (Article > FAQ > Organization > LocalBusiness > Service)
- **Global Defaults**: Organization data can be reused across pages
- **Per-page Overrides**: Pre-populated fields with edit capability
- **Output Hook**: `wp_head` priority 99 for JSON-LD output

---

## Current Implementation Status

### ✅ Working Features

1. **SEO Basics Tab**
   - Meta title (custom or auto from post title)
   - Meta description (custom or auto from excerpt)
   - Canonical URL (custom or auto from permalink)
   - Robots controls (noindex/nofollow toggles)

2. **Social Media Tab**
   - Open Graph title, description, image
   - Twitter Card support (uses OG as fallback)
   - Auto-populate from SEO fields when empty

3. **Schema Markup Tab**
   - Schema selection (max 3 enforced via JavaScript)
   - Article schema with auto-population
   - Organization schema with basic fields
   - Service schema with auto-population
   - Schema preview button (UI complete, functionality in progress)

### 🔄 In Development

1. **FAQ Schema UI**
   - Need dynamic add/remove question/answer fields
   - JavaScript for field management
   - Save/load functionality for FAQ items array

2. **Schema Preview**
   - Button and textarea UI complete
   - Need to implement actual preview generation
   - Option 1 approach (simple preview in textarea)

### ❌ Not Started

1. **Character Count Indicators**
   - Attempted in v1.0.7 but caused crashes
   - Needs careful re-implementation

2. **Schema Field UI**
   - Input fields for schema-specific data
   - Conditional display based on selection
   - Field validation

3. **LocalBusiness Schema**
   - Full address fields
   - Operating hours
   - Contact information

4. **Review Schema**
   - Rating system
   - Review text
   - Item being reviewed

---

## File Structure

```
aeo-schema-toolkit/
├── aeo-schema-toolkit.php (Main plugin file)
├── includes/
│   ├── class-admin.php (Admin interface)
│   ├── class-meta-handler.php (Database operations)
│   └── class-output.php (Frontend output)
├── assets/ (planned)
│   ├── css/admin.css
│   └── js/admin.js
└── languages/ (planned)
```

## Versioning

- Version tracked in main plugin file header only
- Git tags for releases (v2.0.0, v2.1.0, etc.)
- Current version: 2.1.0 (added schema generation and service schema)
- See GitHub releases for version history

### Key Technical Decisions

1. **Data Storage**: Using WordPress native array serialization instead of JSON
2. **No External Dependencies**: All functionality self-contained
3. **Hooks Priority**: Meta tags at priority 1, JSON-LD at priority 99
4. **Security**: Nonce verification, capability checks, data sanitization

---

## Testing & Validation

### ✅ Completed Tests

- [x] Meta box displays on post/page editor
- [x] Tab switching works (SEO, Social, Schema)
- [x] Form data saves when clicking Update/Publish
- [x] Saved data displays when editing post/page again
- [x] Meta tags appear in frontend `<head>` section
- [x] JSON-LD schema outputs correctly (Article, Organization, Service)
- [x] Schema selection limit (max 3) enforced
- [x] Social media tab functionality
- [x] Data migration from JSON to array format

### 📋 Pending Tests

- [ ] FAQ schema output (waiting for UI implementation)
- [ ] Schema preview functionality
- [ ] Required field validation
- [ ] Character count indicators
- [ ] LocalBusiness schema
- [ ] Review schema

---

## Known Issues & Solutions

### Resolved Issues

1. **Frontend Output Not Rendering** ✅ FIXED
   - Problem: Class name mismatch and data storage format
   - Solution: Fixed initialization and data format consistency

2. **Schema Limit Not Enforced** ✅ FIXED
   - Solution: JavaScript validation prevents selecting >3 schemas

3. **Data Loss on Update** ✅ FIXED
   - Problem: Blank form when JSON/array mismatch
   - Solution: Migration logic handles both formats

### Current Limitations

1. **No Schema Field UI**: Users can't customize schema data yet
2. **FAQ Schema Non-functional**: Needs dynamic field interface
3. **No Validation**: Fields accept any input without checks
4. **No Bulk Edit**: Per-post editing only

---

## Next Development Steps

### Immediate Priority (Character Count Indicators)

1. Add character counters to Meta Title (50-60 chars)
2. Add character counters to Meta Description (150-160 chars)
3. Add character counters to OG Title (60-90 chars)
4. Add character counters to OG Description (200-300 chars)
5. Color coding: green (optimal), yellow (warning), red (too long/short)

### Schema Preview

1. Implement preview generation logic
2. Format JSON for display
3. Add copy-to-clipboard functionality
4. Test with various schema combinations

### Future Enhancements

1. Schema-specific input fields
2. Field validation and error messages
3. Character count indicators (retry carefully)
4. Bulk edit functionality
5. Import/export capability

---

## Development Notes

### Branch Strategy
- `main`: Stable releases
- `feature/add-schema-faq-service`: Current development branch
- Create new branches for major features

### Testing Protocol
1. Test on local development
2. Test on staging site
3. Clear all caches before testing
4. Verify in multiple browsers

### Debug Mode
- WP_DEBUG enabled for development
- Error logging to debug.log
- Remove debug statements before release

---

_Document Version: 2.1_  
_Last Updated: July 28, 2025_  
_Current Release: v2.1.0_  
_Project Start: July 22, 2025 20:51 MST_  
_Status: Phase 1 Core - 80% Complete | Phase 2 Testing - 40% Complete_
