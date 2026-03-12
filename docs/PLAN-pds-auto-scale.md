# PDS Auto-Scale Printing Feature

## Context Check
- **User Request:** Auto-adjust text sizes in the PDS Print form when information is too long, to prevent it from overlapping or overflowing.
- **Decision:** As confirmed by the user, we will dynamically shrink the font size (Auto-scaling) to keep all text within its designated box, instead of adding new pages or word wrapping.

## Scope & Objective
Implement a frontend script inside `c:\xampp\htdocs\core\views\employees\print_pds.php` that calculates the text bounds against the container bounds for each `.data-cell`. If the text overflows vertically or horizontally, the script progressively reduces the inline `font-size` until it fits perfectly.

## Task Breakdown

### 1. Identify Target Elements
- Target all `<td>` and `<div>` elements inside `print_pds.php` that contain dynamic userdata, commonly classed as `.data-cell`.

### 2. Implement the Auto-Scale Script
- Insert a `<script>` block before the closing `</body>` tag of `print_pds.php`.
- The script will:
  - Select all `.data-cell` nodes.
  - Loop through each node on `DOMContentLoaded`.
  - While `element.scrollHeight > element.clientHeight` OR `element.scrollWidth > element.clientWidth`, reduce the element's `style.fontSize` by `0.5pt`.
  - Set a minimum floor (e.g., `4pt`) to ensure it doesn't become microscopically small and cause infinite loops.

### 3. Edge Cases
- Ensure the script runs *before* the browser's native print dialog opens.
- If the user uses `window.print()` triggered via JS, ensure the scaling happens prior to the print dispatch.
- Protect checkbox tables (`.checkbox-container`) or structural icons from being shrunk unintentionally by scoping the scale strictly to text-only nodes.

## Agent Assignments
- **`@frontend-specialist`**: Execute the Javascript snippet insertion and CSS adjustments for the print view. 

## Verification Checklist
1. Provide a dummy PDS record with extensively long strings for Name, Address, Work Experience, and Seminar Titles.
2. Render `print_pds.php` in the browser.
3. Visually confirm that the long texts have smaller fonts but stay entirely within their table cell borders.
4. Open the Browser Print Preview (Ctrl+P) and verify the scaling persists in the generated PDF/Print preview.
