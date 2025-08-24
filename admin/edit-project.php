<?php
ob_start();
session_start();
include'partials/header.php';

// Check if project ID is provided
if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    
    // Fetch project details
    $query = "SELECT * FROM posts WHERE id=$id";
    $result = mysqli_query($connection, $query);
    
    if (mysqli_num_rows($result) == 1) {
        $project = mysqli_fetch_assoc($result);
    } else {
        $_SESSION['edit-project'] = "Project not found";
        header('location: manage-project.php');
        die();
    }
} else {
    $_SESSION['edit-project'] = "Invalid project ID";
    header('location: manage-project.php');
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
    $skills = filter_var($_POST['skills'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $previous_thumbnail_name = $project['thumbnail'];
    $thumbnail = $_FILES['thumbnail'];

    // Validate form data
    if (!$title) {
        $_SESSION['edit-project'] = "Enter Project Title";
    } elseif (!$category_id) {
        $_SESSION['edit-project'] = "Select Project Category";
    } elseif (!$body) {
        $_SESSION['edit-project'] = "Enter Project Description";
    } elseif (!$skills) {
        $_SESSION['edit-project'] = "Enter Project Skills Required";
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
                        $_SESSION['edit-project'] = "Failed to upload new image";
                    }
                } else {
                    $_SESSION['edit-project'] = "File size too big. Should be less than 10MB";
                }
            } else {
                $_SESSION['edit-project'] = "Files should be png, jpg, jpeg or gif";
            }
        }

        // Update database if no errors
        if (!isset($_SESSION['edit-project'])) {
            // Set is_featured to 0 for all projects if this project is featured
            if ($is_featured == 1) {
                $zero_all_is_featured_query = "UPDATE posts SET is_featured=0";
                mysqli_query($connection, $zero_all_is_featured_query);
            }

            // Update project
            $update_query = "UPDATE posts SET title='$title', body='$body', thumbnail='$thumbnail_name', category_id=$category_id, is_featured=$is_featured, skills='$skills' WHERE id=$id";
            $update_result = mysqli_query($connection, $update_query);

            if ($update_result) {
                $_SESSION['edit-project-success'] = "Project updated successfully";
                header('location: manage-project.php');
                die();
            } else {
                $_SESSION['edit-project'] = "Database error: " . mysqli_error($connection);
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
                            <h4>Edit Project Post</h4>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="manage-project.php">Manage Projects</a></li>
                            <li class="breadcrumb-item active">Edit Project</li>
                        </ol>
                    </div>
                </div>

                <!-- Display error/success messages -->
                <?php if (isset($_SESSION['edit-project'])) : ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <?= $_SESSION['edit-project']; unset($_SESSION['edit-project']); ?>
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                <?php endif ?>
				
				<div class="row">
					<div class="col-xl-12 col-xxl-12 col-sm-12">
                        <div class="card">
                            <div class="card-header">
								<h5 class="card-title">Project Info</h5>
							</div>
							<div class="card-body">
                                <form action="" method="post" enctype="multipart/form-data">
									<div class="row">
										<div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group">
												<label class="form-label">Title</label>
												<input type="text" name="title" class="form-control" placeholder="Project Title" value="<?= htmlspecialchars($project['title']) ?>" required>
											</div>
										</div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group">
												<label class="form-label">Select Category</label>
												<select name="category" class="form-control" required>
                                                    <option value="">Choose Category</option>
                                                    <?php 
                                                    // Reset categories result for the loop
                                                    mysqli_data_seek($categories, 0);
                                                    while ($category = mysqli_fetch_assoc($categories)) : ?>
													<option value="<?= $category['id']?>" <?= $project['category_id'] == $category['id'] ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($category['title'])?>
                                                    </option>
                                                    <?php endwhile?>
												</select>
											</div>
										</div>

                                        <div class="col-lg-12 col-md-12 col-sm-12">
											<div class="form-group">
												<label class="form-label">Project Description</label>
												<textarea name="body" rows="4" class="form-control" placeholder="Explain your project goals, technologies needed, and expected outcome" required><?= htmlspecialchars($project['body']) ?></textarea>
											</div>
										</div>
                                        
										<div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group">
												<label class="form-label">Required Skills</label>
												<input type="text" name="skills" class="form-control" placeholder="Required Skills (React, Java, Python)" value="<?= htmlspecialchars($project['skills']) ?>" required>
											</div>
										</div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group fallback w-100">
												<label class="form-label">Image (Leave empty to keep current image)</label>
                                                <input type="file" name="thumbnail" class="form-control" accept="image/*">
                                                <?php if ($project['thumbnail']) : ?>
                                                    <small class="form-text text-muted">Current: <?= htmlspecialchars($project['thumbnail']) ?></small>
                                                <?php endif ?>
											</div>
										</div>

									<div class="col-lg-12 col-md-12 col-sm-12">
											<div class="form-group">
                                                <div class="form-check">
                                                    <input type="checkbox" name="is_featured" value="1" class="form-check-input" id="featured" <?= $project['is_featured'] ? 'checked' : '' ?>>
                                                    <label class="form-check-label" for="featured">Featured Project</label>
                                                </div>
											</div>
                                        </div>
										
										<div class="col-lg-12 col-md-12 col-sm-12">
											<button type="submit" name="submit" class="btn btn-primary">Save Changes</button>
											<a href="manage-project.php" class="btn btn-secondary ml-2">Cancel</a>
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