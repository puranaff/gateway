# 🚀 UPI Payment Gateway — Complete Setup & Deployment Guide
### 💡 100% Shared Hosting Compatible (No VPS Required!)
### Special Focus: Hostinger, cPanel, InterServer & DigitalOcean
### (English & हिंदी गाइड)

---

> ⚡ **IMPORTANT NOTE FOR BEGINNERS / BUYERS**:
> **You DO NOT need a expensive VPS or Ubuntu Server to run this script!**
> This UPI Gateway PHP script is 100% compatible with standard, affordable **Shared Hosting** (Hostinger Shared Hosting, cPanel Shared Hosting, InterServer Shared, Namecheap, GoDaddy, etc.).
> A VPS / Dedicated server is **completely optional** and only recommended for high-volume enterprise businesses.

---

# 🌐 PART 1: ENGLISH DOCUMENTATION

Welcome to the official deployment documentation for the **UPI Payment Gateway Source Code**. This guide provides step-by-step instructions for **Shared Hosting** (Hostinger, cPanel, InterServer) as well as optional **VPS Servers** (DigitalOcean).

---

## 1. 📋 Prerequisites & Hosting Requirements

| Requirement | Shared Hosting (Recommended for Beginners) | VPS Server (Optional) |
| :--- | :--- | :--- |
| **Hosting Type** | Any standard Shared Hosting (cPanel / hPanel) | Ubuntu 20.04/22.04 LTS Droplet |
| **PHP Version** | PHP **7.4**, **8.0**, **8.1**, or **8.2** | PHP 7.4 / 8.1 |
| **Database** | MySQL 5.7+ / MariaDB 10.3+ | MySQL Server 8.0+ |
| **SSL Certificate** | Free Let's Encrypt / Hostinger SSL (HTTPS) | Certbot SSL |
| **PHP Extensions** | `mysqli`, `curl`, `json`, `openssl`, `mbstring` | `mysqli`, `curl`, `json`, `openssl` |

---

## 2. ⚡ HOSTINGER SHARED HOSTING GUIDE (hPanel)

### Step 1: Upload Files via hPanel File Manager
1. Log in to your **Hostinger Account** -> Go to **hPanel**.
2. Navigate to **Websites** -> Click **Manage** on your domain.
3. Open **File Manager** -> Go to `public_html`.
4. Upload the project zip file and extract all contents directly inside `public_html`.

### Step 2: Create MySQL Database in Hostinger
1. In hPanel, go to **Databases** -> **Management**.
2. Create a New Database:
   - **Database Name**: `u944258537_gateways` (or custom name)
   - **Database Username**: (e.g. `u944258537_user`)
   - **Password**: Set a strong password and save it.
3. Click **Create**.

### Step 3: Run Web Installer
1. Open your browser and go to:
   ```
   https://yourdomain.com/install.php
   ```
2. Enter your Hostinger MySQL details:
   - **Host**: `localhost`
   - **Username**: `u944258537_user`
   - **Password**: Your database password
   - **Database Name**: `u944258537_gateways`
3. Click **"Install Database & Launch"**.

### Step 4: Hostinger Cron Job Setup
1. In hPanel, search for **Cron Jobs**.
2. Choose **Custom Cron Job**.
3. Set Frequency: **Every 1 Minute** (`* * * * *`).
4. Command:
   ```bash
   /usr/bin/php /home/u944258537/domains/yourdomain.com/public_html/crons/check_status.php >/dev/null 2>&1
   ```

---

## 3. 💼 cPANEL SHARED HOSTING GUIDE (Any Shared Hosting)

### Step 1: Upload & Extract Files
1. Log in to **cPanel**.
2. Open **File Manager** -> Navigate to `public_html`.
3. Click **Upload**, select the project ZIP, and extract it inside `public_html`.

### Step 2: Create MySQL Database via Wizard
1. In cPanel, open **MySQL Database Wizard**.
2. **Step 1**: Enter Database Name (e.g., `username_gateways`).
3. **Step 2**: Create Database User and Password.
4. **Step 3**: Check **"ALL PRIVILEGES"** and click **Make Changes**.

### Step 3: Run Installation
1. Visit `https://yourdomain.com/install.php`.
2. Fill in cPanel DB Name (`username_gateways`), User (`username_dbuser`), and Password.
3. Complete installation.

### Step 4: cPanel Cron Job
1. In cPanel, click **Cron Jobs**.
2. Common Settings: Select **Once Per Minute (* * * * *)**.
3. Command:
   ```bash
   php -q /home/username/public_html/crons/check_status.php >/dev/null 2>&1
   ```

---

## 4. 🌐 INTERSERVER SHARED HOSTING GUIDE

### Step 1: Select PHP Version
1. Log in to **InterServer Portal** -> Access **cPanel** or **Webuzo**.
2. Go to **Select PHP Version**.
3. Select **PHP 8.1** or **PHP 7.4** and enable `mysqli`, `curl`, `json`, `openssl`, `mbstring`.

### Step 2: Upload Files & Database Setup
1. Open **File Manager** -> Upload codebase to `public_html`.
2. Open **MySQL Databases** -> Create DB Name and User with All Privileges.

### Step 3: Run Web Installer
Visit `https://yourdomain.com/install.php` and submit your InterServer database details.

---

## 5. 🌊 DIGITALOCEAN VPS GUIDE (OPTIONAL — For High Volume Enterprise Only)

> 💡 *Note: VPS setup is completely optional. Beginners should stick to Shared Hosting above.*

### Step 1: Server Setup & MySQL Creation
```bash
sudo apt update && sudo apt install apache2 mysql-server php8.1 php8.1-mysql php8.1-curl php8.1-gd php8.1-mbstring php8.1-zip unzip -y
```

```sql
CREATE DATABASE u944258537_gateways CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'upiuser'@'localhost' IDENTIFIED BY 'StrongPassword123!';
GRANT ALL PRIVILEGES ON u944258537_gateways.* TO 'upiuser'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

---

## 6. 🔑 Default Credentials & Essential Files to Edit

### Login Information:
- **Admin Panel**: `https://yourdomain.com/auth`
- **Default Admin Email**: `admin@upigateway.dev` | **Password**: `admin`
- **Default User Email**: `user@upigateway.dev` | **Password**: `user`

### Core Configuration Files:
- **`auth/config.php`**: Brand Name, Logo URL, Site Link.
- **`admin_notifier.php`**: Email SMTP & WhatsApp WAPI configuration (`wapi.lushai.dev`).
- **`connect.php`**: QR Code generator proxy endpoint (`https://qr.pay0.shop/secret/create_qr.php`).

---
---

# 🇮🇳 PART 2: HINDI DOCUMENTATION (हिंदी गाइड)

---

> ⚡ **नए खरीदारों / शुरुआती लोगों के लिए महत्वपूर्ण नोट**:
> **इस स्क्रिप्ट को चलाने के लिए आपको किसी महंगे VPS या उबंटू सर्वर की आवश्यकता नहीं है!**
> यह UPI गेटवे प्रोजेक्ट किसी भी सस्ते **शेयर्ड होस्टिंग (Shared Hosting)** जैसे Hostinger, cPanel Shared Hosting, InterServer, Namecheap पर 100% आसानी से चलता है।
> VPS केवल बड़े बिजनेस के लिए ऑप्शनल (Optional) है।

---

## 1. ⚡ HOSTINGER शेयर्ड होस्टिंग गाइड (hPanel)

### स्टेप 1: फ़ाइलें अपलोड करें
1. **Hostinger hPanel** में जाएं -> **File Manager** खोलें -> `public_html` में जाएं।
2. प्रोजेक्ट जिप फ़ाइल अपलोड और एक्सट्रैक्ट करें।

### स्टेप 2: Hostinger में MySQL डेटाबेस बनाएं
1. hPanel में **Databases** -> **Management** पर जाएं।
2. **Database Name** (`u944258537_gateways`), **User** और **Password** बनाकर **Create** करें।

### स्टेप 3: वेब इंस्टॉलर चलाएं
ब्राउज़र में `https://yourdomain.com/install.php` खोलें और डेटाबेस डिटेल्स भरकर इंस्टॉलेशन पूरा करें।

---

## 2. 💼 cPANEL शेयर्ड होस्टिंग गाइड (किसी भी साधारण होस्टिंग पर)

1. **cPanel File Manager** में जाएं -> `public_html` में कोड अपलोड करें।
2. **MySQL Database Wizard** से डेटाबेस और यूजर बनाएं।
3. `https://yourdomain.com/install.php` खोलकर सेटअप पूरा करें।
4. **Cron Jobs** में 1 मिनट का क्रॉन सेट करें:
   ```bash
   php -q /home/username/public_html/crons/check_status.php >/dev/null 2>&1
   ```

---
*Verified Production Guide for Shared Hosting (Hostinger, cPanel, InterServer) & Optional VPS.*
