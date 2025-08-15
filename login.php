<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calvary Aged Care - Login</title>
    <link rel="stylesheet" href="stylesheet/styles.css">
    <?php include 'includes/favicon.php'; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="stylesheet/banner.css">
    <link rel="stylesheet" href="stylesheet/footer.css">
    <link rel="stylesheet" href="stylesheet/login.css">
</head>
<body>
    <div class='wrapper'>
         <?php 
        include 'includes/header.php';
        
        ?>
        
        <section class="login-container">
            <p>Please Enter your Details to Login</p>
            <form action="process.php" method="post">
                <Fieldset>
                    Username: <input type="text" name="user">
                    Password: <input type="password" name="pass">
                    <button type="submit"  class="login-button">Login</button>
                </Fieldset>
                <?php
                    if (isset($_GET['error']) && $_GET['error'] == 'invalid_credentials') {
                        echo "<p style='color: red; font-size: 1.2rem;align-self: center;'>Invalid username or password. Please try again.</p>";
                    }

                  
                ?>


            </form>
            
            
            
        </section>

        <?php include 'includes/footer.php'; ?>
    </div>
   
<!-- banner -->
<script src="scripts/scripts.js"> </script>
</body>