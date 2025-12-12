<?php 
    require_once "config.php"; 
    session_start();

    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php"); // ปรับ Path ไปหน้า login
        exit();
    }
    
    $user_id = $_SESSION["user_id"];
    $message = "";

    if (isset($_GET["order_id"])) {
        $order_id = $_GET["order_id"];

        $sql_check = "SELECT status FROM orders WHERE id = ? AND customer_id = ?";
        $stmt_check = $conn->prepare($sql_check);
        
        if ($stmt_check === false) {
             $message = "SQL Prepare Error (Check Status): " . $conn->error;
        } else {
            $stmt_check->bind_param("ii", $order_id, $user_id);
            $stmt_check->execute();
            $result_check = $stmt_check->get_result();
            
            if ($result_check->num_rows === 0) {
                $message = "Error: Order not found or you do not have permission to cancel.";
            } else {
                $row = $result_check->fetch_assoc();
                $current_status = strtolower($row['status']); // ตรวจสอบตัวพิมพ์เล็ก
                
                if ($current_status === 'pending') {
                    $sql_cancel = "UPDATE orders SET status = 'cancelled' WHERE id = ? AND customer_id = ?";
                    $stmt_cancel = $conn->prepare($sql_cancel);
                    
                    if ($stmt_cancel === false) {
                         $message = "SQL Prepare Error (Cancel): " . $conn->error;
                    } else {
                        $stmt_cancel->bind_param("ii", $order_id, $user_id);
                        
                        if ($stmt_cancel->execute()) {
                            $message = "Order #{$order_id} has been successfully cancelled.";
                        } else {
                            $message = "Failed to cancel Order #{$order_id}. DB Error.";
                        }
                        $stmt_cancel->close();
                    }
                } else {
                    $message = "Order #{$order_id} cannot be cancelled because its status is {$current_status}.";
                }
            }
            $stmt_check->close();
        }
    } else {
        $message = "Error: Missing Order ID.";
    }

    header("Location: user_view_order.php?message=" . urlencode($message));
    exit();
?>