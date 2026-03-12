# Leave Ledger Implementation

## Goal
Implement a digital leave ledger that maintains a continuous running balance across years, utilizing manual/batch accrual and a dedicated Year Close process for carrying over balances.

## Notes & Business Rules
- **Automation:** Manual/Batch Entry for accruals (handles prorated first month, e.g., 1.208).
- **Computation:** `Current Balance = Previous Balance + Earned - Used w/ Pay`.
- **Sick Leave:** `SL Earned = VL Earned`.
- **Without Pay:** Leaves taken without pay are recorded for informational purposes only and do not deduct from the running balances.
- **Year-End:** No automatic reset. Instead, a "Year Close" action freezes the prior year's ending balances and copies them as the beginning balances for the new year.

## Tasks
- [x] Task 1: Create database schema for `leave_ledgers` (fields: employee_id, year, month, vl_earned, vl_used_pay, vl_used_nopay, vl_balance, sl_earned, sl_used_pay, sl_used_nopay, sl_balance) → Verify: Table successfully created.
- [x] Task 2: Implement HR Interface for Manual/Batch Entry of monthly accruals (VL/SL Earned) and leaves taken → Verify: HR can input/save values and leave blanks (treated as 0).
- [x] Task 3: Develop Calculation Engine to compute running balances month-to-month based on the specified formulas → Verify: System correctly calculates continuous running balances for a test employee across months.
- [x] Task 4: Implement the "Year Close" Process to freeze the ending year and port balances to the beginning of the next year → Verify: Triggering year close creates correct next-year initial records.
- [x] Task 5: Build Leave Ledger Card UI for employees and HR to view the history with correct columns mirroring the Excel sheet → Verify: UI accurately displays the running ledger logic.

## Done When
- [x] Month-to-month and year-to-year running balance calculations map exactly to the Excel logic.
- [x] HR can successfully perform a "Year Close" procedure.
- [x] "Without pay" leaves act as informational records only.
