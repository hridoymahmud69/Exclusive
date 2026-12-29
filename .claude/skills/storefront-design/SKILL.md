---
name: storefront-design
description: Follow and maintain the Exclusive storefront design system. Use before creating, restyling or reviewing any customer-facing shop UI, including pages in Pages/Storefront, components in Components/Storefront, StorefrontLayout, the .storefront theme in app.css, and any work that matches the shop to Figma. Also use when changing the design rules. Not for the admin panel.
---

# Storefront design

The rules are in `.claude/specs/storefront-design-system.md`. Read the whole file before writing any shop UI. This skill is only the workflow; if the two differ, the spec wins.

## Before coding

1. Read the spec, and the part of `planning/STOREFRONT_IMPLEMENTATION_PLAN.md` that covers the feature.
2. Find the Figma frame in the spec's table and its image in `planning/figma/`. If the image is missing, ask for it. If the page is not designed, say so.
3. Look for existing components in `resources/js/Components` before writing new ones.
4. Report all conflicts between approved sources in one message and wait for a decision. Continue only with unaffected work.
5. State any proposed tablet, mobile or undesigned layout as "proposed, not in Figma".

## While coding

- Use approved tokens, sizes and components. If something is missing, propose it instead of inventing a rule.
- Preserve existing behaviour and business logic.
- Do not fix unrelated pages that break a rule. Mention them.

## Before saying it is done

- [ ] Compared with the Figma image at 1440px, following F5, and differences fixed or listed
- [ ] Checked at 390, 768 and 1024px, with no sideways scrolling
- [ ] No new hard-coded colours, and nothing changed in admin
- [ ] Loading, empty, error, disabled and out-of-stock states covered where they apply
- [ ] Works by keyboard, with visible focus, labels and one `h1`
- [ ] Wording and prices follow the spec
- [ ] Tests updated and the checks in `CLAUDE.md` run

In the final report, list what was compared with Figma, what still differs, what was proposed rather than designed, and anything not verified. Never claim a match that was not checked.

## Changing the rules

Never add or change a rule without the user's approval. Propose the change, its reason and the pages affected. After approval, edit the spec with the rule's origin and approval date, and update its "To verify" and "does not comply yet" lists.
