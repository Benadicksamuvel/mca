<?php
require_once 'db.php';

$sql = file_get_contents('setup.sql');

if (mysqli_multi_query($conn, $sql)) {
    do {
        if ($result = mysqli_store_result($conn)) {
            mysqli_free_result($result);
        }
    } while (mysqli_more_results($conn) && mysqli_next_result($conn));
    echo "Database tables imported successfully!";
} else {
    echo "Import failed: " . mysqli_error($conn);
}
?>