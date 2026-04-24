# 🚀 Task Management Web Application

A modern, full-stack **Task Management Web App** built using PHP, MySQL, and AJAX.
This project demonstrates real-world CRUD operations, authentication, and dynamic UI updates without page reload.

---

## ✨ Features

* 🔐 **User Authentication**

  * Register & Login system with password hashing
* 📋 **Task Management**

  * Create, edit, and delete tasks
* ⚡ **AJAX Integration**

  * Real-time updates without refreshing the page
* 🔄 **Task Status Toggle**

  * Mark tasks as *Pending* or *Completed*
* 🪟 **Edit Modal**

  * Update tasks via popup UI
* 🎨 **Modern SaaS UI**

  * Dashboard layout with sidebar
  * Clean card-based design
  * Responsive interface

---

## 🛠️ Tech Stack

* **Frontend:** HTML5, CSS3, JavaScript, jQuery
* **Backend:** PHP
* **Database:** MySQL
* **Tools:** XAMPP / InfinityFree (for deployment)

---

## 📁 Project Structure

```
task-manager/
│
├── index.php
├── login.php
├── register.php
├── logout.php
│
├── config/
│   └── db.php
│
├── api/
│   ├── add_task.php
│   ├── fetch_tasks.php
│   ├── delete_task.php
│   ├── update_task.php
│   └── toggle_status.php
│
├── assets/
│   ├── css/
│   │   ├── style.css
│   │   └── auth.css
│   └── js/
│       └── script.js
│
├── includes/
│   ├── header.php
│   └── footer.php
│
└── database/
    └── task_manager.sql
```

---

## ⚙️ Setup Instructions

### 1. Clone Repository

```
git clone https://github.com/anand729-prog<img width="1919" height="970" alt="Screenshot 2026-04-24 090318" src="https://github.com/user-attachments/assets/9b3c0ed0-dbbc-4c9a-a7b5-b92ea96da2e8" />
/task-manager.git
```

### 2. Move Project

Place the folder inside:

```
C:\xampp\htdocs
```

### 3. Start Server

* Open XAMPP
* Start **Apache** and **MySQL**

---

### 4. Setup Database

1. Open:

```
http://localhost/phpmyadmin
```

2. Create database:

```
task_manager
```

3. Import file:

```
/database/task_manager.sql
```

---

### 5. Configure Database Connection

Open:

```
config/db.php
```

Update if needed:

```php
$conn = new mysqli("localhost", "root", "", "task_manager", 3307);
```

---

### 6. Run Project

```
http://localhost/task-manager
```

---

## 🌐 Live Demo

processing................

---



## 🧠 Key Learnings

* Implemented **AJAX-based CRUD operations**
* Built **modular backend APIs using PHP**
* Designed **modern dashboard UI**
* Handled **client-server communication efficiently**

---

## 🚀 Future Improvements

* Add due dates & priority levels
* Drag-and-drop task management (Trello style)
* Dark mode support
* REST API integration
* Convert frontend to React

---

## 👨‍💻 Author

**ANAND**

* GitHub: https://github.com/anand729-prog<img width="1902" height="971" alt="Screenshot 2026-04-24 090352" src="https://github.com/user-attachments/assets/8b520f0a-12f3-494d-85de-6e019995291f" />


---

## ⭐ Show Your Support

If you like this project, consider giving it a ⭐ on GitHub!

---
