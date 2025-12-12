<?php 
    require_once "config.php";
    session_start();
    
    if(!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit();
    }
    
    if($_SESSION["role"] === "admin") {
        header("Location: admin/admin_dashboard.php");
        exit();
    }

    $message = "";

    if($_SESSION["role"] === "user") {
        if(isset($_GET["menu_id"])) {
             $user_id = $_SESSION["user_id"];
             $menu_id = $_GET["menu_id"];
             $status = "pending";

             $sql = "INSERT INTO orders (customer_id, menu_id, status) VALUES (?, ?, ?)";
             $stmt = $conn -> prepare($sql);

             if(!$stmt) {
                $message = "db prepare Failed" . $conn -> error;
             }

             $stmt -> bind_param("iis", $user_id, $menu_id, $status);

             if($stmt -> execute()) {
                $message = "Order Added Successfully";
                $stmt -> close();
                header("Location: index.php?added_message=" . urlencode($message));
                exit();
             } else {
                $message = "Failed to Added Order" . $stmt -> error;
                $stmt -> close();
                header("Location: index.php?added_message" . urlencode($message));
                exit();
            }
        } else {
            header("Location :index.php?added_message=" . urlencode($message));
            exit();
        }
    }

    if(!empty($message)) {
        echo $message;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Menu</title>
</head>
<body>
    <h1>Processing Order...</h1>
</body>
</html>