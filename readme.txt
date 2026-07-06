=== Somali Skill Development Institution (SSDI) ===
Contributors: ssdi, talentacademy
Requires at least: 6.0
Tested up to: 6.6
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A custom WordPress theme built for the Somali Skill Development
Institution — an education and professional training institution
offering Digital Skills, Business Skills, and Health Skills programs
in Mogadishu, Somalia.

== Installation ==

1.  In wp-admin, go to Appearance → Themes → Add New → Upload Theme.
2.  Choose the `somali-skill-institute.zip` file and click Install Now.
3.  Click Activate.
4.  Sample content (3 programs, sample courses, instructors, a success
    story, and skill-category terms) is created automatically the
    first time you activate the theme, so the site is never empty.

== Required First Steps After Activation ==

1.  **Set the homepage.**
    Go to Settings → Reading → "Your homepage displays" → select
    "A static page" → set Homepage to a new page (any title works —
    `front-page.php` renders automatically regardless of which page
    is chosen, because WordPress treats it as a true front page).

2.  **Create the 8 inner pages** (Pages → Add New) and assign each
    one's Page Attributes → Template as follows:

    | Page Title       | Template (Page Attributes → Template)        | Suggested Slug   |
    |-------------------|------------------------------------------------|-------------------|
    | About             | SSDI - About Page                              | /about/           |
    | Programs          | SSDI - Programs Hub Page                       | /programs/        |
    | Courses           | SSDI - Courses Page                            | /courses/         |
    | Instructors       | SSDI - Instructors Page                        | /instructors/     |
    | Success Stories   | SSDI - Success Stories Page                    | /success-stories/ |
    | Blog              | SSDI - Blog & Resources Page                   | /blog/            |
    | Gallery           | SSDI - Gallery Page                            | /gallery/         |
    | Contact           | SSDI - Contact Page                            | /contact/         |

    Slugs matter: the header/footer navigation and several internal
    links assume exactly these slugs (e.g. `home_url('/courses/')`).
    If you use different slugs, update the links in
    `template-parts/header/site-header.php`,
    `template-parts/footer/site-footer.php`, and `functions.php`
    (`ssdi_fallback_primary_menu()`) to match.

3.  **Set the Blog page.** Go to Settings → Reading → "Posts page" →
    select your Blog page. This lets normal Posts paginate correctly
    underneath the SSDI - Blog & Resources Page template.

4.  **Build the navigation menu.** Go to Appearance → Menus, create a
    menu named "Primary", add all 9 pages (Home + the 8 above) in
    order, and assign it to the "Primary Navigation" location. To get
    the Programs dropdown with colored dots, add the 3 individual
    Program posts as sub-items under "Programs" and give each menu
    item a CSS class of `dot-digital`, `dot-business`, or
    `dot-health` (Screen Options → CSS Classes must be enabled in the
    menu editor).

    If you skip this step, the theme falls back to a hard-coded menu
    matching the table above, so the site still works — it just won't
    be editable from Appearance → Menus until you build it.

5.  **Set your logo.** Appearance → Customize → Site Identity →
    Logo. If skipped, the theme uses its built-in SVG mark.

6.  **Fill in contact details.** Appearance → Customize →
    "SSDI — Contact Information" and "SSDI — Social Links" panels.
    These control the topbar, footer, Contact page, and WhatsApp
    floating button everywhere on the site.

7.  **Set homepage stats.** Appearance → Customize →
    "SSDI — Homepage Statistics" to edit the animated counters
    (graduates certified, employment rate, courses offered, partners).

== Content Types (Custom Post Types) ==

The theme registers five custom post types, each with its own
admin menu item:

* **Programs** (Digital Skills / Business Skills / Health Skills) —
  edit Program Details (color key, icon, duration, outcomes) in the
  meta box below the content editor.
* **Courses** — edit Course Details (price, duration, enrolled count,
  instructor). Assign a Skill Category (Digital/Business/Health) in
  the right-hand panel so the course shows the correct color and
  filters correctly on the Courses page.
* **Instructors** — edit Instructor Details (role, expertise tags,
  LinkedIn, email). Set a Featured Image for a real photo, or the
  theme shows the instructor's initials instead.
* **Success Stories** — edit Success Story Details (graduate name,
  role/cohort label, program). Write the testimonial body in the
  main content editor.
* **Gallery Items** — set a Featured Image and assign a Skill
  Category to control filtering on the Gallery page.

Form submissions (Enrollment, Contact, Newsletter) are saved
privately under **Form Submissions** in the admin sidebar, and also
emailed to the address set in Customizer → Contact Information.

== Elementor Compatibility ==

This theme works standalone with no plugins required. If Elementor
or Elementor Pro is later installed:

* The "SSDI - Full Width (Elementor Canvas)" page template is
  available for pages you want to build entirely with Elementor.
* If Elementor Pro's Theme Builder is used to create Header or
  Footer templates and assign them to "Entire Site", this theme
  automatically steps aside and lets Elementor render those instead
  (see the guard at the top of `template-parts/header/site-header.php`
  and `template-parts/footer/site-footer.php`).
* The theme's CSS custom properties and `.btn` / `.card` / `.tag`
  utility classes remain available inside Elementor's HTML widget if
  you want to match hand-built sections to the rest of the site.

== Changelog ==

= 1.0.0 =
* Initial release.
