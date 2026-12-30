# RideCulture Moto

A sport motorcycle website with news, an accessories shop and a photo blog. I built it as a first-year foundation project (DACS1) using plain PHP, MySQL and JavaScript.

## Features

- News and feature articles about sport bikes, MotoGP and WSBK
- An accessories shop with a cart stored in the browser
- A checkout page with discount codes (no real payments)
- A blog for sharing motorcycle photos
- Registration, login and profile editing with avatar upload
- Dark mode

## Tech stack

PHP, MySQL, HTML, CSS, JavaScript, Bootstrap 5, Swiper, ScrollReveal, Plyr

## Getting started

You need PHP with the `mysqli` extension and MySQL. XAMPP provides both.

1. Clone the repository:

   ```bash
   git clone https://github.com/ancoldly/dacs1_rideculture.git
   cd dacs1_rideculture
   ```

2. Create the database. The repository has no SQL dump, so this minimal schema is based on the queries in the code:

   ```sql
   CREATE DATABASE dacs1 CHARACTER SET utf8mb4;
   USE dacs1;

   CREATE TABLE account (
     email     VARCHAR(191) PRIMARY KEY,
     username  VARCHAR(100) NOT NULL,
     telephone VARCHAR(20),
     password  VARCHAR(255) NOT NULL,
     birth     DATE,
     gender    VARCHAR(20),
     address   VARCHAR(255),
     avatar    VARCHAR(255)
   );

   CREATE TABLE temporary (
     emailTemporary VARCHAR(191)
   );
   ```

3. Copy `.env.example` to `.env` and set your MySQL credentials.

4. Start a server from the project root, because some pages use root-relative paths:

   ```bash
   php -S localhost:8000
   ```

Open `http://localhost:8000`.

## Project structure

```text
index.php      # Home page
html/          # News, shop, checkout, blog and account pages
news/          # Individual articles
connectDB/     # Database connection
css/  js/      # Styles and scripts
img/  img-news/  avatar/
```

## Limitations

Run this locally only. It was an early learning project: passwords are stored in plain text, SQL queries are not parameterised, and the signed-in user is tracked in a shared database table instead of a session.
