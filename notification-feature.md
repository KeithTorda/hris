# Modern 2026 Notification Feature Plan

## Goal
Implement a fully-featured, modern (2026 standards) notification bell system in the dashboard with real-time WebSocket updates, action-based deep-linking, and read/unread state management.

## Tasks
- [ ] Task 1: Update `Notification` model to support advanced payload data (links, action types, priority) → Verify: Model fields updated in DB schema (if needed) and model class.
- [ ] Task 2: Enhance `NotificationController` to handle marking individual notifications as read and fetching paginated/infinite scroll history → Verify: AJAX endpoints return correct JSON payload.
- [ ] Task 3: Refactor the WebSocket Server (`bin/server.php` and `core/Socket.php`) to push structured, rich data payloads to specific users → Verify: WS server broadcasts correctly to target `user_id`.
- [ ] Task 4: Redesign the Notification Bell UI (`views/partials/header.php`) with 2026 modern aesthetics (glassmorphism, smooth animations, grouped by today/yesterday) → Verify: UI looks modern, dropdown renders correctly with new styles.
- [ ] Task 5: Implement deep-linking in the UI so clicking a notification redirects to the relevant context (e.g., specific PDS, Leave application) and marks it read → Verify: Clicking a notif updates its state and redirects properly.
- [ ] Task 6: Hook existing business logic (e.g., Leave approvals, PDS changes) to emit these rich notifications via WebSocket → Verify: Triggering a test action physically pushes a notification to the target user.

## Done When
- [ ] User receives real-time, beautifully styled notifications dynamically injected into the header.
- [ ] Notifications link directly to actionable pages (PDS, Leaves, etc.).
- [ ] Unread counters and states are accurately updated without full page reloads.
