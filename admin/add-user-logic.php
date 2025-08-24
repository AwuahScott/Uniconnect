<?php
session_start(); // <-- MUST be at the top for sessions to work
require 'config/database.php';

if (isset($_POST['submit'])) {
    $firstname = filter_var($_POST['firstname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $lastname = filter_var($_POST['lastname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $username = filter_var($_POST['username'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $confirmpassword = filter_var($_POST['confirmpassword'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $is_admin = filter_var($_POST['userrole'], FILTER_SANITIZE_NUMBER_INT);
    $avatar = $_FILES['avatar'];
    
    // Validate input values
    if (!$firstname) {
        $_SESSION['add-user'] = "Please enter your First Name";
    } elseif (!$lastname) {
        $_SESSION['add-user'] = "Please enter your Last Name";
    } elseif (!$username) {
        $_SESSION['add-user'] = "Please enter your Username";
    } elseif (!$email) {
        $_SESSION['add-user'] = "Please enter a valid email";
     }// elseif (!$is_admin) {
    //     $_SESSION['add-user'] = "Please select role status";
    // }
    
    elseif (strlen($password) < 8 || strlen($confirmpassword) < 8) {
        $_SESSION['add-user'] = "Password should be 8+ characters";

    } elseif (!$avatar['name']) {
        $_SESSION['add-user'] = "Please add your profile photo";
    } else {
        // Check if passwords match

        if ($password !== $confirmpassword) {
            $_SESSION['add-user'] = "Passwords do not match";
        }
        if (!preg_match("/^(?=.*[A-Z])(?=.*[0-9]).{8,}$/", $password)) {
    $_SESSION['add-user'] = "Password must be 8+ chars with at least 1 number and 1 uppercase letter.";
}
        
        
        else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Check if username or email already exists
            $user_check_query = "SELECT * FROM users WHERE username='$username' OR email='$email'";
            $user_check_result = mysqli_query($connection, $user_check_query);
            
            if (mysqli_num_rows($user_check_result) > 0) {
                $_SESSION['add-user'] = "Username or Email already exists";
            } else {
                // Process profile photo
                $time = time(); // Unique timestamp
                $avatar_name = $time . $avatar['name'];
                $avatar_tmp_name = $avatar['tmp_name'];
                $avatar_destination_path = '../images/' . $avatar_name;

                // Check if file is an image
                $allowed_files = ['png', 'jpg', 'jpeg'];
                $extension = strtolower(pathinfo($avatar_name, PATHINFO_EXTENSION));

                if (in_array($extension, $allowed_files)) {
                    // Check file size (4MB max)
                    if ($avatar['size'] < 4000000) {

                        // Upload photo
                        if (move_uploaded_file($avatar_tmp_name, $avatar_destination_path)) {
                            // Insert user into database

                           
                            $insert_user_query = "INSERT INTO users (firstname, lastname, username, email, password, avatar, is_admin) 
                                                VALUES ('$firstname', '$lastname', '$username', '$email', '$hashed_password', '$avatar_name', '$is_admin')";
                            $insert_user_result = mysqli_query($connection, $insert_user_query);

                            if ($insert_user_result) {
                                $_SESSION['add-user-success'] = "New user $firstname $lastname added successfully";
                                header('location: ' . ROOT_URL . '/admin/manage-users.php'); // <-- Fixed typo here
                                die();
                            } else {
                                $_SESSION['add-user'] = "Registration failed: " . mysqli_error($connection);
                            }
                        } else {
                            $_SESSION['add-user'] = "Failed to upload profile picture.";
                        }
                    } else {
                        $_SESSION['add-user'] = "File size too big. Should be less than 4MB";
                    }
                } else {
                    $_SESSION['add-user'] = "File should be PNG, JPG, or JPEG";
                }
            }
        }
    }

    // Redirect back to signup page if there's an error
    if (isset($_SESSION['add-user'])) {
        $_SESSION['add-user-data'] = $_POST;
        header('location: ' . ROOT_URL . 'admin/add-user.php');
        die();
    }
} else {
    // If form wasn't submitted, redirect to signup
    header('location: ' . ROOT_URL . 'admin/add-user.php');
    die();
}