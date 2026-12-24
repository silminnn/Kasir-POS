---
name: Sinar Bahari System
colors:
  surface: '#f8f9ff'
  surface-dim: '#cbdbf5'
  surface-bright: '#f8f9ff'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#eff4ff'
  surface-container: '#e5eeff'
  surface-container-high: '#dce9ff'
  surface-container-highest: '#d3e4fe'
  on-surface: '#0b1c30'
  on-surface-variant: '#434655'
  inverse-surface: '#213145'
  inverse-on-surface: '#eaf1ff'
  outline: '#747686'
  outline-variant: '#c4c5d7'
  surface-tint: '#2151da'
  primary: '#0037b0'
  on-primary: '#ffffff'
  primary-container: '#1d4ed8'
  on-primary-container: '#cad3ff'
  inverse-primary: '#b7c4ff'
  secondary: '#565e74'
  on-secondary: '#ffffff'
  secondary-container: '#dae2fd'
  on-secondary-container: '#5c647a'
  tertiary: '#414546'
  on-tertiary: '#ffffff'
  tertiary-container: '#595c5e'
  on-tertiary-container: '#d2d4d6'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#dce1ff'
  primary-fixed-dim: '#b7c4ff'
  on-primary-fixed: '#001551'
  on-primary-fixed-variant: '#0039b5'
  secondary-fixed: '#dae2fd'
  secondary-fixed-dim: '#bec6e0'
  on-secondary-fixed: '#131b2e'
  on-secondary-fixed-variant: '#3f465c'
  tertiary-fixed: '#e0e3e5'
  tertiary-fixed-dim: '#c4c7c9'
  on-tertiary-fixed: '#191c1e'
  on-tertiary-fixed-variant: '#444749'
  background: '#f8f9ff'
  on-background: '#0b1c30'
  surface-variant: '#d3e4fe'
typography:
  display-price:
    fontFamily: Inter
    fontSize: 32px
    fontWeight: '700'
    lineHeight: 40px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Inter
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  headline-md:
    fontFamily: Inter
    fontSize: 18px
    fontWeight: '600'
    lineHeight: 24px
  body-lg:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  body-md:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  body-sm:
    fontFamily: Inter
    fontSize: 13px
    fontWeight: '400'
    lineHeight: 18px
  label-bold:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '600'
    lineHeight: 16px
  label-md:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 16px
  mono-data:
    fontFamily: monospace
    fontSize: 14px
    fontWeight: '500'
    lineHeight: 20px
rounded:
  sm: 0.125rem
  DEFAULT: 0.25rem
  md: 0.375rem
  lg: 0.5rem
  xl: 0.75rem
  full: 9999px
spacing:
  base: 4px
  xs: 4px
  sm: 8px
  md: 16px
  lg: 24px
  xl: 32px
  container-margin: 24px
  gutter: 16px
---

## Brand & Style
The design system is engineered for high-velocity retail environments where speed and accuracy are paramount. The aesthetic follows a **Modern Corporate** direction with a heavy emphasis on **Minimalism** and **Utility**. 

The interface prioritizes clarity over decoration, using a structured grid to manage high data density without overwhelming the user. The emotional response is one of reliability and control, ensuring that staff can process orders and manage inventory with zero visual friction. All elements use high-contrast boundaries and systematic alignment to facilitate muscle memory during fast-paced operations.

## Colors
The palette is functional and semantic. **Primary Blue** is reserved for main actions and focus states. The **Dark Navy** (Secondary) provides a grounding container for the sidebar, separating navigation from the workspace. 

Functional colors (Success, Danger, Warning) are used strictly for status indicators like stock levels (Aman, Menipis, Habis) and payment confirmations. The background uses a cool **Light Gray** to reduce eye strain during long shifts, while neutral grays handle borders and secondary text.

## Typography
This design system utilizes **Inter** for its exceptional legibility at small sizes and high x-height. 

- **Data Density:** Use `body-sm` for table rows and secondary metadata to maximize information per screen.
- **Price Display:** The `display-price` style is intended for the total amount due in the POS checkout area, ensuring it is visible from a distance.
- **Hierarchy:** Use `label-bold` for table headers and section titles to create clear visual anchors.
- **Numerical Data:** For transaction IDs or stock counts, a monospaced font can be used to ensure tabular lining and easy scanning.

## Layout & Spacing
The layout uses a **Fixed Grid** system for the main workspace to ensure UI stability. 

- **Sidebar:** Fixed width of 240px. 
- **Content Area:** 12-column grid with 16px gutters.
- **Density:** We utilize a "Compact" spacing model. Vertical padding in tables and lists should not exceed 8px (sm) to allow more items to be visible without scrolling.
- **POS Checkout:** The right-hand receipt/checkout panel is pinned to the side, taking up 320px-400px of width depending on screen size, ensuring the "Pay" button is always in the same physical location.

## Elevation & Depth
In alignment with the professional and practical brand, this design system uses **Low-contrast outlines** and **Tonal layers** instead of heavy shadows.

- **Level 0 (Background):** Light Gray (#F8FAFC).
- **Level 1 (Cards/Surface):** White (#FFFFFF) with a 1px border in #E2E8F0. No shadow.
- **Level 2 (Dropdowns/Modals):** White (#FFFFFF) with a soft, 8px blur shadow (opacity 0.05) to provide just enough separation from the UI.
- **Interactive:** Elements should not feel "floating." Use subtle background shifts (e.g., #F1F5F9) on hover to indicate interactivity.

## Shapes
We use a **Soft** (Level 1) roundedness (4px) across all UI components. This provides a professional, modern look that feels precise but not aggressive. 

- **Buttons & Inputs:** 4px radius.
- **Badges:** Fully rounded (pill-shaped) to distinguish them from interactive buttons.
- **Cards:** 8px radius (`rounded-lg`) for container-level elements to provide a clear framing of content groups.

## Components

### Buttons
- **Primary:** Solid Blue (#1D4ED8) with white text. 
- **Secondary:** Outlined Blue or Gray. 
- **Quick Action (POS):** Larger hit areas for common items (e.g., "Add Bakso Polos"). These should have a subtle background tint to differentiate them from functional buttons.

### Tables (Inventory & History)
- **Padding:** 8px horizontal, 6px vertical.
- **Borders:** Horizontal-only borders in #F1F5F9.
- **Alternating Rows:** Use a subtle zebra-stripe (#F8FAFC) to improve horizontal tracking of data.

### Badges (Status)
- Small, uppercase labels with a light background tint of the semantic color (e.g., Success Green text on a very light green background).
- Roles: `Aman` (Success), `Menipis` (Warning), `Habis` (Danger).

### Input Fields
- Heights should be standardized (36px for compact, 44px for large POS touch inputs).
- Use a 1px border (#CBD5E1) that thickens or changes to Primary Blue on focus.

### POS Specifics
- **Quantity Controls:** Large "+" and "-" buttons flanking the numerical value to allow for fast adjustments.
- **Sidebar Navigation:** Use icons with labels. The active state uses a Primary Blue vertical bar (4px width) on the left edge of the menu item.