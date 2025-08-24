<?php
include'partials/header.php';

// Fetch total members count
$members_query = "SELECT COUNT(*) as total_members FROM users";
$members_result = mysqli_query($connection, $members_query);
$members_data = mysqli_fetch_assoc($members_result);
$total_members = $members_data['total_members'];

// Fetch total projects count
$projects_query = "SELECT COUNT(*) as total_projects FROM posts";
$projects_result = mysqli_query($connection, $projects_query);
$projects_data = mysqli_fetch_assoc($projects_result);
$total_projects = $projects_data['total_projects'];

// Fetch total events count (if you want to show this later)
$events_query = "SELECT COUNT(*) as total_events FROM upcoming_events";
$events_result = mysqli_query($connection, $events_query);
$events_data = mysqli_fetch_assoc($events_result);
$total_events = $events_data['total_events'];

?>
        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">
            <!-- row -->
            <div class="container-fluid">
			
                <div class="row">
					<div class="col-xl-3 col-xxl-3 col-sm-6">
						<div class="widget-stat card bg-primary overflow-hidden">
							<div class="card-header">
								<h3 class="card-title text-white">Total Members</h3>
								<h5 class="text-white mb-0"><i class="fa fa-users"></i> <?= $total_members ?></h5>
							</div>
							<div class="card-body text-center mt-3">
								<div class="ico-sparkline">
									<div id="sparkline12"></div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-3 col-xxl-3 col-sm-6">
						<div class="widget-stat card bg-success overflow-hidden">
							<div class="card-header">
								<h3 class="card-title text-white">Active Projects</h3>
								<h5 class="text-white mb-0"><i class="fa fa-project-diagram"></i> <?= $total_projects ?></h5>
							</div>
							<div class="card-body text-center mt-4 p-0">
								<div class="ico-sparkline">
									<div id="spark-bar-2"></div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-3 col-xxl-3 col-sm-6">
						<div class="widget-stat card bg-info overflow-hidden">
							<div class="card-header pb-3">
								<h3 class="card-title text-white">Upcoming Events</h3>
								<h5 class="text-white mb-0"><i class="fa fa-calendar"></i> <?= $total_events ?></h5>
							</div>
							<div class="card-body p-0 mt-2">
								<div class="px-4"><span class="bar1" data-peity='{ "fill": ["rgb(0, 0, 128)", "rgb(7, 135, 234)"]}'>6,2,8,4,-3,8,1,-3,6,-5,9,2,-8,1,4,8,9,8,2,1</span>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-3 col-xxl-3 col-sm-6">
						<div class="widget-stat card bg-warning overflow-hidden">
							<div class="card-header pb-3">
								<h3 class="card-title text-white">WorkSpaces</h3>
								<h5 class="text-white mb-0"><i class="fa fa-briefcase"></i> Coming Soon</h5>
							</div>
							<div class="card-body p-0 mt-1">
								<span class="peity-line-2" data-width="100%">7,6,8,7,3,8,3,3,6,5,9,2,8</span>
							</div>
						</div>
					</div>
				</div>

				<!-- Recent Projects Section -->
				<div class="row mt-4">
					<div class="col-xl-8">
						<div class="card">
							<div class="card-header">
								<h4 class="card-title">Recent Projects</h4>
								<a href="<?= ROOT_URL ?>admin/manage-project.php" class="btn btn-primary btn-sm">View All</a>
							</div>
							<div class="card-body">
								<?php
								// Fetch recent projects (last 5)
								$recent_projects_query = "SELECT p.title, p.body, p.created_at, u.firstname, u.lastname 
														 FROM posts p 
														 JOIN users u ON p.author_id = u.id 
														 ORDER BY p.created_at DESC 
														 LIMIT 5";
								$recent_projects_result = mysqli_query($connection, $recent_projects_query);
								
								if(mysqli_num_rows($recent_projects_result) > 0):
								?>
								<div class="table-responsive">
									<table class="table table-striped">
										<thead>
											<tr>
												<th>Project Title</th>
												<th>Author</th>
												<th>Date Created</th>
											</tr>
										</thead>
										<tbody>
											<?php while($project = mysqli_fetch_assoc($recent_projects_result)): ?>
											<tr>
												<td>
													<strong><?= htmlspecialchars($project['title']) ?></strong>
													<br>
													<small class="text-muted">
														<?= htmlspecialchars(substr($project['body'], 0, 80)) ?>...
													</small>
												</td>
												<td><?= htmlspecialchars($project['firstname'] . ' ' . $project['lastname']) ?></td>
												<td><?= date('M d, Y', strtotime($project['created_at'])) ?></td>
											</tr>
											<?php endwhile; ?>
										</tbody>
									</table>
								</div>
								<?php else: ?>
								<div class="text-center py-4">
									<i class="fa fa-folder-open fa-3x text-muted"></i>
									<h5 class="mt-3">No Projects Yet</h5>
									<p class="text-muted">Start by creating your first project!</p>
									<a href="<?= ROOT_URL ?>admin/add-project.php" class="btn btn-primary">Add Project</a>
								</div>
								<?php endif; ?>
							</div>
						</div>
					</div>

					<!-- Recent Members Section -->
					<div class="col-xl-4">
						<div class="card">
							<div class="card-header">
								<h4 class="card-title">Recent Members</h4>
							</div>
							<div class="card-body">
								<?php
								// Fetch recent members (last 5)
								$recent_members_query = "SELECT firstname, lastname, email, created_at 
														FROM users 
														ORDER BY created_at DESC 
														LIMIT 5";
								$recent_members_result = mysqli_query($connection, $recent_members_query);
								
								if(mysqli_num_rows($recent_members_result) > 0):
								?>
								<div class="list-group list-group-flush">
									<?php while($member = mysqli_fetch_assoc($recent_members_result)): ?>
									<div class="list-group-item border-0 px-0">
										<div class="d-flex align-items-center">
											<div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
												<?= strtoupper(substr($member['firstname'], 0, 1) . substr($member['lastname'], 0, 1)) ?>
											</div>
											<div class="flex-grow-1">
												<h6 class="mb-0"><?= htmlspecialchars($member['firstname'] . ' ' . $member['lastname']) ?></h6>
												<small class="text-muted"><?= htmlspecialchars($member['email']) ?></small>
												<br>
												<small class="text-muted">Joined <?= date('M d, Y', strtotime($member['created_at'])) ?></small>
											</div>
										</div>
									</div>
									<?php endwhile; ?>
								</div>
								<?php else: ?>
								<div class="text-center py-4">
									<i class="fa fa-users fa-2x text-muted"></i>
									<h6 class="mt-2">No Members Yet</h6>
								</div>
								<?php endif; ?>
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