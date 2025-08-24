<?php

include'partials/header.php';


//fetch categories from database
$query= "SELECT * FROM categories";
$categories = mysqli_query($connection, $query);

//get back from data if form was invalid
$title = $_SESSION['add-event-data'] ['title'] ?? null;
$body = $_SESSION['add-event-data'] ['body'] ?? null;
$venue = $_SESSION['add-post-data'] ['venue'] ?? null;

//delete form data session
unset($_SESSION['add-event-data']);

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
                            <h4>Create Upcoming Event</h4>
                             <p class="text-center">Create your developer account</p>
                                    <?php if (isset($_SESSION['add-event'])) : ?>
                                         <div class="alert__message error">
                                        <p class="text-center mb-0">
                                            <?= $_SESSION['add-event'];
                                            unset($_SESSION['add-event']);
                                            ?></p>
                                        
                                    </div>
                                        
                                    <?php endif ?>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.html">Dashboard</a></li>
                            <!-- <li class="breadcrumb-item active"><a href="add-professor.html">Professors</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Add Professor</a></li> -->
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
                                <form action="<?=ROOT_URL?>admin/add-event-logic.php" enctype="multipart/form-data" method="post">
									<div class="row">
										<div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group">
												<label class="form-label">Title</label>
												<input type="text" value="<?= $title?>" name="title" class="form-control" placeholder="Event Title">
											</div>
										</div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group">
												<label class="form-label">Select Category</label>
												<select name="category" class="form-control" >
													 <?php while($category=mysqli_fetch_assoc($categories)) :?>
													<option value="<?= $category['id']?>"><?= $category['title']?></option>
                                                    <?php endwhile ?>
													
												</select>
											</div>
										</div>

                                        	<div class="col-lg-12 col-md-12 col-sm-12">
											<div class="form-group">
												<label class="form-label">Event Description</label>
												<textarea  rows="4"  name="body" class="form-control"><?= $body?></textarea>
											</div>
										</div>
                                        
										<div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group">
												<label class="form-label">Venue</label>
												<input type="text" value="<?= $venue?>" name="venue" class="form-control" placeholder="Typed Venue (Auditorium, City)">
											</div>
										</div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group fallback w-100">
												<label class="form-label">Image</label>
                                            <input type="file" name="thumbnail" class="form-control" value="Profile">
											</div>
										</div>

                                         <?php if (isset($_SESSION['user_is_admin'])): ?>

									<div class="col-lg-12 col-md-12 col-sm-12">
											<div class="form-group">
                                                <input type="checkbox" name="is_featured" value="1" class="control-input" checked>
												<label class="form-check-label">Featured Event</label>
												
											</div>
                                            </div>
                                              <?php endif?>
										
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