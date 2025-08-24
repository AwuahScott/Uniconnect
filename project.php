<?php 

include 'partials/header.php';

// Pagination settings
$posts_per_page = 6; // Show 6 posts initially
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $posts_per_page;

//fetch featured post from database
$featured_query = "SELECT * FROM posts WHERE is_featured= 1";
$featured_result = mysqli_query($connection, $featured_query);
$featured = mysqli_fetch_assoc($featured_result);

// Get total posts count (excluding featured)
$total_posts_query = "SELECT COUNT(*) as total FROM posts WHERE is_featured != 1";
$total_result = mysqli_query($connection, $total_posts_query);
$total_posts = mysqli_fetch_assoc($total_result)['total'];

// Get posts for current page (excluding featured)
$query = "SELECT * FROM posts WHERE is_featured != 1 ORDER BY date_time DESC LIMIT $posts_per_page OFFSET $offset";
$posts = mysqli_query($connection, $query);

$has_more = ($offset + $posts_per_page) < $total_posts;
?>

<!-- END OF NAV -->

<!-- SEARCH FORM -->
<section class="search__bar">
    <form action="<?= ROOT_URL?>search.php" method="GET" class="search__bar-container container">
        <div>
            <i class="uil uil-search"></i>
            <input type="search" class="input" name="search" id="search" placeholder="Explore 200+ projects">
        </div>
        <button type="submit" name="submit" class="btn">Go</button>
    </form>
</section>

<?php if(mysqli_num_rows($featured_result) == 1) :?>
<section class="featured">
    <div class="container featured__container">
        <div class="post__thumbnail">
            <img src="images/<?= $featured['thumbnail']?>" alt="project-image">
        </div>
        <div class="post__info">
            <?php
            //fetch category from categories table
            $category_id = $featured['category_id'];
            $category_query = "SELECT * FROM categories WHERE id=$category_id ";
            $category_result = mysqli_query($connection, $category_query);
            $category = mysqli_fetch_assoc($category_result);
            ?>
            <a href="<?= ROOT_URL ?>category-post.php?id=<?= $category['id']?>" class="category__button"><?= $category['title']?></a>
            <h2 class="post__title"><a href="<?= ROOT_URL ?>post.php?id=<?= $featured['id']?>"><?= $featured['title']?></a></h2>

            <p class="post__body"> <?= substr($featured['body'], 0, 300)?>... 
            </p>

            <div class="post__author">
                <?php
                //fetch author from users table using author_id
                $author_id = $featured['author_id'];
                $author_query = "SELECT * FROM users WHERE id=$author_id";
                $author_result = mysqli_query($connection, $author_query);
                $author = mysqli_fetch_assoc($author_result);
                ?>
                <div class="post__author-avatar">
                    <img src="images/<?= $author['avatar']?>">
                </div>

                <div class="post__author-info">
                    <h5>By: <?= "{$author['firstname']} {$author['lastname']}"?></h5>
                    <small><?= date("M d, Y - H:i", strtotime($featured['date_time'])) ?></small>
                    <small class="meta-item"><i class="uil uil-users-alt"></i> 3/5 Members</small>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif ?>

<!-- Project -->
<section class="posts <?= $featured ? '' : 'section__extra-margin'?>">
    <div class="container posts__container" id="posts-container">
        <?php while ($post = mysqli_fetch_assoc($posts)) : ?>
            <article class="post post-item" style="opacity: 0; transform: translateY(30px);">
                <div class="post__thumbnail">
                    <img src="images/<?= $post['thumbnail'] ?>" alt="project image">
                </div>

                <div class="post__info">
                    <?php
                    //fetch category from categories table
                    $category_id = $post['category_id'];
                    $category_query = "SELECT * FROM categories WHERE id=$category_id ";
                    $category_result = mysqli_query($connection, $category_query);
                    $category = mysqli_fetch_assoc($category_result);
                    ?>
                    <a href="<?= ROOT_URL ?>category-post.php?id=<?= $post['category_id']?>" class="category__button"><?= $category['title']?></a>

                    <h3 class="post__title"><a href="<?= ROOT_URL ?>post.php?id=<?= $post['id']?>"><?= $post['title']?></a></h3>

                    <p class="post__body">
                        <?= substr($post['body'], 0, 150)?>...
                    </p>

                    <div class="post__author">
                        <?php
                        //fetch author from users table using author_id
                        $author_id = $post['author_id'];
                        $author_query = "SELECT * FROM users WHERE id=$author_id";
                        $author_result = mysqli_query($connection, $author_query);
                        $author = mysqli_fetch_assoc($author_result);
                        ?>
                        <div class="post__author-avatar">
                            <img src="images/<?= $author['avatar'] ?>">
                        </div>
                        <div class="post__author-info">
                            <h5>By: <?= "{$author['firstname']} {$author['lastname']}"?></h5>
                            <small><?= date("M d, Y - H:i", strtotime($post['date_time'])) ?></small>
                        </div>
                    </div>
                </div>
            </article>
        <?php endwhile ?>
    </div>

    <!-- Load More Button -->
    <?php if ($has_more): ?>
    <div class="load-more-container">
        <button id="load-more-btn" class="btn load-more-btn" data-page="<?= $page + 1 ?>">
            <span class="load-more-text">Load More Projects</span>
            <div class="loading-spinner" style="display: none;">
                <div class="spinner"></div>
            </div>
        </button>
        <div class="posts-counter">
            Showing <?= min($posts_per_page * $page, $total_posts) ?> of <?= $total_posts ?> projects
        </div>
    </div>
    <?php endif ?>
</section>

<!-- Loading indicator for AJAX -->
<div id="loading-overlay" style="display: none;">
    <div class="loading-content">
        <div class="loading-spinner-large"></div>
        <p>Loading more projects...</p>
    </div>
</div>

<section class="category__buttons">
    <div class="container category__buttons-container">
        <?php
        $all_categories_query = "SELECT * FROM categories";
        $all_categories = mysqli_query($connection, $all_categories_query);
        ?>

        <?php while ($category = mysqli_fetch_assoc($all_categories)): ?>
            <a href="<?= ROOT_URL?>category-post.php?id=<?= $category['id'] ?>" class="category__button"><?= $category['title']?></a>
        <?php endwhile?>
    </div>
</section>

<!-- JavaScript for Load More functionality -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const loadMoreBtn = document.getElementById('load-more-btn');
    const postsContainer = document.getElementById('posts-container');
    const loadingOverlay = document.getElementById('loading-overlay');

    // Animate initial posts
    setTimeout(() => {
        const initialPosts = document.querySelectorAll('.post-item');
        initialPosts.forEach((post, index) => {
            setTimeout(() => {
                post.style.opacity = '1';
                post.style.transform = 'translateY(0)';
            }, index * 100);
        });
    }, 100);

    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function() {
            const page = parseInt(this.dataset.page);
            const loadMoreText = this.querySelector('.load-more-text');
            const spinner = this.querySelector('.loading-spinner');

            // Show loading state
            loadMoreText.style.display = 'none';
            spinner.style.display = 'block';
            this.disabled = true;

            // Fetch more posts
            fetch(`<?= ROOT_URL ?>load-more-posts.php?page=${page}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Create temporary container for new posts
                        const tempDiv = document.createElement('div');
                        tempDiv.innerHTML = data.html;
                        const newPosts = tempDiv.querySelectorAll('.post-item');

                        // Add new posts with animation
                        newPosts.forEach((post, index) => {
                            post.style.opacity = '0';
                            post.style.transform = 'translateY(30px)';
                            postsContainer.appendChild(post);

                            setTimeout(() => {
                                post.style.opacity = '1';
                                post.style.transform = 'translateY(0)';
                            }, index * 100 + 200);
                        });

                        // Update button state
                        if (data.has_more) {
                            this.dataset.page = page + 1;
                            loadMoreText.style.display = 'inline';
                            spinner.style.display = 'none';
                            this.disabled = false;

                            // Update counter
                            const counter = document.querySelector('.posts-counter');
                            counter.textContent = `Showing ${data.current_count} of ${data.total_posts} projects`;
                        } else {
                            // No more posts
                            this.innerHTML = '<span>No More Projects</span>';
                            this.disabled = true;
                            this.classList.add('disabled');
                        }
                    }
                })
                .catch(error => {
                    console.error('Error loading posts:', error);
                    loadMoreText.style.display = 'inline';
                    spinner.style.display = 'none';
                    this.disabled = false;
                    alert('Error loading more posts. Please try again.');
                });
        });
    }
});
</script>

<!-- CSS Styles -->
<style>
/* Load More Button Styles */
.load-more-container {
    text-align: center;
    margin: 3rem 0;
}

.load-more-btn {
    background: var(--color-primary);
    color: var(--color-white);
    border: 2px solid var(--color-gray-300);
    padding: 1rem 2rem;
    border-radius: 50px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    min-width: 200px;
    margin-bottom: 1rem;
}

.load-more-btn:hover {
    background: var(--color-primary-variant);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.load-more-btn.disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.load-more-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

/* Loading Spinner */
.loading-spinner {
    display: inline-block;
}

.spinner {
    width: 20px;
    height: 20px;
    border: 2px solid var(--color-gray-300);
    border-top: 2px solid var(--color-white);
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Posts Counter */
.posts-counter {
    color: var(--color-gray-200);
    font-size: 0.9rem;
    margin-top: 1rem;
}

/* Post Animation */
.post-item {
    transition: opacity 0.5s ease, transform 0.5s ease;
}

/* Loading Overlay */
#loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 1000;
    display: flex;
    justify-content: center;
    align-items: center;
}

.loading-content {
    background: var(--color-primary);
    padding: 2rem;
    border-radius: 10px;
    text-align: center;
    color: var(--color-white);
}

.loading-spinner-large {
    width: 40px;
    height: 40px;
    border: 3px solid var(--color-gray-300);
    border-top: 3px solid var(--color-white);
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin: 0 auto 1rem;
}

/* Responsive Design */
@media screen and (max-width: 600px) {
    .load-more-btn {
        width: 100%;
        max-width: 300px;
    }
}
</style>

<?php include 'partials/footer.php'; ?>