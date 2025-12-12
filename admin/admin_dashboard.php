<?php 
    require_once "../config.php";
    session_start();

    // การตรวจสอบสิทธิ์ Admin
    if(!isset($_SESSION["user_id"]) || ($_SESSION["role"] !== "admin")) {
        header("Location: ../index.php");
        exit();
    }
    
    
    // 1. ดึงจำนวนผู้ใช้ทั้งหมด
    $sql_users = "SELECT COUNT(id) AS total_users FROM users WHERE role = 'user'";
    $stmt_users = $conn->prepare($sql_users);
    $stmt_users->execute();
    $result_users = $stmt_users->get_result();
    $total_users = $result_users->fetch_assoc()['total_users'] ?? 0;
    $stmt_users->close();
    
    // 2. ดึงจำนวนคำสั่งซื้อที่รอดำเนินการ (Pending)
    $sql_pending = "SELECT COUNT(id) AS total_pending FROM orders WHERE status = 'pending'";
    $stmt_pending = $conn->prepare($sql_pending);
    $stmt_pending->execute();
    $result_pending = $stmt_pending->get_result();
    $total_pending = $result_pending->fetch_assoc()['total_pending'] ?? 0;
    $stmt_pending->close();
    
    // 3. ดึงจำนวนเมนูทั้งหมด
    $sql_menus = "SELECT COUNT(id) AS total_menus FROM menu_items";
    $stmt_menus = $conn->prepare($sql_menus);
    $stmt_menus->execute();
    $result_menus = $stmt_menus->get_result();
    $total_menus = $result_menus->fetch_assoc()['total_menus'] ?? 0;
    $stmt_menus->close();
    
    // 4. ดึงรายได้รวม (สมมติว่าตาราง orders มี column menu_id และ join เพื่อดึงราคา)
    $sql_revenue = "SELECT SUM(m.price) AS total_revenue 
                    FROM orders o 
                    JOIN menu_items m ON o.menu_id = m.id
                    WHERE o.status = 'delivered'";
    $stmt_revenue = $conn->prepare($sql_revenue);
    $stmt_revenue->execute();
    $result_revenue = $stmt_revenue->get_result();
    $total_revenue = $result_revenue->fetch_assoc()['total_revenue'] ?? 0.00;
    $stmt_revenue->close();
    
    // ดึงคำสั่งซื้อ 5 รายการล่าสุด (Recent Orders)
    $sql_recent_orders = "SELECT 
                        o.id AS order_id, 
                        u.name AS customer_name, 
                        m.name AS menu_name, 
                        m.price, 
                        o.status
                      FROM orders o 
                      JOIN users u ON o.customer_id = u.id
                      JOIN menu_items m ON o.menu_id = m.id
                      LIMIT 5"; 

    $stmt_recent = $conn->prepare($sql_recent_orders);
    
    if ($stmt_recent === false) {
        $recent_orders_result = false;
        error_log("SQL Prepare Failed for recent orders: " . $conn->error); 
    } else {
        $stmt_recent->execute();
        $recent_orders_result = $stmt_recent->get_result();
        $stmt_recent->close();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* CSS สำหรับ Dashboard Metrics */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            padding: 20px;
        }

        .stat-card {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
            text-align: center;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card h3 {
            font-size: 1.2rem;
            color: #6c757d;
            margin-bottom: 10px;
        }

        .stat-card .value {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 5px;
        }

        /* สีสำหรับบัตรสถิติ */
        .stat-card.users .value { color: #007bff; }
        .stat-card.pending .value { color: #ffc107; }
        .stat-card.revenue .value { color: #28a745; }
        .stat-card.menus .value { color: #17a2b8; }

        /* CSS สำหรับ Recent Orders Table */
        .dashboard-content {
            padding: 20px;
        }

        .recent-orders {
            margin-top: 40px;
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .recent-orders table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 0.95rem;
        }

        .recent-orders th, .recent-orders td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .recent-orders th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #495057;
        }

        /* สีสถานะ */
        .status-pending { background-color: #fff3cd; color: #856404; padding: 4px; border-radius: 4px; }
        .status-delivered { background-color: #d4edda; color: #155724; padding: 4px; border-radius: 4px; }
        .status-processing { background-color: #cce5ff; color: #004085; padding: 4px; border-radius: 4px; }
    </style>
</head>
<body>
    <div>
        <?php require_once "admin_navbar.php" ?>
        <?php require_once "admin_sidebar.php" ?>
        
        <div class="main">
             <div class="dashboard-content">
                <h2>Dashboard Overview</h2>
                
                <div class="dashboard-grid">
                    
                    <div class="stat-card users">
                        <h3>Total Customers</h3>
                        <div class="value"><?php echo number_format($total_users); ?></div>
                    </div>
                    
                    <div class="stat-card pending">
                        <h3>Pending Orders</h3>
                        <div class="value"><?php echo number_format($total_pending); ?></div>
                    </div>
                    
                    <div class="stat-card revenue">
                        <h3>Total Revenue</h3>
                        <div class="value">$<?php echo number_format($total_revenue, 2); ?></div>
                    </div>
                    
                    <div class="stat-card menus">
                        <h3>Menu Items</h3>
                        <div class="value"><?php echo number_format($total_menus); ?></div>
                    </div>
                </div>
                
                <div class="recent-orders">
                    <h3>Recent Orders (Latest 5)</h3>
                    
                    <?php if ($recent_orders_result && $recent_orders_result->num_rows > 0) : ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Menu Item</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $recent_orders_result->fetch_assoc()) : ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['order_id']); ?></td>
                                    <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['menu_name']); ?></td>
                                    <td>$<?php echo htmlspecialchars(number_format($row['price'], 2)); ?></td>
                                    <td>
                                        <?php 
                                            $status_class = 'status-' . strtolower($row['status']);
                                            echo "<span class='{$status_class}'>" . htmlspecialchars(ucfirst($row['status'])) . "</span>";
                                        ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p style="padding: 15px; background-color: #f8d7da; color: #721c24; border-radius: 5px;">
                            No recent orders found.
                        </p>
                    <?php endif; ?>

                    <p style="margin-top: 20px;"><a href="view_order.php" style="color: #007bff; text-decoration: none;">View All Orders →</a></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>