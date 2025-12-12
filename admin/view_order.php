<?php 
    require_once "../config.php";
    session_start();

    if(!isset($_SESSION["user_id"]) || ($_SESSION["role"] !== "admin")) {
        header("Location: ../index.php");
        exit();
    }

    $message = isset($_GET["message"]) ? htmlspecialchars($_GET["message"]) : '';

    $sql = "SELECT 
                users.id AS user_id, users.name AS customer_name, users.email, users.address, users.phone, 
                menu_items.id AS menu_id, menu_items.image, menu_items.name, menu_items.price, menu_items.category, 
                orders.id AS order_id, orders.customer_id, orders.status AS order_status
                FROM orders 
                JOIN users ON orders.customer_id = users.id
                JOIN menu_items ON orders.menu_id = menu_items.id
            ";
    $stmt = $conn -> prepare($sql);
    $stmt -> execute();    

    $result = $stmt -> get_result();
    $stmt -> close();

    if(!$result) {
        die("Query From orders Failed" . $conn -> error);
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Order</title>
    <link rel="stylesheet" href="../css/style.css">
    
    <!-- ตกแต่งตาราง view order  -->
    <style>
        .main table {
            border-collapse: collapse;
            font-size: 20px;
            width: 100%;
        }

        .main th {
            background-color: rgba(15, 71, 167, 1);
            color: white;
            padding: 10px;    
        }

        .main tr:nth-child(even) {
            background-color: #ffffffff;
            box-shadow: (10px, 20px, 0, 0) ;
        }

        .main tr:nth-child(odd) {
            background-color: #bebcbcff;
        }

        .main td {
            padding: 15px;
            text-align: center;
        }

        .order-status-form {
            width: 150px;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .order-status {
            display: block;
            padding: 8px;
            margin: 12px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
            width: 100%;
        }

        .submit {
            display: block;
            padding: 8px;
            margin: 12px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
            width: 100%;
            background-color: #27b10fff;
            color: white;
            cursor:pointer;
        }

        .submit:hover {
            background-color: #1f880cff;
        }
        
    </style>

</head>
<body>
    <div>
        <?php require_once "admin_navbar.php" ?>
        <?php require_once "admin_sidebar.php" ?>
        <div class="main">
             <?php if (!empty($message)): ?>
                    <div style="text-align:center; margin-bottom: 20px;">
                        <h1 style="color:white; padding:10px; background-color: #059b05ff; border-radius: 1px solid green; border-radius:5px;">
                            <?php echo $message ?>
                        </h1>
                    </div>    
            <?php endif; ?>
            <table>
                <thead>
                        <tr>
                            <th>customer id</th>
                            <th>customer name</th>
                            <th>customer address</th>
                            <th>customer email</th>
                            <th>customer phone</th>
                            <th>menu id</th>                            
                            <th>menu image</th>                            
                            <th>menu name</th>                            
                            <th>menu category</th>                            
                            <th>menu price</th>    
                            <th>order id</th>    
                            <th>order status</th>    
                            <th>ACTION</th>
                        </tr>                       
                </thead>
                <tbody>
                    <?php if($result -> num_rows > 0) : ?>
                    <?php while($row = $result -> fetch_assoc()) : ?>
                    <tr>
                        <td><?php echo $row["user_id"]; ?></td>
                        <td><?php echo $row["customer_name"]; ?></td>
                        <td><?php echo $row["address"]; ?></td>
                        <td><?php echo $row["email"]; ?></td>
                        <td><?php echo $row["phone"]; ?></td>
                        <td><?php echo $row["menu_id"]; ?></td>
                        <td>
                            <?php if($row["image"] > 0): ?>
                                <img width="150" src="../image/<?php echo $row["image"] ?>">
                            <?php else: ?>
                                <img width="150" src="../image/no_image.jpg">
                            <?php endif; ?>
                        </td>
                        <td><?php echo $row["name"] ?></td>
                        <td><?php echo $row["category"];?></td>
                        <td>$<?php echo $row["price"];?></td>
                        <td><?php echo $row["order_id"];?></td>
                        <td><?php echo $row["order_status"];?></td>
                        <td>
                            <form method="post" class="order-status-form" action="update_status.php">
                                <input type="text" name="order_id" value="<?php echo htmlspecialchars($row["order_id"]) ?>" hidden>
                                <!-- Select -->
                                <select class="order-status" name="status">
                                    <option value="pending" <?php if($row["order_status"] === "pending") echo "selected" ?> >Pending</option>
                                    <option value="delivered" <?php if($row["order_status"] === "delivered") echo "selected" ?> >Delivered</option>
                                </select>
                                <input class="submit" type="submit" name="submit" value="Submit">
                            </form>
                        </td>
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