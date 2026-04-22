# Mock Store PHP Application

A simple PHP web application that displays a mock online store using dummy product data from the DummyJSON API.

## Features

- **Store Page**: Displays a grid of product cards with thumbnails, titles, descriptions, prices, and ratings.
- **Product Details Page**: Shows detailed information for individual products including discount percentage, stock, brand, and category.
- **Responsive Design**: Uses Bootstrap 5 for responsive layout and styling.

## Requirements

- PHP 7.0 or higher
- cURL extension enabled
- Web server (e.g., Apache via XAMPP)

## Installation

1. Clone or download this repository to your web server's document root (e.g., `htdocs` folder in XAMPP).
2. Ensure the cURL extension is enabled in your `php.ini` file.
3. Start your web server.

## Usage

1. Open your browser and navigate to `http://localhost/store/storepage.php` to view the store.
2. Click on any product card to view detailed information on `productpage.php?id=<product_id>`.

## API

This application uses the [DummyJSON API](https://dummyjson.com/) for product data:
- Store page: `https://dummyjson.com/products`
- Product details: `https://dummyjson.com/products/{id}`

## Dependencies

- [Bootstrap 5.3.8](https://getbootstrap.com/) (loaded via CDN)
- cURL for API requests

## Troubleshooting

- **cURL Error**: Ensure the cURL extension is enabled in your PHP configuration.
- **Product not found**: Check that the product ID is valid and the API is accessible.
- **Styling issues**: Ensure internet connection for Bootstrap CDN loading.

## License

This project is for educational purposes. The DummyJSON API data is provided by [DummyJSON](https://dummyjson.com/).