<?php
session_start();
require 'config/database.php';

if (isset($_GET['id'])) {
    # code...
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    //fetch post from database in order to delete thumbnail from images folder
    $query = "SELECT * FROM upcoming_events WHERE id=$id";
    $result = mysqli_query($connection, $query);

    //make sure only one record was fetched
    if(mysqli_num_rows($result) == 1){
        $post = mysqli_fetch_assoc($result);
        $thumbnail_name = $post['thumbnail'];

        $thumbnail_path = '../images/' .$thumbnail_name;

        if ($thumbnail_path) {
            unlink($thumbnail_path);

            //delete from database
            $delete_post_query = "DELETE FROM upcoming_events WHERE id=$id LIMIT 1";
            $delete_post_result = mysqli_query($connection, $delete_post_query);

            //success message
            if (!mysqli_errno($connection)) {
                # code...
                $_SESSION['delete-event-success'] = "Event Deleted Successfully";
            }
        }
    }

}

header('location: ' . ROOT_URL .'admin/');
die();