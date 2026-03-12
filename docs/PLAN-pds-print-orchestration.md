# PLAN-pds-print-orchestration

## Context
- **User Request:** The user provided multiple reference images of a perfectly printed CS Form 212 (Personal Data Sheet) on a long bond paper (8.5" x 13"). The goal is to perfectly replicate this physical layout in the `print_pds.php` browser print view. Tables must not exceed the paper bounds, and text should auto-fit without breaking the strict table structures. 
- **Decisions Made:** The layout must be strictly portrait, precisely measured for Long/Legal paper, with robust text-scaling and overflow prevention.
- **Task Type:** UI/Design + Testing

## Phase 1: Orchestration Strategy
Because this is an orchestration task, we will employ a minimum of 3 specialist agents to execute the solution in parallel (Phase 2).

### Agent Assignments (Minimum 3 Required)

1. **`@frontend-specialist` (UI Implementation)**
   - Re-architect the CSS `@page` and `.pds-page` definitions to enforce strict 8.5in x 13in or 8.5in x 14in boundaries depending on the standard "Long" paper the user's printer expects (often 8.5x13 in the Philippines).
   - Convert fixed `width` properties on tables to percentages or robust proportional units to prevent horizontal overflow.
   - Refine the text auto-scaling JavaScript so it calculates boundaries seamlessly across paginated tables.
   
2. **`@performance-optimizer` (Layout Refinement)**
   - Audit the DOM weight and CSS rendering speed, as huge legacy tables can cause browser print dialogue crashes.
   - Optimize the JavaScript auto-scaler: currently it triggers a layout reflow (`scrollHeight` reading) in a recursive loop which is highly inefficient for a 4-page data sheet. Improve the scaling math.

3. **`@test-engineer` (Verification)**
   - Run layout tests and UI validation.
   - Execute project checklists (`ux_audit.py` or `playwright_runner.py` if available) to ensure print styling does not break across different data sizes.

## Execution Requirements
- Do not write code until the user approves this plan.
- Upon approval, invoke the listed agents with the correct context.
- Finalize with a unified Orchestration Report.
