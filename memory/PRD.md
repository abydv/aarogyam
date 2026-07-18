# PRD — Kesav Aarogyam Naturopathy Website (CodeIgniter 4)

## Original Problem Statement
Recreate https://aarogyamnaturopathy.in/ in CodeIgniter with an old classic theme + full CMS + booking + payments. Follow-up requirements (2026-01-19):
- Admin can edit ALL homepage/site content
- Gallery synced with Instagram + Facebook
- SEO features to rank #1 for naturopathy searches
- Homepage banner slider with banner images
- Doctor profiles on homepage
- Appointment booking configurable via admin
- Proper payments accounting (NO cash on delivery, online only)
- Configurable discount coupons
- User selects multiple services during booking
- Deployable on shared hosting via one-click install

## User Personas
1. **Public visitor** — browses banner slider, services, doctors, testimonials, blogs, IG/FB gallery.
2. **Patient** — registers, books multi-service appointments, applies coupons, pays online via Razorpay, reviews dashboard/history/profile.
3. **Admin** — full CMS via `/admin`: edits every visible piece of content, manages all resources.

## Core Requirements (static)
- Vintage classic theme (parchment/saffron/gold/forest palette + Sanskrit shloka).
- Bilingual EN/HI with per-model translated columns AND per-setting translated keys.
- Bcrypt auth + role-based filters.
- Online payment only — Razorpay Standard Checkout + signature verification + payments accounting log.
- SEO: meta/OG/Twitter, JSON-LD schema (MedicalOrganization, MedicalTherapy, Physician, Article), sitemap.xml, robots.txt, hreflang.
- Multi-service booking with coupon + tax + slot availability.
- Configurable weekly working hours, per-slot capacity, holidays.
- Editable everything: hero title/subtitle/shloka, about, contact info, social handles, SEO defaults, booking config, footer, banners.

## What's Been Implemented

### v1 (2026-01-18) — Initial MVP
- CI4 scaffold, 8 tables, 12 sample services, 3 blogs, 3 testimonials, 2 doctors
- Vintage classic theme with Cinzel/Cormorant/Devanagari typography
- Auth, dashboard, admin CRUD (services/blogs/doctors/testimonials/users/contacts/appointments)
- EN + HI locale switch
- Razorpay booking flow

### v2 (2026-01-19) — Extended Feature Set
- ✅ **Settings CMS** — 40+ editable keys grouped by section (site / homepage / contact / social / SEO / booking / footer). Admin edits everything from `/admin/settings`.
- ✅ **Banner Slider** — auto-rotate, prev/next, dot pagination; 3 SVG default banners (Panchkarma / Shirodhara / Vaidyas) auto-generated in `public/assets/img/banners/`. Full admin CRUD at `/admin/banners`.
- ✅ **Instagram + Facebook Sync** — LightWidget iframe for IG (admin pastes widget ID, zero API keys). FB timeline plugin iframe. Displays on homepage + `/gallery`.
- ✅ **SEO Suite**
  - Meta title/description/keywords + OpenGraph + Twitter cards
  - JSON-LD schemas: MedicalOrganization/LocalBusiness on every page, MedicalTherapy on service pages, Physician on doctor pages, Article on blog posts
  - `/sitemap.xml` auto-generated from services, doctors, blogs
  - `/robots.txt`
  - `hreflang` alternates for EN/HI
  - GA / GTM / Google & Bing site verification (editable in Settings)
  - `<link rel="canonical">`
- ✅ **Configurable Booking**
  - Working hours per weekday (start/end/slot minutes/max per slot/closed toggle)
  - Holidays / days off list
  - Advance-booking days, min-notice hours, consultation fee, tax %, terms (EN/HI), payment required toggle
  - Enable/disable booking site-wide
- ✅ **Payments Accounting** (`/admin/payments`)
  - Every Razorpay attempt logged in `payments` table (created / success / failed / refunded)
  - Dashboard: Today / This Month / Lifetime revenue + txn count
  - Reports (`/admin/reports`): 12-month revenue bar chart + top-booked therapies
  - **Online payment only — no cash on delivery.** UI states this explicitly.
- ✅ **Discount Coupons** (`/admin/coupons`) — percent or flat, min amount, max discount cap, valid-from/to, max uses, service restriction, active toggle. 3 seed coupons: `WELCOME10` (10% max ₹500), `FEST500` (₹500 off min ₹2000), `SHIRO20` (20% off Shirodhara only).
- ✅ **Multi-service Booking** — checkbox picker in booking form; live JS calculates subtotal, discount, tax, total; coupon applied via AJAX and re-validated on change. Junction table `appointment_services` stores each therapy + price snapshot.
- ✅ **Dynamic Slot Availability** — AJAX slot fetch from `/appointment/slots` given date; respects working hours, holidays, and current bookings capacity.
- ✅ **WhatsApp Floating Action Button** with pulse animation → opens `wa.me/<number>` with pre-filled message
- ✅ Extended admin sidebar with 15 sections

### DB Schema Additions (migration `ExtendedFeatures`)
- `settings` (key/value/type/label/section) — CMS
- `banners` (bilingual title/subtitle, image, cta, sort_order, is_active)
- `working_hours` (day_of_week 0-6, start/end/slot_minutes/max_per_slot/is_closed)
- `holidays` (date, reason)
- `coupons` (code, type, value, min_amount, max_discount, valid range, max_uses, uses_count, service_id, is_active)
- `appointment_services` (junction: appointment_id, service_id, price)
- `payments` (appointment_id, user_id, amount, razorpay_order_id, razorpay_payment_id, status, raw_response)
- Altered `appointments`: added `subtotal`, `discount`, `coupon_code`

### End-to-End Test Coverage (curl)
- Public routes: all 200 ✓
- Admin routes: all 200 with admin session ✓
- `/sitemap.xml` returns valid XML ✓
- `/robots.txt` returns policy ✓
- Coupon apply: `WELCOME10` on ₹3000 → ₹300 discount ✓
- Slot fetch for next Monday → 9 slots returned ✓
- Multi-service booking (2 services + coupon) → success page created ✓
- SEO meta tags present in HTML head ✓
- JSON-LD organization schema rendered ✓

## Prioritized Backlog

### P1
- Rich-text (WYSIWYG) editor for blog body & long text settings
- Image upload UI in admin (currently image path field only)
- Refund flow via Razorpay admin action
- Booking confirmation email to patient (currently only admin gets email)

### P2
- SMS reminders via Twilio 24h before appointment
- Google Calendar auto-sync for confirmed appointments
- Real-time Instagram Graph API integration (currently LightWidget embed — needs user to set up widget ID)
- Patient forgot-password / reset-email flow
- PDF prescription downloader
- Advanced coupon: per-user usage limit
- Multi-payment-gateway abstraction (add PhonePe, PayU)

## Deployment
- Non-native to this platform (PHP/CI4). Delivered as `/app/aarogyam-codeigniter.zip` (~7.8 MB).
- Upload to any cPanel/Hostinger/Bluehost shared hosting, visit `/install.php`, wizard writes `.env`, runs both migrations + seeders.

## Default Credentials
See `/app/memory/test_credentials.md`.
