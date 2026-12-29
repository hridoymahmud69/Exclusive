# Storefront Design System

The source of truth for how the shop looks and how its frontend is written. Approved 2026-12-28. Concrete sizes and values (rules R2, R4, R6, V2, V5 to V10, B1, B3 and B6) approved 2026-12-29.

**Origin of each rule**
- `[Existing]`: a project convention, now approved
- `[New]`: introduced by this document
- `[Figma]`: taken from the Figma file
- `[Departure]`: deliberately different from Figma
- `[Default]`: a minor detail chosen by Claude under the general approval. Easy to change.
- `≈`: calculated from Figma data, not read directly
- `(verify)`: approved for use, but not yet checked against Figma. See [To verify](#to-verify).

## 1. Purpose and precedence

**P1. Scope** `[New]`. Covers shop pages, `Components/Storefront`, the shop layout, the shop theme in `app.css`, and how shared components look in the shop. Excludes the admin panel, emails and backend logic.

**P2. Who decides what** `[New]`

| Source | Decides |
|---|---|
| `CLAUDE.md` | Architecture, security, folders, workflow, tests |
| Approved feature plan (`planning/`) | What a feature does and includes |
| This document | Reusable visual and frontend rules, and approved departures from Figma |
| Figma | How a specific screen looks, where no approved rule says otherwise |
| Existing code | Nothing about design. It is evidence, not approval |

**P3. User instructions** `[New]`. The user's latest instruction can change a design decision. If it contradicts a rule here, ask whether it is a one-time exception or a rule change. It never silently overrides security, architecture, protected project constraints or business logic: explain the impact and get approval before any breaking or destructive change.

**P4. Existing behaviour** `[New]`. Preserve business logic, functionality and user-visible behaviour unless the user explicitly approves a change.

**P5. Conflicts** `[New]`. Report conflicts between approved sources before writing the affected code: what each source says, the effect, and a recommendation. Then wait. Group them into one report at the start of a task. Unaffected work can continue. Departures already recorded here are not reported again.

**P6. Changing this document** `[New]`. Propose the change, its reason and the pages affected. Edit only after approval. List existing pages that break a new rule; do not fix them unasked.

## 2. Figma

File `aUeW9PJQpf3HtFsZDnh0Vu`. All screens are 1440px wide. There are no tablet or mobile designs.

| Screen | Frame | Screen | Frame |
|---|---|---|---|
| Home | `34:213` | Checkout | `193:4066` |
| Home, category menu open | `163:2539` | Account | `193:4067` |
| Home, account menu open | `157:1749` | About | `205:4904` |
| Sign Up | `142:2763` | Contact | `208:4308` |
| Log In | `155:1711` | 404 | `175:3732` |
| Wishlist | `164:4451` | Product details | `250:4806` |
| Cart | `178:3781` | | |

Other pages in the file: Design System `1:4`, Colors `1:8`, Grid Frame `1:9`, Components `1:10`.

Not designed: shop listing, search results, order history, password and verification pages.

**F1. Reference** `[New]`. Name the exact frame each page follows. The screen decides its own layout; the Components page decides how shared elements look. Report disagreements between them.

**F2. Images first** `[New]`. Use PNGs exported by the user, in `planning/figma/`. Commit them only if the repository is private, because they contain branded photos. Live Figma reads are limited (20 a month on a Starter account), so save them for exact values the images cannot show. If the image is missing, ask for it.

**F3. Label evidence** `[New]`. Describe each visual value as *from Figma*, *approved rule* or *proposed*. Mark values measured from an image as estimates.

**F4. Closeness** `[New]`. Structure, order and alignment match exactly. Colours and fonts use the approved values below. Sizes and spacing are within 4px.

**F5. Comparison** `[New]`
1. Open the page in Chromium at 1440px, with fonts loaded, animation off and the same state as the frame.
2. Compare section by section with the image, then measure sizes, spacing, fonts and colours in the browser.
3. Fix and compare again, for up to three rounds. Report what remains.

Keep temporary screenshots in `storage/playwright`. There are no automated screenshot tests yet.

**F6. Handling differences** `[New]`

| Difference | Action |
|---|---|
| Mistake in our code | Fix it |
| Departure recorded here or in the plan | Keep it |
| Figma conflicts with an approved rule | Report it and wait |
| Not shown in Figma | Propose a solution, labelled as ours |
| Real names, prices or photos | Ignore the content, check the layout |

**F7. Honest reporting** `[New]`. Say what was compared and what still differs. Without a Figma image, report the page as "not verified against Figma".

## 3. Responsive design

**R1. Label** `[New]`. Tablet and mobile layouts are "proposed, not in Figma". Never present them as Figma specifications.

**R2. Breakpoints** `[New]`. Tailwind defaults, written mobile first: `md` 768px, `lg` 1024px, `xl` 1280px. Check 390, 768, 1024 and 1440px. No sideways page scrolling at any width.

**R3. Adapting** `[New]`. Keep the desktop content order. Side-by-side layouts stack below 1024px (`lg`). Do not hide content without approval.

**R4. Grids** `[New]`. Gap 16, 24 and 30px: `gap-4 md:gap-6 lg:gap-7.5`. The 30px is from Figma.

| Grid | Phone | `md` | `lg` | Figma at 1440px |
|---|---|---|---|---|
| Products | 2 columns | 3 | 4 | 4 × 270px |
| Categories | 2 columns | 3 | 6 | 6 × 170px |

**R5. Navigation** `[Existing]`. Phone menu in a sheet below `md`, full menu from `md`.

**R6. Page layouts** `[New]`. Stacked below `lg`, side by side from `lg`.

| Page | From `lg` | Figma at 1440px |
|---|---|---|
| Home menu and banner | `lg:grid-cols-[217px_1fr]` | 217px + 892px |
| Product | Photos beside details | Thumbnails 170, photo 500, details 400px |
| Checkout | `lg:grid-cols-[470fr_527fr]` | 470px + 527px |
| Account | `lg:grid-cols-[200px_1fr]` | Menu ≈200px + panel 870px |
| Contact | `lg:grid-cols-[340px_1fr]` | 340px + 800px |

## 4. Visual foundations

**V1. Theme** `[Existing]`. Shop styling lives under `.storefront` in `app.css`. Never change `:root`, which is the admin theme.

**V2. Colours** `[Existing]`. Use tokens. New code has no hard-coded colours; propose a token if one is missing.

| Use | Token | Value |
|---|---|---|
| Main actions | `primary` | `#C93636` `[Departure]` |
| Main action hover | `--primary-hover`, as `hover:bg-(--primary-hover)` | `#B52B2B` `[Departure]` |
| Text on main actions | `primary-foreground` | `#FAFAFA` |
| Text | `foreground` | `#000` |
| Secondary text | `muted-foreground` | `#666` (verify) |
| Quiet surfaces and filled fields | `muted` | `#F5F5F5` `[Figma]` |
| Field borders | `--input` *, as `border-input` | `#808080` |
| Sale accent, black text only | `sale` / `sale-foreground` | `#00FF66` / `#000` `[Figma]` |
| In stock | `in-stock` | `#15803D` (verify) |
| Errors, destructive actions | `destructive` | Shared with admin |

The red replaces Figma's `#DB4444`, whose contrast with the button text is 4.09:1. Ours is 4.95:1; the minimum is 4.5:1. Our hover red replaces Figma's `#E07575` for the same reason: 6.01:1 instead of 2.89:1.

\* See [Tokens and sizes to add](#tokens-and-sizes-to-add).

**V3. Dark mode** `[New]`. None. Do not add `dark:` classes to our own code.

**V4. Fonts** `[Figma]`. Poppins for text (400, 500, 600), set by the theme. Inter for headings (600, 700), with `font-heading`.

**V5. Text styles** `[Figma]`. Figma names its styles by size; matching them to heading levels, and all phone sizes, are ours.

| Style | Phone → `lg` (size/line) | Classes |
|---|---|---|
| Display (banners) | 30/36 → 48/60 | `font-heading text-3xl font-semibold tracking-heading lg:text-5xl/15` |
| H1, H2 | 30/36 → 36/48 | `font-heading text-3xl font-semibold tracking-heading lg:text-4xl/12` |
| H3 | 24/32 | `font-heading text-2xl font-semibold tracking-wide` |
| H4 | 20/28 | `text-xl font-medium` |
| H5 | 16/24 | `text-base font-semibold` |
| H6 | 14/20 | `text-sm font-semibold` |
| Body | 16/24 | `text-base` |
| Small | 14/20 | `text-sm` |
| Caption, the minimum | 12/16 | `text-xs` |

`tracking-heading` is 4% letter spacing *. Choose the heading level by page structure and the style by looks: a product name is the page's `h1` in the H3 style, as in Figma.

**V6. Container** `[Figma]`. Content is 1170px wide. Side padding is 16, 24 and 32px `[New]`: `mx-auto max-w-shop px-4 md:px-6 lg:px-8` *.

**V7. Spacing** `[Figma]` on desktop, `[New]` on phones. Scale: 4, 8, 16, 24, 32, 40, 60, 80 and 140px.

| Space | Phone → `lg` | Classes |
|---|---|---|
| Between sections, and before the footer | 80 → 140px | `mt-20 lg:mt-35` |
| Above and below breadcrumbs | 40 → 80px | `my-10 lg:my-20` |
| Section title to content | 32 → 60px | `mt-8 lg:mt-15` |
| Between form fields | 24 → 32px | `gap-6 lg:gap-8` |
| Label to field | 8px | `gap-2` |

Figma's Account page has 24px between fields; we use 32px everywhere `[Departure]`. Its Flash Sales title is 40px from the cards; use 60px there too unless the user decides otherwise.

**V8. Corners, borders and shadows** `[New]`

| Part | Value | Classes |
|---|---|---|
| Buttons, fields, cards | 4px (verify) | `rounded-md` |
| Round buttons, avatars | Full | `rounded-full` |
| Dividers | 1px, `border` token (verify) | `border` |
| Card shadow | `0 1px 13px`, 5% black `[Figma]` | `shadow-card` * |
| Floating menus | shadcn-vue default | `shadow-md` |

**V9. Header and footer**

| Part | Value | Classes |
|---|---|---|
| Promo bar | 48px `[Figma]` | `min-h-12` |
| Header, phone and tablet | 64px `[New]` | `h-16` |
| Header, desktop | ≈94px: 40px above, 16px below the content `[Figma]` | `lg:h-auto lg:pt-10 lg:pb-4` |
| Search box | 240 × 40px `[Existing]` | `h-10 w-60` |
| Footer, desktop | At least 440px `[Figma]` | `lg:min-h-110` |
| Footer top padding | 48 → 80px `[New]` | `pt-12 lg:pt-20` |

**V10. Images and icons** `[Figma]`, except where marked. Icons come from `@lucide/vue`.

| Item | Size or ratio | Classes |
|---|---|---|
| Product card photo | 27:25 `[New]` (verify). The whole card is 270 × 350px | `aspect-[27/25]` |
| Main product photo | 5:6 | `aspect-5/6` |
| Product thumbnail | 170:138 | `aspect-[170/138]` |
| Home banner | 16:9 on phones `[New]`, then 892:344 | `aspect-video lg:aspect-[892/344]` |
| Category tile | 170:145 | `aspect-[170/145]` |
| Cart photo | 56px (Figma 54px) | `size-14` |
| Small icons | 16px | `size-4` |
| Icons in controls, rating stars | 20px | `size-5` |
| Header and standard icons | 24px | `size-6` |
| Service icons | 40px in an 80px circle | `size-10` in `size-20` |
| Category icons | 56px | `size-14` |

## 5. Components and code

**C1. Order of choice** `[Existing]`. Reuse an existing component, then use shadcn-vue, then write markup in the page. Create a custom component only when markup repeats or the page file is too big to work with. Folder rules are in `CLAUDE.md`.

**C2. shadcn-vue** `[New]`. Use it for interactive parts such as dialogs, menus and selects. Restyle through theme tokens or added variants, never in a way that changes admin.

**C3. Shared components** `[Existing]`. Do not change the markup of `AuthCard`, `LoginForm`, `ForgotPasswordForm`, `ResetPasswordForm`, `FormField`, `SelectField` or `StatusMessage`. Change their shop look with CSS under `.storefront`.

**C4. Navbar and Footer** `[Existing]`. Separate components; the layout only places them. They must work without shared data, because the 404 page has none: read it with `?.`.

**C5. Persistent layout** `[New]`. New pages use `defineOptions({ layout: StorefrontLayout })`. Existing pages keep the wrapper until the user approves changing them. `Error.vue` keeps it, because it serves both areas.

**C6. Vue and Tailwind** `[Existing]`. `<script setup>` in JavaScript, 4-space indent and single quotes in our files. Use Tailwind classes in the markup; add CSS only for what classes cannot do. Prefer theme and standard Tailwind sizes; use exact values such as `aspect-[892/344]` only to match Figma.

## 6. Buttons and forms

**B1. Buttons** `[Figma]`. Use the shadcn-vue `Button`. One main action per form or section `[Default]`.

| Button | Value | Code |
|---|---|---|
| Main | 56px high, ≈48px side padding | `size="shop"` *: `h-14 px-12 text-base` |
| Compact | 44px high | `size="shop-sm"` *: `h-11 px-12 text-base` |
| Carousel arrows | 44px (Figma 46px) | `size-11` |
| Product card icons | 36px (Figma 34px) | `size-9` |

**B2. Links** `[Default]`. Text links inside content are underlined. Navigation links are underlined on hover and when current.

**B3. Fields** `[New]`
- **Underlined**, 40px high (`h-10`) with a separate label, on login, registration, password and verification pages. Figma's are ≈32px without a label `[Departure]`.
- **Filled** everywhere else: 50px high `[Figma]`, `muted` surface (verify), 1px `border-input` border, 16px text: `h-12.5 px-4 text-base`. The border is required even if Figma has none, because `#F5F5F5` on white is only 1.09:1.
- **Text area**: `min-h-52`, 208px (Figma 207px).

**B4. Form code** `[Existing]`. `useForm(...).withPrecognition(...)` with `FormField` and `SelectField`. Every field has a visible label. Errors appear below the field and are linked with `aria-invalid` and `aria-describedby`.

**B5. Exception: Login and Sign Up** `[Existing]`. `Pages/Storefront/Auth/Login.vue` and `Register.vue` keep all markup inline and use no component except the layout. Do not extract shared parts from them. This applies to these two pages only.

**B6. Other controls**

| Control | Value | Classes |
|---|---|---|
| Quantity | 160 × 44px (Figma 159px) | `h-11 w-40` |
| Size option | 32px `[Figma]` | `size-8` |
| Checkbox, radio | 20px `[New]` | `size-5` |

## 7. Shop behaviour

**S1. Prices** `[Existing]`. The server calculates and formats them ("Tk 1,200"). The browser never calculates an amount that is saved.

**S2. Sales** `[New]`. Show the new price, the old price struck through and the discount percent. Name both prices for screen readers.

**S3. Messages** `[New]`. Toasts (`sonner`) for quick actions, such as adding to the cart. Form results and errors stay inline with `StatusMessage`. The toaster is installed but not yet placed in the shop layout.

**S4. States** `[New]`. Every page with data covers loading, empty, error and out of stock. Empty states say what to do next. Submit buttons are disabled while sending.

**S5. Accessibility** `[New]`. WCAG 2.2 AA. Everything works by keyboard with visible focus. Icon buttons have an `aria-label`. One `h1` per page. Colour is never the only signal. Animation respects reduced motion.

**S6. Wording** `[New]`. "Log in", "Sign up" and "Log out", in this capitalisation. Other labels follow Figma `[Default]`. No invented claims, figures or reviews.

**S7. Images** `[Default]`. Set width and height or an aspect ratio, so the page does not jump. Load images below the first screen with `loading="lazy"`. Product photos use `object-contain` on a `muted` surface. Give useful `alt` text, or an empty one for decoration.

**S8. Motion** `[Default]`. Short transitions on hover and open states only.

## Tokens and sizes to add

Approved, but not in the code yet. Add each one with the first approved task that needs it, then remove its line. Nothing here may change the admin panel.

| Name | Value | Where |
|---|---|---|
| `--container-shop` | `77.125rem` (1234px: 1170px plus 32px padding on each side) | `@theme` in `app.css` |
| `--tracking-heading` | `0.04em` | `@theme` in `app.css` |
| `--shadow-card` | `0 1px 13px rgb(0 0 0 / 0.05)` | `@theme` in `app.css` |
| `--input` | `#808080` | `.storefront` in `app.css` |
| Filled field style | B3 | `.storefront` in `app.css` |
| `shop`, `shop-sm` | B1 | `buttonVariants`, without changing existing sizes |

## To verify

Do not present these as confirmed by Figma. When checked, update the rule and remove the line; report any difference first (P5). Exports of Checkout and Product details would settle most of them.

- V2: secondary text `#666` and in-stock `#15803D`
- V8: corner radius and divider colour
- V10: product card photo ratio
- B3: field background and border

## Existing code that does not comply yet

For information only. Do not fix without approval.

- `Login.vue`, `Register.vue`, `Navbar.vue`, `Footer.vue`, `.underlined-form` in `app.css`: hard-coded colours
- All shop pages with a title: size, letter spacing or font (V5)
- `StorefrontLayout.vue`, `Navbar.vue`, `Footer.vue`: container padding, header and footer sizes (V6, V9)
- `Login.vue`, `Register.vue` and the shared auth forms: 20px between fields (V7)
- `Profile.vue`: 36px buttons and boxed fields (B1, B3)
- Existing shop pages: layout used as a wrapper instead of a persistent layout
- `Navbar.vue` ("Sign Up"), `Footer.vue` ("Login / Register"), `Register.vue` ("Create account"): wording. Browser tests use some of these labels.
