<?php 
    require_once "../config.php";
    session_start();

    if(!isset($_SESSION["user_id"]) || ($_SESSION["role"] !== "admin")) {
        header("Location: ../index.php");
        exit();
    }

    $sql = "SELECT * FROM menu_items";
    $stmt = $conn -> prepare($sql);
    $stmt -> execute();    

    $result = $stmt -> get_result();
    $stmt -> close();

    if(!$result) {
        die("Query From menu_items Failed" . $conn -> error);
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Menu</title>
    <link rel="stylesheet" href="../css/style.css">
    
    <!-- ตกแต่งตาราง view menu  -->
    <style>
        .main table {
            border-collapse: collapse;
            font-size: 20px;
            width: 100%;
        }

        .main th {
            background-color: #f60d0dff;
            color: white;
            padding: 10px;    
        }
        
        .main tr:nth-child(even) {
            background-color: #ffffffff;
            box-shadow: (10px, 20px, 0, 0) ;
        }

        .main tr:nth-child(odd) {
            background-color: #9e9a9aff;
        }

        .main td {
            padding: 15px;
            text-align: center;
        }
    </style>

</head>
<body>
    <div>
        <?php require_once "admin_navbar.php" ?>
        <?php require_once "admin_sidebar.php" ?>
        <div class="main">
            <table>
                <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Category</th>                            
                </thead>
                <tbody>
                    <?php if($result -> num_rows > 0) : ?>
                    <?php while($row = $result -> fetch_assoc()) : ?>
                    <tr>
                        <td><?php echo $row["id"];?></td>
                        <td>
                            <?php if($row["image"] > 0): ?>
                                <img width="150" src="../image/<?php echo $row["image"] ?>">
                            <?php else: ?>
                                <img width="150" src="../image/no_image.jpg">
                            <?php endif; ?>
                        </td>
                        <td><?php echo $row["name"];?></td>
                        <td>$<?php echo $row["price"];?></td>
                        <td><?php echo $row["category"];?></td>
                    </tr>
                    <?php endwhile; ?>
                    <?php else: ?>
                        <h1>ไม่มีรายการอาหารในขณะนี้</h1>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>