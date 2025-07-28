# AEO Schema Toolkit Plugin – Debug & Refactor Summary

## Current Situation

- Plugin consists of four main files:

  - aeo-schema-toolkit.php (main)
  - class-admin.php
  - includes/class-meta-handler.php
  - includes/class-output.php

- Core functionality: SEO meta fields, social meta, schema selection, and future advanced SEO features.

## Key Points Discussed

### Meta Data Storage

- **WordPress-native approach:** Store meta data as PHP arrays in post meta; WordPress handles serialization.
- **JSON approach:** Only use json_encode() when outputting schema as JSON-LD or sending data to JavaScript for previews.
- **Recommendation:**
  - Store as arrays in the DB for all meta fields.
  - Use json_encode() only for schema preview/output or JS needs.

### Plugin File Review

- **Main file:** Structure and singleton pattern are solid.
- **Admin class:**

  - Good security and hooks.
  - UI/UX for meta box is functional.
  - **Issue:** Previously, meta data was saved as JSON but not decoded on load.
    - **Fix:** Store as array, decode only when needed for JS/schema.

- **Output class:**
  - Static methods, good use of hooks.
  - Relies on meta handler for data
- **Meta handler:** Not yet reviewed (pending upload).

### Portability

- **PHP/WordPress:** Arrays are best for backend logic.
- **JS/headless/other CMS:** JSON is universal; revisit if porting.

  ### Next Steps

  - Refactor code to store meta as arrays, not JSON.
  - Only use JSON for schema preview/output.
  - Review and clean up each file, starting with class-admin.php.

  ## Roadmap/Blueprint File

  - If your existing Markdown file covers the roadmap, features, and structure—even if some details are outdated—it’s **very valuable** for:
    -Keeping track of planned features.
    -Understanding intended architecture.
    -Prioritizing refactor and bug fixes.

  - **Recommendation:**
    - Keep your roadmap file updated as you refactor.
    - Use it as a reference for future development and for communicating with collaborators.

## SESSION NOTES 25-JUL-2025

### Does anything in aeo-schema-toolkit.php need to change?

- Your aeo-schema-toolkit.php file is well-structured and follows WordPress plugin best practices. Here’s a quick review and recommendations:

✅ What Looks Good

- **Security:** Blocks direct access with if (!defined('WPINC')) { die; }.
- **Constants:** Plugin paths and URLs are defined for easy reference.
- **Singleton Pattern:** Ensures only one instance of the main class.
- **Hooks:**
  -plugins_loaded for initialization
  -register_activation_hook and register_deactivation_hook

- **Dependency Loading:** Uses require_once for includes.
- **Separation of Concerns:** Admin and frontend logic are separated.
- **No closing PHP tag:** Good practice.

**⚠️ Minor Suggestions**

-**Class Autoloading:** For larger plugins, consider using an autoloader (not required for your current structure).

-**Namespace:** If you expand the plugin, consider adding a namespace to avoid class/function name collisions.

-**Version Constant:** The version in the constant (2.0.0) doesn’t match the header (1.0.6).
Make sure these are in sync for clarity.

# **TO DO LIST**

Addressing Step 2: Migration/Check for Old JSON Data
If you previously saved meta data as JSON, you may have some posts with \_aeo_schema_toolkit_data stored as a JSON string instead of a PHP array.
To handle this, you can add a one-time check when loading the meta data:

#

## SESSION NOTES 25-JUL-2025

<p>Functional Testing Results<p>

- SEO Basic tab: Working as expected.
- Social Media tab: Working as expected.

- Schema tab: Not yet functional (next area to focus on).

## Next Steps

- Begin review and refactor of Schema tab functionality.
- Ensure schema data is saved, loaded, and output correctly.
- Test schema preview and JSON-LD output.

- Tip:
  Add a note that the codebase is now refactored for WordPress-native array storage, and all future schema work should use this structure.
