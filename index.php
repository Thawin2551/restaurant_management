<?php 
    require_once "config.php";
    session_start();
    
    $sql = "SELECT * FROM menu_items";
    $stmt = $conn -> prepare($sql);
    $stmt -> execute();

    $result = $stmt -> get_result();
    $stmt -> close();

    $message = isset($_GET["added_message"]) ? htmlspecialchars($_GET["added_message"]) : '';

    if(!$result) {
        die("Query Failed" . $conn -> error);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="css/index.css" >
</head>
<body>
    
    <!-- Navbar -->
    <?php require_once("./components/navbar.php"); ?>

    <!-- Header -->
    <header>
        <div class="header-container">
            <h1 style="color: white;">Welcome 
                <span style="color: #b2b1b1ff" class="animated-gradient-text">
                    <?php echo htmlspecialchars($_SESSION["name"] ?? 'Guest') ?>
                </span>
                To our Kaonueng's Restaurant
            </h1>
        </div>
    </header>    

    <section class="product-list">
        <?php if (!empty($message)): ?>
                    <div style="text-align:center; margin-bottom: 20px;">
                        <p style="color:white; padding:10px; background-color: #059b05ff; border-radius: 1px solid green; border-radius:5px;">
                            <?php echo $message ?>
                        </p>
                    </div>    
        <?php endif; ?>
        <div class="product-card">
            <!-- Message Alert -->
            <?php if($result -> num_rows > 0) : ?>
                <?php while($row = $result -> fetch_assoc()) : ?>
                <div class="card">
                    <div>
                        <img width="330px" height="300px" src="image/<?php echo $row["image"] ?>">
                    </div>
                    <div class="card-product-message">
                        <h3 style="margin-bottom: 10px;"> <?php echo $row["name"] ?> </h3>
                        <h4 style="color: #827070ff; margin-bottom: 10px;"> $<?php echo $row["price"] ?> </h4>
                        <p style="color: #827070ff"> <?php echo $row["category"] ?> </p>
                        <?php ?>
                            <div class="buy-container">
                                <?php if(isset($_SESSION["user_id"])) : ?>
                                    <a class="buy-btn" 
                                        href="order_item.php?menu_id=<?php echo $row["id"] ?>">
                                    Order Now
                                </a>
                                <?php endif ?>
                                <?php if(!isset($_SESSION["user_id"])) : ?>
                                    <a class="buy-btn" href="login.php">Check Order</a>
                                <?php endif ?>
                            </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="color:red; text-align:center; margin: 50px 0;">
                    <h1>No product Avaliable</h1>
                </div>
            <?php endif;  ?> 
        </div>
    </section>
                
    <footer>
        <p>&copy; 2025 Kaonueng Restaurant</p>
    </footer>
</body>
</html>