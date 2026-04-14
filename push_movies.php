<?php
require 'vendor/autoload.php';
use Algolia\AlgoliaSearch\Api\SearchClient;

// 1. DATABASE CONNECTION
$host = 'localhost';
$db   = 'movies_db'; 
$user = 'root';      
$pass = '';          

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
} catch (Exception $e) { die("DB Error: " . $e->getMessage()); }

// 2. FETCH AND FORMAT DATA
$stmt = $pdo->query("SELECT id as objectID, title, overview, vote_average, genre, poster_url, release_date FROM moviedb");
$movies = $stmt->fetchAll(PDO::FETCH_ASSOC);

$formattedMovies = array_map(function($movie) {
    // Extract Year (e.g., "2021") from "2021-12-15"
    $movie['year'] = !empty($movie['release_date']) ? (int)substr($movie['release_date'], 0, 4) : null;
    
    // Split "Action, Drama" into ["Action", "Drama"] so filters work
    if (!empty($movie['genre'])) {
        $movie['genre'] = array_map('trim', explode(',', $movie['genre']));
    }
    return $movie;
}, $movies);

// 3. PUSH TO ALGOLIA
$client = SearchClient::create('IPKKB839TV', 'df548e5591b9c97e9ec2042350c021cc');

try {
    $client->saveObjects('movie_index', $formattedMovies);
    echo "Success! Data updated with Year and Genre filters.";
} catch (Exception $e) { echo "Error: " . $e->getMessage(); }