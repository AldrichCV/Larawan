# 📸 Larawan

**Larawan** is a web-based photography and videography booking system built using **CodeIgniter 3**, designed for managing packages, client bookings, and administrative operations. It features a modern UI, user-friendly booking flow, and a powerful admin dashboard.  

> ⚠️ Note: This is still an **ongoing side project**.

---

## 🚀 Features

### ✅ Client Side
- View available photography & videography packages
- Online booking system
- Booking status tracking (Pending, Confirmed, Cancelled)
- Responsive modern UI

### ✅ Admin Panel
- Manage packages
- View and manage bookings
- Update booking status
- SweetAlert confirmations
- Dashboard analytics (optional)

---

## 🛠 Tech Stack

- **Backend:** PHP (CodeIgniter 3)
- **Frontend:** HTML, Tailwind CSS, JavaScript
- **Database:** MySQL
- **Version Control:** Git & GitHub

---

## 📂 Project Structure
```
larawan/
│
├── application/ # CI3 core application files
├── system/ # CodeIgniter system files
├── assets/ # CSS, JS, images
├── template/ # UI template, Gulp tasks, frontend assets
├── index.php # Main entry file
├── composer.json
├── package.json
└── .gitignore
```
---

## ⚙️ Installation Guide

### 1 Clone the Repository

git clone https://github.com/yourusername/larawan.git
cd larawan

### 2 Setup Database
- Create a database
- Run php index.php migrate fresh
- Run php index.php seed (optional for seeding)

```
Update database credentials in:
application/config/database.php

🔐 Security Notes
These files are ignored for security:
.env
application/config/database.php
node_modules/
template/node_modules/
```

🙋 Author
```
Aldrich Villablanca
Developer

Mathew Valiente
Photographer • Developer • Creator
```

⭐ Support
If you like this project, please give it a star on GitHub! ⭐

