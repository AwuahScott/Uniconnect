<?php

include'partials/header.php';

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
                            <h4>Edit User Profile</h4>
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
								<h5 class="card-title">Profile Info</h5>
							</div>
							<div class="card-body">
                                <form action="#" method="post">
									<div class="row">
										

											<div class="col-lg-12 col-md-12 col-sm-12">
											<div class="form-group">
												<label class="form-label">Bio</label>
												<textarea  rows="4" class="form-control" placeholder="Tell us about yourself..."></textarea>
											</div>
										</div>
										
								
										
										
										
										
										<div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group">
												<label class="form-label">Course</label>
												<select class="form-control">
													<option value="1">Computer Science</option>
													<option value="2">Information Technology</option>
													<option value="3">Nursing</option>
													<option value="4">Fire Safety</option>
													<option value="5">Computer Engineering</option>
													<option value="6">Mechanical Engineering</option>
													
												</select>
											</div>
										</div>
										
										<div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group">
												<label class="form-label">University Name</label>
												<input type="text" class="form-control">
											</div>
										</div>

										<div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group">
												<label class="form-label">Location</label>
												<input type="text" class="form-control" placeholder="City, Country">
											</div>
										</div>

										<div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group">
												<label class="form-label"> GitHub Username</label>
												<input type="text" class="form-control" placeholder="GitHub Username">
											</div>


										</div>
										<div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group">
												<label class="form-label">LinkedIn Profile</label>
												<input type="text" class="form-control" placeholder="linkedin-profile">
											</div>
										</div>



                                        	<div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group">
												<label class="form-label">Level</label>
												<select class="form-control">
													<option value="1">100</option>
													<option value="2">200</option>
													<option value="3">300</option>
													<option value="4">Final Year</option>
													<option value="5">Graduate</option>
													<option value="6">Other</option>
													
												</select>
											</div>
										</div>
                     <div class="col-xl-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="mb-4">
                                    <h4 class="card-title">Skills</h4>
                                    <p>Select multiple<mark class="text-primary">skills</mark>.</p>
                                </div>
                                <select class="multi-select" name="states[]" multiple="multiple">
                                    <option value="AL">React</option>
                                    <option value="WY">Java</option>
                                    <option value="UI">Python</option>
                                    <option value="UI">Node.js</option>
                                    <option value="UI">PHP</option>
                                </select>
                            </div>
                        </div>
                    </div>
                   
                                      
										
										<div class="col-lg-12 col-md-12 col-sm-12">
											<button type="submit" class="btn btn-primary">Save Changes</button>
											<button type="submit" class="btn btn-light">Cencel</button>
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
    <!-- Required vendors -->
<?php

include'partials/footer.php';

?>