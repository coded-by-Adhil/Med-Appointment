# Med-Appointment: Progress

Doctor appointment system built with Laravel.

**Last updated:** 2026-12-30 (last feature commit: `e279239`)

> **Starting a new session?** Ask: "Read progress.md before we start."

---

## 1. Basics

- Laravel 13, PHP 8.3, MySQL (database `med_book`), Pest for tests
- Theme: Doccure HTML template, assets in `public/backend/assets/`
- Course followed: `easylearningbd/laravel-doctorproject-vibecode-with-claude`
- Run tests: `php artisan config:clear`, then `php artisan test`. **With cached config the tests run on
  `med_book` and erase it** (this happened on 2026-12-30).

## 2. Project rules

- Patients and doctors share the `users` table. `role`: 1 = patient, 2 = doctor.
- Admins are in a separate `admins` table.
- Repeating doctor data (experience, education, clinics, hours and so on) is in child tables.
- Awards and Insurance are left out.
- Login `/login` for both. Patient goes to `/dashboard`, doctor to `/doctor/dashboard`.
- Register: `/register` = patient, `/doctor/register` = doctor. Admin login: `/agent/login`.
- Work step by step: finish one task, then wait for the next instruction.

### Adapting course code

| Course code uses | Use in this project |
|---|---|
| middleware `doctor` | `['auth', 'verified', 'role:doctor']` |
| middleware `patient` | `['auth', 'verified', 'role:patient']` |
| layout `doctor.doctor_master` | `doctor.body.docotor_master` (spelling is intentional) |
| layout `patient.patient_master` | `patient.body.patient_master` |

The theme's `script.js` starts plugins by element id or class. For example, `id="phone"` expects a
country-code plugin that is not loaded, so avoid that id.

## 3. Done

### Login and accounts
- [x] Patient and doctor registration and login
- [x] Role-based access to each dashboard

### Admin
- [x] Login, logout and dashboard
- [x] Specialities: add, edit, delete

### Doctor dashboard
- [x] Profile: basic details, photo, languages, memberships
- [x] Experience
- [x] Education
- [x] Clinics (logo and gallery)
- [x] Business hours
- [x] Specialities and services (with prices)
- [x] Change password

### Patient dashboard
- [x] Profile settings with photo (`/patient/setting`)
- [x] Change password (`/patient/change/password`)

### Frontend (public site)
- [x] Home page `/` with the "Our Highlighted Doctors" slider (up to 12 doctors)
- [x] Sample data: 7 made-up doctors
  - Add: `php artisan db:seed --class=SampleDoctorSeeder`
  - Remove before going live: `User::where('email', 'like', '%@sample.example.com')->delete();`

- [x] Doctor details page `/doctor/details/{id}`
  - Real doctors show only saved data. Sample doctors (`@sample.example.com`) also get demo content
    (`app/Support/DemoDoctorProfile.php`), which is never saved.

### Booking (built 2026-12-29)
- [x] `/doctor/booking/{id}/{step}`: logged-in patients only. Speciality and services, type, date and time,
  information, payment, confirmation. Rules are in `app/Support/BookingRules.php`.
- [x] Tables `bookings` and `payments`. Status: Pending, Confirmed, Completed, Cancelled.
- [x] Times: 30-minute slots from business hours, 30 days ahead, India time (`config/booking.php`).
- [x] Invoices are generated for bookings.
- [x] My Appointments (`/patient/bookings`) uses `bookings/appointments.blade.php`: Upcoming, Cancelled and
  Completed tabs, search, pagination. Message, cancel, Attend and grid view buttons do nothing yet.
- [x] Patient: dashboard (with Invoices tab), My Appointments, printable invoice.
- [x] Doctor: dashboard (with Recent Invoices), `/doctor/appointments` (confirm, complete, cancel).
- Payment is test mode (no gateway). Only card type and last 4 digits are saved. Cancelling marks it Refunded.

## 4. Not done yet

- [ ] Real payment gateway and real refunds
- [ ] Email notifications, patient cancel and reschedule

- [ ] Doctor bio field (the details page shows a bio only for sample doctors)
- [ ] Other home page sections in `resources/views/frontend/layout/`. They are not included yet;
      some need things that don't exist (`SiteSetting` model, FAQ data).
- [ ] Ratings and favourites (removed from the doctor cards for now)
- [ ] Patient sidebar pages still pointing to template `.html` files (favourites, dependants,
      medical records, wallet, messages, vitals). Parts of both dashboards are still template data.
- [ ] Doctor sidebar "Invoices" link still points to the template `invoices.html`

## 5. Known issues

- 10 tests fail in the starter-kit tests (two-factor, profile, settings, security). The last full run
  had 273 of 288 passing (5 not run or skipped).
- The public header links to `index.html`, `login.html` and `register.html`, and no longer
  shows Dashboard/Logout to signed-in users.
- Deleting a patient or doctor account also deletes their bookings and payments.
- The home page downloads about 5.8 MB, mostly theme CSS, fonts and images.
- Uploaded photos are not resized (up to 4 MB each).

## 6. Where things are

| What | Where |
|---|---|
| Routes | `routes/web.php` |
| Controllers | `app/Http/Controllers/{Admin,Doctor,Patient,Frontend,Auth}` |
| Form validation | `app/Http/Requests/{Doctor,Patient}` |
| Views | `resources/views/{admin,doctor,patient,frontend,auth}` |
| Tests | `tests/Feature/{Doctor,Patient,Frontend}` |

## 7. Session log

Add a short entry here after each piece of work.

- **2026-12-27:** Checked doctor change password. Fixed the patient settings route error. Built patient
  profile and change password. Made the home page doctor list dynamic. Created this file.
- **2026-12-29:** Made the doctor details page dynamic, with tests in
  `tests/Feature/Frontend/DoctorDetailsTest.php`. Full run: 10 starter-kit tests failing, same before and after.
- **2026-12-29:** Built the booking system, payments, invoices and appointment lists, with tests in
  `tests/Feature/Booking/`. The sample seeder now adds business hours.
- **2026-12-30:** Made the My Appointments page dynamic. A test run with cached config erased the local
  `med_book` data; no backup or binary log. Uploaded files in `storage/app/public` are still there.
