<nav>
        <div class="nav-container">
            <div style="display:flex">
                <li><a href="index.php">Home</a></li>
            </div>
            
            <ul class="ul-container">
                <?php if(isset($_SESSION["user_id"])) : ?>
                    <li>
                        <?php if(($_SESSION["role"]) === "admin"): ?>
                                <a class="dashboard-btn" href="admin/admin_dashboard.php">Dashboard</a>
                        <?php else: ?>
                                <a class="dashboard-btn" href="user_view_order.php">View Order</a>
                        <?php endif; ?>
                    </li>
                    <li><a class="logout-btn" href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="register.php" class="sign-up-btn">Sign Up</a></li>
                    <li><a href="login.php" class="login-btn">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
</nav>