<?php
/**
 * db.php
 * This file establishes a connection to the MySQL database.
 * We use MySQLi (MySQL Improved) which is beginner-friendly and widely used.
 */

$host = "localhost";
$username = "root";
$password = ""; // Standard XAMPP default is no password
$dbname = "recipe_recommender";

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set character set to utf8 to support all symbols
$conn->set_charset("utf8");

/**
 * Helper function to get a highly relevant image for the initial 25 recipes.
 * Falls back to a search-based URL for new recipes.
 */
function get_recipe_image($name) {
    $mapping = [
        'Egg Fried Rice' => 'https://images.unsplash.com/photo-1762305194795-5e2ad8a146a3',
        'Tomato Rice' => 'https://images.unsplash.com/photo-1654333433211-608057c71603',
        'Omelette' => 'https://images.unsplash.com/photo-1510693206972-df098062cb71',
        'Vegetable Fried Rice' => 'https://images.unsplash.com/photo-1687020835890-b0b8c6a04613',
        'Paneer Rice' => 'https://images.unsplash.com/photo-1751618646882-4221d5e3b1c2',
        'Lemon Rice' => 'https://images.unsplash.com/photo-1562599746-de35a173487a',
        'Potato Fry' => 'https://images.unsplash.com/photo-1518013391915-e44b2a7a45e7',
        'Garlic Rice' => 'https://images.unsplash.com/photo-1683225757624-86943fb48966',
        'Scrambled Eggs' => 'https://images.unsplash.com/photo-1687630433653-e6c9faec95b3',
        'Butter Paneer' => 'https://images.unsplash.com/photo-1708793873401-e8c6c153b76a',
        'Jeera Rice' => 'https://images.unsplash.com/photo-1626074353765-517a681e40be',
        'Mixed Veg Curry' => 'https://images.unsplash.com/photo-1755090154755-006e02ea26b9',
        'Chicken Curry' => 'https://images.unsplash.com/photo-1707448829764-9474458021ed',
        'Paneer Bhurji' => 'https://images.unsplash.com/photo-1642821369314-100fece91d3c',
        'Aloo Matar' => 'https://images.unsplash.com/photo-1606471191009-63994c53433b',
        'Garlic Mushroom' => 'https://images.unsplash.com/photo-1577594990850-e843a8e91512',
        'Tomato Soup' => 'https://images.unsplash.com/photo-1547592166-23ac45744acd',
        'Chicken Fried Rice' => 'https://images.unsplash.com/photo-1680675027408-7232d86cbc47',
        'Bread Omelette' => 'https://images.unsplash.com/photo-1629813511119-9cb14e27f12e',
        'Paneer Tikka' => 'https://images.unsplash.com/photo-1628294605955-408a2a2c3014',
        'Honey Lemon Tea' => 'https://images.unsplash.com/photo-1549497706-de2cd7341979',
        'Curd Rice' => 'https://images.unsplash.com/photo-1633383718081-22ac93e3db65',
        'Corn Salad' => 'https://images.unsplash.com/photo-1611486203628-9b1bc60db9cd',
        'Mushroom Rice' => 'https://images.unsplash.com/photo-1595908128774-93d51801fa39',
        'Capsicum Fry' => 'https://images.unsplash.com/photo-1599321955219-5e2ad8a146a3'
    ];

    if (isset($mapping[$name])) {
        return $mapping[$name] . "?auto=format&fit=crop&w=600&q=80";
    }

    // Fallback for user-added recipes
    return "https://loremflickr.com/600/400/food," . urlencode($name) . "/all";
}
?>
