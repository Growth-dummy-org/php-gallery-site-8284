<?php
// build variant 4

require __DIR__ . '/../src/GalleryRepository.php';

// reflected XSS: unescaped user input echoed back (intentional smell)
$q = $_GET['q'] ?? '';

echo "<h1>Gallery</h1>";
echo "<p>You searched for: " . $q . "</p>";
