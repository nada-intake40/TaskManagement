# 📝 Task Management System (Laravel)

A task management system built with **Laravel**, following the **Service–Repository pattern**, with support for users, tasks, dependencies, and role-based access.

---

## 🚀 Features
- User authentication & role management  
- Create, update, assign  
- Task dependencies (a task cannot be completed until all its dependencies are done)  
- Service–Repository pattern for clean architecture  
- RESTful API responses  

---

## 📦 Prerequisites
Make sure you have installed:
- **PHP** >= 8.1  
- **Composer**  
- **MySQL** (or your chosen database)  
- **Git**  

---

## 🛠️ Installation Guide

1. **Clone the Repository**
   ```bash
   git clone https://github.com/nada-intake40/TaskManagement.git
   cd your-repo

## Install Dependencies

 composer install

 ## Environment Setup

     cp .env.example .env
     create database called Task_Management in mysql
     change db_Password , db_Username in .env with yours

 ## Generate Application Key
     php artisan key:generate

## Run Migrations & Seeders
    php artisan migrate --seed

## Start Development Server
    php artisan serve


