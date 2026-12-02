# Arabic clothing WooCommerce proof of concept

This repository contains a **WordPress plugin**, not a standalone Vercel application. WooCommerce needs persistent PHP hosting and a database; Vercel alone cannot run this stack as a normal WordPress site.

## Local installation

1. Install Docker and Docker Compose.
2. Run `docker compose up -d`.
3. Visit http://localhost:8080 and complete the WordPress installer. Use unique local admin credentials.
4. From WordPress admin, install and activate **WooCommerce**.
5. Activate **Aleppo Clothing POC** under Plugins.
6. In Settings → General, set site language to Arabic.
7. In WooCommerce settings, enable Cash on Delivery and configure shipping zones.
8. Add products in Products → Add New. Set prices and branch demo quantities.
9. Create a test user and assign the `wholesale_customer` role to preview wholesale pricing.

## Current limitations

- Wholesale price metadata currently applies to simple products, not individual size/color variations.
- Four-branch inventory is demonstration metadata and is **not** synchronized with WooCommerce stock or orders.
- No real customers, passwords, payments, or production inventory data should be stored in this public repository.
- This is not yet a complete production-ready store.
- A live transactional demo requires WordPress-capable hosting, HTTPS, persistent database/storage, and WooCommerce setup.
