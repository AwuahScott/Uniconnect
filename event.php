<?php
include'partials/header.php';

//fetch featured post from database
$featured_query = "SELECT * FROM upcoming_events WHERE is_featured= 1";
$featured_result = mysqli_query($connection, $featured_query);
$featured = mysqli_fetch_assoc($featured_result);

$query = "SELECT * FROM upcoming_events ORDER BY date_time DESC";
$posts = mysqli_query($connection, $query);

?>

   <!-- END OF NAV -->

   <header class="category__title">
    <h1>Upcoming Events</h1>
   </header>
   <!-- end of category header -->

  


  <section class="posts">
    <div class="container posts__container">
        
    <?php 
        while ($post = mysqli_fetch_assoc($posts)) : ?>
        <article class="post">
            <!-- Your existing structure -->
            <div class="post__thumbnail">
                <img src="images/<?= $post['thumbnail']?>" alt="Hackathon event banner">
                <!-- Add event status badge -->
                <!-- <span class="event-badge">🏆 $5K Prize</span> -->
            </div>

            <div class="post__info">
                 <?php
            //fetch category from categories table
            $category_id = $post['category_id'];
            $category_query = "SELECT * FROM categories WHERE id=$category_id ";
            $category_result  = mysqli_query($connection, $category_query);
            $category = mysqli_fetch_assoc($category_result);
            // $category_title = $category['title'];
            ?>
                <h3 class="category__button"><?= $category['title'] ?></h3>
                <h3 class="post__title">
                    <a href="<?= ROOT_URL ?>event-details.php?id=<?= $post['id']?>"><?= $post['title']?></a>
                </h3>
                
                <!-- Enhanced metadata -->
                <div class="event-meta">
                    <span><i class="uil uil-location-pin-alt"></i> <?= $post['venue']?> </span><br>
                   
                    <span><i class="uil uil-calendar-alt"></i> <?= date("M d, Y - H:i", strtotime($post['date_time'])) ?></span>
                   
                    
                </div>

                <!-- Progress bar for registration -->
                <!-- <div class="event-progress">
                    <div class="progress-bar" style="width: 75%"></div>
                    <small>45% seats filled (4200/10000)</small>
                </div> -->
            </div>
        </article>
        <?php endwhile ?>
    </div>
</section>
  

<!-- END OF PROJECT POST -->

<!-- <section class="category__buttons">
    <div class="container category__buttons-container">
        <a href="" class="category__button">Freelance</a>
        <a href="" class="category__button">Research</a>
        <a href="" class="category__button">Hackathon</a>
        <a href="" class="category__button">Mentorship</a>
        <a href="" class="category__button">ContractWork</a>
        <a href="" class="category__button">StudyGroup</a>
        <a href="" class="category__button">OpenSource</a>
        <a href="" class="category__button">Thesis</a>

    </div>
</section> -->

<!-- CATEGORIES END -->

<?php
include'partials/footer.php';

?>