<?php
require 'config/constants.php';
$username_email = $_SESSION['signin-data']['username_email'] ?? null;
$password = $_SESSION['signin-data']['password'] ?? null;

unset($_SESSION['signin-data']);


?>


<!DOCTYPE html>
<html lang="en" class="h-100">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Uni-Connect  Sign In </title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="favicon.png">
    <link href="admin/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="admin/css/custom.css">
</head>
<body class="h-100">
    <div class="authincation h-100">
        <div class="container h-100">
            <div class="row justify-content-center h-100 align-items-center">
                <div class="col-md-6">
                    <div class="authincation-content">
                        <div class="row no-gutters">
                            <div class="col-xl-12">
                                <div class="auth-form">
                                    <h2 class="text-center mb-4">Welcome Back</h2>
                                    <p class="text-center">Sign in to your account</p>

                                        <?php if (isset($_SESSION['signup-success'])) : ?>
                                         <div class="alert__message success">
                                        <p class="text-center mb-0">
                                            <?= $_SESSION['signup-success'];
                                            unset($_SESSION['signup-success']);
                                            ?></p>
                                        
                                    </div>
                                        
                                    <?php elseif(isset($_SESSION['signin'])) :?>
                                         <div class="alert__message error">
                                        <p class="text-center mb-0">
                                            <?= $_SESSION['signin'];
                                            unset($_SESSION['signin']);
                                            ?></p>
                                        
                                    </div>
                                        
                                    <?php endif ?>
                                    <form action="<?= ROOT_URL?>signin-logic.php" method="POST">
                                        
                                        <div class="form-group">
                                            <label><strong>Username or Email</strong></label>
                                            <input type="text" value="<?= $username_email?>" name="username_email" class="form-control" placeholder="username or email">
                                        </div>
                                        
                                        <div class="form-group">
                                            <label><strong>Password</strong></label>
                                            <input type="password"  name="password" class="form-control" value="<?= $username_email?>" placeholder="Password">
                                        </div>

                                        

                                        <div class="text-center mt-4">
                                            <button type="submit" name="submit" class="btn btn-primary btn-block">Sign me In</button>
                                        </div>
                                    </form>
                                    <div class="new-account mt-3">
                                        <p>Don`t have an account? <a class="text-primary" href="signup.php">Sign Up</a></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--**********************************
        Scripts
    ***********************************-->
    <!-- Required vendors -->
<script src="admin/vendor/global/global.min.js"></script>
	<script src="admin/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
    <script src="admin/js/dlabnav-init.js"></script>

    
</body>
</html>