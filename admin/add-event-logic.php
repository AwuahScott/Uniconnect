<?php 
require 'config/database.php';

if (isset($_POST['submit'])) {
    $author_id = $_SESSION['user-id'];
    $title = filter_var($_POST['title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $body = filter_var($_POST['body'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $category_id = filter_var($_POST['category'], FILTER_SANITIZE_NUMBER_INT);
    $venue = filter_var($_POST['venue'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $is_featured = filter_var($_POST['is_featured'], FILTER_SANITIZE_NUMBER_INT);
    $thumbnail = $_FILES['thumbnail'];

    //set is_featured to 0 if unchecked
    $is_featured = $is_featured == 1 ?: 0;

    //validate our form data
    if(!$title){
        $_SESSION['add-event'] = "Enter Event Title";
    }elseif (!$category_id) {
        $_SESSION['add-event'] = "Select Event Category";
    }elseif (!$body) {
        $_SESSION['add-event'] = "Enter Event Description";
    }elseif (!$venue) {
        $_SESSION['add-event'] = "Enter Event Venue";
    }elseif (!$thumbnail['name']) {
        $_SESSION['add-event'] = "Choose Event Thumbnail";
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
                    
                    //set is_featured to 0 for all events if this event is featured
                    if ($is_featured == 1) {
                        $zero_all_is_featured_query = "UPDATE upcoming_events SET is_featured=0";
                        $zero_all_is_featured_result = mysqli_query($connection, $zero_all_is_featured_query);
                    }

                    // Use prepared statement for security
                    $stmt = mysqli_prepare($connection, "INSERT INTO upcoming_events (title, body, thumbnail, category_id, author_id, is_featured, venue) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    mysqli_stmt_bind_param($stmt, "sssiiis", $title, $body, $thumbnail_name, $category_id, $author_id, $is_featured, $venue);
                    $result = mysqli_stmt_execute($stmt);

                    if ($result) {
                        $_SESSION['add-event-success'] = "New Event added Successfully";
                        header('location: ' . ROOT_URL .'admin/manage-event.php');
                        die();
                    } else {
                        $_SESSION['add-event'] = "Database error: " . mysqli_error($connection);
                    }
                } else {
                    $_SESSION['add-event'] = "Failed to upload image file";
                }
            } else {
                $_SESSION['add-event'] = "File size too big. Should be less than 10MB";
            }
        } else {
            $_SESSION['add-event'] = "Files should be png, jpg, jpeg or gif";
        }
    }

    //check for errors and redirect back to add event
    if (isset($_SESSION['add-event'])) {
        $_SESSION['add-event-data'] = $_POST;
        header('location: ' . ROOT_URL . 'admin/add-event.php');
        die();
    }
}

header('location: ' . ROOT_URL . 'admin/add-event.php');
die();
?>