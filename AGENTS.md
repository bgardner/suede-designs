# AGENTS.md

This is a Suede design: a WordPress child theme that supplies only what differs from its parent, [Suede](https://github.com/bgardner/suede). Your job is to give the user a working copy of its demo, unless they ask for something else.

## Build the demo

1. Work locally or on staging. Get the user's approval before changing a live site or replacing existing content.
2. Install Suede from WordPress.org, then install and activate this theme as it is. Don't rename or redesign anything.
3. Follow the numbered steps in `SETUP.md`, then add what `demo/README.md` lists. Use WP-CLI or the REST API where available. Set permalinks to Post name. Remove the sample post and page only on a new site.
4. Insert patterns as editable blocks, not as `wp:pattern` references. For a Home page pattern, replace `suede-example` with this theme's slug to get the content to save:

   ```php
   serialize_blocks( resolve_pattern_blocks( parse_blocks( '<!-- wp:pattern {"slug":"suede-example/home"} /-->' ) ) )
   ```

   The No Title template's slug is `no-title`. Pass content through `wp_slash()` when saving with `wp_insert_post()`.

5. If the demo has a menu, create it as a `wp_navigation` post. The header uses the newest one. Leave existing menus in place.
6. Compare the result with the demo at 390, 768, and 1440 pixels wide. Use reduced motion and scroll the full page before taking screenshots, because sections fade in and images load late. Open the pages in the editor and confirm no block shows an error.
7. Tell the user where to see it, what differs from the demo, and what you didn't test.

Don't add plugins without asking.

## Make it theirs

Only when the user asks. The theme never receives updates, so edit it directly. Never edit Suede.

- Read `DESIGN.md` for what to keep and what can change. It overrides Suede's `DESIGN.md`. For theme code, follow Design tokens, Development, and Page implementation in Suede's `AGENTS.md`.
- Inherit from Suede. WordPress replaces preset lists rather than merging them, so a changed list must include every Suede preset still in use.
- Ask for their photographs first. Credit openly licensed images on the site when the license requires it.
- Never invent facts, people, or quotations. Mark missing details as placeholders.
- Edits to a pattern don't reach pages that already use it. Edit the page too.
- After adding or renaming a pattern file, run `wp eval 'wp_get_theme()->delete_pattern_cache();'`.
- Pages store image addresses in full. Run a search and replace after moving the site or renaming the theme.
