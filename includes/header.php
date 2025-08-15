<?php
    if(session_status() == PHP_SESSION_NONE) {
        session_start();
    }
?>
<header>
    <section class="head1">
            <a href="index.php"><img src="images/calvary_logo.png" alt="Calvary Logo"></a>
            <ul>
                
                <?php

                    if(isset($_SESSION['username']) == FALSE ) : ?>
                        <li><a href="">Contact</a></li>
                        <li><a href="login.php">Login</a></li>
                    <?php else : ?>
                        <li><?='Welcome ' . $_SESSION['username'] . '!' ?></li>
                        <li><a href="logout.php">Logout</a></li>
                    <?php endif ?>

                
               
                
            </ul>
    </section>
    <section class="head2-menu">
        <?php 
            if (isset($_SESSION['username']) == FALSE): ?>
            <ul>
                <li><a href="index.php">We Care</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="gallery.php">Gallery</a></li>
                <li><a href="staff.php">Our Staff</a></li>
                <li><a href="join_us.php">Join Us</a></li>
            </ul>
            <?php else : ?>
                <ul>
                <li><a href="">Residents</a></li>
                <li><a href="">Section</a></li>
                <li><a href="">Task</a></li>
                <li><a href="">Medication</a></li>
                <li><a href="">Administrator</a></li>
            </ul>
            <?php endif ?>
      
        
    </section>
        
</header>