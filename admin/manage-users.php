<?php

include'partials/header.php';

//fetch users from database but not curent user

$current_admin_id = $_SESSION['user-id'];
$query = "SELECT * FROM users WHERE NOT id=$current_admin_id";
$users = mysqli_query($connection,$query);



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
                                <h4 class="card-title">Manage Users</h4>
                                <?php if (isset($_SESSION['add-user-success'])) : //shows if add user was successful ?>
                                         <div class="alert__message success">
                                        <p class="text-center mb-0">
                                            <?= $_SESSION['add-user-success'];
                                            unset($_SESSION['add-user-success']);
                                            ?></p>
                                        
                                    </div>
                                <?php elseif (isset($_SESSION['edit-user-success'])) : //shows if edit user was successful?>
                                         <div class="alert__message success">
                                        <p class="text-center mb-0">
                                            <?= $_SESSION['edit-user-success'];
                                            unset($_SESSION['edit-user-success']);
                                            ?></p>
                                        
                                    </div>
                                <?php elseif (isset($_SESSION['edit-user'])) : //shows if edit user was not successful?>
                                         <div class="alert__message error">
                                        <p class="text-center mb-0">
                                            <?= $_SESSION['edit-user'];
                                            unset($_SESSION['edit-user']);
                                            ?></p>
                                        
                                    </div>
                                <?php elseif (isset($_SESSION['delete-user'])) : //shows if delete user was not successful?>
                                         <div class="alert__message error">
                                        <p class="text-center mb-0">
                                            <?= $_SESSION['delete-user'];
                                            unset($_SESSION['delete-user']);
                                            ?></p>
                                        
                                    </div>
                                <?php elseif (isset($_SESSION['delete-user-success'])) : //shows if delete user was successful?>
                                         <div class="alert__message success">
                                        <p class="text-center mb-0">
                                            <?= $_SESSION['delete-user-success'];
                                            unset($_SESSION['delete-user-success']);
                                            ?></p>
                                        
                                    </div>
                                    <?php endif?>
                            </div>
                            <div class="card-body">
                                <?php  if(mysqli_num_rows($users) > 0) :?>
                                <div class="table-responsive">
                                    <table id="example5" class="display" style="min-width: 845px">
                                        <thead>
                                            <tr>
                                                
                                                <th>Name</th>
                                                <th>Username</th>
                                                <th>Status</th>
                                               
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while($user = mysqli_fetch_assoc($users)): ?>
                                            <tr>
                                                <td><?= "{$user['firstname']} {$user['lastname']}" ?></td>
                                                <td><?=$user['username'] ?></td>
                                                <td><?= $user['is_admin']? 'Yes':'No'?></td>
                                               
                                                <td>
                                                    <a href="<?= ROOT_URL?>admin/edit-user.php?id=<?= $user['id']?> "
                                                    class="btn btn-sm btn-primary"><i class="la la-pencil"></i></a>
                                                    <a href="<?= ROOT_URL?>admin/delete-user.php?id=<?= $user['id']?>" class="btn btn-sm btn-danger"><i class="la la-trash-o"></i></a>
                                                </td>												
                                            </tr>
                                          <?php endwhile?>
                                          
                                            
                                            
                                            
                                        </tbody>
                                    </table>
                                    <?php else :?>
                                    <div class="alert__message error"><?= "No Users Found" ?></div>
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