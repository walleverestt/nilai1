# Aesthetic Maroon Dashboard TODO

## Status: Planning → Implementation

**Plan:**

1. Create Eloquent models for counts
2. Update routes/web.php dashboard route with DB counts
3. Replace `resources/views/layouts/app.blade.php` with maroon sidebar layout
4. Create `resources/views/dashboard.blade.php` with 4 stat cards
5. Update `resources/views/layouts/navigation.blade.php` (optional - merge into sidebar)

**Steps:**

- [x] Create 5 models (Grade, Subject, Teacher, Student, Score)
- [x] Edit routes/web.php
- [x] Create dashboard.blade.php
- [x] Overwrite app.blade.php with maroon sidebar layout
- [x] Remove Breeze navigation (integrated into sidebar)
- [ ] Test with `php artisan serve`

**Next:** Delete unused navigation.blade.php and test
