<?php
include'partials/header.php' ;

?>

    <!-- Hero Section -->

    <section id="hero">
      <h1>Connect, Collaborate, <br> Succeed Together!</h1>
      <p>
        Join our platform to find study partners, project teammates, or mentors
        across all fields—tech, business, design, and more. Whether you're
        looking to build skills, work on projects, or grow your network,
        Uni-Connect is your go-to hub for collaboration and success.
      </p>

      <div class="btn-hero">
        <a href="signup.php" class="btn-dark">Get Started</a>
        <a href="event.php" class="btn-light">Explore events</a>
      </div>
    </section>

    <!-- features -->
    <section  id="features">
      <h2>Awesome Features</h2>
      <p>Everything you need to collaborate, create, and innovate in one powerful platform.</p>
      <div class="feature-box">
        <div class="feature-card">
          <i class="uil uil-arrow"></i>

          <h3>Connect Talent</h3>
          <p>
            We connect students with diverse skills (tech, business, creative)
            and businesses looking for talent.
          </p>
        </div>

        <div class="feature-card">
          <i class="uil uil-suitcase-alt"></i>
          <h3>Facilitate Projects</h3>
          <p>
            Our platform manages project assignments, communication, and
            deliverables for smooth collaboration.
          </p>
        </div>

        <div class="feature-card">
          <i class="uil uil-graduation-cap"></i>
          <h3>Foster Growth</h3>
          <p>
            We provide opportunities for students to learn, earn, and build
            their professional portfolios.
          </p>
        </div>
      </div>
    </section>

    <!-- how it works -->
    <section id="howitworks">
      <h2>How it works</h2>
      <p class="subheader">
        Uni-Connect makes it effortless to go from solo learner to team player.
        Whether you're building skills, working on projects, or growing your
        network, our platform helps you connect and succeed in just four simple
        steps.
      </p>
      <div class="hw-box">
        <div class="hw-card">
          <!-- <span class="number">1</span> -->
          <i class="uil uil-user"></i>
          <h4>Register and Create Profile</h4>
          <p class="card-desc">
            Set up your profile in 2 minutes. Highlight your skills, interests,
            and availability.
          </p>
        </div>

        <div class="hw-card">
          <i class="uil uil-users-alt"></i>
          <h4>Join or Create Teams</h4>
          <p class="card-desc">
            Find study partners, project collaborators, or build your dream
            team.
          </p>
        </div>

        <div class="hw-card">
          <i class="uil uil-clipboard-alt"></i>
          <h4>Collaborate Seamlessly</h4>
          <p class="card-desc">
            Use built-in tools or connect via Slack/GitHub to work together
            efficiently.
          </p>
        </div>

        <div class="hw-card">
          <i class="uil uil-trophy"></i>
          <h4>Reach Your Goals</h4>
          <p class="card-desc">
            Gain experience, complete projects, and boost your employability.
          </p>
        </div>
      </div>
    </section>

    <section class="faq-section">
       <div class="wrapper-container">
      
      <h2>Frequently Asked Questions</h2>
      <p class="faq-subtitle">Can’t find your answer? <a href="#contact">Contact us</a>.</p>

      <div class="faq">
        <button class="accordion">
         What is Uni-Connect?
          <i class="uil uil-angle-down"></i>
        </button>
        <div class="pannel">
          <p>
            A platform where students and businesses connect for projects, collaborations, and skill-building—whether you're a developer, designer, marketer, or entrepreneur.
          </p>
          
        </div>
      </div>

      <div class="faq">
        <button class="accordion">
          How do I find projects that match my skills?
          <i class="uil uil-angle-down"></i>
        </button>
        <div class="pannel">
          <p>
            Use the “Browse Projects” page to filter by skills (coding, design, etc.), payment type, or time commitment.
          </p>
        </div>
      </div>

      <div class="faq">
        <button class="accordion">
          How do I vet student talent?
          <i class="uil uil-angle-down"></i>
        </button>
        <div class="pannel">
          <p>
          Check profiles for skills, past projects, and ratings from previous collaborations.
          </p>
        </div>
      </div>

      <div class="faq">
        <button class="accordion">
          How does Uni-Connect solve common team collaboration problems?
       <i class="uil uil-angle-down"></i>
        </button>
        <div class="pannel">
          <p>
           Uni-Connect tackles collaboration challenges through:
           <ul>
            <li>Smart matching - Our AI connects you with ideal teammates based on skills and availability</li>
            <li>Built-in tools - Integrated chat, task boards, and file sharing keep projects organized</li>
            <li>Trust features - Verified profiles and rating systems ensure reliable partnerships</li>
            <li>Flexible options - Find everything from quick study groups to paid professional projects</li>
           </ul>

          </p>
        </div>
      </div>

      <div class="faq">
        <button class="accordion">
           Can I use Uni-Connect for hackathons?
        <i class="uil uil-angle-down"></i>
        </button>
        <div class="pannel">
          <p>
           Yes! Create a project with the “Hackathon Team” tag to find teammates fast.
          </p>
        </div>
      </div>

      <div class="faq">
        <button class="accordion">
          What if I don’t have experience?
          <i class="uil uil-angle-down"></i>
        </button>
        <div class="pannel">
          <p>
            Many projects welcome beginners. Highlight your coursework/passion in your profile!
          </p>
        </div>
      </div>
    </div>
    </section>

    <section class="container">
        <div class="ready-container">
            <h2>Ready to Transform Your<span>Development Workflow?</span></h2>
            <p>Join thousands of developers who are already collaborating, creating, and innovating on Uni-Connect.</p>
            <div class="right">
                <a href="signin.php">
            <button class="btn-ready">Start Collabrating Now</button></a>
              <div class="icons">
                    <i class="uil uil-star"></i>
                    <i class="uil uil-star"></i>
                    <i class="uil uil-star"></i>
                    <i class="uil uil-star"></i>
                    <i class="uil uil-star"></i>
                    </div>
                    <span>Trusted by 10,000+ developers</span>
                
            </div>
        </div>
    </section>

    <?php
    include'partials/footer.php';
    
    ?>

    