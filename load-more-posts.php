<?php
// load-more-posts.php
include 'config/database.php';

// Set content type to JSON
header('Content-Type: application/json');

// Check if page parameter is set
if (!isset($_GET['page']) || !is_numeric($_GET['page'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid page parameter']);
    exit();
}

$page = (int)$_GET['page'];
$posts_per_page = 6;
$offset = ($page - 1) * $posts_per_page;

// Get total posts count (excluding featured)
$total_posts_query = "SELECT COUNT(*) as total FROM posts WHERE is_featured != 1";
$total_result = mysqli_query($connection, $total_posts_query);
$total_posts = mysqli_fetch_assoc($total_result)['total'];

// Get posts for current page (excluding featured)
$query = "SELECT * FROM posts WHERE is_featured != 1 ORDER BY date_time DESC LIMIT $posts_per_page OFFSET $offset";
$posts_result = mysqli_query($connection, $query);

if (!$posts_result) {
    echo json_encode(['success' => false, 'message' => 'Database query failed']);
    exit();
}

$has_more = ($offset + $posts_per_page) < $total_posts;
$current_count = min($offset + $posts_per_page, $total_posts);

// Generate HTML for posts
ob_start();

while ($post = mysqli_fetch_assoc($posts_result)) {
    // Fetch category
    $category_id = $post['category_id'];
    $category_query = "SELECT * FROM categories WHERE id=$category_id";
    $category_result = mysqli_query($connection, $category_query);
    $category = mysqli_fetch_assoc($category_result);
    
    // Fetch author
    $author_id = $post['author_id'];
    $author_query = "SELECT * FROM users WHERE id=$author_id";
    $author_result = mysqli_query($connection, $author_query);
    $author = mysqli_fetch_assoc($author_result);
    ?>
    
    <article class="post post-item">
        <div class="post__thumbnail">
            <img src="images/<?= htmlspecialchars($post['thumbnail']) ?>" alt="project image">
        </div>

        <div class="post__info">
            <a href="<?= ROOT_URL ?>category-post.php?id=<?= $post['category_id']?>" class="category__button">
                <?= htmlspecialchars($category['title'] ?? 'Uncategorized') ?>
            </a>

            <h3 class="post__title">
                <a href="<?= ROOT_URL ?>post.php?id=<?= $post['id']?>">
                    <?= htmlspecialchars($post['title']) ?>
                </a>
            </h3>

            <p class="post__body">
                <?= htmlspecialchars(substr($post['body'], 0, 150)) ?>...
            </p>

            <div class="post__author">
                <div class="post__author-avatar">
                    <img src="images/<?= htmlspecialchars($author['avatar'] ?? 'default-avatar.jpg') ?>">
                </div>
                <div class="post__author-info">
                    <h5>By: <?= htmlspecialchars($author['firstname'] . ' ' . $author['lastname']) ?></h5>
                    <small><?= date("M d, Y - H:i", strtotime($post['date_time'])) ?></small>
                </div>
            </div>
        </div>
    </article>
    
    <?php
}

$html = ob_get_clean();

// Return JSON response
echo json_encode([
    'success' => true,
    'html' => $html,
    'has_more' => $has_more,
    'current_count' => $current_count,
    'total_posts' => $total_posts,
    'page' => $page
]);

mysqli_close($connection);
?>