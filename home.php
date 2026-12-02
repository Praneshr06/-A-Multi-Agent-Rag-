<?php
$profile = get_student_display_profile();
?>
<div class="dashboard-hero">
  <div class="dashboard-hero-text">
    <div class="hero-status-pill">
      <span class="hero-pulse-dot"></span>
      <span>Active Student Session</span>
    </div>
    <h2>Welcome back, <span class="hero-user-name"><?php echo htmlspecialchars($profile->firstName); ?></span> <span class="hero-wave">👋</span></h2>
    <p>Access your virtual classrooms, collaborative meetings, and study resources from one place.</p>
    
    <div class="hero-meta-strip">
      <span class="hero-meta-badge"><i class="fa fa-calendar-o"></i> <?php echo date('l, d M Y'); ?></span>
      <span class="hero-meta-badge"><i class="fa fa-institution"></i> <?php echo htmlspecialchars($profile->department); ?></span>
      <span class="hero-meta-badge hero-meta-active"><i class="fa fa-check-circle"></i> Portal Online</span>
    </div>
  </div>

  <div class="dashboard-profile-card">
    <div class="profile-card-header">
      <div class="dashboard-profile-avatar">
        <?php echo strtoupper(substr($profile->firstName, 0, 1)); ?>
        <span class="avatar-status-dot"></span>
      </div>
      <div class="profile-card-name-wrap">
        <h3 class="profile-student-fullname"><?php echo htmlspecialchars($profile->fullName); ?></h3>
        <span class="profile-role-pill"><i class="fa fa-graduation-cap"></i> Student Profile</span>
      </div>
    </div>

    <div class="profile-card-divider"></div>

    <ul class="dashboard-profile-meta">
      <li>
        <span class="meta-label"><i class="fa fa-tag"></i> Register No</span>
        <span class="meta-value"><?php echo htmlspecialchars($profile->registerNo); ?></span>
      </li>
      <li>
        <span class="meta-label"><i class="fa fa-institution"></i> Department</span>
        <span class="meta-value"><?php echo htmlspecialchars($profile->department); ?></span>
      </li>
      <li>
        <span class="meta-label"><i class="fa fa-graduation-cap"></i> Year</span>
        <span class="meta-value"><?php echo htmlspecialchars($profile->yearLevel); ?></span>
      </li>
    </ul>
  </div>
</div>

<div class="dashboard-section">
  <div class="dashboard-section-header">
    <div>
      <h3 class="dashboard-section-title">
        <i class="fa fa-magic"></i> Intelligent Learning
        <span class="section-badge-ai"><i class="fa fa-bolt"></i> AI Ecosystem</span>
      </h3>
      <p class="dashboard-section-subtitle">Multi-agent autonomous assistance, smart RAG tutoring, semantic knowledge graphs, and gamified challenges.</p>
    </div>
  </div>

  <div class="dashboard-grid">
    <a href="index.php?q=ai-hub" class="dashboard-tile tile-ai-hub">
      <div class="tile-icon-badge">
        <i class="fa fa-cubes"></i>
      </div>
      <span class="tile-label">AI Hub</span>
      <span class="tile-desc">Multi-agent autonomous assistance &amp; smart workflows</span>
      <span class="tile-action-link">Open AI Hub <i class="fa fa-angle-right"></i></span>
    </a>

    <a href="index.php?q=ai-tutor" class="dashboard-tile tile-ai-tutor">
      <div class="tile-icon-badge">
        <i class="fa fa-lightbulb-o"></i>
      </div>
      <span class="tile-label">RAG AI Tutor</span>
      <span class="tile-desc">Curriculum-grounded Q&amp;A with citations &amp; instant explanations</span>
      <span class="tile-action-link">Ask AI Tutor <i class="fa fa-angle-right"></i></span>
    </a>

    <a href="index.php?q=knowledge-graph" class="dashboard-tile tile-graph">
      <div class="tile-icon-badge">
        <i class="fa fa-sitemap"></i>
      </div>
      <span class="tile-label">Knowledge Graph</span>
      <span class="tile-desc">Interactive topic ontology, prerequisite maps &amp; learning paths</span>
      <span class="tile-action-link">Explore Graph <i class="fa fa-angle-right"></i></span>
    </a>

    <a href="g.html" class="dashboard-tile tile-game">
      <div class="tile-icon-badge">
        <i class="fa fa-gamepad"></i>
      </div>
      <span class="tile-label">MindSparks Games</span>
      <span class="tile-desc">Interactive cognitive games &amp; learning challenges</span>
      <span class="tile-action-link">Play Games <i class="fa fa-angle-right"></i></span>
    </a>
  </div>
</div>

<div class="dashboard-section">
  <div class="dashboard-section-header">
    <div>
      <h3 class="dashboard-section-title"><i class="fa fa-th-large"></i> Quick Access Portals</h3>
      <p class="dashboard-section-subtitle">Jump straight into your daily learning portals and collaboration tools.</p>
    </div>
  </div>

  <div class="dashboard-grid">
    <a href="index.php?q=hub-classroom" class="dashboard-tile tile-classroom">
      <div class="tile-icon-badge">
        <i class="fa fa-graduation-cap"></i>
      </div>
      <span class="tile-label">Classroom</span>
      <span class="tile-desc">Lessons, exercises &amp; results</span>
      <span class="tile-action-link">Open Classroom <i class="fa fa-angle-right"></i></span>
    </a>

    <a href="index.php?q=hub-meet" class="dashboard-tile tile-meet">
      <div class="tile-icon-badge">
        <i class="fa fa-video-camera"></i>
      </div>
      <span class="tile-label">Meet</span>
      <span class="tile-desc">Join live class sessions</span>
      <span class="tile-action-link">Join Meeting <i class="fa fa-angle-right"></i></span>
    </a>

    <a href="index.php?q=hub-forms" class="dashboard-tile tile-forms">
      <div class="tile-icon-badge">
        <i class="fa fa-file-text-o"></i>
      </div>
      <span class="tile-label">Forms</span>
      <span class="tile-desc">Submit assignments &amp; quizzes</span>
      <span class="tile-action-link">View Forms <i class="fa fa-angle-right"></i></span>
    </a>

    <a href="index.php?q=hub-sheets" class="dashboard-tile tile-sheets">
      <div class="tile-icon-badge">
        <i class="fa fa-table"></i>
      </div>
      <span class="tile-label">Sheets</span>
      <span class="tile-desc">Attendance &amp; timetable</span>
      <span class="tile-action-link">Open Sheets <i class="fa fa-angle-right"></i></span>
    </a>
  </div>
</div>

