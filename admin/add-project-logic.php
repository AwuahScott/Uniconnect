<?php 
require 'config/database.php';

if (isset($_POST['submit'])) {
    $author_id = $_SESSION['user-id'];
    $title = filter_var($_POST['title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $body = filter_var($_POST['body'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $category_id = filter_var($_POST['category'], FILTER_SANITIZE_NUMBER_INT);
    $skills = filter_var($_POST['skills'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $is_featured = filter_var($_POST['is_featured'], FILTER_SANITIZE_NUMBER_INT);
    $thumbnail = $_FILES['thumbnail'];

    //set is_featured to 0 if unchecked
    $is_featured = $is_featured == 1 ?: 0;

    //validate our form data
    if(!$title){
        $_SESSION['add-post'] = "Enter Project Title";
    }elseif (!$category_id) {
        $_SESSION['add-post'] = "Select Project Category";
    }elseif (!$body) {
        $_SESSION['add-post'] = "Enter Project Description";
    }elseif (!$skills) {
        $_SESSION['add-post'] = "Enter Project Skills Required";
    }elseif (!$thumbnail['name']) {
        $_SESSION['add-post'] = "Choose Project Thumbnail";
    }else {
        # Work on thumbnail...
        # Rename the image...
        $time = time(); //make each image name unique
        $thumbnail_name = $time . $thumbnail['name'];
        $thumbnail_tmp_name = $thumbnail['tmp_name'];
        $thumbnail_destination_path = '../images/' . $thumbnail_name;

        //make sure the file is an image
        $allowed_files = ['png', 'jpg', 'jpeg','gif'];
        $extension = explode('.', $thumbnail_name);
        $extension = end($extension);

        if (in_array($extension, $allowed_files)) {
            //make sure image is not too big (10mb+)
            if ($thumbnail['size'] < 10_000_000) {
                // Move the file
                if (move_uploaded_file($thumbnail_tmp_name, $thumbnail_destination_path)) {
                    // File upload successful, proceed with database insertion
                    
                    //set is_featured to 0 for all posts if this post is featured
                    if ($is_featured == 1) {
                        $zero_all_is_featured_query = "UPDATE posts SET is_featured=0";
                        $zero_all_is_featured_result = mysqli_query($connection, $zero_all_is_featured_query);
                    }

                    //insert project into database
                    $query = "INSERT INTO posts (title, body, thumbnail, category_id, author_id, is_featured, skills) VALUES('$title','$body','$thumbnail_name',$category_id, $author_id, $is_featured,'$skills')";
                    $result = mysqli_query($connection, $query);

                    if (!mysqli_errno($connection)) {
                        $_SESSION['add-post-success'] = "New Project added Successfully";
                        header('location: ' . ROOT_URL .'admin/manage-project.php');
                        die();
                    } else {
                        $_SESSION['add-post'] = "Database error: " . mysqli_error($connection);
                    }
                } else {
                    $_SESSION['add-post'] = "Failed to upload image file";
                }
            } else {
                $_SESSION['add-post'] = "File size too big. Should be less than 10MB";
            }
        } else {
            $_SESSION['add-post'] = "Files should be png, jpg, jpeg or gif";
        }
    }

    //check for errors and redirect back to add project
    if (isset($_SESSION['add-post'])) {
        $_SESSION['add-post-data'] = $_POST;
        header('location: ' . ROOT_URL . 'admin/add-project.php');
        die();
    }
}

header('location: ' . ROOT_URL . 'admin/add-project.php');
die();
?>