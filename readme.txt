=== ThemiDev ===
Version: 1.0.0
Requires at least: 6.3
Requires PHP: 8.0
License: GPLv2 or later

Custom theme for ThemiDev: services homepage, tutorial blog with AdSense-ready
ad slots, portfolio and code library. No ACF and no page builder.

== Theme vs plugin ==
The theme only handles presentation. The content types come from the companion
plugin "ThemiDev Core":
  - CPT `snippet`  + taxonomies `snippet_language`, `snippet_category`
    meta: snippet_code, snippet_difficulty, snippet_source_url, snippet_featured
  - CPT `project`  + taxonomy `project_type`
    meta: project_client, project_url, project_tech (comma list), project_year
If the plugin is inactive, the portfolio and snippet sections are hidden and
nothing breaks.

== Setup ==
1. Upload the theme folder to wp-content/themes/ and activate it.
2. Settings → Reading: set a static Homepage and a Posts page (e.g. "Blog").
3. Settings → Permalinks: click Save once (refreshes the CPT URLs).
4. Appearance → Menus: assign menus to "Primary Menu" and "Footer Menu".
5. Appearance → Customize → ThemiDev Options: edit the hero, stats, CTA, footer,
   social links and ads.

== Ads (AdSense) ==
Ad slots appear on single blog posts only:
  - Ad: After Post Title
  - Ad: Inside Content (1)  → after paragraph # (Customizer setting)
  - Ad: Inside Content (2)  → halfway through long posts (10+ paragraphs)
  - Ad: After Post Content
  - Ad: Sidebar (sticky)
To go live:
  a) Customize → ThemiDev Options → Ads: enter your publisher ID (ca-pub-…)
     to load the AdSense script for site verification and Auto Ads.
  b) Tick "Enable ad slots on single blog posts".
  c) Appearance → Widgets: add a "Custom HTML" widget containing your AdSense
     <ins> ad unit code to each "Ad: …" area you want to use.
  d) Upload ads.txt to your site root.
Empty slots are never printed. Space is reserved with min-height to avoid
layout shift. Use the "Disable ads on this post" checkbox in the post editor
sidebar to switch ads off for individual posts.

== Code Library (archive-snippet.php) ==
Live AJAX search, language, category and difficulty filters, sorting
(Newest / Most copied / A-Z), "Load more", grid/list view, a mobile filter
drawer, syntax highlighting and one-click copy.
Without JavaScript it falls back to a normal GET form with pagination.
URL params: ?q=grid&language=css&scat=layout,forms&level=beginner&sort=popular
Every copy is counted in the snippet_copies post meta, which powers the
"Most copied" sort. Each visitor counts once per snippet per 12 hours.
Files: inc/code-library.php, template-parts/cards/card-snippet-library.php,
assets/css/code-library.css, assets/js/code-library.js

== Portfolio (archive-project.php) ==
- Hero: the heading, intro, 4 stats (they count up) and the note under the
  projects are edited in Customize → ThemiDev Options → Portfolio page
- Featured case study: tick "Featured case study" on a project. The newest
  ticked project is used. It shows its key results (Key results field,
  one "value | label" per line), Client, Services and Timeline, and it is kept
  out of the grid below.
- Project type tabs with counts. When all projects fit on one page (24 by
  default) they filter instantly; otherwise they link to the project type pages.
- Cards: the featured image on a soft "Card background colour" frame, type and
  year, the "Headline result" line and the first 3 Tech stack items
- Order: Projects → Quick Edit / Page Attributes → "Order" (lowest first),
  then newest
- Client quote: the testimonial of the featured project (or the newest project
  that has one)
Needs ThemiDev Core 1.2+ for the new project fields.

== Case study (single-project.php) ==
Hero: project type badges (the first is orange), the first Tech stack item and
the year; the title; the excerpt as the lead. Wrap words in *asterisks* to
make them orange, e.g. "into the brand's *best salesperson*". Then the
Visit live site button, the facts row (Client, Industry, Services, Timeline,
Launched) and the featured image on the card background colour.
Results band: the first 4 "Key results" lines. The numbers count up.
Sidebar: "Project info" lines, the Tech stack, Visit live site and "On this page".
Story (the project content). Write it in the block editor:
  - Each section is an H2. To label a section, add a paragraph with the
    "Eyebrow" style right above its H2 (e.g. "Overview", "The challenge").
    Sections are numbered automatically (01 · Overview) and the labels build
    "On this page".
  - List → "Problems" style: the red "what needed to change" cards
  - Columns → "Feature cards" style: numbered cards (an H3 and a paragraph per column)
  - List → "Timeline steps" style: per item, put the time in *italic*,
    the title in **bold**, then the text
  - Shortcodes from ThemiDev Core 1.3 (one item per line):
      [td_palette]Espresso | #3B2A24 ...[/td_palette]
      [td_fonts]Playfair Display | Headings ...[/td_fonts]
      [td_compare]Mobile load time | 4.8s | 1.2s ...[/td_compare]
Gallery: the Project gallery field, with captions from each image's Caption
(or Alt text). Every 3rd image starts a full-width row. Click an image to open
the lightbox (arrow keys, swipe, Esc).
Then the client quote, the next project (in portfolio order, wrapping round),
2 more projects of the same type and the CTA ("your online store" for
e-commerce types).
Needs ThemiDev Core 1.3+.

== Single post / tutorial (single.php) ==
- Hero with the category, title, excerpt as the lead, author and facts
  (Published, Updated, Reading time, Level), plus the cover image
- A sticky share bar beside the article (desktop only)
- "On this page" in the sidebar is built from your H2 headings, highlights the
  section you're reading and has a progress bar. On small screens it becomes a
  fold-out list above the article.
- Code blocks get a language badge, an optional file name, a copy button and
  syntax highlighting. To set them, go to Code block → Advanced →
  Additional CSS class and enter e.g.  language-css file-style.css
  (the language is guessed when no class is set)
- Block styles in the editor: Tip and Watch out (Group), Summary box (Group,
  the first heading or paragraph becomes its title), Checklist (List) and
  Lead (Paragraph). The first paragraph is always shown as the lead.
- Post sidebar box "ThemiDev Display Options": Tutorial level, Related snippet
  ID (shows a "Get the code" box), Hide featured image and Disable ads
- Below the article: tags, share buttons, author box (Users → Profile: bio and
  website, plus the socials from the Customizer), previous/next tutorial,
  comments and "Keep learning"
- Ads use the existing slots: After Post Title (under the cover), Inside
  Content 1 and 2 (added automatically), After Post Content and Sidebar

== Blog / Tutorials (index.php) ==
- Hero with search (?q=) that stays inside the current page (blog, category or tag)
- Featured "Editor's pick": your newest sticky post (Posts → Edit → "Stick to the
  top of the blog"). Without a sticky post, the newest post is used. It shows on
  page 1 only and is kept out of the grid.
- Topic tabs (the 7 biggest categories, with counts), tutorial cards and numbered pages
- Tabs, pages, topics, tags and the search update in place without a full page
  reload, but they are still real links, so they work without JS and for SEO
- "Most popular" ranks posts by real views. Views are counted on single posts,
  once per visitor per 6 hours; bots and logged-in editors are not counted.
- Newsletter box: Customize → ThemiDev Options → Newsletter. Paste your
  provider's form action URL. The box is hidden while it is empty.
- Ad slots: "Ad: Blog List – Below Posts" and "Ad: Blog List – Sidebar"
- Featured images look best at 3:2 (e.g. 1200×800)

== Single snippet (single-snippet.php) ==
- Code panel with file tabs: the main code, an optional demo "index.html" tab,
  and a live "Result" preview with a width slider. The preview runs in a
  sandboxed iframe, so snippet code can't reach the main page.
- Copy, download and line-wrap buttons, plus line numbers and syntax highlighting
- A table of contents built from the H2 headings in the snippet content
- A "Was this helpful?" vote, share buttons, previous/next snippet links,
  related snippets, and native threaded comments (comments-snippet.php)
- Ad slots: "Ad: Snippet – Below Code" and "Ad: Snippet – Sidebar".
  Admins see a placeholder while a slot is empty.
- In the editor, give a Group or Quote block the "Tip" style to get the orange tip box
Fields used (ThemiDev Core 1.1+): snippet_filename, snippet_license,
snippet_demo_html, snippet_preview

== Filters ==
themidev_front_sections : reorder or remove homepage sections
themidev_services       : edit the homepage services list
themidev_ads_enabled    : programmatically disable ads on a request
themidev_clib_popular_terms : "Popular:" search chips on the Code Library
themidev_clib_lang_colors   : language colour map (slug => hex)
themidev_clib_per_page      : snippets per page / load-more batch (default 12)
themidev_clib_query_args    : modify the Code Library WP_Query args
themidev_snip_filenames     : default file name per language (slug => name)
themidev_snip_preview_doc   : modify the live preview HTML document
themidev_blog_featured_id   : choose a different featured post ID
themidev_author_role        : text under the author name (default "Web developer")
themidev_article_author_links : links shown in the post author box
themidev_pf_featured_id     : choose the featured case study
themidev_pf_per_page        : projects per page (default 24)
themidev_defaults           : add or change Customizer defaults

== Template map ==
front-page.php            Homepage (sections in template-parts/sections)
index.php                 Tutorials listing (blog page, category, tag, author, date)
home.php / archive.php    Load index.php
single.php                Blog post + ad slots + related posts
archive-snippet.php       Code Library (also used by the snippet taxonomy archives)
single-snippet.php        Snippet with copy button
archive-project.php       Portfolio (also used by project_type)
single-project.php        Case study
page.php / template-full-width.php / search.php / 404.php
