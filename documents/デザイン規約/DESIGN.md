# Design System Specification: The Zen Architect

## 1. Overview & Creative North Star
The Creative North Star for this design system is **"The Zen Architect."** 

In the world of high-stakes Japanese enterprise software, efficiency is not just a feature—it is a form of respect. This system moves away from the "cluttered dashboard" trope, instead embracing a high-density, editorial layout that feels as precise and intentional as a Japanese garden. We achieve "Trust" not through heavy borders and bold colors, but through **Tonal Depth** and **Asymmetric Balance**. 

By utilizing sophisticated layering, we eliminate the visual noise of traditional grids. The result is a professional administrative environment that feels quiet, authoritative, and impossibly efficient.

---

## 2. Colors & Surface Philosophy
This system relies on the interplay of light and depth rather than structural lines.

### The Palette
- **Primary (`#1a365d`)**: Used for "Deep Focus" elements. It provides the gravitational pull for the user's primary actions.
- **Secondary (`#4a5568`)**: The "Architectural Slate." Used for structural metadata and secondary navigation.
- **Surface & Background**: A sophisticated range from `surface_container_lowest` (#ffffff) to `surface_dim` (#dad9dd) to define the environment.

### The "No-Line" Rule
**Explicit Instruction:** Do not use 1px solid borders to section off the UI. 
- Boundaries must be defined by background color shifts. For example, a side navigation pane should use `surface_container_low`, while the main content area uses `background`. 
- To separate a header from a list, use a transition from `surface_container_highest` to `surface_container_lowest`.

### Surface Hierarchy & Nesting
Treat the dashboard as a series of nested physical layers:
1.  **Level 0 (Base):** `background` (#faf9fd).
2.  **Level 1 (Sections):** `surface_container_low` (#f4f3f7) for large layout blocks.
3.  **Level 2 (Active Cards):** `surface_container_lowest` (#ffffff) for data-heavy cards.
4.  **Level 3 (Interactive Elements):** `surface_container_high` (#e9e7eb) for hover states or active selections.

### The "Glass & Gradient" Rule
To elevate the "Modern Enterprise" feel, use **Glassmorphism** for floating elements (modals, dropdowns, and sticky headers). 
- **Token:** Use `surface_container_low` at 80% opacity with a `20px` backdrop-blur.
- **Signature Textures:** For primary action buttons, apply a subtle linear gradient from `primary` (#002045) to `primary_container` (#1a365d) to add "soul" and dimension.

---

## 3. Typography: Editorial Authority
We use **Inter** as our typographic backbone. It is clean, legible, and scales beautifully for high-density data.

- **Display & Headlines:** Use `display-sm` (2.25rem) for high-level metric summaries. These should feel like news headlines—authoritative and impossible to miss.
- **Titles:** `title-md` (1.125rem) should be used for card headers. Bold weights are preferred here to create a clear "anchor" for the eye.
- **Body & Labels:** `body-md` (0.875rem) is the workhorse for data tables. Use `label-sm` (0.6875rem) in all-caps for metadata to mimic the "technical specification" look of architectural blueprints.

**Typography Hierarchy Note:** Always prioritize `on_surface_variant` (#43474e) for secondary text to maintain a soft, accessible contrast that doesn't strain the eyes during long sessions.

---

## 4. Elevation & Depth
Depth is conveyed through **Tonal Layering** and **Ambient Light**, never through heavy drop shadows.

- **The Layering Principle:** Instead of a shadow, place a `surface_container_lowest` card on a `surface_container_low` background. This creates a "soft lift."
- **Ambient Shadows:** For floating modals, use an extra-diffused shadow: `box-shadow: 0 12px 40px rgba(26, 28, 30, 0.06)`. The color is a tinted version of `on_surface`, not pure black.
- **The "Ghost Border" Fallback:** If a border is required for accessibility in data tables, use the `outline_variant` token at **15% opacity**. It should be a suggestion of a line, not a barrier.
- **Glassmorphism:** Apply to the Navigation Sidebar. Use a semi-transparent `primary` tint with a high backdrop-blur to allow the content to subtly bleed through, creating an integrated, premium feel.

---

## 5. Components

### Data Tables (The Core)
- **Styling:** Forbid divider lines. Use `surface_container_low` for the header row and alternating `background` vs `surface_container_lowest` for rows (zebra-striping without lines).
- **Density:** High. Vertical padding for rows should be `0.5rem` to maximize data visibility.

### Status Badges
- **Success:** `on_primary_container` text on a soft green background.
- **Warning:** `on_tertiary_fixed_variant` text on `tertiary_fixed`.
- **Danger:** `on_error_container` text on `error_container`.
- **Shape:** Use `rounded-sm` (0.125rem) for a more formal, "engineered" look rather than playful circles.

### Buttons
- **Primary:** Gradient fill (`primary` to `primary_container`), `rounded-md`, white text.
- **Secondary:** No fill. `Ghost Border` (15% `outline`) with `on_surface` text.
- **States:** On hover, increase the opacity of the `surface_tint` overlay.

### Input Fields
- **Aesthetic:** Minimalist. No bottom line or full box. Use a subtle `surface_container_high` background with a `rounded-sm` corner. 
- **Focus:** Transition the background to `primary_fixed` with a 1px `primary` Ghost Border.

### Contextual Discovery (New Component)
- **The "Summary Rail":** A thin, vertical strip on the far right of the dashboard (using `surface_container_highest`) that provides instant, read-only metadata about a selected table row, preventing the need for frequent modal pop-ups.

---

## 6. Do's and Don'ts

### Do:
- **Use White Space as a Tool:** Use the `xl` spacing scale between major sections to let the "Zen" aesthetic breathe.
- **Prioritize Alignment:** In high-density layouts, perfect alignment (horizontal and vertical) is what creates the "Trustworthy" feel.
- **Layer for Importance:** Use `surface_bright` to draw the eye to the most critical "Live" data points.

### Don't:
- **No Heavy Borders:** Never use a 100% opaque `outline` for containers. It breaks the flow of the "Zen Architect."
- **No Standard Grays:** Avoid using generic `#888888`. Use the `secondary` and `on_surface_variant` tokens to ensure the color temperature remains sophisticated and "Deep Blue" adjacent.
- **No Round Buttons:** Avoid `rounded-full` for primary actions. Use `rounded-md` or `rounded-sm` to maintain the architectural, structured feel of enterprise software.