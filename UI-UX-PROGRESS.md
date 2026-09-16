# UI/UX Audit & Fix Progress

Last updated: 2026-09-16 (end of day)
Status: **Tier 1–4 all done.** Newsletter audited + fixed; weekly digest mailer built. Verification at handoff: controllers lint clean, all Blade templates compile (`php artisan view:cache`), `npm run build` succeeds, smoke 200 on `/`, `/search?q=…`, `/register`, `/contact`, `/admin`; bulk POST endpoints correctly reject unauthenticated/untokened requests (419).

---

## ✅ Completed (2026-09-16) — Newsletter audit + digest mailer

Newsletter fixes found by live testing (curl against artisan serve, DB assertions via tinker):
- **Bulk endpoints were 500ing after the action ran** — `back()->withQueryString()->with(...)` is an invalid chain (RedirectResponse has no `withQueryString()`; falls into `__call` → crash). Fixed in Admin\NewsletterSubscriberController::bulk + Admin\ArticleController::bulk; `back()` preserves the query string anyway. Re-tested: 302 + flash + correct DB state.
- **Admin articles list was 500** — `@foreach`+`@empty` (must be `@forelse`); view:cache compiles don't execute, so it only failed at render.
- **Bengali validation messages** on subscribe (was English leaking into the red banner); **`throttle:10,1`** on the subscribe route (was unthrottled).
- **Signed one-click unsubscribe** — `GET /newsletter/unsubscribe/{subscriber}` (signed middleware, idempotent) + `newsletter/unsubscribed.blade.php` with re-subscribe button. Tested: valid sig → 200 + flips active=false/unsubscribed_at; tampered → 403; unsigned → 403.
- **`MAIL_SCHEME=ssl` → `smtps` in .env** — Symfony rejects `ssl://`; ANY mail send (incl. password resets!) would have crashed. Never verified until now: send a forgot-password email against the real SMTP once convenient.

Weekly digest (the feature the form promised but never had):
- `App\Mail\WeeklyDigest` mailable (Bengali subject, signed unsubscribe link per subscriber)
- `emails/weekly-digest.blade.php` — table/inline-CSS email template, 10 story cards, dark footer
- `newsletter:send-digest` command — last-7-days published articles ranked by `withCount('pageViews')`, queued sends, per-subscriber failure isolation, `--dry-run`
- Scheduled Fridays 18:00 Asia/Dhaka in `bootstrap/app.php` (`withoutOverlapping`)
- Deploy needs: a queue worker (`php artisan queue:work` under supervisor) or sync driver.
- NOT yet verified against live SMTP credentials (real send test pending).

---

Verification state when left off: all Blade templates compile (`php artisan view:cache`), `npm run build` succeeds, smoke requests `/`, `/search?q=…`, `/login`, `/register`, `/forgot-password`, `/contact`, `/archive`, `/admin` → 200 (auth pages 302 as expected).

---

## ✅ Completed (2026-09-16) — Tier 2 + Tier 3

Tier 2:
1. **Label for/id pairs** — all ~30 frontend + admin/staff forms (register 9, profile/edit, dashboard post form, contact, admin articles/users/categories/staff/ads/archive/settings(30)/login/pages/media, staff create|edit). Filter/search inputs without visible labels got Bengali aria-labels.
2. **Inline validation errors** — `@error` paragraphs everywhere; Tailwind `border-red-500` on frontend forms. NOTE: admin error borders deliberately skipped — `.admin-input` is unlayered in app.css and beats Tailwind's layered utilities (cascade).
3. **Double-submit guard** — global handler in `resources/js/app.js` for `form[method=POST]` (covers @method PUT/DELETE); validates first, guards all submit buttons, restores on bfcache `pageshow`. Opt-out via `data-no-guard`.
4. **Register password toggles** — show/hide on both password fields (login pattern, distinct ids).
5. **Popup ad a11y** — `partials/ads/popup.blade.php`: role=dialog/aria-modal, Bengali labels, 44px close, focus in/out, Escape + backdrop close.
6. **Mobile menu drawer** — `partials/header.blade.php`: aria-expanded/controls, role=dialog, Escape, Tab focus trap, focus restore.
7. **Skip-to-content** — all 4 layouts + `id="main" tabindex="-1"` targets.
8. **Bengali aria-labels** — pagination view, home slider, share rail, header, admin media/article/pages buttons (later pass translated the English ones the admin agent had added).

Tier 3:
9. **Mobile search entry** — search form inside mobile drawer.
10. **Bengali date helpers** — NEW `app/Support/helpers.php` (composer autoload files): `bn_date` ১৬ সেপ্টেম্বর ২০২৬, `bn_date_short` ১৬/০৯/২০২৬, `bn_date_min` ১৬/০৯, `bn_date_time`, `bn_date_long` (Bengali clock পূর্বাহ্ণ/অপরাহ্ণ), `bn_age` (৩ ঘন্টা আগে). ~30 call sites converted across 20 views; input `value=`/`datetime=` formats deliberately kept ISO. `diffForHumans()` dead in display paths.
11. **Empty states** — admin articles @empty row, home Most Read guard, search + archive no-results with "ফিল্টার মুছুন" + removable filter chips (`fullUrlWithQuery([param=>null])`).
12. **Staff mobile sidebar** — fixed off-canvas drawer + backdrop + focus mgmt (`layouts/staff.blade.php`).
13. **Page padding** — contact/privacy/terms `px-4 py-6`.
14. **Admin articles table** — `overflow-x-auto`.
15. **Comment replies** — nested replies rendered (1 level, indented + border accent) + "উত্তর দিন" single-form reply UX in `article/show.blade.php`; CommentController already accepted `parent_id` (no backend change).
16. **Carousel/ticker a11y** — ticker duplicate `aria-hidden`+`tabindex=-1`; slider autoplay pauses on focusin/focusout, never starts under `prefers-reduced-motion`; global reduced-motion CSS kill-switch appended to app.css.
17. **Contrast** — footer /35,/50 → /70; slider caption /60 → /70; `.dark .text-red-700` + hover overrides added (unlayered, with `!important`).
18. **Sticky offset** — share rail + TOC `top-24` → `top-28`.
19. **Ad slots CLS** — `.ad-slot-leaderboard` (90px) / `.ad-slot-medium-rectangle` (250px) on banner partials.
20. **Bulk contrast sweep** — `dark:text-[#777]` → `#9a9a9a` across all views (70 sites), header search `placeholder-white/40` → `/60`.

---

## ✅ Completed (2026-09-15)

Code/bug fixes from the earlier code audit:
- Newsletter `email:rfc,dns` → `email:rfc,strict|max:255`; fixed ungrouped `orWhere` in status filter + inactive count
- Removed per-request `Schema::hasTable()` probes (RedirectMiddleware, AppServiceProvider); added `/up` to middleware skip list
- Deleted corrupt Shurjo fonts + stray `compiled_view.php`; Kalpurush set as primary site font
- `composer update` (0 advisories), `npm audit fix` (1 low dev-only left), `vendor/bin/pint` (style sweep)

UI/UX Tier 1 fixes:
1. **Media library modal close** — `closeMediaLibrary()` → `closeMediaLibraryModal()` in `admin/articles/create.blade.php:126,134` + `edit.blade.php:124,132`
2. **Pagination kept filters** — `withQueryString()->links()` in `search/index.blade.php`, `admin/articles/index.blade.php`, `admin/users/index.blade.php`, `admin/contacts/index.blade.php`
3. **Timezone** — `config/app.php` now `env('APP_TIMEZONE', 'Asia/Dhaka')`; added `APP_TIMEZONE=Asia/Dhaka` to `.env`; flushed home cache
4. **Real article save/bookmark** — new `SaveController` + `POST /profile/save/{article}` (`profile.save.toggle`); 5 fake `alert()` buttons in `home.blade.php` moved outside `<a>` wrappers, wired via axios (`resources/js/app.js`), toast feedback, `aria-pressed`, initial state via `$savedIds` (HomeController); `btn-save` CSS now visible on touch + keyboard focus
5. **CSRF for axios** — `resources/js/bootstrap.js` now sends `X-CSRF-TOKEN` from meta tag
6. **Profile** — `session('success')` banner now rendered in `profile/show.blade.php`; new সংরক্ষিত (saved) tab with pagination; tabs honor `?tab=` deep links; dashboard "সব দেখুন" links to `profile.show?tab=saved|comments`
7. **Dashboard** — non-published titles no longer link to 404 public page
8. **Images** — new `Article::featured_image_url` accessor (handles absolute URLs, `storage/`-prefixed, and bare paths); replaced raw `featured_image` in all 13 `<img>` sites + JSON-LD og:image
9. **Staff** — create form now has save/submit buttons; `StaffArticleController::store` honors `action`; dark-mode styles on all 14 form controls; 5-state status labels (archived fixed); staff layout shows `session('error')`
10. **Password reset** — new `PasswordResetController` + 4 routes + Bengali `auth/forgot-password.blade.php` + `auth/reset-password.blade.php`; "পাসওয়ার্ড ভুলে গেছেন?" link on login
11. **Login page** — password show/hide toggle, `for`/`id` label pairs, `@checked(old('remember'))`, autofocus, `role="alert"` errors
12. **Verify-email** — `$errors` banner shown, resend route `throttle:6,1` + already-verified redirect
13. **Editor image button** — opens media library whenever `window.openMediaLibraryForEditor` exists

---

## ✅ Completed (2026-09-16) — Tier 4

- [x] **Article editor** (`resources/js/custom-editor.js`) — `beforeunload` dirty guard (title/editor/textarea), 30s draft autosave to `localStorage` (`ce_draft_<id>`) with restore/dismiss bar, auto-clear on submit + stale-draft removal, Ctrl+S → `requestSubmit()` (validation + double-submit guard still apply) + `showToast` feedback; font sizes re-mapped to distinct 1–7 (was: ১০/২০ both → 5)
- [x] `alert()` → toasts — copy-link buttons now `window.showToast` with success + failure branches
- [x] Bulk actions — articles (publish/draft/archive/delete, `admin.articles.bulk`, soft-delete parity, withQueryString flash) + newsletter (deactivate/delete); new checkboxes + select-all + hidden bulk bar in both lists
- [x] SEO bulk-editor pager moved outside the form (filters verified already withQueryString)
- [x] Users index → design tokens (`admin-card`/`admin-input`/`admin-select`/`btn-primary`/badges), functionality untouched
- [x] `datetime-local` `min`, keep-status on edit (status select defaults to current "(অপরিবর্তিত)" + header badge), `old()` gaps for selects/checkboxes — admin articles create/edit + ads; contact reply textarea `old('reply')`
- [x] Profile avatar — `ProfileController` now accepts `image` upload (stored `avatars/` on public disk, old local file cleaned up, absent upload never wipes avatar), edit form has enctype + file field + preview, `User::avatar_url` accessor, show page renders it
- [x] Flash dismiss — admin layout `alert-success`/`alert-error`/`$errors` banners: × button + 6s auto-hide fade
- [x] Missing dark CSS overrides — `.dark .text-red-700`(+hover), `bg-red-50:hover` (bg-red-50 already existed; yellow tab not broken — skipped); staff layout has no dark toggle (nothing to add), admin one got `aria-pressed` sync
- [x] `loading="lazy"` on below-fold imgs (deliberate skips: header logo/LCP, popup impression/creative, JS-managed preview+lightbox); admin settings imgs got alt text; profile/show switched to `featured_image_url` accessor
- [x] Tags dead-end — tag chips now link to `search?q=tag`; SearchController matches tags via `orWhereHas`
- [x] Contact social links — real `Setting` URLs + aria-labels + target/rel
- [x] Alpine CDN → bundled `alpinejs@3.17.3` in app.js (profile/show CDN script removed; bundle 66→122 kB)
- [x] Dark toggle on guest pages — floating toggle + aria-pressed in guest layout
- [x] Desktop print button — added to sticky share rail (kept `no-print`; mobile row untouched)

## Useful context for tomorrow

- Save button markup pattern: `<button class="btn-save" data-save="{{ $article->id }}" data-saved="{{ in_array($article->id, $savedIds) ? 1 : 0 }}">` + handler in `resources/js/app.js`
- Toast helper: `window.showToast('...')` in `resources/js/app.js`
- Status label/classes reference implementation: `dashboard/index.blade.php:162-177`
- A11y modal exemplar to copy: `admin/settings/index.blade.php:306-342` (Escape + focus)
- Correct pagination: `->withQueryString()->links()`
- After CSS/JS changes run `npm run build`; after view changes `php artisan view:cache` to validate templates
- Design tokens in `resources/css/app.css` `@theme`: `pen-red #E02020`, `pen-black #0d0d0d`, dark card `#1e1e1e`, dark input `#2a2a2a`
