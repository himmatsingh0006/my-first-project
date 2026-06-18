<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $action = $data['action'] ?? '';
}

switch ($action) {
    case 'add':
        $product_id = $data['product_id'] ?? 0;
        
        if ($product_id > 0) {
            if (addToWishlist($_SESSION['user_id'], $product_id)) {
                echo json_encode(['success' => true, 'message' => 'Added to wishlist']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Already in wishlist']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid product']);
        }
        break;
        
    case 'remove':
        $product_id = $data['product_id'] ?? 0;
        
        if ($product_id > 0) {
            if (removeFromWishlist($_SESSION['user_id'], $product_id)) {
                echo json_encode(['success' => true, 'message' => 'Removed from wishlist']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to remove']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid product']);
        }
        break;
        
    case 'check':
        $product_id = $data['product_id'] ?? 0;
        
        if ($product_id > 0) {
            $in_wishlist = isInWishlist($_SESSION['user_id'], $product_id);
            echo json_encode(['success' => true, 'in_wishlist' => $in_wishlist]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid product']);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>
