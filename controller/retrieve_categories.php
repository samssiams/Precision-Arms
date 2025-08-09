<?php
include 'database.php'; // Your database connection file

try {
    // Fetch all categories
    $stmt = $conn->prepare("SELECT * FROM categories");
    $stmt->execute();
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch all sub-categories
    $stmt = $conn->prepare("SELECT * FROM sub_categories");
    $stmt->execute();
    $subCategories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>