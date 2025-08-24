<?php
    require 'config/database.php';
    
//check login status 
 if(!isset($_SESSION['user-id'])){
    header('location: '. ROOT_URL . 'signin.php');
 }

 

    if (isset($_SESSION['user-id'])) {
    $id = filter_var($_SESSION['user-id'], FILTER_SANITIZE_NUMBER_INT);
    $query = "SELECT avatar FROM users WHERE id=$id";
    $result = mysqli_query($connection, $query);
    $avatar = mysqli_fetch_assoc($result);
}

// Fetch new events for notifications (events created in last 7 days)
$current_user_id = $_SESSION['user-id'];
$notification_query = "SELECT e.*, c.title as category_title, u.firstname, u.lastname 
                      FROM upcoming_events e 
                      LEFT JOIN categories c ON e.category_id = c.id 
                      LEFT JOIN users u ON e.author_id = u.id 
                      WHERE e.date_time >= DATE_SUB(NOW(), INTERVAL 7 DAY) 
                      AND e.author_id != $current_user_id 
                      ORDER BY e.date_time DESC 
                      LIMIT 5";
$notifications = mysqli_query($connection, $notification_query);
$notification_count = mysqli_num_rows($notifications);

// Check if user has seen recent notifications (you can implement a notifications_seen table later)
$unseen_count_query = "SELECT COUNT(*) as unseen_count FROM upcoming_events 
                       WHERE date_time >= DATE_SUB(NOW(), INTERVAL 7 DAY) 
                       AND author_id != $current_user_id";
$unseen_result = mysqli_query($connection, $unseen_count_query);
$unseen_data = mysqli_fetch_assoc($unseen_result);
$unseen_count = $unseen_data['unseen_count'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
	
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Uni-Connect  Dashboard </title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="images/favicon.png">
    <link rel="stylesheet" href="vendor/jqvmap/css/jqvmap.min.css">
	<link rel="stylesheet" href="vendor/chartist/css/chartist.min.css">
	<link rel="stylesheet" href="vendor/bootstrap-select/dist/css/bootstrap-select.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/custom.css">
	<link rel="stylesheet" href="css/skin-2.css">
    <link rel="stylesheet" href="vendor/select2/css/select2.min.css">
    <link href="vendor/datatables/css/jquery.dataTables.min.css" rel="stylesheet">

</head>

<body>

    <!--*******************
        Preloader start
    ********************-->
    <div id="preloader">
        <div class="sk-three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>
    <!--*******************
        Preloader end
    ********************-->

    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">

        <!--**********************************
            Nav header start
        ***********************************-->
        <div class="nav-header">
            <a href="<?php echo ROOT_URL?>index.php" class="brand-logo">
                <img class="logo-abbr" src="images/logo-white.png" alt="">
                <img class="logo-compact" src="images/logo-text-white.png" alt="">
                <img class="brand-title" src="images/logo-text-white.png" alt="">
            </a>

            <div class="nav-control">
                <div class="hamburger">
                    <span class="line"></span><span class="line"></span><span class="line"></span>
                </div>
            </div>
        </div>
        <!--**********************************
            Nav header end
        ***********************************-->

        <!--**********************************
            Header start
        ***********************************-->
        <div class="header">
            <div class="header-content">
                <nav class="navbar navbar-expand">
                    <div class="collapse navbar-collapse justify-content-between">
                        <div class="header-left">
                            <div class="search_bar dropdown">
                                <span class="search_icon p-3 c-pointer" data-toggle="dropdown">
                                    <i class="mdi mdi-magnify"></i>
                                </span>
                                <div class="dropdown-menu p-0 m-0">
                                    <form>
                                        <input class="form-control" type="search" placeholder="Search" aria-label="Search">
                                    </form>
                                </div>
                            </div>
                        </div>

                        <ul class="navbar-nav header-right">
                            <li class="nav-item dropdown notification_dropdown">
                                <a class="nav-link bell ai-icon" href="#" role="button" data-toggle="dropdown">
                                    <svg id="icon-user" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bell">
										<path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
										<path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
									</svg>
                                    <?php if ($unseen_count > 0) : ?>
                                        <div class="pulse-css"></div>
                                        <span class="badge light text-white bg-primary rounded-circle position-absolute" style="top: 8px; right: 8px; font-size: 10px; min-width: 18px; height: 18px; line-height: 18px;"><?= $unseen_count ?></span>
                                    <?php endif ?>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <div class="dropdown-header">
                                        <h6 class="dropdown-title mb-1">New Events</h6>
                                        <span class="dropdown-subtitle"><?= $notification_count ?> new notifications</span>
                                    </div>
                                    <ul class="list-unstyled">
                                        <?php if ($notification_count > 0) : ?>
                                            <?php while ($notification = mysqli_fetch_assoc($notifications)) : ?>
                                                <li class="media dropdown-item">
                                                    <span class="success"><i class="ti-calendar"></i></span>
                                                    <div class="media-body">
                                                        <a href="<?= ROOT_URL ?>event-details.php?id=<?= $notification['id'] ?>">
                                                            <p><strong><?= htmlspecialchars($notification['firstname'] . ' ' . $notification['lastname']) ?></strong> posted a new event
                                                            </p>
                                                            <h6 class="mb-1"><?= htmlspecialchars(substr($notification['title'], 0, 30)) ?>...</h6>
                                                            <small class="text-muted"><?= htmlspecialchars($notification['category_title']) ?></small>
                                                        </a>
                                                    </div>
                                                    <span class="notify-time"><?= timeAgo($notification['date_time']) ?></span>
                                                </li>
                                            <?php endwhile ?>
                                        <?php else : ?>
                                            <li class="dropdown-item text-center py-3">
                                                <span class="text-muted">No new events</span>
                                            </li>
                                        <?php endif ?>
                                    </ul>
                                    <a class="all-notification" href="<?= ROOT_URL ?>admin/manage-event.php">See all events <i class="ti-arrow-right"></i></a>
                                </div>
                            </li>
                            <li class="nav-item dropdown header-profile">
                                <a class="nav-link" href="#" role="button" data-toggle="dropdown">
                                    <img src="<?= ROOT_URL . 'images/' .$avatar['avatar']?>" width="20" alt="">
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a href="profile.php" class="dropdown-item ai-icon">
                                        <svg id="icon-user1" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewbox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                        <span class="ml-2">Profile </span>
                                    </a>
                                    
                                    <a href="<?= ROOT_URL ?>admin/logout.php" class="dropdown-item ai-icon">
                                        <svg id="icon-logout" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewbox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-log-out"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                                        <span class="ml-2">Logout </span>
                                    </a>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
        <!--**********************************
            Header end ti-comment-alt
        ***********************************-->

        <!--**********************************
            Sidebar start
        ***********************************-->
        <div class="dlabnav">
            <div class="dlabnav-scroll">
                <ul class="metismenu" id="menu">
                    <li class="nav-label first">Main Menu</li>
                    <li><a class="has-arrow" href="javascript:void()" aria-expanded="false">
							<i class="la la-home"></i>
							<span class="nav-text">Dashboard</span>
						</a>
                        <ul aria-expanded="false">
                            <li><a href="index.php">My Dashboard </a></li>
        
                        </ul>
                    </li>
					<!-- <li><a class="ai-icon" href="event-management.html" aria-expanded="false">
							<i class="la la-calendar"></i>
							<span class="nav-text">Event Management</span>
						</a>
                    </li> -->
					<li><a class="has-arrow" href="javascript:void()" aria-expanded="false">
							<i class="la la-pencil"></i>
							<span class="nav-text">Project</span>
						</a>
                        <ul aria-expanded="false">
                            <!-- <li><a href="professor-profile.html">Project Category</a></li> -->
                            <li><a href="<?= ROOT_URL?>admin/add-project.php">Create project</a></li>
                            <!-- <li><a href="<?= ROOT_URL?>admin/edit-project.php">Edit Project</a></li> -->
                            <li><a href="<?= ROOT_URL?>admin/manage-project.php">Manage Project</a></li>
                            
                        </ul>
                    </li>

                    <?php if (isset($_SESSION['user_is_admin'])) :?>

					<li><a class="has-arrow" href="javascript:void()" aria-expanded="false">
							<i class="la la-user"></i>
							<span class="nav-text">Category</span>
						</a>
                        <ul aria-expanded="false">
                            <!-- <li><a href="professor-profile.html">Project Category</a></li> -->
                            <li><a href="<?= ROOT_URL?>admin/add-category.php">Create category</a></li>
                            <!-- <li><a href="<?= ROOT_URL?>admin/edit-category.php">Edit Category</a></li> -->
                            <li><a href="<?= ROOT_URL?>admin/manage-categories.php">Manage categories</a></li>
                            
                        </ul>
                    </li>

					<li><a class="has-arrow" href="javascript:void()" aria-expanded="false">
							<i class="la la-calendar"></i>
							<span class="nav-text">Event Management</span>
						</a>
                        <ul aria-expanded="false">
                            <li><a href="<?= ROOT_URL?>admin/add-event.php">Create Event</a></li>
                            <!-- <li><a href="<?= ROOT_URL?>admin/edit-event.php">Edit Event</a></li> -->
                            <li><a href="<?= ROOT_URL?>admin/manage-event.php">Manage Events</a></li>
                            
                        </ul>
                    </li>
					<li><a class="has-arrow" href="javascript:void()" aria-expanded="false">
							<i class="la la-users"></i>
							<span class="nav-text">Users</span>
						</a>
                        <ul aria-expanded="false">
                            <li><a href="<?= ROOT_URL?>admin/add-user.php">Add User</a></li>
                            <!-- <li><a href="<?= ROOT_URL?>admin/edit-user.php">Edit User</a></li> -->
                            <li><a href="<?= ROOT_URL?>admin/manage-users.php">Manage Users</a></li>
                            <!-- <li><a href="about-student.html">About Students</a></li> -->
                        </ul>
                    </li>
                    <?php endif ?>
                    
                    <li>
                        <a class="has-arrow" href="javascript:void()" aria-expanded="false">
							<i class="la la-user"></i>
							<span class="nav-text">Profile</span>
						</a>
                        <ul aria-expanded="false">
                            <li><a href="<?= ROOT_URL?>admin/profile.php">View Profile</a></li>
                            <li><a href="<?= ROOT_URL?>admin/edit-profile.php">Edit Profile</a></li>
                            
                        </ul>
                    </li>

					
                    </li>
				</ul>
            </div>
        </div>
        <!--**********************************
            Sidebar end
        ***********************************-->

<?php
// Helper function for time ago format
function timeAgo($datetime) {
    $time = time() - strtotime($datetime);
    
    if ($time < 60) return 'just now';
    if ($time < 3600) return floor($time/60) . 'm ago';
    if ($time < 86400) return floor($time/3600) . 'h ago';
    if ($time < 2592000) return floor($time/86400) . 'd ago';
    
    return date('M j', strtotime($datetime));
}
?>