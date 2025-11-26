<?php
require_once 'config.php';
requireLogin();

// Check if ID is provided
if (!isset($_POST['id']) || empty($_POST['id'])) {
    $_SESSION['error'] = 'Item ID is required';
    header('Location: dashboard.php');
    exit;
}

 $item_id = (int)$_POST['id'];
 $user_id = $_SESSION['user_id'];

// Delete item
 $query = "DELETE FROM items WHERE id = ? AND user_id = ?";
 $stmt = $conn->prepare($query);
 $stmt->bind_param("ii", $item_id, $user_id);

if ($stmt->execute()) {
    $_SESSION['success'] = 'Item deleted successfully';
} else {
    $_SESSION['error'] = 'Error deleting item: ' . $conn->error;
}

header('Location: dashboard.php');
exit;
?>