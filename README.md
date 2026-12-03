# Tech Shop

This repository contains the TechShop e-commerce website source recovered from `D:\huzaifa\TechShop_Ecommerce_Project`.

## Current status

The source is not yet verified as a working store. The HTML/CSS pages are present, but static review found missing runtime pieces: the PHP pages require `php/core.php` which is not in the source; the app expects a MySQL `techshop` database but includes no schema; and product image paths point to files that are not present. PHP and MySQL are not installed in the current environment, so the backend could not be executed here.

The files are arranged in normal project folders in this repository so paths are easier to inspect. Their application logic has been copied as found.

## Requirements to run

- XAMPP with Apache, PHP, and MySQL/MariaDB enabled
- Place the project folder under XAMPP's `htdocs` directory and open it through `http://localhost/<folder>/`
- Create/import the `techshop` database in phpMyAdmin; the source copy does not include a schema or SQL dump
- Enable PHP's `mysqli` extension

The project is intended for local XAMPP use. It is not ready to run yet because `php/core.php` and the referenced product images are missing, and no database schema is included. The current code also has mismatched login/registration and product method names that need repair before full verification.

Do not use the default database credentials in `php/operation.php` on a shared or production system. Configure database settings for your own local setup.
