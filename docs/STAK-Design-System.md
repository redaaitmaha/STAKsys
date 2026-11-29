# STAK Design System

How the token layer, the Blade component library, and the SCSS partials fit
together — and the rules for adding to them.

---

## 1. The `components/` vs `components/ui/` boundary

`resources/views/components/` holds two kinds of component. They are not
interchangeable, and the difference is not "old vs new" — it is **whether the
component owns a piece of domain vocabulary**.

### `components/ui/` — generic primitives

A `ui/` component renders **one visual concept** and knows nothing about STAK's
domain. It takes scalar props (`label`, `name`, `variant`, `size`) and slots.
It never references a model, a route name, or a controller.

> **Test:** could you copy this file into an unrelated Laravel app and have it
> still make sense? If yes, it belongs in `ui/`.

The set is deliberately small and closed:

| Component | Renders |
|---|---|
| `ui.card` | The standard surface, with optional `title`, `actions`, `footer`, `flush` |
| `ui.table` | Table shell (`head` / `body` slots) inside `.table-responsive` |
| `ui.field` | Label + control slot + help text + error messages |
| `ui.button` | `variant` / `size` / `icon` / `href` / `disabled` / `loading` |
| `ui.submit-button` | Submit button wired to a `form` id, with a saving state |
| `ui.page-header` | Page title, optional breadcrumbs, right-aligned actions |
| `ui.breadcrumbs` | `items` array → Bootstrap breadcrumb |
| `ui.stat-card` | Dashboard metric tile |
| `ui.delete-confirm` | Destructive-action confirmation |
| `ui.modal` (in `components/modal`) | See note below |
| `ui.combobox` | Searchable select, Alpine-backed |
| `ui.date-picker` | Flatpickr-backed date input |
| `ui.pill-select` | Segmented control for short option sets |
| `ui.currency-input` | Amount input with currency affordance |

### `components/` — domain-aware and app-wide components

Everything directly under `components/` either:

1. **carries STAK vocabulary** — knows about statuses, portals, invoices,
   `auth()->user()` branding; or
2. **is app-wide chrome** — layout-level furniture rendered once per page.

| Component | Why it is not `ui/` |
|---|---|
| `status-badge` | Knows STAK's status vocabulary and maps it to colours |
| `empty-state` | Knows the "trigger a modal / go to a route" action pattern |
| `table-actions` | Knows the view/edit/delete/PDF route shape for a row |
| `copy-field` | Portal-specific: login and invite links |
| `stax-insight` | Product feature surface |
| `calendar-week`, `notifications`, `command-palette`, `toast` | App chrome |
| `stak-logo`, `application-logo` | Brand assets |
| `nav-link`, `responsive-nav-link`, `dropdown-link`, `dropdown` | Navigation |
| `skeleton` | Loading placeholders |
| `input-error` | Consumed by `ui.field`; Bootstrap-shaped error list |
| `auth-session-status` | Session flash messaging |
| `modal` | **Transitional.** The layout markup for dialogs, opened via the `open-modal` browser event. It is listed as `ui.modal` above because it is generic, but the file has not been moved into `ui/` yet — moving it would touch every call site for no behaviour change. |

### The rule

- Need a **new surface, field, button or table**? Use `components/ui/`.
- Need something that **knows about a model, status or STAK concept**? Put it in
  `components/` and name it for the concept.
- **Do not** add a `ui/` component that imports a model or calls a route helper.
  That is the signal it is domain code wearing a primitive's name.

Deleted components are never kept "just in case" — `git log` is the archive.

---

## 2. Tokens

Everything visual resolves through `resources/scss/_tokens.scss`, which emits
custom properties on `:root`. Partials consume the **custom properties**
(`var(--stak-*)`) so a theme can override them at runtime; Bootstrap config
variables (`resources/scss/config/_variables.scss`) consume the **Sass
variables** (`$stak-*`) because they are evaluated at build time.

### Colour

`--stak-accent-50…900`, `--stak-ink*`, `--stak-paper*`, plus semantic
`--stak-*` roles. Dark mode is driven by `[data-bs-theme="dark"]`.

### Type

Two ramps:

- **UI ramp** — `--stak-ui-text-xs … 2xl`, the workhorse scale for app chrome,
  tables, forms and buttons.
- **Display ramp** — `--stak-text-display`, `--stak-text-h2`, `--stak-text-h3`
  for headings, and `--stak-text-numeral-xl/lg/md/sm` for the large standalone
  figures on the marketing page (stats, tier prices). Numerals are ordered by
  max size: `xl > lg > md > sm`.

No partial may hardcode a `font-size`. Add a step to the scale instead.

### Radius

Nine values, but only two groups. Pick by **hierarchy**, not by taste:

| Token | Value | Use for |
|---|---|---|
| `--stak-radius-xs` | 4px | kbd, tags, tab tooltips, tiny chips, grouped corners |
| `--stak-radius-sm` | 6px | **controls** — buttons, inputs, grouped table corners |
| `--stak-radius-md` | 8px | **panels** — cards, dropdowns, modals, grouped rows |
| `--stak-radius-lg` | 16px | media, message bubbles |
| `--stak-radius-tile` | 12px | compact tiles |
| `--stak-radius-card` | 20px | standard cards |
| `--stak-radius-hero` | 28px | hero panels, feature anchors |
| `--stak-radius-shell` | 40px | section shells, final CTA |
| `--stak-radius-chip` | 9999px | pills, badges, avatars, radios |

Bootstrap's `$border-radius*` are aliased onto these in
`config/_variables.scss`, so Bootstrap's own components inherit the same steps.
Never write a raw radius in a partial.

### Spacing

`--stak-space-1 … 9` (0.25 / 0.5 / 0.75 / 1 / 1.5 / 2 / 3 / 4.5 / 7rem). Use
these instead of bare `rem` values when a value lands on the scale.

### Motion

- `--stak-dur-quick` (180ms) — hover, focus, small state changes
- `--stak-dur-ui` (220ms) — layout shifts, panels, modals, collapse
- `--stak-dur-sync` (600ms) — progress and carousel-style movement
- `--stak-dur-hero` (900ms) — landing hero entrances
- `--stak-ease-out` — the single easing curve

**Every transition names its properties.** `transition: all` is banned outside
Bootstrap's `$transition-base`, which legitimately animates different properties
through `.fade` / `.collapsing`.

Every Bootstrap transition variable in `config/_variables.scss` is pointed at
these tokens, so no bare `.<n>s ease-in-out` literal reaches the compiled CSS.

### Reduced motion

`_tokens.scss` and `_landing.scss` both collapse `transition-duration` and
`animation-duration` to `0.01ms` under `prefers-reduced-motion: reduce`.

---

## 3. Module layout convention

Pages under `resources/views/<module>/` follow one shape:

- **`index`** — `ui.page-header` → `ui.card flush` containing a filter bar, a
  `ui.table`, and a create modal.
- **`show`** — `ui.page-header` with `ui.breadcrumbs` → summary `ui.card` →
  related-record `ui.card`s (each with `flush` + `ui.table`) → edit/delete
  modals.
- **`create` / `edit`** — `ui.page-header` with breadcrumbs → `ui.card`
  containing a form that posts to a **stable `id`**, with cancel/submit in a
  bordered footer row.
- **`partials/form`** — the shared field set, `@include`d by both the page and
  the modal on `index`/`show`, so all entry points post the same payload.

Modals use `<x-modal name="…">` plus the `open-modal` / `close-modal` browser
events.

There are two delete patterns, and they are not interchangeable:

- **From a table row** — `x-table-actions` dispatches `open-delete-modal` with
  `{ url, name }`. The dialog itself is rendered **once** in
  `layouts/app.blade.php` as `<x-ui.delete-confirm>`, so a list page needs no
  per-row modal.
- **From a form page or show modal** — the page owns a `delete<Model>` modal
  whose footer holds the destructive `x-ui.submit-button`, and it states the
  cascade count ("will also delete N tasks").

Clients, Projects and Invoices are fully migrated to this shape and are the
reference implementation.
