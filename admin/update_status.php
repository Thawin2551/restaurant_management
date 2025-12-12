<?php 
    require_once "../config.php";
    session_start();

    if(!isset($_SESSION["user_id"]) || ($_SESSION["role"] !== "admin")) {
        header("Location: ../index.php");
        exit();
    }

    $message = "";

    if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submit"])) {

        $order_id = $_POST["order_id"];
        $status = $_POST["status"];

        $sql = "UPDATE orders SET status = ? WHERE id = ?";
        $stmt = $conn -> prepare($sql);

        if(!$stmt) {
            $message = "SQL prepare Failed !!!" . $conn -> error;
        } else {
            $stmt -> bind_param("si", $status, $order_id);
            
            if($stmt -> execute()) {
                $message = "Changed Status Success: Order# " . htmlspecialchars($order_id);
                $stmt -> close();
                header("Location: view_order.php?message=" . urlencode($message));
                exit();
            } else {
                $message = "Failed to Update Order# " . htmlspecialchars($order_id);
                $stmt -> close();
                header("Location: view_order.php?message=" . urlencode($message));
                exit();
            }
        }
    }

    if(!empty($message)) {
        echo $message;
    }
    
?>