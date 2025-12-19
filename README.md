<p align="center">
  <img src="https://img.icons8.com/emoji/96/hamburger-emoji.png" alt="Vending Food Logo"/>
</p>

<h1 align="center">🍔 Vending Food</h1>

<p align="center">
  <strong>Sistem Pemesanan Makanan Berbasis Web</strong><br>
  Modern • Minimalist • Responsive
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-11-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel"/>
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP"/>
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL"/>
  <img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="License"/>
</p>

---

## ✨ Tentang Proyek

**Vending Food** adalah aplikasi web pemesanan makanan dengan konsep **Vending Machine**. Dibangun menggunakan **Laravel 11** dengan desain modern, bersih, dan responsif.

> 🎯 *Proyek ini dibuat sebagai sistem trial tanpa integrasi pembayaran*

---

## 🎬 Demo

| Halaman | Preview |
|---------|---------|
| **Menu Guest** | Guest dapat melihat menu, diarahkan ke register untuk memesan |
| **Menu User** | User dapat memilih makanan dan memesan |
| **Admin Dashboard** | Statistik dan manajemen lengkap |

---

## 🚀 Fitur

<table>
<tr>
<td width="50%">

### 👤 User
- ✅ Lihat menu makanan dengan gambar
- ✅ Pencarian makanan
- ✅ Pemesanan dengan validasi stok
- ✅ Riwayat pesanan

</td>
<td width="50%">

### 👨‍💼 Admin
- ✅ Dashboard statistik
- ✅ CRUD Makanan + Upload gambar
- ✅ Laporan pesanan detail

</td>
</tr>
<tr>
<td>

### 👁️ Guest
- ✅ Lihat menu (view only)
- ✅ Redirect ke Register

</td>
<td>

### 🎨 UI/UX
- ✅ White minimalist design
- ✅ Mobile responsive
- ✅ Inter font

</td>
</tr>
</table>

---

## 🛠️ Tech Stack

```
┌─────────────────────────────────────────────────┐
│  FRONTEND          │  BACKEND                   │
├─────────────────────────────────────────────────┤
│  Blade Templates   │  Laravel 11                │
│  Vanilla CSS       │  PHP 8.2+                  │
│  Google Fonts      │  MySQL                     │
│  Responsive CSS    │  Eloquent ORM              │
└─────────────────────────────────────────────────┘
```

---

## ⚡ Quick Start

### 1️⃣ Clone & Install

```bash
git clone https://github.com/USERNAME/vending-food.git
cd vending-food
composer install
```

### 2️⃣ Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

### 3️⃣ Database

```env
# Edit .env file
DB_DATABASE=vending_food
DB_USERNAME=root
DB_PASSWORD=
```

```bash
# Import database
mysql -u root -p vending_food < vending_food.sql
```

### 4️⃣ Storage & Run

```bash
php artisan storage:link
php artisan serve
```

🌐 Akses: `http://localhost:8000` atau `http://localhost/vending-food/public`

---

## 🔐 User Login Testing

<table>
<tr>
<th>Role</th>
<th>Email</th>
<th>Password</th>
<th>Akses</th>
</tr>
<tr>
<td>🔴 <strong>Admin</strong></td>
<td><code>admin@vending.test</code></td>
<td><code>admin123</code></td>
<td>Dashboard, Kelola Makanan, Laporan</td>
</tr>
<tr>
<td>🟢 <strong>User</strong></td>
<td><code>user@vending.test</code></td>
<td><code>user123</code></td>
<td>Menu, Pesan Makanan</td>
</tr>
</table>

---

## 🗄️ Database Schema

```
┌──────────────┐     ┌──────────────┐     ┌──────────────┐
│    users     │     │    orders    │     │    foods     │
├──────────────┤     ├──────────────┤     ├──────────────┤
│ id           │◄────│ user_id      │     │ id           │
│ name         │     │ total_price  │     │ name         │
│ email        │     │ status       │     │ price        │
│ password     │     │ created_at   │     │ stock        │
│ role         │     └──────┬───────┘     │ image        │
└──────────────┘            │             │ is_active    │
                            │             └──────┬───────┘
                            ▼                    │
                    ┌──────────────┐             │
                    │order_details │◄────────────┘
                    ├──────────────┤
                    │ order_id     │
                    │ food_id      │
                    │ quantity     │
                    │ price        │
                    │ subtotal     │
                    └──────────────┘
```

---

## 📁 Project Structure

```
vending-food/
├── 📂 app/
│   ├── Http/Controllers/
│   │   ├── Auth/          # LoginController, RegisterController
│   │   ├── Admin/         # DashboardController, FoodController, OrderController
│   │   └── User/          # MenuController, OrderController
│   ├── Models/            # User, Food, Order, OrderDetail
│   └── Middleware/        # AdminMiddleware
├── 📂 resources/views/
│   ├── layouts/           # app.blade.php (main layout)
│   ├── auth/              # login, register
│   ├── admin/             # dashboard, foods, orders
│   └── user/              # menu, order-success
├── 📂 routes/
│   └── web.php            # All routes
├── 📄 vending_food.sql    # Database dump
└── 📄 README.md
```

---

## 🍽️ Sample Data

| Makanan | Harga | Stok |
|---------|-------|------|
| 🍛 Nasi Goreng | Rp 15.000 | 10 |
| 🍜 Mie Ayam | Rp 12.000 | 15 |
| 🍗 Ayam Bakar | Rp 20.000 | 8 |

---

## 📝 Flow Pemesanan

```
┌─────────┐    ┌─────────┐    ┌─────────┐    ┌─────────┐
│  Login  │───▶│  Menu   │───▶│  Order  │───▶│ Success │
└─────────┘    └─────────┘    └─────────┘    └─────────┘
                   │              │
                   ▼              ▼
              Pilih Qty      Validasi Stok
              (+/- button)   Kurangi Stok
                             Simpan Order
```

---

## 📄 License

```
MIT License - Silakan gunakan untuk keperluan pembelajaran.
```

---

<p align="center">
  Dibuat dengan ❤️ menggunakan <strong>Laravel 11</strong>
</p>
