<?php 

require 'config/constants.php';
//get back form data if there was a registration error

$firstname=$_SESSION['signup-data']['firstname'] ?? null;
$lastname=$_SESSION['signup-data']['lastname'] ?? null;
$username=$_SESSION['signup-data']['username'] ?? null;
$email=$_SESSION['signup-data']['email'] ?? null;
$createpassword=$_SESSION['signup-data']['createpassword'] ?? null;
$fconfirmpassword=$_SESSION['signup-data']['confirmpassword'] ?? null;

// delete unset signup data
unset($_SESSION['signup-data']);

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
                                    <h2 class="text-center mb-4">Join Uni-Connect</h2>
                                    <p class="text-center">Create your developer account</p>
                                    <?php if (isset($_SESSION['signup'])) : ?>
                                         <div class="alert__message error">
                                        <p class="text-center mb-0">
                                            <?= $_SESSION['signup'];
                                            unset($_SESSION['signup']);
                                            ?></p>
                                        
                                    </div>
                                        
                                    <?php endif ?>
                                    <form action="<?= ROOT_URL ?>signup-logic.php" method="POST" enctype="multipart/form-data">
                                        <div class="form-group">
                                            <label><strong>First Name</strong></label>
                                            <input type="text" name="firstname" value="<?= $firstname?>" class="form-control" placeholder="First name">
                                        </div>
                                        <div class="form-group">
                                            <label><strong>Last Name</strong></label>
                                            <input type="text" name="lastname" value="<?= $lastname?>" class="form-control" placeholder="Last name">
                                        </div>
                                        <div class="form-group">
                                            <label><strong>Username</strong></label>
                                            <input type="text" name="username" value="<?= $username?>" class="form-control" placeholder="username">
                                        </div>
                                        <div class="form-group">
                                            <label><strong>Email</strong></label>
                                            <input type="email" name="email" value="<?= $email?>" class="form-control" placeholder="hello@example.com">
                                        </div>
                                        <div class="form-group">
                                            <label><strong>Password</strong></label>
                                            <input type="password" name="createpassword" value="<?= $createpassword?>" class="form-control" value="Password">
                                        </div>

                                        <div class="form-group">
                                            <label><strong>Confirm Password</strong></label>
                                            <input type="password" name="confirmpassword" value="<?= $fconfirmpassword?>" class="form-control" value="Password">
                                        </div>

                                        <div class="form-group">
                                            <label><strong>Profile</strong></label>
                                            <input type="file" name="avatar" class="form-control" value="Profile">
                                        </div>

                                        <div class="text-center mt-4">
                                            <button type="submit" name="submit" class="btn btn-primary btn-block">Sign me up</button>
                                        </div>
                                    </form>
                                    <div class="new-account mt-3">
                                        <p>Already have an account? <a class="text-primary" href="signin.php">Sign in</a></p>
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
    <!-- <script src="dashboard/vendor/global/global.min.js"></script>
	<script src="dashboard/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
    <script src="dashboard/js/dlabnav-init.js"></script> -->
    <script src="admin/vendor/global/global.min.js"></script>
	<script src="admin/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
    <script src="admin/js/dlabnav-init.js"></script>
    <!--endRemoveIf(production)-->
</body>

</html>