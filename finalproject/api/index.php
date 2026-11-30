<?php
// Get the requested route/page parameter
$page = $_GET['page'] ?? 'index';

// Sanitize the page name to prevent directory traversal
$page = preg_replace('/[^a-z0-9\-]/i', '', $page);

// Map allowed pages to their files
$allowed_pages = [
    'index' => 'index.php',
    'user' => 'user.php',
    'register' => 'register.php',
    'admin-login' => 'admin-login.php',
    'admin-dashboard' => 'admin-dashboard.php',
    'admin-add-book' => 'admin-add-book.php'
];

if (array_key_exists($page, $allowed_pages)) {
    // Include the target file
    include __DIR__ . '/' . $allowed_pages[$page];
} else {
    http_response_code(404);
    echo "<h1>404 Not Found</h1><p>The requested page could not be found.</p>";
}
?>