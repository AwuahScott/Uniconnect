<?php

			include'partials/header.php';
			//get back form data if there was a registration error
			$firstname = $_SESSION['add-user-data']['firstname'] ?? null;
			$lastname = $_SESSION['add-user-data']['lastname'] ?? null;
			$username = $_SESSION['add-user-data']['username'] ?? null;
			$email = $_SESSION['add-user-data']['email'] ?? null;
			$password = $_SESSION['add-user-data']['password'] ?? null;
			$confirmpassword = $_SESSION['add-user-data']['confirmpassword'] ?? null;
			// $userrole = $_SESSION['add-user-data']['userrole'] ?? null;

			//delete section data
			unset($_SESSION['add-user-data']);
		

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
                            <h4>Add User</h4>
							<p class="text-center">Create your developer account</p>
                                    <?php if (isset($_SESSION['add-user'])) : ?>
                                         <div class="alert__message error">
                                        <p class="text-center mb-0">
                                            <?= $_SESSION['add-user'];
                                            unset($_SESSION['add-user']);
                                            ?></p>
                                        
                                    </div>
                                        
                                    <?php endif ?>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            
                        </ol>
                    </div>
                </div>
				
				<div class="row">
					<div class="col-xl-12 col-xxl-12 col-sm-12">
                        <div class="card">
                            <div class="card-header">
								<h5 class="card-title">Basic Info</h5>
							</div>
							<div class="card-body">
                                <form action="<?= ROOT_URL?>admin/add-user-logic.php" method="POST" enctype="multipart/form-data">
									<div class="row">
										<div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group">
												<label class="form-label">First Name</label>
												<input type="text" value="<?= $firstname ?>" name="firstname" class="form-control">
											</div>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group">
												<label class="form-label">Last Name</label>
												<input type="text"value="<?= $lastname ?>" name="lastname" class="form-control">
											</div>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group">
												<label class="form-label">Username</label>
												<input type="text"value="<?= $username ?>" name="username" class="form-control">
											</div>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group">
												<label class="form-label">Email Here</label>
												<input type="text" value="<?= $email ?>" name="email" class="form-control">
											</div>
										</div>
										
										<div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group">
												<label class="form-label">Password</label>
												<input type="password" value="<?= $password?>" name="password" class="form-control">
											</div>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group">
												<label class="form-label">Confirm Password</label>
												<input type="password" value="<?= $confirmpassword?>" name="confirmpassword" class="form-control">
											</div>
										</div>
										
										<div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group">
												<label class="form-label">Status</label>
												<select name="userrole" class="form-control">
													<option value="0">Student</option>
													<option value="1">Admin</option>
													<option value="1">Alumni</option>

												</select>
											</div>
										</div>
										
									
									   

										<div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group ">
                                                <label class="form-label"> Profile</label>
												<input type="file" name="avatar" class="form-control" data-default-file="">
											</div>
										</div>
										<div class="col-lg-12 col-md-12 col-sm-12">
											<button type="submit" name="submit" class="btn btn-primary">Submit</button>
											<!-- <button type="submit" class="btn btn-light">Cencel</button> -->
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