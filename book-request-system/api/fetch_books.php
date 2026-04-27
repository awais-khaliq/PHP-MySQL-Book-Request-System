<?php
// =============================================
// API Handler - Fetches books from Google Books API
// Inserts into database, returns JSON to frontend
// Awais bin Abdul Khaliq | 22P-9384 | Sec A
// =============================================

require_once '../includes/auth.php';
require_once '../config/db.php';

// must be logged in
if (!isLoggedIn()) {
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

// set json header
header('Content-Type: application/json');

// get category from FormData POST
$category = trim($_POST['category'] ?? '');

if (empty($category)) {
    echo json_encode(['error' => 'No category selected']);
    exit;
}

// map category to google books search query
$queryMap = [
    'App Development' => 'web+development',
    'Mobile Development' => 'mobile+development',
    'AI' => 'artificial+intelligence'
];

if (!isset($queryMap[$category])) {
    echo json_encode(['error' => 'Invalid category']);
    exit;
}

// ---- CHECK API RATE LIMIT (5 per 24hrs) ----
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) as cnt FROM api_usage WHERE user_id = ? AND used_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)");
    $stmt->execute([$_SESSION['user_id']]);
    $usage = $stmt->fetch();

    if ($usage['cnt'] >= 5) {
        // limit reached - but still return books from db if we have them
        $stmt = $pdo->prepare("SELECT id, title, author FROM books WHERE category = ? ORDER BY title");
        $stmt->execute([$category]);
        $existingBooks = $stmt->fetchAll();

        if (count($existingBooks) > 0) {
            echo json_encode(['books' => $existingBooks, 'note' => 'Loaded from cache (API limit reached)']);
        } else {
            echo json_encode(['error' => 'API limit reached (5/24hrs). No cached books available.', 'limit_reached' => true]);
        }
        exit;
    }
} catch (PDOException $e) {
    echo json_encode(['error' => 'Database error']);
    exit;
}

// ---- CALL GOOGLE BOOKS API ----
$query = $queryMap[$category];
$apiUrl = "https://www.googleapis.com/books/v1/volumes?q=" . $query . "&maxResults=15";

// use file_get_contents to call the api
$context = stream_context_create([
    'http' => [
        'timeout' => 10,
        'ignore_errors' => true
    ]
]);

$response = @file_get_contents($apiUrl, false, $context);

if ($response === false) {
    // api call failed - try to return books from database instead
    try {
        $stmt = $pdo->prepare("SELECT id, title, author FROM books WHERE category = ? ORDER BY title");
        $stmt->execute([$category]);
        $cachedBooks = $stmt->fetchAll();

        if (count($cachedBooks) > 0) {
            echo json_encode(['books' => $cachedBooks, 'note' => 'Loaded from cache (API unavailable)']);
        } else {
            echo json_encode(['error' => 'Could not fetch books from API. Try again later.']);
        }
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Could not fetch books.']);
    }
    exit;
}

$data = json_decode($response, true);

if (!isset($data['items']) || empty($data['items'])) {
    echo json_encode(['error' => 'No books found for this category.']);
    exit;
}

// ---- LOG API USAGE ----
try {
    $stmt = $pdo->prepare("INSERT INTO api_usage (user_id) VALUES (?)");
    $stmt->execute([$_SESSION['user_id']]);
} catch (PDOException $e) {
    // continue anyway
}

// ---- INSERT BOOKS INTO DATABASE (skip duplicates) ----
foreach ($data['items'] as $item) {
    $title = $item['volumeInfo']['title'] ?? 'Untitled';
    $author = isset($item['volumeInfo']['authors']) ? implode(', ', $item['volumeInfo']['authors']) : 'Unknown';

    // trim long titles
    $title = substr($title, 0, 250);
    $author = substr($author, 0, 250);

    try {
        // insert only if not already exists (IGNORE handles duplicates)
        $stmt = $pdo->prepare("INSERT IGNORE INTO books (title, author, category) VALUES (?, ?, ?)");
        $stmt->execute([$title, $author, $category]);
    } catch (PDOException $e) {
        // skip this book if insert fails
        continue;
    }
}

// ---- RETURN ALL BOOKS FOR THIS CATEGORY ----
try {
    $stmt = $pdo->prepare("SELECT id, title, author FROM books WHERE category = ? ORDER BY title");
    $stmt->execute([$category]);
    $books = $stmt->fetchAll();

    echo json_encode(['books' => $books]);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Could not load books.']);
}
?>
