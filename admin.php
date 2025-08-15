<?php
    session_start();

    if (isset($_SESSION['username']) == false){
        echo 'Page not found';
        exit();
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calvary Aged Care</title>
    <link rel="stylesheet" href="stylesheet/styles.css">
    <?php include 'includes/favicon.php'; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="stylesheet/banner.css">
    <link rel="stylesheet" href="stylesheet/footer.css">
    <link rel="stylesheet" href="stylesheet/styles.css">
</head>
<body>
    <div class='wrapper'>

        <?php
            include 'includes/header.php';
            // include 'includes/banner.php';
        ?>
        <div class='main'>
            <section class="about-us">
                <h1>Welcome</h1>
                <p>Welcome to Calvary Care, where compassion meets quality care.
                We are dedicated to providing a safe, respectful, and nurturing environment for our residents. Our aged care facility offers a wide range of services tailored to meet individual needs.</p>
            </section>
        </div>

        <div class='footer-container'>
            <?php include 'includes/footer.php'; ?>
        </div>
        

    </div> <!-- End of Wrapper -->
<!-- banner -->
<script src="scripts/scripts.js"> </script>
</body>