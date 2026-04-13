# Design System Document

## 1. Overview & Creative North Star: "The Digital Architect"
The Creative North Star for this design system is **"The Digital Architect."** It moves beyond standard minimalism into the realm of high-end editorial precision. For a programmer bridging the gap between digital code (Web) and physical hardware (IoT), the interface must feel as structured as a blueprint yet as fluid as a lived-in space.

We reject the "template" look by embracing **Structural Asymmetry**. By utilizing a rigid underlying grid but intentionally breaking it with oversized typography and overlapping "stacked paper" containers, we create a sense of intentionality. This system relies on the tension between pure white space and absolute black forms to convey a professional, modern authority. It is not just a portfolio; it is a clinical, high-contrast exploration of logic and craft.

---

### 2. Colors: High-Contrast Monochromatism
This system strictly adheres to a binary palette, utilizing Material Design 3 logic to define depth through tonality rather than hue.

*   **Primary (`#000000`) & Background (`#f9f9f9`):** The foundation is a stark, absolute black on a "warm" off-white. This reduces eye strain while maintaining a high-fashion editorial feel.
*   **The "No-Line" Rule:** Standard 1px borders are strictly prohibited for sectioning. To separate content, use a background shift from `surface` (#f9f9f9) to `surface_container_low` (#f3f3f4). Boundaries are felt through tonal shifts, not drawn with lines.
*   **Surface Hierarchy & Nesting:** Treat the UI as physical layers.
    *   *Base:* `surface` (#f9f9f9)
    *   *Sections:* `surface_container` (#eeeeee)
    *   *Cards/Modules:* `surface_container_lowest` (#ffffff) to create a subtle "lift" against the off-white background.
*   **Signature Textures:** While the palette is monochromatic, use the `primary_container` (#3b3b3b) for primary CTAs to create a "deep charcoal" transition that feels softer than pure black but more grounded than grey.

---

### 3. Typography: The Editorial Engine
The typography utilizes a "Technical vs. Humanist" pairing. **Space Grotesk** (Display/Headline) provides a geometric, IoT-inspired precision, while **Inter** (Body) ensures maximum legibility for complex technical documentation.

*   **Display (`display-lg` 3.5rem):** Reserved for hero statements. Use tight letter-spacing (-0.02em) to make the black text feel like a solid architectural block.
*   **Headline (`headline-lg` 2rem):** Used for project titles. Always in `primary` (#000000).
*   **Body (`body-lg` 1rem):** Used for case study descriptions. Use `on_surface_variant` (#474747) for long-form text to soften the contrast and improve reading endurance.
*   **Label (`label-md` 0.75rem):** Set in All Caps with 0.1rem letter-spacing. This is the "Metadata" voice, used for IoT sensor data, timestamps, or tech stacks.

---

### 4. Elevation & Depth: Tonal Layering
In a world without color, depth is your only tool for hierarchy. We move away from "drop shadows" toward "Tonal Stacking."

*   **The Layering Principle:** Place a `surface_container_lowest` (#ffffff) card atop a `surface_container` (#eeeeee) background. This creates a natural, "physical" lift.
*   **Ambient Shadows:** If a floating element (like a mobile navigation bar) is required, use an ultra-diffused shadow: `rgba(26, 28, 28, 0.04)` with a 40px blur and 20px offset. It should look like a soft glow of light, not a shadow.
*   **The "Ghost Border" Fallback:** For interactive elements like input fields, use `outline_variant` (#c6c6c6) at 20% opacity. It should be barely visible—a "suggestion" of a boundary.
*   **Glassmorphism:** For IoT dashboard overlays, use `surface_container_low` with a `backdrop-filter: blur(12px)`. This allows the "code" or "hardware maps" underneath to bleed through visually without distracting the user.

---

### 5. Components: Minimalist Primitives
All components share a **0px Border Radius** scale. Sharp corners convey the precision of an engineer.

*   **Buttons:**
    *   *Primary:* Solid `primary` (#000000) background, `on_primary` (#e2e2e2) text. No border.
    *   *Secondary:* `surface_container_high` (#e8e8e8) background. No border.
    *   *Interaction:* On hover, shift Primary to `primary_container` (#3b3b3b).
*   **Cards & Lists:** Prohibit divider lines. Use **Spacing 12** (4rem) to separate project entries. The absence of lines forces the user’s eye to follow the typographic hierarchy.
*   **Input Fields:** Use a simple bottom-border of `outline` (#777777). No background fill, unless in an error state (`error_container`).
*   **IoT Status Chips:** Use `secondary_container` (#d4d4d4) with `label-md` text. These should feel like physical labels stuck onto hardware.
*   **Terminal/Code Block:** Use `inverse_surface` (#2f3131) as the background with `inverse_on_surface` (#f0f1f1) text to create a high-contrast "Dark Mode" moment within the Light Mode system.

---

### 6. Do’s and Don'ts

**Do:**
*   **Do** use **Spacing 20** (7rem) between major sections. Generous white space is the "luxury" element of this system.
*   **Do** use asymmetrical layouts (e.g., a 2rd/1rd split grid) to prevent the portfolio from looking like a standard Bootstrap site.
*   **Do** use `on_surface_variant` (#474747) for secondary information to create a visual "recession" compared to primary headings.

**Don't:**
*   **Don't** use rounded corners (`0px` is the absolute rule). Even a 2px radius breaks the "Digital Architect" aesthetic.
*   **Don't** use 100% black for body text; it "vibrates" too much on white. Use `on_surface` (#1a1c1c).
*   **Don't** use icons unless they are strictly necessary for IoT data visualization. If used, they must be 1.5px stroke weight, no fills.
*   **Don't** use dividers. If you feel the need to separate two things, increase the spacing token by one level.