# DefMan (Defect Manager) - 2004 Archival Project

**Date Completed:** April 14, 2004

Welcome to DefMan! This repository is a historical archive of a custom issue tracking and bug reporting web application built over 20 years ago. It serves as a time capsule of early 2000s web development practices.

## 🕰️ Historical Context
This project was originally developed and hosted in 2004 (partially at the University of Kuopio, Finland, as indicated by legacy URLs in the code). It demonstrates the standard web technologies and coding paradigms of the era:
* **HTML 4.01 Transitional** with `<table>`-based layouts.
* **Legacy PHP** utilizing `<?` short open tags.
* **Direct MySQL Database Integration** using the now-deprecated `mysql_*` functions.

## ✨ Features
DefMan was designed to track the full lifecycle of software bugs, from reporting to resolution and cost analysis.

* **Role-Based Access Control (RBAC):** Four distinct user levels:
    * *Public (Level 1):* Can submit general bug reports.
    * *Customer (Level 2):* Can log in and track their submitted issues.
    * *Analyzer (Level 3):* Developers who analyze defects, propose fixes, and track resolution metrics.
    * *Admin (Level 4):* Full system access, including user approval and product management.
* **Defect Analysis & Fix Tracking:** Classifies bugs based on IEEE (1992) software fault types (Logic, Computational, Interface, etc.). Tracks the effort (hours) and monetary cost of fixes.
* **User Management:** Features account registration, admin approval workflows, user settings, and password recovery.
* **Custom Reporting:** Advanced sorting and filtering of issues by priority, status, severity, and product.

## 🛠️ Technology Stack (2004 Era)
* **Backend:** PHP (Requires PHP 4 or 5)
* **Database:** MySQL
* **Frontend:** HTML 4.01, CSS, Vanilla JavaScript

## ⚠️ Running the Project Today (Disclaimer)
**Do not run this code on a modern production server.** Because this code is preserved exactly as it was written in 2004, it relies on deprecated practices that are incompatible with modern PHP (PHP 7.0+). Specifically:
1.  **Deprecated Database Functions:** It uses `mysql_connect()` and `mysql_query()`, which were removed in PHP 7.0. Modern environments require `mysqli` or `PDO`.
2.  **Short Open Tags:** The code relies heavily on `<?` instead of `<?php`.
3.  **Security:** The application predates modern web security frameworks and does not use prepared statements, making it vulnerable to SQL Injection (SQLi) and Cross-Site Scripting (XSS).

If you wish to run it locally for nostalgic or educational purposes, you will need to configure a legacy environment (e.g., an old version of XAMPP running PHP 5.4 or older, with `short_open_tag = On` enabled in your `php.ini`). Alternatively, you can use **Docker** with the image `plutonianbe/php54-apache:latest` to easily spin up a compatible environment.

## Application screenshots ##

<img width="622" height="220" alt="image" src="https://github.com/user-attachments/assets/8894b50e-0d86-4a44-9fac-682569dec756" />

<img width="1824" height="2314" alt="image" src="https://github.com/user-attachments/assets/66aa6096-1d14-4a72-a5b9-0761b32b8163" />

<img width="1920" height="2222" alt="image" src="https://github.com/user-attachments/assets/420d75ab-d0b3-41a4-8de9-a9091a9932f4" />

## 📄 License
This project is open-sourced for archival and educational purposes.
