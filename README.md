# CryptoTrackr - Crypto Price Tracker & Portfolio Manager

## Overview
CryptoTrackr lets users register, add crypto holdings, and see live portfolio valuation using CoinGecko prices. Built with PHP, MySQL, HTML, inline CSS and JS.

## Files
- `database.sql` - create database and tables
- `config.php` - DB connection settings (edit if needed)
- `register.php` - register page
- `login.php` - login page
- `dashboard.php` - main app (add assets, view portfolio)
- `add_asset.php` - API to add an asset
- `get_portfolio.php` - API to fetch portfolio data (JSON)
- `delete_asset.php` - API to delete an asset
- `logout.php` - logout
- `README.md` - this file

## Requirements
- XAMPP (Apache + PHP + MySQL)
- Modern browser
- Internet connection for CoinGecko (or you can add server-side caching)

## Installation (Windows with XAMPP)
1. Install XAMPP: https://www.apachefriends.org
2. Start **Apache** and **MySQL** from XAMPP control panel.
3. Place project folder `crypto-trackr` in `C:\xampp\htdocs\`.
4. Import `database.sql` into phpMyAdmin:
   - Open `http://localhost/phpmyadmin`
   - Create or import `database.sql` (it creates database `crypto_trackr`)
5. Open `config.php` and confirm DB credentials (default: root with no password).
6. Visit `http://localhost/crypto-trackr/register.php` to create an account, then login and use the dashboard.

## Usage
- Register and login
- Add holdings with coin, amount and optional buy price
- Click "Refresh Prices" to update current prices (CoinGecko)
- Delete any asset with Delete button
- View total portfolio value and profit/loss

## Notes & Improvements
- Coin list is a small preset. Add more coins by adding more `<option value="coingecko-id">`.
- For production: use HTTPS, validate/sanitize inputs thoroughly, implement CSRF protection and rate limiting, cache CoinGecko responses, and use prepared statements (already used).
- Optionally add historical charts, import CSV, or integrate with wallet addresses.

Enjoy! If you want I'll:
- Add charts (Chart.js) for price history
- Add CSV import/export
- Add caching for price API
