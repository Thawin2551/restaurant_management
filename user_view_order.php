<?php 
    require_once "config.php"; 
    session_start();

    if(!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit();
    }
    $user_id = $_SESSION["user_id"];

    $message = isset($_GET["message"]) ? htmlspecialchars($_GET["message"]) : '';

    $sql = "SELECT 
                o.id AS order_id, 
                m.id AS menu_id, 
                m.name AS menu_name, 
                m.price, 
                m.image,
                o.status AS order_status
            FROM orders o 
            JOIN menu_items m ON o.menu_id = m.id
            WHERE o.customer_id = ?
            ORDER BY o.id DESC";
            
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();

    // เก็บสินค้าไว้ใน array
    $in_progress_orders = [];
    $history_orders = [];

    // แยกระหว่างที่สั่งแล้วกับยังไม่ได้สั่ง
    while ($row = $result->fetch_assoc()) {
        $status = strtolower($row['order_status']);
        if ($status === 'pending' || $status === 'processing') {
            $in_progress_orders[] = $row;
        } else {
            $history_orders[] = $row;
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
    <link rel="stylesheet" href="css/index.css"> 
    <style>
        .order-container {
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        
        .in-progress-section h2 {
            color: #007bff;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .order-card {
            display: flex;
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            margin-bottom: 15px;
            padding: 15px;
            align-items: center;
        }
        
        .order-card img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
            margin-right: 15px;
        }

        .order-details {
            flex-grow: 1;
        }
        
        .order-details h3 {
            margin-bottom: 5px;
            color: #343a40;
        }

        .status-tracker {
            text-align: right;
            font-weight: bold;
            display: flex;
            text-align: center;
            justify-content: center;
            align-items: center;
        }
        
        /* Status Colors */
        .status-pending { color: #ffc107; }
        .status-processing { color: #17a2b8; }
        .status-delivered { color: #28a745; }
        .status-cancelled { color: #dc3545; }

        .history-section {
            margin-top: 40px;
        }
        
        .history-section h2 {
            color: #6c757d;
            border-bottom: 2px solid #6c757d;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        
        /* Action Buttons */
        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 8px;
            align-items: flex-end; /* จัดปุ่มให้อยู่ชิดขวา */
            margin: 0 10px;
        }

        .reorder-btn {
            background-color: #28a745;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.2s;
        }
        
        .reorder-btn:hover {
            background-color: #1e7e34;
        }

        .cancel-btn {
            background-color: #dc3545; 
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.2s;
        }
        
        .cancel-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    
    <?php require_once "./components/navbar.php"; ?>

    <div class="order-container">
        <?php if (!empty($message)): 
            $is_success = strpos($message, 'successfully cancelled') !== false;
            $alert_bg = $is_success ? '#d4edda' : '#f8d7da';
            $alert_color = $is_success ? '#155724' : '#721c24';
        ?>
            <div style="padding: 10px; margin-bottom: 20px; text-align: center; background-color: <?php echo $alert_bg; ?>; color: <?php echo $alert_color; ?>; border: 1px solid #c3e6cb; border-radius: 5px;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <h1>Welcome back, <?php echo htmlspecialchars($_SESSION["name"] ?? 'User') ?></h1>
        <p style="margin-bottom: 30px;">Manage and track your food orders here.</p>
        
        <div class="in-progress-section">
            <h2>Orders In Progress (<?php echo count($in_progress_orders); ?>)</h2>
            
            <?php if (count($in_progress_orders) > 0): ?>
                <?php foreach ($in_progress_orders as $order): ?>
                <div class="order-card">
                    <img src="image/<?php echo htmlspecialchars($order['image']) ?>" alt="<?php echo htmlspecialchars($order['menu_name']) ?>">
                    
                    <div class="order-details">
                        <h3>Order #<?php echo htmlspecialchars($order['order_id']) ?>: <?php echo htmlspecialchars($order['menu_name']) ?></h3>
                        <p>Price: $<?php echo number_format($order['price'],    2) ?></p>
                    </div>
                    
                    <div class="status-tracker">
                        Current Status: <span class="status-<?php echo strtolower($order['order_status']) ?>">
                            <?php echo htmlspecialchars(ucfirst($order['order_status'])) ?>
                        </span>
                        <div class="action-buttons">
                            <?php if (strtolower($order['order_status']) === 'pending'): ?>
                                <a href="./cancel_order.php?order_id=<?php echo htmlspecialchars($order['order_id']) ?>" 
                                   onclick="return confirm('Are you sure you want to cancel this order?');"
                                   class="cancel-btn">
                                    Cancel Order
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="order-card" style="justify-content: center; background-color: #f0f0f0; color: #6c757d;">
                    <p>You have no current orders in progress. <a href="index.php">Go back to menu?</a></p>
                </div>
            <?php endif; ?>
        </div>

        <div class="history-section">
            <h2>Order History (<?php echo count($history_orders); ?>)</h2>
            
            <?php if (count($history_orders) > 0): ?>
                <?php foreach ($history_orders as $order): ?>
                <div class="order-card">
                    <img src="image/<?php echo htmlspecialchars($order['image']) ?>" alt="<?php echo htmlspecialchars($order['menu_name']) ?>">
                    
                    <div class="order-details">
                        <h3>Order #<?php echo htmlspecialchars($order['order_id']) ?>: <?php echo htmlspecialchars($order['menu_name']) ?></h3>
                        <p>Price: $<?php echo number_format($order['price'], 2) ?></p>
                    </div>
                    
                    <div class="status-tracker">
                        <span class="status-<?php echo strtolower($order['order_status']) ?>">
                            <?php echo htmlspecialchars(ucfirst($order['order_status'])) ?>
                        </span>
                        <div class="action-buttons">
                             <a href="order_item.php?menu_id=<?php echo htmlspecialchars($order['menu_id']) ?>" class="reorder-btn" style="margin-top: 10px;">
                                Order Again
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="order-card" style="justify-content: center; background-color: #f0f0f0; color: #6c757d;">
                    <p>No past order history found.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>
</body>
</html>