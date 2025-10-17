<?php
require_once "classes/Product.php";
require_once "classes/Music.php";
require_once "classes/Film.php";
require_once "classes/Game.php";
require_once "classes/ProductList.php";

use OOPWebshop\Music;
use OOPWebshop\Film;
use OOPWebshop\Game;
use OOPWebshop\ProductList;

// Create products
$music1 = new Music("Best Hits", 10.0, 2.1, "A collection of top songs", "Eminem", ["Track1", "Track2", "Track3"]);
$film1 = new Film("Inception", 12.0, 2.5, "Sci-Fi thriller", "BluRay");
$game1 = new Game("Cyberpunk 2077", 20.0, 4.2, "Open world RPG", "RPG", "16GB RAM, RTX 2060");

// Add to list
$productList = new ProductList();
$productList->addProduct($music1);
$productList->addProduct($film1);
$productList->addProduct($game1);

// Display table
$productList->displayProducts();
