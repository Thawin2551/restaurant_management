<?php 
    require_once "../config.php";
    session_start();

    $message = "";

    if(!isset($_SESSION["user_id"]) || ($_SESSION["role"] !== "admin")) {
        header("Location: ../index.php");
        exit();
    }
    
    if (isset($_GET['status']) && $_GET['status'] == 'success') {
        $message = "Menu has been added to stock !!!";
    }

    if(isset($_POST["submit"])) {
        
        $image = $_FILES["image"]["name"];
        $temp_location = $_FILES["image"]["tmp_name"];

        if(empty($image)) {
            $message = "Please Select an image";
        } else {
            $target_dir = "../image/";
            $target_location = $target_dir . basename($image);

            $name = $_POST["name"];
            $price = $_POST["price"];
            $category = $_POST["category"];

            $insert_menu_sql = "INSERT INTO menu_items (image, name, price, category) VALUES (?, ?, ?, ?)";

            $stmt_insert = $conn -> prepare($insert_menu_sql);
            $stmt_insert -> bind_param("ssds", $image, $name, $price, $category);

            if($stmt_insert -> execute()) {
                if (move_uploaded_file($temp_location, $target_location)) {
                    header("Location: add_menu.php?status=success");
                    exit();
                } else {
                    $message = "Menu has been added to Database, but image upload failed" . $stmt -> error;
                }
            } else {
                $message = "Add menu Failed" . $stmt_insert -> error;
            }
            $stmt_insert -> close();
        }
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Menu</title>
    <link rel="stylesheet" href="../css/style.css">
    </style>
</head>
<body>
    <div>
        <?php require_once "admin_navbar.php" ?>
        <?php require_once "admin_sidebar.php" ?>
        <div class="main">
            <?php if(!empty($message)): ?>
                <h2 style="color: <?php echo (strpos($message, 'Failed') !== false || strpos($message, 'Error') !== false) ? 'red' : 'rgb(7, 165, 25)' ?>; text-align:center; margin:30px 0;">
                    <?php echo $message ?>
                </h2>
            <?php endif; ?>
            <div style="display:flex; align-items:center; justify-content:center">
                <form action="add_menu.php" method="post" class="form" enctype="multipart/form-data">
                    
                    <h3 style="text-align:center;">Add menu</h3>
                    <input type="file" name="image">
                    <input type="text" name="name" placeholder="Product name">
                    <input type="number" name="price" placeholder="Price">
                    <input type="text" name="category" placeholder="Category">
                    <input type="submit" name="submit" value="Add Menu">
                </form>
            </div>
        </div>
    </div>
</body>
</html>