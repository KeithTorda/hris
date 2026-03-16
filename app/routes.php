<?php

// Define application routes here

// Authentication Routes
Router::get('/login', ['AuthController', 'login']);
Router::post('/login', ['AuthController', 'authenticate']);
Router::get('/register', ['AuthController', 'register']);
Router::post('/register', ['AuthController', 'store_registration']);
Router::get('/logout', ['AuthController', 'logout']);

// Password Reset Routes
Router::get('/forgot-password', ['AuthController', 'forgot_password_form']);
Router::post('/forgot-password', ['AuthController', 'send_reset_link']);
Router::get('/reset-password-form', ['AuthController', 'reset_password_form']);
Router::post('/reset-password', ['AuthController', 'process_reset_password']);

// Dashboard Routes (Protected)
Router::get('/', ['DashboardController', 'index'], ['AuthMiddleware']);
Router::get('/dashboard', ['DashboardController', 'index'], ['AuthMiddleware']);

// User Management Routes (Protected - Admin Only)
Router::get('/users', ['UserController', 'index'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);
Router::post('/users/store', ['UserController', 'store'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);
Router::post('/users/update/{id}', ['UserController', 'update'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);
Router::post('/users/reset-password/{id}', ['UserController', 'reset_password'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);
Router::post('/users/delete/{id}', ['UserController', 'delete'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);

// Employee Routes (Protected)
Router::get('/employees', ['EmployeeController', 'index'], ['AuthMiddleware', ['RoleMiddleware', ['admin', 'secretary']]]);
Router::get('/employees/separated', ['EmployeeController', 'separated'], ['AuthMiddleware', ['RoleMiddleware', ['admin', 'secretary']]]);
Router::get('/employees/create', ['EmployeeController', 'create'], ['AuthMiddleware']);
Router::get('/employees/export', ['EmployeeController', 'export'], ['AuthMiddleware', ['RoleMiddleware', ['admin', 'secretary']]]);
Router::post('/employees/store', ['EmployeeController', 'store'], ['AuthMiddleware', ['RoleMiddleware', ['admin', 'secretary']]]);
Router::post('/employees/assign/{id}', ['EmployeeController', 'assign'], ['AuthMiddleware', ['RoleMiddleware', ['admin', 'secretary']]]);
Router::post('/employees/deactivate/{id}', ['EmployeeController', 'deactivate'], ['AuthMiddleware', ['RoleMiddleware', ['admin', 'secretary']]]);
Router::post('/employees/reactivate/{id}', ['EmployeeController', 'reactivate'], ['AuthMiddleware', ['RoleMiddleware', ['admin', 'secretary']]]);
Router::post('/employees/pds/verify/{id}', ['EmployeeController', 'verify_pds'], ['AuthMiddleware', ['RoleMiddleware', ['admin', 'secretary']]]);
Router::post('/employees/pds/approve/{id}', ['EmployeeController', 'approve_pds'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);
Router::post('/employees/pds/lock/{id}', ['EmployeeController', 'lock_pds'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);
Router::post('/employees/delete/{id}', ['EmployeeController', 'delete'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);
Router::post('/employees/approve-pending/{id}', ['EmployeeController', 'approve_pending'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);
Router::get('/employees/print-pds/{id}', ['EmployeeController', 'print_pds'], ['AuthMiddleware', ['RoleMiddleware', ['admin', 'secretary']]]);
Router::get('/employees/pds-summary/{id}', ['EmployeeController', 'pds_summary'], ['AuthMiddleware', ['RoleMiddleware', ['admin', 'secretary']]]);
Router::get('/employees/edit/{id}', ['EmployeeController', 'edit'], ['AuthMiddleware', ['RoleMiddleware', ['admin', 'secretary']]]);
Router::post('/employees/update-pds/{id}', ['EmployeeController', 'update_pds'], ['AuthMiddleware', ['RoleMiddleware', ['admin', 'secretary']]]);

// Location AJAX Routes (public read-only data used by PDS forms)
Router::get('/locations/regions', ['LocationController', 'regions']);
Router::get('/locations/provinces/{id}', ['LocationController', 'provinces']);
Router::get('/locations/municipalities/{id}', ['LocationController', 'municipalities']);
Router::get('/locations/barangays/{id}', ['LocationController', 'barangays']);

// Client Self-Service Routes (Protected)
Router::get('/my-pds', ['EmployeeController', 'my_pds'], ['AuthMiddleware', ['RoleMiddleware', ['client']]]);
Router::post('/my-pds', ['EmployeeController', 'store_my_pds'], ['AuthMiddleware', ['RoleMiddleware', ['client']]]);

// Leave Management Routes (Protected)
Router::get('/leave-applications', ['LeaveController', 'index'], ['AuthMiddleware']);
Router::get('/leave-applications/create', ['LeaveController', 'create'], ['AuthMiddleware', ['RoleMiddleware', ['admin', 'secretary']]]);
Router::post('/leave-applications/store', ['LeaveController', 'store'], ['AuthMiddleware', ['RoleMiddleware', ['admin', 'secretary']]]);
Router::post('/leave-applications/review/{id}', ['LeaveController', 'review'], ['AuthMiddleware', ['RoleMiddleware', ['secretary', 'admin']]]);
Router::post('/leave-applications/approve/{id}', ['LeaveController', 'approve'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);
Router::post('/leave-applications/disapprove/{id}', ['LeaveController', 'disapprove'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);

Router::get('/leave-credits', ['LeaveCreditController', 'index'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);
Router::post('/leave-credits/accrue', ['LeaveCreditController', 'accrue'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);
Router::post('/leave-credits/override', ['LeaveCreditController', 'override'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);
Router::post('/leave-credits/undo', ['LeaveCreditController', 'undo'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);
Router::get('/leave-credits/liability/{id}', ['LeaveCreditController', 'liability_editor'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);
Router::post('/leave-credits/liability/{id}', ['LeaveCreditController', 'save_liability_editor'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);

// Monthly Leave Ledger Batch Entry
Router::get('/monthly-ledger/employee/{id}', ['MonthlyLedgerController', 'employee'], ['AuthMiddleware', ['RoleMiddleware', ['admin', 'secretary']]]);
Router::post('/monthly-ledger/save/{id}', ['MonthlyLedgerController', 'save'], ['AuthMiddleware', ['RoleMiddleware', ['admin', 'secretary']]]);
Router::post('/monthly-ledger/close-year/{id}', ['MonthlyLedgerController', 'closeYear'], ['AuthMiddleware', ['RoleMiddleware', ['admin', 'secretary']]]);

// Offices & Divisions Routes (Protected)
Router::get('/offices', ['OfficeController', 'index'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);
Router::post('/offices/store', ['OfficeController', 'store_office'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);
Router::post('/offices/update/{id}', ['OfficeController', 'update_office'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);
Router::post('/offices/delete/{id}', ['OfficeController', 'delete_office'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);

Router::post('/divisions/store', ['OfficeController', 'store_division'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);
Router::post('/divisions/update/{id}', ['OfficeController', 'update_division'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);
Router::post('/divisions/delete/{id}', ['OfficeController', 'delete_division'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);

// Positions Routes (Protected)
Router::get('/positions', ['PositionController', 'index'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);
Router::post('/positions/store', ['PositionController', 'store'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);
Router::post('/positions/update/{id}', ['PositionController', 'update'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);
Router::post('/positions/delete/{id}', ['PositionController', 'delete'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);

// Reports Module Routes (Protected)
Router::get('/reports', ['ReportController', 'index'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);
Router::get('/reports/generate', ['ReportController', 'generate'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);
Router::get('/reports/salary-schedules', ['ReportController', 'salary_schedules'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);
Router::post('/reports/salary-schedules/save', ['ReportController', 'save_salary_schedules'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);

// System Navigation Routes (Protected)
Router::get('/audit-log', ['SystemController', 'audit_log'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);
Router::get('/settings', ['SystemController', 'settings'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);
Router::post('/settings/update', ['SystemController', 'update_settings'], ['AuthMiddleware', ['RoleMiddleware', ['admin']]]);
Router::get('/profile', ['SystemController', 'profile'], ['AuthMiddleware']);
Router::post('/profile/password', ['SystemController', 'update_password'], ['AuthMiddleware']);
Router::post('/notifications/read-all', ['NotificationController', 'mark_all_read'], ['AuthMiddleware']);
Router::post('/notifications/clear-all', ['NotificationController', 'clear_all'], ['AuthMiddleware']);
Router::get('/notifications/read/{id}', ['NotificationController', 'read'], ['AuthMiddleware']);
Router::post('/notifications/mark-unread/{id}', ['NotificationController', 'mark_unread'], ['AuthMiddleware']);
Router::post('/notifications/delete/{id}', ['NotificationController', 'delete'], ['AuthMiddleware']);
