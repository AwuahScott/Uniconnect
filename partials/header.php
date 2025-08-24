<?php
require 'config/database.php';
//  fetch current user from database

if (isset($_SESSION['user-id'])) {
    $id = filter_var($_SESSION['user-id'], FILTER_SANITIZE_NUMBER_INT);
    $query = "SELECT avatar FROM users WHERE id=$id";
    $result = mysqli_query($connection, $query);
    $avatar = mysqli_fetch_assoc($result);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uni-connect</title>
    <link rel="stylesheet" href="css/front.css">
    <link rel="shortcut icon" href="favicon.png" type="image/x-icon">
    <!-- Icons -->
     <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
     <link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
/>

<link rel="stylesheet" href="css/home.css">
<!-- Google Font -->
 <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
</head>
<body>
   <nav>
    <div class="container nav__container">
        <a href="<?= ROOT_URL ?>" class="nav__logo">UNI-CONNECT</a>

        <ul class="nav__items">
             <li><a href="<?=  ROOT_URL ?>index.php">Home</a></li>
            <li><a href="<?=  ROOT_URL ?>project.php">Projects</a></li>
             <!-- <li><a href="<?=  ROOT_URL ?>teammates.php">Find Teammates</a></li> -->
            <li><a href="<?=  ROOT_URL ?>event.php">Events</a></li>
            <?php  if (isset($_SESSION['user-id'])): ?>
                 <li class="nav__profile">
                <div class="avatar">
                    <img src="<?= ROOT_URL . 'images/' .$avatar['avatar']?>" alt="">
                </div>
                <ul>
                    <li><a href="<?=  ROOT_URL ?>admin/index.php">Dashboard</a></li>
                    <li><a href="<?=  ROOT_URL ?>admin/logout.php">logout</a></li>
                </ul>
            </li> 
            <?php else :?>

          <li><a href="<?=  ROOT_URL ?>signIn.php">Sign In</a></li> 
                <?php endif ?>
            
        </ul>

        <button id="open__nav-btn"><i class="uil uil-bars"></i></button>
        <button id="close__nav-btn"><i class="uil uil-multiply"></i></button>

    </div>
   </nav>

   <!-- END OF NAV -->