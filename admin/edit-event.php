<?php
ob_start(); // Prevent header issues
include'partials/header.php';

// Check if event ID is provided
if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    
    // Fetch event details
    $query = "SELECT * FROM upcoming_events WHERE id=$id";
    $result = mysqli_query($connection, $query);
    
    if (mysqli_num_rows($result) == 1) {
        $event = mysqli_fetch_assoc($result);
    } else {
        $_SESSION['edit-event'] = "Event not found";
        header('location: manage-event.php');
        die();
    }
} else {
    $_SESSION['edit-event'] = "Invalid event ID";
    header('location: manage-event.php');
    die();
}

//fetch categories from database
$category_query = "SELECT * FROM categories";
$categories = mysqli_query($connection, $category_query);

// Handle form submission
if (isset($_POST['submit'])) {
    $title = filter_var($_POST['title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $body = filter_var($_POST['body'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $category_id = filter_var($_POST['category'], FILTER_SANITIZE_NUMBER_INT);
    $venue = filter_var($_POST['venue'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $previous_thumbnail_name = $event['thumbnail'];
    $thumbnail = $_FILES['thumbnail'];

    // Validate form data
    if (!$title) {
        $_SESSION['edit-event'] = "Enter Event Title";
    } elseif (!$category_id) {
        $_SESSION['edit-event'] = "Select Event Category";
    } elseif (!$body) {
        $_SESSION['edit-event'] = "Enter Event Description";
    } elseif (!$venue) {
        $_SESSION['edit-event'] = "Enter Event Venue";
    } else {
        // Work on thumbnail if a new one is uploaded
        $thumbnail_name = $previous_thumbnail_name; // Keep old thumbnail by default
        
        if ($thumbnail['name']) {
            // Process new thumbnail
            $time = time();
            $thumbnail_name = $time . $thumbnail['name'];
            $thumbnail_tmp_name = $thumbnail['tmp_name'];
            $thumbnail_destination_path = '../images/' . $thumbnail_name;

            // Validate file type
            $allowed_files = ['png', 'jpg', 'jpeg', 'gif'];
            $extension = explode('.', $thumbnail_name);
            $extension = end($extension);

            if (in_array($extension, $allowed_files)) {
                if ($thumbnail['size'] < 10_000_000) {
                    if (move_uploaded_file($thumbnail_tmp_name, $thumbnail_destination_path)) {
                        // Delete old thumbnail if new one uploaded successfully
                        if ($previous_thumbnail_name && file_exists('../images/' . $previous_thumbnail_name)) {
                            unlink('../images/' . $previous_thumbnail_name);
                        }
                    } else {
                        $_SESSION['edit-event'] = "Failed to upload new image";
                    }
                } else {
                    $_SESSION['edit-event'] = "File size too big. Should be less than 10MB";
                }
            } else {
                $_SESSION['edit-event'] = "Files should be png, jpg, jpeg or gif";
            }
        }

        // Update database if no errors
        if (!isset($_SESSION['edit-event'])) {
            // Set is_featured to 0 for all events if this event is featured
            if ($is_featured == 1) {
                $zero_all_is_featured_query = "UPDATE events SET is_featured=0";
                mysqli_query($connection, $zero_all_is_featured_query);
            }

            // Update event
            $update_query = "UPDATE upcoming_events SET title='$title', body='$body', thumbnail='$thumbnail_name', category_id=$category_id, venue='$venue', is_featured=$is_featured WHERE id=$id";
            $update_result = mysqli_query($connection, $update_query);

            if ($update_result) {
                $_SESSION['edit-event-success'] = "Event updated successfully";
                ob_end_clean(); // Clear output buffer
                header('location: manage-event.php');
                exit();
            } else {
                $_SESSION['edit-event'] = "Database error: " . mysqli_error($connection);
            }
        }
    }
}

?>
        <!--**********************************
            Sidebar end
        ***********************************-->

        <!--**********************************
            Content body start
        ***********************************-->
        
					
					<div class="content-body">
            <!-- row -->
            <div class="container-fluid">
				    
                <div class="row page-titles mx-0">
                    <div class="col-sm-6 p-md-0">
                        <div class="welcome-text">
                            <h4>Edit Event</h4>
                            <?php if (isset($_SESSION['edit-event'])) : ?>
                                <div class="alert__message error">
                                    <p class="text-center mb-0">
                                        <?= $_SESSION['edit-event'];
                                        unset($_SESSION['edit-event']);
                                        ?>
                                    </p>
                                </div>
                            <?php endif ?>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="manage-events.php">Manage Events</a></li>
                            <li class="breadcrumb-item active">Edit Event</li>
                        </ol>
                    </div>
                </div>
				
				<div class="row">
					<div class="col-xl-12 col-xxl-12 col-sm-12">
                        <div class="card">
                            <div class="card-header">
								<h5 class="card-title">Event Info</h5>
							</div>
							<div class="card-body">
                                <form action="" method="post" enctype="multipart/form-data">
									<div class="row">
										<div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group">
												<label class="form-label">Title</label>
												<input type="text" value="<?= htmlspecialchars($event['title'])?>" name="title" class="form-control" placeholder="Event Title">
											</div>
										</div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group">
												<label class="form-label">Select Category</label>
												<select name="category" class="form-control">
													<?php 
                                                    // Reset categories result for the loop
                                                    mysqli_data_seek($categories, 0);
                                                    while($category = mysqli_fetch_assoc($categories)) : ?>
													<option value="<?= $category['id']?>" <?= $event['category_id'] == $category['id'] ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($category['title'])?>
                                                    </option>
                                                    <?php endwhile ?>
												</select>
											</div>
										</div>

                                        <div class="col-lg-12 col-md-12 col-sm-12">
											<div class="form-group">
												<label class="form-label">Event Description</label>
												<textarea rows="4" name="body" class="form-control" placeholder="Describe your event"><?= htmlspecialchars($event['body'])?></textarea>
											</div>
										</div>
                                        
										<div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group">
												<label class="form-label">Venue</label>
												<input type="text" value="<?= htmlspecialchars($event['venue'])?>" name="venue" class="form-control" placeholder="Event Venue (Auditorium, City)">
											</div>
										</div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group fallback w-100">
												<label class="form-label">Image (Leave empty to keep current image)</label>
                                                <input type="file" name="thumbnail" class="form-control">
                                                <?php if ($event['thumbnail']) : ?>
                                                    <small class="form-text text-muted">Current: <?= htmlspecialchars($event['thumbnail']) ?></small>
                                                <?php endif ?>
											</div>
										</div>

                                        <?php if (isset($_SESSION['user_is_admin'])): ?>
									<div class="col-lg-12 col-md-12 col-sm-12">
											<div class="form-group">
                                                <input type="checkbox" name="is_featured" value="1" class="control-input" <?= $event['is_featured'] ? 'checked' : '' ?>>
												<label class="form-check-label">Featured Event</label>
											</div>
                                    </div>
                                    <?php endif?>
										
										<div class="col-lg-12 col-md-12 col-sm-12">
											<button type="submit" name="submit" class="btn btn-primary">Save Changes</button>
											<a href="manage-event.php" class="btn btn-light ml-2">Cancel</a>
										</div>
									</div>
								</form>
                            </div>
                        </div>
                    </div>
				</div>
            </div>
        </div>
					
					
					
        <!--**********************************
            Content body end
        ***********************************-->


        <!--**********************************
            Footer start
        ***********************************-->
        <!-- <div class="footer">
            <div class="copyright">
                <p>Copyright © Designed &amp; Developed by <a href="../index.htm" target="_blank">DexignLab</a> 2020</p>
            </div>
        </div> -->
        <!--**********************************
            Footer end
        ***********************************-->

		<!--**********************************
           Support ticket button start
        ***********************************-->

        <!--**********************************
           Support ticket button end
        ***********************************-->


    </div>
    <!--**********************************
        Main wrapper end
    ***********************************-->

    <!--**********************************
        Scripts
    ***********************************-->
   
<?php

include'partials/footer.php';

?>