<?php
$studentId = (int) $_SESSION['StudentID'];
$myClasses = Classroom::student_classes($studentId);
?>
<style>
  .hub-header {
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%) !important;
    color: white;
    padding: 30px;
    border-radius: 12px;
    margin-bottom: 25px;
    box-shadow: 0 4px 15px rgba(99, 102, 241, 0.25);
  }
  
  .hub-header h1 {
    margin: 0 0 10px 0;
    font-size: 28px;
    font-weight: 700;
  }
  
  .hub-header .breadcrumb {
    background: rgba(255, 255, 255, 0.15);
    margin: 0;
    padding: 8px 15px;
    border-radius: 6px;
  }
  
  .hub-header .breadcrumb li a {
    color: rgba(255, 255, 255, 0.95);
  }
  
  .hub-header .breadcrumb li.active {
    color: white;
  }
  
  .join-card {
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%) !important;
    border-radius: 12px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 4px 15px rgba(99, 102, 241, 0.25);
    color: white;
  }
  
  .join-card h3 {
    color: white;
    font-weight: 700;
    margin-bottom: 10px;
  }
  
  .join-card p {
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 20px;
  }
  
  .join-form {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
  }
  
  .join-form input {
    flex: 1;
    min-width: 200px;
    padding: 12px 18px;
    border: 1px solid rgba(255, 255, 255, 0.25);
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.15);
    color: white;
    font-size: 15px;
    transition: all 0.3s;
  }
  
  .join-form input::placeholder {
    color: rgba(255, 255, 255, 0.7);
  }
  
  .join-form input:focus {
    outline: none;
    border-color: white;
    background: rgba(255, 255, 255, 0.25);
    box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.1);
  }
  
  .join-form button {
    padding: 12px 30px;
    background: white;
    color: #4f46e5;
    border: none;
    border-radius: 8px;
    font-weight: 700;
    font-size: 15px;
    cursor: pointer;
    transition: all 0.3s;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
  }
  
  .join-form button:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
    background-color: #f8fafc;
  }
  
  .section-title {
    color: #1e293b;
    font-weight: 700;
    font-size: 22px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
  }
  
  .classroom-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
  }
  
  .classroom-card {
    background: white;
    border-radius: 12px;
    text-decoration: none;
    color: inherit;
    border: 1px solid #e2e8f0;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    min-height: 200px;
  }
  
  .classroom-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(99, 102, 241, 0.15);
    border-color: #6366f1;
    text-decoration: none;
  }

  .classroom-card-header {
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%) !important;
    padding: 16px 20px;
    color: white;
    display: flex;
    align-items: center;
    gap: 15px;
  }

  .classroom-card-header-icon {
    width: 44px;
    height: 44px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    color: white;
  }

  .classroom-card-header-info {
    flex-grow: 1;
    min-width: 0;
  }

  .classroom-card-header-info h4 {
    margin: 0;
    font-weight: 700;
    color: white;
    font-size: 16px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .classroom-card-header-info span {
    font-size: 11px;
    opacity: 0.9;
    display: block;
    margin-top: 2px;
  }
  
  .classroom-card-body {
    padding: 16px 20px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    background: white;
  }
  
  .classroom-card-body p {
    color: #64748b;
    font-size: 13px;
    line-height: 1.5;
    margin: 0 0 10px 0;
    max-height: 38px;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
  }
  
  .classroom-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 12px;
    font-weight: 600;
    color: #4f46e5;
  }
  
  .empty-state {
    background: #f8fafc;
    border-radius: 12px;
    padding: 60px 20px;
    text-align: center;
    border: 1px solid #e2e8f0;
  }
  
  .empty-state i {
    font-size: 48px;
    color: #94a3b8;
    margin-bottom: 20px;
  }
  
  .empty-state p {
    color: #64748b;
    margin: 5px 0;
  }
  
  .dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
  }
  
  .dashboard-tile {
    background: white;
    border-radius: 12px;
    padding: 25px;
    text-decoration: none;
    color: inherit;
    border: 1px solid #e2e8f0;
    transition: all 0.3s;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
  }
  
  .dashboard-tile:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(99, 102, 241, 0.15);
    border-color: #6366f1;
    text-decoration: none;
  }
  
  .tile-icon {
    font-size: 36px;
    margin-bottom: 12px;
  }
  
  .tile-label {
    color: #1e293b;
    font-weight: 700;
    font-size: 16px;
    margin-bottom: 5px;
  }
  
  .tile-desc {
    color: #64748b;
    font-size: 13px;
  }
</style>

<div class="hub-header">
  <h1><i class="fa fa-graduation-cap" style="margin-right: 12px;"></i> Classroom</h1>
  <ol class="breadcrumb">
    <li><a href="index.php">Home</a></li>
    <li class="active">Classroom</li>
  </ol>
</div>

<div class="join-card">
  <h3><i class="fa fa-key" style="margin-right: 10px;"></i> Join a Classroom</h3>
  <p>Enter the 6-character code from your teacher, or use an invitation link shared with you.</p>
  <form action="process_classroom.php?action=join_code" method="POST" class="join-form">
    <input type="text" name="class_code" placeholder="Enter class code" maxlength="10" required autocomplete="off">
    <button type="submit"><i class="fa fa-sign-in" style="margin-right: 8px;"></i> Join Class</button>
  </form>
</div>

<div class="classroom-section" style="margin-bottom: 35px;">
  <h3 class="section-title"><i class="fa fa-book" style="color: #4f46e5;"></i> My Classrooms</h3>

  <?php if (count($myClasses)) : ?>
    <div class="classroom-grid">
      <?php foreach ($myClasses as $class) : ?>
        <a href="index.php?q=classroom&id=<?php echo (int) $class->ClassID; ?>" class="classroom-card">
          <div class="classroom-card-header">
            <div class="classroom-card-header-icon"><i class="fa fa-graduation-cap"></i></div>
            <div class="classroom-card-header-info">
              <h4><?php echo htmlspecialchars($class->ClassName); ?></h4>
              <span><i class="fa fa-key"></i> Code: <?php echo htmlspecialchars($class->ClassCode); ?></span>
            </div>
          </div>
          <div class="classroom-card-body">
            <p>
              <?php echo !empty($class->Description) ? htmlspecialchars($class->Description) : '<em class="text-muted">No description provided.</em>'; ?>
            </p>
            <div class="classroom-card-footer">
              <span>Enter Classroom</span>
              <i class="fa fa-arrow-right"></i>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  <?php else : ?>
    <div class="empty-state">
      <i class="fa fa-inbox"></i>
      <p>You haven't joined any classrooms yet.</p>
      <p class="text-muted">Ask your teacher for a class code or invitation link to get started.</p>
    </div>
  <?php endif; ?>
</div>

<div class="classroom-section">
  <h3 class="section-title"><i class="fa fa-th-large"></i> Quick Access</h3>
  <div class="dashboard-grid">
    <a href="index.php?q=lesson" class="dashboard-tile">
      <span class="tile-icon">📖</span>
      <span class="tile-label">Lessons</span>
      <span class="tile-desc">Global lesson library</span>
    </a>
    <a href="index.php?q=exercises" class="dashboard-tile">
      <span class="tile-icon">💻</span>
      <span class="tile-label">Exercises</span>
      <span class="tile-desc">Practice quizzes</span>
    </a>
    <a href="index.php?q=download" class="dashboard-tile">
      <span class="tile-icon">📥</span>
      <span class="tile-label">Downloads</span>
      <span class="tile-desc">Study materials</span>
    </a>
    <a href="index.php?q=results" class="dashboard-tile">
      <span class="tile-icon">📊</span>
      <span class="tile-label">Results</span>
      <span class="tile-desc">Quiz scores</span>
    </a>
  </div>
</div>
