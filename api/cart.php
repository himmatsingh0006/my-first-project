<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $action = $data['action'] ?? '';
}

switch ($action) {
    case 'add':
        $product_id = $data['product_id'] ?? 0;
        $quantity = $data['quantity'] ?? 1;
        
        if ($product_id > 0) {
            if (addToCart($product_id, $quantity)) {
                echo json_encode(['success' => true, 'message' => 'Item added to cart']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to add item']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid product']);
        }
        break;
        
    case 'update':
        $product_id = $data['product_id'] ?? 0;
        $quantity = $data['quantity'] ?? 0;
        
        if ($product_id > 0) {
            if (updateCart($product_id, $quantity)) {
                echo json_encode(['success' => true, 'message' => 'Cart updated']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update cart']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid product']);
        }
        break;
        
    case 'remove':
        $product_id = $data['product_id'] ?? 0;
        
        if ($product_id > 0) {
            if (removeFromCart($product_id)) {
                echo json_encode(['success' => true, 'message' => 'Item removed']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to remove item']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid product']);
        }
        break;
        
    case 'count':
        echo json_encode(['success' => true, 'count' => getCartCount()]);
        break;
        
    case 'total':
        echo json_encode(['success' => true, 'total' => getCartTotal()]);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>
