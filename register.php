<?php 
    require_once "config.php";
    session_start();
    $error_message = "";

    if(isset($_POST["submit"])) {
        $name = $_POST["name"];
        $email = $_POST["email"];
        $password = $_POST["password"]; 
        $role = $_POST["role"];
        $address = $_POST["address"];
        $phone = $_POST["phone"];
        
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $check_stmt = $conn->prepare("SELECT email FROM users WHERE email = ?");
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            $error_message = "This email has already been used. Please use another email.";
        } else {
            $insert_sql = "INSERT INTO users (name, email, password, role, address, phone) VALUES (?, ?, ?, ?, ?, ?)";
            
            $insert_stmt = $conn->prepare($insert_sql);
            
            $insert_stmt->bind_param("ssssss", $name, $email, $hashed_password, $role, $address, $phone);
                
            if ($insert_stmt->execute()) {
                header("Location: login.php?status=registered");
                exit();
            } else {
                $error_message = "Query Failed: " . $insert_stmt->error;
            }
            $insert_stmt->close();
        }
        $check_stmt->close();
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
        .error-message {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }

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
    <div class="container">
        <form action="register.php" method="post" class="form">
            <h1 style="margin: 35px 0; text-align:center;">Register</h1>
            
            <?php if (!empty($error_message)): ?>
                <p class="error-message"><?php echo $error_message; ?></p>
            <?php endif; ?>

            <input type="text" name="name" placeholder="Name" required value="<?php echo htmlspecialchars($name ?? ''); ?>" > 
            <input type="email" name="email" placeholder="Email" required value="<?php echo htmlspecialchars($email ?? ''); ?>" > 
            <input type="password" name="password" placeholder="Password" required>            
            <textarea name="address" placeholder="Address" rows="3" required ><?php echo htmlspecialchars($address ?? ''); ?></textarea>
            <input type="text" name="phone" placeholder="Phone" required value="<?php echo htmlspecialchars($phone ?? ''); ?>">
            <!-- <select name="role" required>
                <option value="">Select Role</option>
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select> -->
            <input type="submit" name="submit" value="Register" class="register-btn">
            <a class="back-to-home" href="index.php">Back to Home</a>
            <p>Already a member ? go to
                <a href="login.php">Login</a> page
            </p>
        </form>
    </div>

</body>
</html>