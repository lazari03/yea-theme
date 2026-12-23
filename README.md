# YEA WordPress theme

A compact liquid-glass block theme for Young Entrepreneurs Albania and YEA! Academy: reusable page patterns, a sector mega menu, article layouts, partner logos and form styling. Version 2.0.0.

## Install and update

1. Back up the current theme folder and WordPress database. Keep uploads and plugin settings.
2. Upload the theme folder to `wp-content/themes/` and activate it in Appearance → Themes. For an existing installation, replace the files in its existing theme folder.
3. Set the homepage and posts page under Settings → Reading. Set your logo, colors and site details through the WordPress editor/Customizer options available on your installation.
4. Review desktop and phone layouts, then clear any page/CDN caches.

Production needs WordPress with the block editor and a supported PHP version. Node is needed only for development checks. Contact Form 7 and WPForms are optional plugins, not bundled dependencies. Starter patterns contain sample copy: replace it for your organization. Existing saved templates and published content are never reset by a theme update.

## Pages and components

Use Appearance → Editor for templates/header/footer, and the page editor for page content. Insert the theme patterns from the block inserter; they are editable native blocks. The default Page template has a title hero. Use the builder template for pages that supply their own hero. Single Post keeps featured images separate from images embedded in the article.

### Design system and styling

All front-end styling is one stylesheet built with Tailwind CSS v4:

- `src/css/tokens.css` holds the design tokens (brand scale, ink/muted, radii, glass surfaces, shadows) and the self-hosted Inter font. Change a token here and the whole site follows.
- `src/css/*.css` holds the components: header and mega menu, footer, buttons, homepage patterns, editorial content, blog, forms, programme directory, Academy and the remaining patterns.
- `npm run build:css` compiles everything into `assets/css/app.css`, which is committed and deployed. CI fails if the built file is out of date.
- Tailwind utilities are available in templates and patterns with the `tw:` prefix (for example `tw:grid tw:md:grid-cols-3 tw:gap-4`). The prefix keeps them from clashing with WordPress classes such as `container` or `size-full`.
- Liquid glass surfaces use the `--glass-*` tokens. Menus that open from the header blur the page because the header's own glass sits on a pseudo-element.
- Motion is limited to short hover transitions and respects `prefers-reduced-motion`; `prefers-reduced-transparency` switches glass to solid surfaces.

Scripts load only where needed: `js/navigation.js` (menu) everywhere, `js/editorial.js` on single posts and pages, the directory and award scripts on their templates. Contact Form 7 assets load only on pages that contain a form. The award portal keeps its own stylesheet in `assets/css/components/award-portal.css`.

### Navigation

Edit the Navigation block in the header. Add real page links and put related pages underneath their parent. The parent remains a working link. Mobile navigation displays groups and their destinations together, scrolls within the viewport, traps keyboard focus while open and closes with Escape. It does not copy signup buttons into the menu. Home is an editor-controlled label.

Saved header overrides take precedence over pattern files. To remove an old CTA on an existing site, remove its Buttons group in the saved header; updating the theme alone cannot overwrite it.

### Partner logos

Insert **YEA Logo Wall**, replace its Image blocks with Media Library uploads, and add/remove cards in the editor. The outer group uses `logo-wall-grid`; each card uses `logo-wall-card`. Partner names, links and image IDs belong to content, not PHP arrays.

Original uploads are unchanged. The editor and frontend show each complete image using proportional contain sizing, with no server-generated cropping windows or GD/DOM dependency. Logos fit within each card on desktop and mobile. Older cached optical wrappers are displayed without clipping. For artwork with large empty margins, prepare a tightly bounded upload in the Media Library; use contrasting variants for white marks.

Optional wrapper CSS variables: `--partner-column-min`, `--partner-logo-size`, `--partner-card-height`, `--partner-gap`. Use normal Image blocks for photos outside this component.

### Blog and news

Open the **Blog Home** template, select its Query Loop in List View, and use a custom query (`Inherit query` off). Select the desired categories or tags under Filters, set order and posts per page, and keep Pagination blocks underneath Post Template. Leave the maximum page count unlimited (`pages: 0`) to expose every matching post.

Term selections are saved by WordPress in the template. The theme does not hardcode taxonomy names, IDs or URLs. Newly published matching posts appear automatically; changing selected terms changes the feed. Keep archive/search queries inherited so those templates respect the current archive or search.

### Forms

Insert a Contact Form 7 or WPForms block/shortcode provided by the plugin. Configure fields, required rules, email, spam protection and integrations in that plugin. Theme styling does not change submissions or existing integration mappings.

CF7 supports ordinary paragraphs and custom layouts. For optional responsive columns, use:

```html
<div class="form-grid">
  <p><label>Name [text* your-name]</label></p>
  <p><label>Email [email* your-email]</label></p>
  <p class="form-full-width"><label>Message [textarea your-message]</label></p>
</div>
<div class="form-actions">[submit "Send"]</div>
```

Keep each checkbox/radio label associated with its input. Use the plugin's `use_label_element` option for CF7 choices. Never rename an existing field without checking its mail template and external integration mappings.

### Tables and images

Insert WordPress's Table block with a header row and optional caption. Wide tables scroll inside their own wrapper on phones. Article Image blocks retain their selected size/proportions; set crops intentionally in the editor. The logo wall's sizing rules do not apply to article or featured images.

## Development and validation

```sh
npm ci --ignore-scripts
npm run build:css
npm test
find . -name '*.php' -not -path './node_modules/*' -print0 | xargs -0 -n1 php -l
```

For real rendered WordPress markup, set `YEA_RENDERED_HTML=/absolute/path/homepage.html` before `npm test`. For browser geometry and screenshots, install Playwright/Chromium in development and run:

```sh
YEA_RENDERED_HTML=/absolute/path/homepage.html \
YEA_PREVIEW_ROOT=/absolute/path/isolated-wordpress \
YEA_CHROMIUM=/absolute/path/chrome-headless-shell \
npm run test:browser
```

`YEA_CHROMIUM` is optional when Playwright's browser is installed. Optional `YEA_ASSET_CACHE` is a JSON URL map to `{file,mime}` cached assets; `YEA_FONT_CSS` is cached font CSS; `YEA_SCREENSHOTS` sets the output folder. The browser checks 12 widths (320–1440px), navigation/focus/no-JS behavior, header spacing, overflow, image proportions, forms and tables. It never submits a form. Set `YEA_ASSERT_PARTNER_ASSETS=1` when testing with real cached partner images.

For an offline regression using eight varied logo fixtures, lazy loading, old cached wrappers and JavaScript on/off at 12 widths, run `YEA_CHROMIUM=/path/to/chromium node tests/logo-visibility.cjs` with Playwright available in development. It checks layout and visibility; it does not establish that production assets load.

An additional test creates temporary posts/categories and removes them afterward. Run **only against an isolated database**:

```sh
WP_TEST_ROOT=/absolute/path/isolated-wordpress WP_TEST_ISOLATED=1 php tests/wordpress-integration.php
```

It verifies category unions, pagination beyond the first page, changing editor filters, and isolation of article images from logo processing. Tests are not a substitute for reviewing screenshots and actual saved templates/plugin markup.

## Release and rollback

Non-main branches and PRs validate without deploying. Main pushes validate PHP/JS/CSS/navigation before strict FTPS deployment. Configure `FTP_SERVER`, `FTP_USERNAME`, `FTP_PASSWORD` as GitHub repository secrets; the FTP account must be scoped to the intended theme folder. Tests, development dependencies and documentation are excluded from uploads.

Review `progress.md` for the release checklist. Restore the previous theme folder to roll back code, and use WordPress revisions/backups to restore any separately edited header, menu or template. Do not reset all Site Editor overrides during an update.

### Award submission portal

Assign the **YEA Award Submission Portal** template to registration/upload pages and wrap their content in `award-portal`. The portal stylesheet is shared with the editor. Native page content supplies the title, sidebar and navigation; existing CF7 and WPForms blocks supply the forms. No accounts or local-storage drafts are created.

CF7 registration can opt into steps with a `.yea-award-form` wrapper and `.award-step` fieldsets, each with a unique `id`, `data-step-title`, and legend. Without enhancement all sections stay visible. The script checks required fields before advancing, preserves entered values while navigating, reveals CF7 server errors in their section, and shows `.award-success` only on `wpcf7mailsent`. CF7 still owns transport, validation and integrations; WPForms still owns project file uploads. Field names, file restrictions and integration mappings belong to form configuration, never the theme.

The unified Award application includes document upload in its last CF7 step. The administrator-only `yea/v1/award-form/{id}` configuration endpoint reads the already configured Notion database schema and saves form markup without running the add-on's legacy editor hook that clears mappings on JSON saves. Explicit `field_properties` can reuse or add independent compatible properties; existing types and records are never rewritten. The existing Notion add-on saves application properties and the PDF link to one new record. Legacy entry pages can redirect to a canonical application through the editable integer `yea_award_portal_target` page meta.

### Registration codes and delayed project delivery

Registration is a four-step CF7 form. A server-generated 96-bit registration code is saved to the configured Notion record and shown in the confirmation, with a download action and a coordinator email template. Only a confirmed Notion record can produce a code receipt. A mail error never discards an already saved code.

Use **Settings → YEA Award Portal → Open project delivery** to open or close the separate `[yea_award_delivery]` page. Delivery is closed by default. A valid registration code resolves exactly one project and grants a 30-minute upload session; only the project title is returned. Codes and session tokens are not stored in browser storage or URLs. Treat the registration code as private access to project delivery.

Delivery accepts at most two PDF/PPT/PPTX files, 20 MB each, checked on the server. Files are uploaded to Notion's native file service and attached to the existing record in a dated delivery section. Earlier deliveries remain in the record. A server lock and receipt check protect retries within the same session. Closing the switch also blocks already unlocked sessions. No account or password is created.

Local backend checks: `php tests/award-delivery.php`. The administrator-only workflow diagnostic creates a marked temporary Notion registration, verifies code lookup and native PDF/PowerPoint attachments, and archives the test record. It sends no form or confirmation emails.

## Search

The header icon opens a full-screen search (`js/search.js`, `src/css/search.css`). It filters an index from `GET /wp-json/yea/v1/search-index?lang=sq|en|de`, built by `inc/search.php` from published pages and posts in that language, plus the documents and guides in the YEA! Wiki (`search.json` in `YEA-Codecademy/dev.yea.al`). Authors, attachments and other post types are not included. The `/?s=` page uses the same index.

The index refreshes when a page, post, menu or translation changes, and checks the wiki every 6 hours. Use the `yea_search_keywords` filter to add search words to a page and `yea_search_excluded_slugs` to hide one.
