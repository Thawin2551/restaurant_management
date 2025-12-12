<?php 
    require_once "config.php";
    session_start();

    $error_message = "";

    if(isset($_POST["submit"])) {
        $email = $_POST["email"];
        $password = $_POST["password"];

        $stmt = $conn -> prepare("SELECT id, password, role, name FROM users WHERE email = ?");
        
        if($stmt == false) {
            die("Prepare statement failed: " . $conn -> error);
        }

        $stmt -> bind_param("s", $email);
        $stmt -> execute();
        $result = $stmt -> get_result();

        if($result -> num_rows > 0) {
            $user = $result -> fetch_assoc();

            if(password_verify($password, $user["password"])) {
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["email"] = $email;
                $_SESSION["role"] = $user["role"];
                $_SESSION['name'] = $user['name'];
                
                if($user["role"] === "admin") {
                    header("Location: admin/admin_dashboard.php");
                    exit();
                } else {
                    header("Location: index.php");
                    exit();
                }
            } else {
                $error_message = "รหัสผ่านไม่ถูกต้อง";
            }
        } else {
            $error_message ="ไม่พบผู้ใช้ที่มีอีเมลนี้";
        }
        $stmt -> close();
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .back-to-home {
            display: block;
            padding: 8px;
            margin: 12px 0;
            border-radius: 5px;
            width: 100%;
            background-color: #7c7c7cff;       
            text-align: center;
            text-decoration: none;
            color:white;
            font-size: 14px;
        }

        .back-to-home:hover {
            background-color: #646363ff;       
        }
    </style>
                
</head>
<body>
    <?php if (!empty($error_message)): ?>
        <p style="color: red; text-align: center;"><?php echo htmlspecialchars($error_message); ?></p>
    <?php endif; ?>
    <div class="container">
        <form action="login.php" method="post" class="form">
            <h1 style="margin: 35px 0; text-align:center;">Login</h1>
            <input type="email" name="email" placeholder="Email" required > 
            <input type="password" name="password" placeholder="Password" required>
            <input type="submit" name="submit" value="Login" class="btn">
            <a class="back-to-home" href="index.php">Back to Home</a>
            <p>Don't have an account? go to
                <a href="register.php">Register</a> page
            </p>
        </form>
    </div>
</body>
</html>