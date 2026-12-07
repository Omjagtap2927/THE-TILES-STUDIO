<?php
session_start();
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true){
    echo json_encode(['error' => 'not logged in']);
    exit();
}

$id     = $_POST['id']     ?? '';
$action = $_POST['action'] ?? '';

if(!isset($_SESSION['cart']) || empty($id)){
    echo json_encode(['error' => 'invalid']);
    exit();
}

foreach($_SESSION['cart'] as $key => $item){
    if($item['product_id'] == $id){
        if($action === 'increase'){
            $_SESSION['cart'][$key]['item_quantity']++;
        } elseif($action === 'decrease'){
            if($_SESSION['cart'][$key]['item_quantity'] > 1){
                $_SESSION['cart'][$key]['item_quantity']--;
            } else {
                unset($_SESSION['cart'][$key]);
                $_SESSION['cart'] = array_values($_SESSION['cart']);
                echo json_encode(['removed' => true]);
                exit();
            }
        } elseif($action === 'remove'){
            unset($_SESSION['cart'][$key]);
            $_SESSION['cart'] = array_values($_SESSION['cart']);
            echo json_encode(['removed' => true]);
            exit();
        }
        $qty      = $_SESSION['cart'][$key]['item_quantity'];
        $price    = $_SESSION['cart'][$key]['product_price'];
        $subtotal = $qty * $price;

        // Recalculate grand total
        $grand_total = 0;
        foreach($_SESSION['cart'] as $i) $grand_total += $i['item_quantity'] * $i['product_price'];

        echo json_encode([
            'qty'         => $qty,
            'subtotal'    => number_format($subtotal, 2),
            'grand_total' => number_format($grand_total, 2)
        ]);
        exit();
    }
}

echo json_encode(['error' => 'item not found']);
