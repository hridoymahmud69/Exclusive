---
name: backend-development
description: Follow the Exclusive backend standards. Use before writing, changing or reviewing Laravel code in this project, including controllers, actions, models, migrations, Form Requests, policies, routes, middleware, notifications, jobs, Inertia page data and Pest tests. Also use when changing the backend rules. Not for work that is only visual.
---

# Backend development

The rules are in `.claude/specs/backend-development.md`. Read section 2 and every section your task touches. If this skill and the spec differ, the spec wins.

## Before coding

1. Read the matching stage of the plan in `planning/` if the feature has one.
2. Read the code you will change and its tests, and note the behaviour that must stay the same.
3. Report conflicts between sources, and anything that needs a package, a destructive step or a change in behaviour. Wait for approval on those.

## While coding

- Follow the rule's status: `[Planned]` items and Known gaps are not built. Do not assume they exist, and do not add them unasked.
- Keep simple logic in the controller. Extract only when rule A2 applies.
- Do not refactor existing code to match the spec. Mention it instead.

## Before saying it is done

- [ ] Route has the right guard, session check and permission, and records are limited to their owner
- [ ] Input is validated and limited, and only named fields reach the page
- [ ] Several writes share a transaction, and emails go out after it
- [ ] No repeated queries in lists
- [ ] Tests cover success, invalid input, guests, wrong guard, missing permission and other users' records
- [ ] The checks in `CLAUDE.md` pass, or failures are reported with their output

## Changing the rules

Propose the change and its reason, and edit the spec only after approval. When a known gap is closed, remove its line and update the rule's status.
