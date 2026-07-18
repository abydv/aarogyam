# PRD — Kesav Aarogyam Naturopathy Website (CodeIgniter 4)

## Original Problem Statement
Clone https://aarogyamnaturopathy.in in CodeIgniter with vintage classic theme + full CMS + booking + payments.

Follow-ups (2026-01-19):
- Multi-gateway payments (Razorpay + PhonePe) with admin toggle
- Working hours days customizable by admin (per-day open/close, slots, capacity)
- New roles beyond patient/admin: **editor** (blogs) and **receptionist** (appointments+bills)
- Auto-generated **bill/invoice** on booking, editable by admin, printable/PDF

## What's Been Implemented

### v3 (2026-01-19) — Multi-gateway, Roles, Billing
- ✅ **Multi payment gateway** — Razorpay + PhonePe both supported. Admin sets default gateway and enables/disables each in `/admin/settings → Payment`. On checkout success page, patient picks gateway (radio buttons appear only when >1 enabled). Payment record logs `method` per attempt.
- ✅ **PhonePe integration** — direct HTTP with X-VERIFY sha256 signature (payload+path+saltKey)+`###`+saltIndex. UAT sandbox / PROD toggle. Redirect flow returns to `/payment/phonepe/callback/{apptId}` where status is queried and marked paid.
- ✅ **Role-aware auth** — `AdminFilter` accepts role arguments (`admin:admin,editor` = allow admin OR editor). Routes group split by role. Non-privileged staff auto-redirected after login to their allowed section.
- ✅ **Staff & Roles admin** at `/admin/staff` — full CRUD for editor/receptionist/admin users. Primary admin protected from deletion.
- ✅ **Auto bill/invoice creation** on booking submit — new `bills` table with invoice number (prefix + year + increment), line items JSON, bill-to details, subtotal, discount, coupon, tax, terms.
- ✅ **Vintage invoice view** at `/bill/{id}` with UNPAID/PAID rotated stamp, "KESAV AAROGYAM" watermark, ornate borders. Print-friendly at `/bill/{id}/print` (auto-print via `window.print()`).
- ✅ **Admin bill editing** at `/admin/bills/{id}/edit` — modify line items (add/remove rows), bill-to name/email/phone/address/GSTIN, discount, tax %, notes, terms. Auto-recomputes subtotal/tax/total.
- ✅ **Mark paid manually** — admin can mark unpaid bill as paid with method + reference (for offline cases).
- ✅ **Patient invoice list** at `/dashboard/bills` — view/print any of their invoices.
- ✅ **Invoice settings** (`/admin/settings → Invoice`) — company name, address, phone, email, GSTIN, tax %, terms text, prefix, next number.
- ✅ **Working hours already customizable** per weekday: start/end/slot minutes/max per slot/closed toggle + holidays list at `/admin/hours` (accessible to admin + receptionist).

### Additive DB
- `bills` (invoice_number, bill_to_*, items_json, subtotal, discount, coupon_code, tax_percent, tax_amount, total, notes, terms, status, payment_method, payment_ref)
- Added 16 new settings under `payment.*` and `invoice.*` sections

### End-to-End Tests
- All 3 role logins → correct landing page ✓
- **Admin** can access `/admin/*` (all) → 200 ✓
- **Editor** blogs/blogs/new → 200; services/appointments/settings → 302 (blocked) ✓
- **Receptionist** appointments/bills/hours/payments → 200; blogs/settings → 302 ✓
- Multi-service booking with WELCOME10 coupon → creates AAR-2026-01001 (₹2430, unpaid) ✓
- Patient bill view page renders correctly with all invoice details + UNPAID stamp ✓
- PhonePe endpoint correctly returns "PhonePe disabled" when config off ✓

## v1 + v2 (previously delivered)
- Vintage classic theme (parchment/saffron/forest/gold, Cinzel + Cormorant + Devanagari Sanskrit)
- EN + HI bilingual with live switcher
- 15 database tables total
- Full admin CMS (40+ settings, banners CRUD, coupons, hours, services, doctors, blogs, testimonials)
- SEO (JSON-LD schemas, sitemap.xml, robots.txt, OpenGraph, hreflang, GA/GTM support)
- Banner slider with 3 default SVG banners
- Instagram + Facebook feed embed via LightWidget + FB Page plugin
- Multi-service booking with dynamic slot availability, coupons
- Payments accounting dashboard + revenue reports
- WhatsApp floating action button
- One-click `install.php` wizard for shared hosting

## Deployment
- Not deployed on this platform (PHP/CI4). Deliverable ZIP: `/app/aarogyam-codeigniter.zip` (7.8 MB).
- Upload to any cPanel/Hostinger shared hosting → visit `/install.php` → wizard sets `.env`, runs all migrations + all seeders → login → change default passwords.

## Prioritized Backlog

### P1
- WYSIWYG (TinyMCE / Quill) for blog body & long-text settings
- Image uploader UI in admin (currently image URL/path field only)
- Booking confirmation email to patient with Google Calendar `.ics` attachment
- Razorpay/PhonePe refund flow (admin action → API call)
- Editor role: allow viewing dashboard stats

### P2
- Twilio SMS reminders 24h before appointment
- Google Calendar auto-sync for confirmed bookings
- Patient forgot-password + reset email flow
- Per-user coupon usage cap
- Instagram Graph API (if user provides FB access token) — real-time feed instead of LightWidget iframe
- Multi-payment-gateway plug-in framework (add PayU, CCAvenue)
- No-show fee via Razorpay auth-holds

## Default Credentials
See `/app/memory/test_credentials.md`.
