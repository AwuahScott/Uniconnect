<?php

include'partials/header.php';
//fetch current users post from database
$current_user_id = $_SESSION['user-id'];
$query = "SELECT id, title, category_id, body FROM posts WHERE author_id=$current_user_id ORDER BY id DESC";

$posts_result = mysqli_query($connection, $query);

// Check if query was successful
if (!$posts_result) {
    die("Database query failed: " . mysqli_error($connection));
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
			<div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Manage Project</h4>
                                  <?php if (isset($_SESSION['add-post-success'])) : //shows if add project was successful ?>
                                         <div class="alert__message success">
                                        <p class="text-center mb-0">
                                            <?= $_SESSION['add-post-success'];
                                            unset($_SESSION['add-post-success']);
                                            ?></p>
                                        
                                    </div>

                                 <?php elseif (isset($_SESSION['add-post'])) : //shows if add Project was not successful ?>
                                         <div class="alert__message error">
                                        <p class="text-center mb-0">
                                            <?= $_SESSION['add-post'];
                                            unset($_SESSION['add-post']);
                                            ?></p>
                                        
                                    </div>
                                 <?php elseif (isset($_SESSION['edit-project-success'])) : //shows if edit peoject was  successful ?>
                                         <div class="alert__message success">
                                        <p class="text-center mb-0">
                                            <?= $_SESSION['edit-project-success'];
                                            unset($_SESSION['edit-project-success']);
                                            ?></p>
                                        
                                    </div>
                                        <?php elseif (isset($_SESSION['edit-project'])) : //shows if edit project was not successful ?>
                                         <div class="alert__message error">
                                        <p class="text-center mb-0">
                                            <?= $_SESSION['edit-project'];
                                            unset($_SESSION['edit-project']);
                                            ?></p>
                                        
                                    </div>
                                        <?php elseif (isset($_SESSION['delete-post-success'])) : //shows if delete category was  successful ?>
                                         <div class="alert__message success">
                                        <p class="text-center mb-0">
                                            <?= $_SESSION['delete-post-success'];
                                            unset($_SESSION['delete-post-success']);
                                            ?></p>
                                        
                                    </div>

                                    <?php endif?>
                            </div>
                            <div class="card-body">
                                   <?php if(mysqli_num_rows($posts_result) > 0) : ?>
                                <div class="table-responsive">
                                    <table id="example5" class="display" style="min-width: 845px">
                                        <thead>
                                            <tr>
                                                <th>Title</th>
                                                <th>Category</th>
                                                <th>Description</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while ($post = mysqli_fetch_assoc($posts_result)) : ?> 
                                               <!-- get category title of each post from categories -->
                                                <?php
                                                $category_id = $post['category_id'];
                                                $category_query = "SELECT title FROM categories WHERE id=$category_id";
                                                $category_result = mysqli_query($connection, $category_query);
                                                //convert the id to associative array
                                                $category = mysqli_fetch_assoc($category_result);
                                                
                                                // Limit description text to 100 characters
                                                $description = $post['body'];
                                                $limited_description = strlen($description) > 100 ? substr($description, 0, 100) . '...' : $description;
                                                ?>
                                            <tr>
                                                <td><?= $post['title'] ?></td>
                                                <td><?= $category['title'] ?></td>
                                                <td><?= htmlspecialchars($limited_description) ?></td>
                                                <td>
                                                    <a href="<?= ROOT_URL ?>admin/edit-project.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-primary"><i class="la la-pencil"></i></a>
                                                    <a href="<?= ROOT_URL ?>admin/delete-project.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-danger"><i class="la la-trash-o"></i></a>
                                                </td>												
                                            </tr>
                                            <?php endwhile ?>
                                            
                                        </tbody>
                                    </table>
                                    <?php else : ?>
                                    <div class="alert alert-warning"><?= "No Project Found" ?></div>
                                    <?php endif ?>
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