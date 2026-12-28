<?php
include('connection.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Get image name first
    $stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($image);
    $stmt->fetch();
    $stmt->close();

    // Delete from database
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    // Remove uploaded image file only (timestamp-prefixed)
    if (!empty($image) && file_exists('images/' . $image) && preg_match('/^\d+_/', $image)) {
        @unlink('images/' . $image);
    }
}

header("Location: product.php?success=deleted");
exit;
?>
