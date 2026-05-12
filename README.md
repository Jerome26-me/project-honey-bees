# 🐝 HoneyBee Co. — PHP + MySQL Business Website

A complete PHP/MySQL business website for a honeybee company, designed to run locally on **XAMPP** and edited in **VS Code**.

## Features

- **Auth & Security**
  - Sign-up with email + contact info
  - Verification by **Email or Phone** (6-digit code shown for local testing — wire up SMTP/Twilio for production)
  - Login with **Email/Password** OR **Google OAuth**
  - **PHP sessions**, **PDO prepared statements**, **CSRF tokens**, **password_hash**
- **UI & Design**
  - Honey-themed responsive CSS (mobile-first)
  - Logo background on hero + nav bar: HOME · SERVICES · ABOUT · SAMPLES · REVIEWS
  - Swap the logo by replacing `assets/img/logo.png`
- **Membership tiers**
  | Tier | Fee | Permissions |
  |---|---|---|
  | BASIC | $0 | Standard buyer |
  | STANDARD | $5 | 10% discount on all orders |
  | PREMIUM | $30 | Reseller status (Sell button) + invite system |
- **Functionality** — Sell button is shown only to Premium members via if/else (`can_sell()`).

---

## 📋 Step-by-Step Setup (VS Code + XAMPP + MySQL)

### 1) Install the tools
1. Download and install **XAMPP**: https://www.apachefriends.org/ (includes Apache + MySQL + PHP)
2. Download and install **VS Code**: https://code.visualstudio.com/
3. (Recommended VS Code extensions) PHP Intelephense, PHP Debug, SQLTools.

### 2) Drop the project into XAMPP
1. Unzip this project.
2. Move the `honeybee` folder into your XAMPP `htdocs` directory:
   - Windows: `C:\xampp\htdocs\honeybee`
   - macOS: `/Applications/XAMPP/htdocs/honeybee`
   - Linux: `/opt/lampp/htdocs/honeybee`

### 3) Start Apache + MySQL
1. Open the **XAMPP Control Panel**.
2. Click **Start** next to **Apache** and **MySQL**.

### 4) Create the database
1. Open http://localhost/phpmyadmin in your browser.
2. Click **Import** → **Choose File** → select `sql/schema.sql` from this project → **Go**.
   - This creates the `honeybee_db` database, all tables, and seed products.
3. (Optional) Verify under the **Databases** tab that `honeybee_db` appears.

### 5) Configure the project
Open `includes/config.php` in VS Code and update if needed:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'honeybee_db');
define('DB_USER', 'root');     // default XAMPP user
define('DB_PASS', '');         // default XAMPP password is empty
```

### 6) (Optional) Enable Google Login
1. Go to https://console.cloud.google.com/ → APIs & Services → **Credentials**.
2. Create an **OAuth 2.0 Client ID** (Web application).
3. Add **Authorized redirect URI**: `http://localhost/honeybee/google_callback.php`
4. Copy the Client ID and Secret into `includes/config.php`:
   ```php
   define('GOOGLE_CLIENT_ID',     'xxxx.apps.googleusercontent.com');
   define('GOOGLE_CLIENT_SECRET', 'xxxx');
   ```

### 7) Open the project in VS Code
1. VS Code → **File → Open Folder…** → select the `honeybee` folder.
2. Edit any `.php` / `.css` file; refresh the browser to see changes.

### 8) Visit the site
- http://localhost/honeybee/

### 9) Test the flow
1. Click **Sign Up** → fill form, choose Email or Phone, submit.
2. The 6-digit verification code is shown in the yellow flash banner (this is the demo delivery — replace `signup.php` "DEMO DELIVERY" block with PHPMailer/Twilio in production).
3. Enter the code on `verify.php`.
4. Pick a membership tier on `membership.php`.
5. As a **PREMIUM** user you'll see the **+ Sell a Product** button on `samples.php`.

### 10) Change the logo
Replace `assets/img/logo.png` with your own square PNG (transparent background recommended). The header, favicon, and hero background all update automatically.

---

## 📁 Project Structure
```
honeybee/
├── assets/
│   ├── css/style.css
│   └── img/logo.png         ← replace with your own logo
├── includes/
│   ├── config.php           ← DB + Google OAuth config
│   ├── db.php               ← PDO connection
│   ├── auth.php             ← session, CSRF, helpers
│   ├── header.php
│   └── footer.php
├── sql/
│   └── schema.sql           ← run this in phpMyAdmin
├── index.php                 (HOME)
├── services.php  about.php  samples.php  reviews.php
├── signup.php  verify.php  login.php  google_callback.php  logout.php
├── membership.php  order.php  sell.php
└── README.md
```

## 🔒 Security Notes
- Every SQL query uses **PDO prepared statements** (no concatenation).
- Passwords are stored with **`password_hash` / `password_verify`** (bcrypt).
- All forms include a **CSRF token** validated on POST.
- Session ID is regenerated on login.
- Output is escaped with `htmlspecialchars()`.

For production: serve over HTTPS, set `session.cookie_secure=1`, and replace the demo verification-code flash with real email (PHPMailer) and SMS (Twilio) sending.
