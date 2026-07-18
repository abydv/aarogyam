# Kesav Aarogyam — CodeIgniter 4 Website

An authentic vintage-classic redesign of https://aarogyamnaturopathy.in with a full-featured naturopathy management system.

## Features

- 🕉️ **Vintage classic Ayurvedic theme** — parchment palette, Cinzel + Cormorant Garamond + Devanagari Sanskrit typography, ornamental dividers
- 🌐 **Bilingual (English + Hindi)** — toggle via top ribbon (`/lang/en` `/lang/hi`)
- 📅 **Online appointment booking** with calendar + preferred time slots
- 💳 **Razorpay payment gateway** (standard checkout with signature verification)
- 👤 **Patient dashboard** — upcoming appointments, treatment history, profile
- 🩺 **Treatment history records** (added by admin per appointment)
- 🧑‍⚕️ **Doctor profiles** with detailed bios
- 📚 **Blog / Journal** with EN + HI bodies (HTML), pagination
- 🎯 **Services catalog** with detail pages, categories, pricing
- 💬 **Testimonials** ("The Healed Speak") with star ratings
- 📧 **Contact form** with SMTP admin email notifications
- 🖼️ **Gallery**
- 🛠️ **Full admin panel** for appointments, services, blogs, doctors, testimonials, users, and messages
- 🔐 **Bcrypt password hashing** + session-based auth with role-based filters (patient / admin)

## Tech Stack

- CodeIgniter 4.7
- PHP 8.1+
- MySQL 5.7+ / MariaDB / SQLite 3
- Razorpay PHP SDK
- Fonts: Cinzel, Cormorant Garamond, Tiro Devanagari Sanskrit (Google Fonts)
- Icons: Font Awesome 6 (CDN)

---

## 🚀 One-Click Install on Shared Hosting (cPanel / Hostinger / etc.)

1. **Upload** the entire `aarogyam/` folder to your hosting account.
2. **Set document root** of your domain → `aarogyam/public/`
   (Or if you cannot: keep the entire folder outside `public_html`, and put only the contents of `public/` inside `public_html` — then edit `public_html/index.php` `$pathsPath` to point to `../aarogyam/app/Config/Paths.php`.)
3. Ensure the `writable/` folder is **writable** (chmod 755 or 777).
4. Ensure PHP **8.1+** is enabled with extensions: `intl`, `mbstring`, `pdo`, `mysqli` (or `sqlite3`), `curl`, `gd`, `zip`.
5. Create a MySQL database in cPanel and note credentials.
6. Visit **`https://yourdomain.com/install.php`** in your browser.
7. Fill in the wizard: DB credentials, Razorpay keys, SMTP, contact details.
8. Click **Install** — migrations + seeders run automatically.
9. **DELETE** `install.php` after successful install.
10. Log in at `/auth/login` with the default admin credentials:
    - Email: **admin@aarogyamnaturopathy.in**
    - Password: **admin@123**
    - **Change immediately** after first login.

---

## 🧑‍💻 Local Development

```bash
cd aarogyam
composer install
cp env .env             # edit .env: app.baseURL, DB, Razorpay, SMTP
php spark migrate
php spark db:seed DefaultSeeder
php spark serve --port=8080
# open http://localhost:8080/
```

Default logins after seeding:
- Admin:   `admin@aarogyamnaturopathy.in` / `admin@123`
- Patient: `patient@test.com` / `patient@123`

---

## 🔗 Key Routes

| Path                                | Description                                  |
|-------------------------------------|----------------------------------------------|
| `/`                                 | Home                                         |
| `/about` `/services` `/doctors` `/blog` `/gallery` `/testimonials` `/contact` | Public pages |
| `/services/{slug}` `/blog/{slug}` `/doctors/{slug}` | Detail pages                 |
| `/book-appointment`                 | Book appointment                             |
| `/lang/en` `/lang/hi`               | Switch language                              |
| `/auth/login` `/auth/register`      | Patient auth                                 |
| `/dashboard` `/dashboard/appointments` `/dashboard/history` `/dashboard/profile` | Patient dashboard |
| `/appointment/success/{id}`         | Booking confirmation + Razorpay checkout     |
| `/admin` `/admin/appointments` `/admin/services` `/admin/blogs` `/admin/doctors` `/admin/testimonials` `/admin/users` `/admin/contacts` | Full admin panel |

---

## 💳 Razorpay

Standard checkout with server-side signature verification. Configure in `install.php` wizard or `.env`:
```
razorpay.keyId = 'rzp_test_XXXXXXXXXXXX'
razorpay.keySecret = 'XXXXXXXXXXXXXXXXXXXX'
```
Get keys → https://dashboard.razorpay.com → Settings → API Keys. Use `rzp_test_*` for tests, `rzp_live_*` for production.

## 📧 SMTP

```
email.SMTPHost = 'smtp.gmail.com'
email.SMTPUser = 'you@gmail.com'
email.SMTPPass = 'app-password'
email.SMTPPort = 587
email.SMTPCrypto = 'tls'
email.adminEmail = 'admin@yoursite.com'
```
Gmail requires an [App Password](https://myaccount.google.com/apppasswords).

## 🎨 Theme

Palette variables in `public/assets/css/vintage.css`:
```css
:root{
  --parchment:#f6ecd4; --saffron:#c47616;
  --forest:#3d5a28;    --gold:#b58a3c;
  --maroon:#7a1f1f;    --sepia:#7a4a1e;
}
```

## 🔒 Security

- Bcrypt password hashing (`password_hash`)
- Razorpay signature verified via SDK `verifyPaymentSignature`
- `.env` and `writable/` must be outside public root
- Delete `install.php` after use

## License
MIT
