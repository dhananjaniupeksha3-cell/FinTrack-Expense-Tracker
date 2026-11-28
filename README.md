# FinTrack - Personal Expense & Budget Manager

A mobile-first full-stack web application built with **PHP, MySQL, JavaScript, and Chart.js** to track daily finances, monitor monthly budgets, visualize spending trends, and manage savings goals.

## Features
- **Multi-Page Mobile UI:** Bottom navigation bar with Home, Analytics, Savings Goals, and Tools tabs, including persistent Dark/Light mode.
- **Real-Time Budget Tracking:** Dynamic progress bar with color-coded spending alerts.
- **Financial Analytics (Chart.js):** Income vs. Expense bar chart, daily spending line trend, and category doughnut chart.
- **Savings Goals Manager:** Create financial targets and track deposit progress.
- **CSV Export & Live Search:** Instant transaction filtering and one-click CSV report download.

## Tech Stack
- **Frontend:** HTML5, CSS3, JavaScript, Chart.js, Font Awesome
- **Backend:** PHP (Prepared Statements)
- **Database:** MySQL

## How to Run Locally
1. Copy the project folder into `xampp/htdocs/expense-app`.
2. Start **Apache** and **MySQL** in XAMPP.
3. Create a database named `expense_db` in phpMyAdmin and import `database.sql`.
4. Open `http://localhost/expense-app` in your browser.
