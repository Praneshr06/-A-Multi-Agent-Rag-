<?php
$adminName = isset($_SESSION['NAME']) ? $_SESSION['NAME'] : 'Admin';
$adminType = isset($_SESSION['TYPE']) ? $_SESSION['TYPE'] : 'Administrator';
$adminEmail = isset($_SESSION['UEMAIL']) ? $_SESSION['UEMAIL'] : '';
?>

<div class="dashboard-hero">
  <div class="dashboard-hero-text">
    <p class="dashboard-greeting">Control Center</p>
    <h2>Welcome back, <?php echo htmlspecialchars($adminName); ?> 👋</h2>
    <p>Administer classrooms, student records, exercises, and performance sheets from here.</p>
  </div>

  <div class="dashboard-profile-card">
    <div class="dashboard-profile-avatar">
      <?php echo strtoupper(substr($adminName, 0, 1)); ?>
    </div>
    <div class="dashboard-profile-body">
      <h3><?php echo htmlspecialchars($adminName); ?></h3>
      <ul class="dashboard-profile-meta">
        <li>
          <span class="meta-label"><i class="fa fa-shield"></i> Role</span>
          <span class="meta-value"><?php echo htmlspecialchars($adminType); ?></span>
        </li>
        <li>
          <span class="meta-label"><i class="fa fa-envelope"></i> Email</span>
          <span class="meta-value"><?php echo htmlspecialchars($adminEmail); ?></span>
        </li>
      </ul>
    </div>
  </div>
</div>

<div class="dashboard-section">
  <h3 class="dashboard-section-title"><i class="fa fa-th-large"></i> Management Hub</h3>
  <div class="dashboard-grid">
    <a href="<?php echo web_root; ?>admin/modules/classroom/route.php" class="dashboard-tile tile-classroom">
      <span class="tile-icon">📚</span>
      <span class="tile-label">Classroom</span>
      <span class="tile-desc">Lessons, exercises &amp; attendance</span>
    </a>
    
    <a href="<?php echo web_root; ?>admin/modules/lesson/index.php" class="dashboard-tile tile-meet">
      <span class="tile-icon">📖</span>
      <span class="tile-label">Lessons</span>
      <span class="tile-desc">Manage course chapters &amp; files</span>
    </a>
    
    <a href="<?php echo web_root; ?>admin/modules/exercises/index.php" class="dashboard-tile tile-forms">
      <span class="tile-icon">📝</span>
      <span class="tile-label">Exercises</span>
      <span class="tile-desc">Create and update quizzes</span>
    </a>
    
    <a href="<?php echo web_root; ?>admin/modules/modstudent/index.php" class="dashboard-tile tile-game">
      <span class="tile-icon">👥</span>
      <span class="tile-label">Students</span>
      <span class="tile-desc">Administer student accounts</span>
    </a>

    <a href="<?php echo web_root; ?>admin/modules/modstudent/index.php?view=permissions" class="dashboard-tile tile-game" style="border-left: 4px solid #6366f1;">
      <span class="tile-icon">🛡️</span>
      <span class="tile-label">Student Permissions</span>
      <span class="tile-desc">Grant Form &amp; Sheet access</span>
    </a>

    <a href="<?php echo web_root; ?>admin/modules/sheets/route.php" class="dashboard-tile tile-sheets">
      <span class="tile-icon">📊</span>
      <span class="tile-label">Sheets</span>
      <span class="tile-desc">Attendance &amp; marks sheet</span>
    </a>

    <a href="<?php echo web_root; ?>admin/modules/forms/index.php" class="dashboard-tile tile-classroom" style="filter: hue-rotate(45deg);">
      <span class="tile-icon">📄</span>
      <span class="tile-label">Forms</span>
      <span class="tile-desc">View student submitted forms</span>
    </a>

    <a href="<?php echo web_root; ?>admin/modules/aitutor/index.php" class="dashboard-tile tile-meet" style="border-left: 4px solid #10b981;">
      <span class="tile-icon">🧠</span>
      <span class="tile-label">AI Tutor Training</span>
      <span class="tile-desc">Train RAG knowledge base &amp; topics</span>
    </a>

    <?php if ($adminType == "Administrator") : ?>
    <a href="<?php echo web_root; ?>admin/modules/user/index.php" class="dashboard-tile tile-meet" style="filter: hue-rotate(90deg);">
      <span class="tile-icon">⚙️</span>
      <span class="tile-label">Manage Users</span>
      <span class="tile-desc">Administer admin users &amp; roles</span>
    </a>
    <?php endif; ?>
  </div>
</div>