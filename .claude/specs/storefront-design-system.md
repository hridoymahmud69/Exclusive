# Storefront Design System

The source of truth for how the shop looks and how its frontend is written. Approved 2026-12-28, unless a rule gives a later date.

**Origin of each rule**
- `[Existing]`: a project convention, now approved
- `[New]`: introduced by this document
- `[Figma]`: taken from the Figma file
- `[Departure]`: deliberately different from Figma
- `[Default]`: a minor detail chosen by Claude under the general approval. Easy to change.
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

**R2. Breakpoints** `[New]`. Tailwind defaults, written mobile first. Check 390, 768, 1024 and 1440px. No sideways page scrolling at any width.

**R3. Adapting** `[New]`. Keep the desktop content order. Side-by-side layouts stack below 1024px (`lg`). Do not hide content without approval.

**R4. Product grid** `[New]`. 2 columns, 3 from `md`, 4 from `lg`. Desktop gap 30px `[Figma]`, phone gap 16px `[Default]`.

**R5. Navigation** `[Existing]`. Phone menu in a sheet below `md`, full menu from `md`.

## 4. Visual foundations

**V1. Theme** `[Existing]`. Shop styling lives under `.storefront` in `app.css`. Never change `:root`, which is the admin theme.

**V2. Colours** `[Existing]`. Use tokens. New code has no hard-coded colours; propose a token if one is missing.

| Use | Token | Value |
|---|---|---|
| Main actions | `primary` | `#C93636` `[Departure]` |
| Main action hover | `--primary-hover`, as `hover:bg-(--primary-hover)` | `#B52B2B` (verify) |
| Text on main actions | `primary-foreground` | `#FAFAFA` |
| Text | `foreground` | `#000` |
| Secondary text | `muted-foreground` | `#666` (verify) |
| Quiet surfaces and filled fields | `muted` | `#F5F5F5` (verify) |
| Sale accent, black text only | `sale` / `sale-foreground` | `#00FF66` / `#000` (verify) |
| In stock | `in-stock` | `#15803D` (verify) |
| Errors, destructive actions | `destructive` | Shared with admin |

The red replaces Figma's `#DB4444`, whose contrast with the button text is 4.09:1. Ours is 4.95:1; the minimum is 4.5:1.

**V3. Dark mode** `[New]`. None. Do not add `dark:` classes to our own code.

**V4. Fonts** `[Existing]` (verify). Poppins for text (400, 500, 600), set by the theme. Inter for headings (600, 700), with `font-heading`.

**V5. Text sizes** `[New]` (verify)

| Text | Size | Classes |
|---|---|---|
| Page and section titles | 30px, 36px from `lg` | `font-heading text-3xl font-semibold lg:text-4xl` |
| Smaller headings | 20px | `text-xl font-medium` `[Default]` |
| Body | 16px | `text-base` |
| Secondary | 14px | `text-sm` |
| Minimum | 12px | `text-xs` |

**V6. Content width** `[Figma]`. 1170px. `StorefrontLayout` provides it: 1202px including 16px side padding.

**V7. Vertical spacing** `[Figma]`. On desktop, 140px between home sections and before the footer; 80px above and below breadcrumbs. On phones, 80px and 40px `[Default]`.

**V8. Shape and icons** `[Default]`. Corners use `rounded-md`. Borders use the `border` token. Shadows only on floating elements. Icons come from `@lucide/vue`: 24px in the header, 20px inside controls.

## 5. Components and code

**C1. Order of choice** `[Existing]`. Reuse an existing component, then use shadcn-vue, then write markup in the page. Create a custom component only when markup repeats or the page file is too big to work with. Folder rules are in `CLAUDE.md`.

**C2. shadcn-vue** `[New]`. Use it for interactive parts such as dialogs, menus and selects. Restyle through theme tokens or added variants, never in a way that changes admin.

**C3. Shared components** `[Existing]`. Do not change the markup of `AuthCard`, `LoginForm`, `ForgotPasswordForm`, `ResetPasswordForm`, `FormField`, `SelectField` or `StatusMessage`. Change their shop look with CSS under `.storefront`.

**C4. Navbar and Footer** `[Existing]`. Separate components; the layout only places them. They must work without shared data, because the 404 page has none: read it with `?.`.

**C5. Persistent layout** `[New]`. New pages use `defineOptions({ layout: StorefrontLayout })`. Existing pages keep the wrapper until the user approves changing them. `Error.vue` keeps it, because it serves both areas.

**C6. Vue and Tailwind** `[Existing]`. `<script setup>` in JavaScript, 4-space indent and single quotes in our files. Use Tailwind classes in the markup; add CSS only for what classes cannot do. Prefer theme and standard Tailwind sizes; use exact values such as `max-w-[1202px]` only to match Figma.

## 6. Buttons and forms

**B1. Buttons** `[Figma]`. 56px high (`h-14`) for main actions, 44px (`h-11`) for compact ones. Use the shadcn-vue `Button`. When first needed, add these as named sizes to `buttonVariants` without changing existing sizes. One main action per form or section `[Default]`.

**B2. Links** `[Default]`. Text links inside content are underlined. Navigation links are underlined on hover and when current.

**B3. Fields** `[New]` (verify)
- Underlined on login, registration, password and verification pages.
- Filled boxes, 50px high with the `muted` surface, everywhere else. Label above, 8px gap. This style does not exist in `app.css` yet; add it under `.storefront` with the first page that needs it.

**B4. Form code** `[Existing]`. `useForm(...).withPrecognition(...)` with `FormField` and `SelectField`. Every field has a visible label. Errors appear below the field and are linked with `aria-invalid` and `aria-describedby`.

**B5. Exception: Login and Sign Up** `[Existing]`. `Pages/Storefront/Auth/Login.vue` and `Register.vue` keep all markup inline and use no component except the layout. Do not extract shared parts from them. This applies to these two pages only.

## 7. Shop behaviour

**S1. Prices** `[Existing]`. The server calculates and formats them ("Tk 1,200"). The browser never calculates an amount that is saved.

**S2. Sales** `[New]`. Show the new price, the old price struck through and the discount percent. Name both prices for screen readers.

**S3. Messages** `[New]`. Toasts (`sonner`) for quick actions, such as adding to the cart. Form results and errors stay inline with `StatusMessage`. The toaster is installed but not yet placed in the shop layout.

**S4. States** `[New]`. Every page with data covers loading, empty, error and out of stock. Empty states say what to do next. Submit buttons are disabled while sending.

**S5. Accessibility** `[New]`. WCAG 2.2 AA. Everything works by keyboard with visible focus. Icon buttons have an `aria-label`. One `h1` per page. Colour is never the only signal. Animation respects reduced motion.

**S6. Wording** `[New]`. "Log in", "Sign up" and "Log out", in this capitalisation. Other labels follow Figma `[Default]`. No invented claims, figures or reviews.

**S7. Images** `[Default]`. Set width and height or an aspect ratio, so the page does not jump. Load images below the first screen with `loading="lazy"`. Product photos use `object-contain` on a `muted` surface. Give useful `alt` text, or an empty one for decoration.

**S8. Motion** `[Default]`. Short transitions on hover and open states only.

## To verify

Do not present these as confirmed by Figma. When checked, update the rule and remove the line; report any difference first (P5).

- V2: hover red, secondary text, quiet surface, sale and in-stock colours (Colors page)
- V4 and V5: fonts, weights and title sizes (Design System page)
- B3: field background and underline (Checkout, Account, Log In). The 50px height comes from Figma layer sizes.

## Existing code that does not comply yet

For information only. Do not fix without approval.

- `Login.vue`, `Register.vue`, `Navbar.vue`, `Footer.vue`, `.underlined-form` in `app.css`: hard-coded colours
- `Home.vue`, `Account.vue`, `Profile.vue`, `Error.vue`, `AuthPage.vue`, `Login.vue`, `Register.vue`: title font or sizes
- `Profile.vue`: 36px buttons and boxed fields
- Existing shop pages: layout used as a wrapper instead of a persistent layout
- `Navbar.vue` ("Sign Up"), `Footer.vue` ("Login / Register"), `Register.vue` ("Create account"): wording. Browser tests use some of these labels.
