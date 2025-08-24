<?php

include'partials/header.php';

//fetch categories from database
$query = "SELECT * FROM categories ORDER BY  title";

$categories = mysqli_query($connection, $query);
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
                                <h4 class="card-title">Manage categories</h4>
                                 <?php if (isset($_SESSION['add-category-success'])) : //shows if add category was successful ?>
                                         <div class="alert__message success">
                                        <p class="text-center mb-0">
                                            <?= $_SESSION['add-category-success'];
                                            unset($_SESSION['add-category-success']);
                                            ?></p>
                                        
                                    </div>

                                 <?php elseif (isset($_SESSION['add-category'])) : //shows if add category was not successful ?>
                                         <div class="alert__message error">
                                        <p class="text-center mb-0">
                                            <?= $_SESSION['add-category'];
                                            unset($_SESSION['add-category']);
                                            ?></p>
                                        
                                    </div>
                                 <?php elseif (isset($_SESSION['edit-category-success'])) : //shows if edit category was  successful ?>
                                         <div class="alert__message success">
                                        <p class="text-center mb-0">
                                            <?= $_SESSION['edit-category-success'];
                                            unset($_SESSION['edit-category-success']);
                                            ?></p>
                                        
                                    </div>
                                        <?php elseif (isset($_SESSION['edit-category'])) : //shows if edit category was not successful ?>
                                         <div class="alert__message error">
                                        <p class="text-center mb-0">
                                            <?= $_SESSION['edit-category'];
                                            unset($_SESSION['edit-category']);
                                            ?></p>
                                        
                                    </div>
                                        <?php elseif (isset($_SESSION['delete-category-success'])) : //shows if delete category was  successful ?>
                                         <div class="alert__message success">
                                        <p class="text-center mb-0">
                                            <?= $_SESSION['delete-category-success'];
                                            unset($_SESSION['delete-category-success']);
                                            ?></p>
                                        
                                    </div>

                                    <?php endif?>
                            </div>
                            <div class="card-body">
                                 <?php  if(mysqli_num_rows($categories) > 0) :?>
                                <div class="table-responsive">
                                    <table id="example5" class="display" style="min-width: 845px">
                                        <thead>
                                            <tr>
                                                
                                                <th>Title</th>
                                                <th>Description</th>
                                               
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- show categories using while loop -->
                                             <?php while ($category = mysqli_fetch_assoc($categories)) :?>
                                               
                                             
                                            <tr>
                                                <td><?= $category['title'] ?></td>
                                                <td><?= $category['description'] ?> </td>
                                               
                                                <td>
                                                    <a href="<?= ROOT_URL ?>admin/edit-category.php?id=<?= $category['id'] ?>" class="btn btn-sm btn-primary"><i class="la la-pencil"></i></a>
                                                    <a href="<?= ROOT_URL ?>admin/delete-category.php?id=<?= $category['id'] ?>" class="btn btn-sm btn-danger"><i class="la la-trash-o"></i></a>
                                                </td>												
                                            </tr>
                                            
                                           
                        
                                            <?php endwhile ?>
                                            
                                        </tbody>
                                    </table>
                                     <?php else :?>
                                    <div class="alert__message error"><?= "No Categories Found" ?></div>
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
    <!-- Required vendors -->
<?php

include'partials/footer.php';

?>