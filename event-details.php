<?php 

include 'partials/header.php';

//fetch post from database if id is set
if(isset($_GET['id'])){
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    $query = "SELECT * FROM upcoming_events WHERE id=$id";
    $result = mysqli_query($connection, $query);

    $post = mysqli_fetch_assoc($result);

}else{
    header('location: ' . ROOT_URL .'index.php');
    die();
}
?>
    <style>

      .event-meta {
    display: flex;
    gap: 1rem;
    margin: 0.5rem 0;
    flex-wrap: wrap;
    font-size: 0.9rem;
    color: #64748b;
}
      .related__post {
        border-top: 2px solid #64748b;
      }
      .posts h2 {
        margin-top: 3rem;
        text-align: center;
        margin-bottom: 3rem;
      }
      /* Action Buttons */
      .post__actions {
        display: flex;
        gap: 1rem;
        margin: 2rem 0;
      }

      .btn {
        display: inline-block;
        width: fit-content;
        padding: 0.6rem 1.2rem;
        background: blue;
        border-radius: 0.5rem;
        cursor: pointer;

        color: #fff;
      }

      .btn-primary {
        background: #0f172a;
        color: white;
        border: 1px solid #fff;
      }

      .btn-secondary {
        background: transparent;
        color: #fff;
        border: 2px solid #fff;
      }

      .btn-primary:hover{
        background: transparent;
      }

      .btn-secondary:hover{
        background: #64748b;
      }

      /* Share Modal */
      .modal {
        display: none;
        position: fixed;
        z-index: 100;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
      }

      .modal-content {
        background: #0f172a;
        margin: 15% auto;
        padding: 2rem;
        width: 90%;
        max-width: 500px;
        border-radius: 8px;
      }

      .share-options {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-top: 1.5rem;
      }

      .share-option {
        padding: 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
      }

      .share-option:hover {
        background: transparent;
        color: #fff;
        transform: translateY(-2px);
      }

      /* Related Projects Section */
      .related-projects {
        margin-top: 3rem;
        padding-top: 2rem;
        border-top: 1px solid #e2e8f0;
      }

      .related-projects h3 {
        margin-bottom: 1.5rem;
        font-size: 1.5rem;
      }

      .related-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.5rem;
      }

      .related-project {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        overflow: hidden;
        transition: transform 0.3s, box-shadow 0.3s;
      }

      .related-project:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
      }

      .related-project img {
        width: 100%;
        height: 180px;
        object-fit: cover;
      }

      .related-project h4 {
        padding: 1rem 1rem 0;
        font-size: 1.1rem;
      }

      .project-meta {
        padding: 0 1rem 1rem;
        display: flex;
        gap: 0.8rem;
        flex-wrap: wrap;
        font-size: 0.85rem;
        color: #64748b;
      }

      .project-meta span {
        display: flex;
        align-items: center;
        gap: 0.3rem;
      }
    </style>
  </head>
  <body class="project__body">
    
    <!-- end of nav -->

    <section class="singlepost">
      <div class="container singlepost__container">
        <h2>
         <?= $post['title']?>
        </h2>

        <div class="post__author">
              <?php
                    //fetch author from users table using author_id
                    $author_id = $post['author_id'];
                    $author_query = "SELECT * FROM users WHERE id=$author_id";
                    $author_result = mysqli_query($connection, $author_query);
                    $author = mysqli_fetch_assoc($author_result);


                    ?>
        
                <div class="event-meta">
                    <span><i class="uil uil-calendar-alt"></i><?= date("M d, Y - H:i", strtotime($post['date_time'])) ?></span>
                    
                    <span><i class="uil uil-location-pin-alt"></i> <?= $post['venue']?></span>
                </div>
        </div>

        <div class="singlepost__thumbnail">
          <img src="images/<?= $post['thumbnail']?>" alt="singlepost image" />
        </div>

        <p>
          <?= $post['body']?>
        </p>


        <!-- ===== Added Features Below ===== -->

        <!-- Action Buttons -->
        <div class="post__actions">
          <button id="join-project" class="btn btn-primary"><a href="">Register Event</a>
            
          </button>
          <button id="share-project" class="btn btn-secondary">Share</button>
        </div>
     
        </div>
      </div>
    </section>

    <!-- Share Modal (Hidden by default) -->
    <div id="share-modal" class="modal">
      <div class="modal-content">
        <span class="close">&times;</span>
        <h3>Share This Project</h3>
        <div class="share-options">
          <button class="share-option" data-method="copy">
            <i class="uil uil-link-h"></i>
            Copy Link
          </button>
          <button class="share-option" data-method="twitter">
            <i class="uil uil-twitter-alt"></i>
            Twitter
          </button>
          <button class="share-option" data-method="linkedin">
            <i class="uil uil-linkedin"></i>
            LinkedIn
          </button>
        </div>
      </div>
    </div>

    <!-- RELATED POST -->

    
    <!-- END OF PROJECT POST -->


    <!-- CATEGORIES END -->

  
<?php
include 'partials/footer.php';
?>
