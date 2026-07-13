# TODO - Upgrade Role Access (Admin & Pegawai)

- [x] Add migration to add `role` column to `users` table (default `admin`)
- [ ] Update `app/Models/User.php` with `role` fillable + role helpers
- [ ] Create `RoleMiddleware` for role-based authorization
- [ ] Register middleware alias `role` in `bootstrap/app.php`
- [ ] Refactor `routes/web.php` to split admin-only and admin/pegawai modules
- [ ] Update navigation UI to show menus based on role
- [ ] Run migration and verify route/menu behavior
