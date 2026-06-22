Shopify Product CSV Import System
# Overview

This application allows users to upload CSV files containing product data, process them asynchronously using Laravel Queues, import product information into Shopify, and track import status.

# Features
Upload product CSV files
Store uploaded file information
Process CSV files using Laravel Jobs & Queues
Track import status (Pending, Processing, Completed, Failed)
Store imported product information
Shopify product creation via Admin API
Error tracking for failed imports

# Technology Stack
Laravel 12
MySQL
Bootstrap 5
jQuery AJAX
Laravel Queue (Database Driver)
Shopify Admin API

# Installation
Clone Project
git clone <repository-url>
cd shopify_product

Install Dependencies
composer install

Configure Environment
cp .env.example .env

Update database configuration inside .env.

Generate Application Key
php artisan key:generate

Run Migrations
php artisan migrate

# Shopify Configuration

Add Shopify credentials in .env.

SHOPIFY_STORE_URL=https://your-store.myshopify.com
SHOPIFY_TOKEN=your_admin_api_access_token

# Running Application
Start Laravel server:

php artisan serve

if we have to run syncronously then we just have to change QUEUE_CONNECTION=sync in .env and go to list page and upload csv it will upload csv and it's products immediately.

if we have to run it asyncronously then we have to put QUEUE_CONNECTION=database and go to list page and upload csv it will upload csv but not products instantly. We have to run this command to upload products to shopify api:
php artisan queue:work

# Author

Akshita Tiwari
Laravel Developer