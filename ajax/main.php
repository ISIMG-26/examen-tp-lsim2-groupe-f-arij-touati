<?php
require_once '../includes/config.php';
require_once '../includes/db.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

switch ($action) {

    /* ADD TO CART */
    case 'add_cart':

        if (!isLogged()) {
            echo json_encode([
                'status' => 'error',
                'msg'    => 'Login required'
            ]);
            exit;
        }

        $userId    = $_SESSION['user_id'];
        $productId = (int)($_POST['product_id'] ?? 0);
        $qty       = 1; // always 1 from products page

        if ($productId <= 0) {
            echo json_encode([
                'status' => 'error',
                'msg'    => 'Invalid product'
            ]);
            exit;
        }

        $row = dbOne(
            "SELECT id FROM cart WHERE user_id=? AND product_id=?",
            [$userId, $productId]
        );

        if ($row) {
            dbRun(
                "UPDATE cart SET qty = qty + 1 WHERE id=?",
                [$row['id']]
            );
        } else {
            dbRun(
                "INSERT INTO cart(user_id,product_id,qty)
                 VALUES(?,?,1)",
                [$userId, $productId]
            );
        }

        echo json_encode([
            'status' => 'success'
        ]);
    break;


    /* UPDATE CART */
    case 'update_cart':

        $id  = (int)($_POST['cart_id'] ?? 0);
        $qty = (int)($_POST['qty'] ?? 1);

        dbRun(
            "UPDATE cart SET qty=? WHERE id=?",
            [$qty, $id]
        );

        echo json_encode([
            'status' => 'success'
        ]);
    break;


    /* DELETE CART */
    case 'delete_cart':

        $id = (int)($_POST['cart_id'] ?? 0);

        dbRun(
            "DELETE FROM cart WHERE id=?",
            [$id]
        );

        echo json_encode([
            'status' => 'success'
        ]);
    break;


    default:
        echo json_encode([
            'status' => 'error'
        ]);
}
?>