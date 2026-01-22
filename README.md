# Laravel 12 — Import Large CSV File Using Queue (Step-by-Step)

Learn how to import **large CSV files in Laravel 12** using **queues** for efficient background processing. This step-by-step guide helps you avoid timeouts, improve performance, and handle massive data imports using queued jobs.

👉 Full tutorial:  
https://itstuffsolutiotions.io/laravel-12-import-large-csv-file-using-queue-step-by-step-guide/

---

## 📌 Overview

Importing large CSV files can lead to slow performance, memory limits, and server timeouts when done synchronously. Using Laravel’s **queue system**, you can process CSV imports in the background — making your application scalable and responsive.

This repository demonstrates how to configure queues, dispatch import jobs, and process large CSV data efficiently in Laravel 12.

---

## 🚀 What You’ll Learn

- How to configure queue drivers (database, Redis)
- How to create jobs for CSV import
- How to read and process large CSV files
- How to dispatch and process queued jobs
- How to handle errors and retries for robust imports

This guide helps you build efficient CSV processing using Laravel queues.

---

## 🛠️ Example Setup

### 1. Configure Queue Driver
In `.env`:
```env
QUEUE_CONNECTION=database
