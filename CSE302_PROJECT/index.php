<?php
require_once 'config.php';
if (!empty($_SESSION['user_id'])) {
    header('Location: '.(($_SESSION['role'] ?? '') === 'admin' ? 'admin_dashboard.php' : 'student_dashboard.php'));
    exit;
}
page_header('Advising Management System | East West University');
?>
<section class="home-hero">
  <div class="hero-copy">
    <div class="university-lockup">
      <div class="ewu-mark" aria-label="EWU monogram">EWU</div>
      <div class="university-name"><strong>EAST WEST UNIVERSITY</strong><span>Department of Computer Science &amp; Engineering</span></div>
    </div>
    <p class="eyebrow home-eyebrow">CSE302 · DATABASE SYSTEMS PROJECT</p>
    <h1>Plan your semester.<br><span>With confidence.</span></h1>
    <p class="lead">A simpler way to explore offered courses, compare sections, check instructors and seat availability, and manage your course registration.</p>
    <div class="hero-actions">
      <a class="btn home-primary" href="login.php">Sign in to your account <span aria-hidden="true">→</span></a>
      <a class="home-secondary" href="#how-it-works">Explore how it works</a>
    </div>
    <div class="home-trust"><span class="trust-dot"></span> One place for your course advising needs</div>
  </div>
  <div class="hero-visual" aria-label="Course advising overview">
    <div class="visual-orbit orbit-one"></div><div class="visual-orbit orbit-two"></div>
    <div class="schedule-card">
      <div class="schedule-top"><div><span class="card-kicker">YOUR SEMESTER</span><h2>Course overview</h2></div><span class="calendar-icon">▦</span></div>
      <div class="course-row"><span class="course-symbol symbol-blue">CS</span><div class="course-info"><strong>Database Systems</strong><small>CSE302 · Section 01</small></div><span class="course-status">Offered</span></div>
      <div class="course-row"><span class="course-symbol symbol-teal">AI</span><div class="course-info"><strong>Artificial Intelligence</strong><small>CSE4XX · Section 02</small></div><span class="course-status">Offered</span></div>
      <div class="course-row"><span class="course-symbol symbol-gold">SE</span><div class="course-info"><strong>Software Engineering</strong><small>CSE3XX · Section 03</small></div><span class="course-status">Offered</span></div>
      <div class="seat-note"><span class="seat-indicator"></span> Check section details and available seats before registering.</div>
    </div>
    <div class="floating-note"><span class="floating-check">✓</span><div><strong>Stay organized</strong><small>Manage your courses in one place</small></div></div>
  </div>
</section>
<section class="how-section" id="how-it-works">
  <div class="section-heading"><p class="eyebrow">A CLEARER WAY TO REGISTER</p><h2>Everything you need, in three steps.</h2><p>Find the right section and keep track of your semester.</p></div>
  <div class="steps-grid">
    <article class="step-card"><span class="step-number">01</span><div class="step-icon">⌕</div><h3>Explore courses</h3><p>Browse the courses offered for the semester and review section information.</p></article>
    <article class="step-card"><span class="step-number">02</span><div class="step-icon">▤</div><h3>Compare sections</h3><p>Check instructors, schedules, seat numbers and section availability.</p></article>
    <article class="step-card"><span class="step-number">03</span><div class="step-icon">✓</div><h3>Manage registration</h3><p>Register for courses and review or drop your selected courses when needed.</p></article>
  </div>
</section>
<section class="home-bottom-cta"><div><p class="eyebrow">READY TO GET STARTED?</p><h2>Your next semester starts here.</h2><p>Sign in to access your advising dashboard.</p></div><a class="btn home-primary" href="login.php">Go to sign in <span aria-hidden="true">→</span></a></section>
<?php page_footer(); ?>
