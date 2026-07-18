# PRD — Kesav Aarogyam Naturopathy Website (CodeIgniter 4)

## Original Problem Statement
Recreate https://aarogyamnaturopathy.in/ in CodeIgniter with an old classic theme, and add:
- Online appointment booking with calendar
- Patient treatment history dashboard
- Blog / articles on naturopathy
- Services catalog with detailed pages
- Testimonials & doctor profiles
- Contact form with email notifications
- Admin panel to manage content (appointments, blogs, services)
- Multi-language (English + Hindi)
- Razorpay payment gateway
- Default admin logins
- One-click install for shared hosting

## User Personas
1. **Public visitor** — browses services, doctors, testimonials, blogs, gallery, contact.
2. **Patient (registered)** — books appointments, pays via Razorpay, sees upcoming/completed visits + treatment history + profile.
3. **Admin (Vaidya / staff)** — manages appointments, adds treatment records, CRUD on services/blogs/doctors/testimonials/users, reads contact messages.

## Core Requirements (static)
- Old classic Vintage Ayurvedic theme (parchment, sepia, saffron, gold, forest palette).
- Bilingual EN / HI with per-model translated columns.
- Bcrypt auth with role-based filters (auth, admin, locale).
- Razorpay Standard Checkout + server-side signature verification.
- SMTP email for contact + new appointment.
- Shared hosting friendly (SQLite fallback, MySQL default, browser installer).

## What's Been Implemented (2026-01)
- ✅ CI4 project scaffold, Composer deps (razorpay/razorpay, phpmailer/phpmailer)
- ✅ 8 DB tables via migration (users, services, doctors, blogs, testimonials, appointments, treatment_history, contact_messages)
- ✅ Seeder with default admin, sample patient, 12 services, 2 doctors, 3 blog posts, 3 testimonials
- ✅ Filters: AuthFilter, AdminFilter, LocaleFilter
- ✅ Controllers: Home, Services, Doctors, Blog, Contact, Auth, Dashboard, Appointment, Payment, Admin\* (Dashboard/Appointments/Services/Blogs/Doctors/Testimonials/Users/Contacts)
- ✅ Vintage classic CSS (`public/assets/css/vintage.css`) — parchment BG, grain overlay, Cinzel/Cormorant/Devanagari, ornate corner cards, ornamental dividers
- ✅ Public pages: Home, About, Services list/detail, Doctors list/detail, Blog list/detail, Gallery, Testimonials, Contact
- ✅ Patient dashboard: stats, upcoming, history, profile edit
- ✅ Appointment: book form (date + time slots), success page with Razorpay popup, cancel
- ✅ Payment: create order + verify signature endpoints (JSON)
- ✅ Admin: dashboard w/ stats, appointment manage + add treatment record, CRUD for services / blogs / doctors / testimonials, users list, contact messages
- ✅ Language files EN + HI, locale switcher in top ribbon
- ✅ SMTP email templates for contact + booking
- ✅ Browser-based `install.php` wizard (auto-writes .env, runs migrate + seed)
- ✅ README.md with setup instructions + `aarogyam-codeigniter.zip` build at `/app/`
- ✅ End-to-end tested locally: all public routes 200, auth login works, admin panel accessible, appointment booked (redirects to success page)

## Prioritized Backlog

### P1
- Email queue / async delivery (currently synchronous send may slow booking submit)
- Image uploader for admin (currently image path field only)
- Rich-text editor (TinyMCE / Quill) for blog body
- Slot availability check (prevent double-booking same doctor+time)

### P2
- SMS reminders via Twilio
- Google Calendar sync for confirmed appointments
- Refund flow for Razorpay
- Patient forgot password / reset email
- Downloadable prescription PDF
- Instagram gallery auto-import

## Deployment
- Not deployed on this platform (PHP stack). Deliverable is the CI4 codebase.
- ZIP at `/app/aarogyam-codeigniter.zip` (~7.7 MB)
- User uploads to shared hosting, visits `/install.php`, and it's live.

## Default Credentials (change immediately in production)
See `/app/memory/test_credentials.md`.
