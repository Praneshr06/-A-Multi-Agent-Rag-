<?php
$studentId = (int) $_SESSION['StudentID'];
$classId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'home';

if ($classId <= 0) {
	redirect("index.php?q=hub-classroom");
}

$class = Classroom::single($classId);
if (!$class || $class->Status !== 'Active') {
	message("Classroom not found.", "error");
	redirect("index.php?q=hub-classroom");
}

if (!Classroom::is_member($classId, $studentId)) {
	message("You must join this classroom first.", "error");
	redirect("index.php?q=hub-classroom");
}

$allowedTabs = array('home', 'announcements', 'classwork', 'lessons', 'exercises', 'video_call', 'people', 'attendance', 'results', 'ai_tutor', 'recommendations');
if (!in_array($tab, $allowedTabs, true)) {
	$tab = 'home';
}

$announcements = Classroom::announcements($classId);
$classwork = Classroom::classwork_list($classId);
$lessons = Classroom::lessons($classId);
$members = Classroom::members($classId);
$results = Classroom::student_results($classId, $studentId);

// Query classroom-wide calls
global $mydb;
ensure_calls_table();
$mydb->setQuery("SELECT * FROM calls WHERE class_id = '{$classId}' ORDER BY created_at DESC");
$subjectCalls = $mydb->loadResultList();

// Query student attendance for this classroom
ensure_sheet_tables();
$mydb->setQuery("SELECT * FROM tblattendance_summary WHERE StudentID = '{$studentId}' AND ClassID = '{$classId}' LIMIT 1");
$studentAttendanceSummary = $mydb->loadSingleResult();

$mydb->setQuery("SELECT * FROM tblattendance WHERE StudentID = '{$studentId}' AND ClassID = '{$classId}' ORDER BY AttendanceDate DESC");
$studentAttendanceLogs = $mydb->loadResultList();

$mydb->setQuery("SELECT l.LessonID, l.LessonChapter, l.LessonTitle, 
		(SELECT COUNT(*) FROM tblexercise e WHERE e.LessonID = l.LessonID) as total_items,
		(SELECT SUM(s.Score) FROM tblscore s WHERE s.LessonID = l.LessonID AND s.StudentID = '{$studentId}' AND s.Submitted = 1) as obtained_score
	FROM tbllesson l
	WHERE l.ClassID = '{$classId}'
	HAVING total_items > 0 AND obtained_score IS NOT NULL");
$classroomExerciseResults = $mydb->loadResultList();


$tabUrl = function ($name) use ($classId) {
	return 'index.php?q=classroom&id=' . $classId . '&tab=' . $name;
};
?>
<style>
  .classroom-header {
    background: linear-gradient(135deg, #4f46e5 0%, #312e81 100%);
    color: white;
    padding: 30px;
    border-radius: 16px;
    margin-bottom: 25px;
    box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.3);
    position: relative;
    overflow: hidden;
  }
  
  .classroom-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.15) 0%, transparent 60%);
    border-radius: 50%;
    pointer-events: none;
  }
  
  .classroom-header-main {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 15px;
    position: relative;
    z-index: 2;
  }
  
  .classroom-back {
    color: rgba(255, 255, 255, 0.9);
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s;
  }
  
  .classroom-back:hover {
    color: white;
  }
  
  .classroom-header h1 {
    margin: 0;
    font-size: 28px;
    font-weight: 700;
  }
  
  .classroom-desc {
    margin: 10px 0 0 0;
    opacity: 0.9;
    font-size: 14px;
    position: relative;
    z-index: 2;
  }
  
  .classroom-header-meta {
    display: flex;
    gap: 20px;
    margin-top: 15px;
    position: relative;
    z-index: 2;
  }
  
  .classroom-header-meta span {
    background: rgba(255, 255, 255, 0.15);
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    backdrop-filter: blur(4px);
  }
  
  .classroom-tabs {
    display: flex;
    list-style: none;
    padding: 6px;
    margin: 0 0 25px 0;
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    border: 1px solid #e2e8f0;
    flex-wrap: wrap;
    gap: 6px;
  }
  
  .classroom-tabs li {
    list-style: none;
    padding: 0;
    margin: 0;
  }
  
  .classroom-tabs li a {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 10px 18px;
    color: #64748b;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 13px;
    transition: all 0.2s ease;
    gap: 8px;
  }
  
  .classroom-tabs li a:hover {
    background: #f1f5f9;
    color: #1e293b;
    text-decoration: none;
  }
  
  .classroom-tabs li.active a {
    background: linear-gradient(135deg, #4f46e5 0%, #8b5cf6 100%);
    color: white;
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
  }
  
  .classroom-tab-content {
    background: white;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    border: 1px solid #e9ecef;
  }
  
  .content-card {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
    border: 1px solid #e9ecef;
  }
  
  .content-card h3 {
    color: #2c3e50;
    font-weight: 700;
    margin-bottom: 15px;
  }
  
  .announcement-item {
    background: white;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 10px;
    border-left: 4px solid #667eea;
  }
  
  .announcement-item h4 {
    color: #2c3e50;
    font-weight: 600;
    margin-bottom: 8px;
  }
  
  .classwork-item {
    background: white;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 10px;
    border-left: 4px solid #28a745;
  }
  
  .classwork-item-head {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 8px;
  }
  
  .work-type-badge {
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
  }
  
  .work-type-badge.assignment {
    background: #e3f2fd;
    color: #1976d2;
  }
  
  .work-type-badge.quiz {
    background: #fff3e0;
    color: #f57c00;
  }
  
  .work-type-badge.material {
    background: #e8f5e9;
    color: #388e3c;
  }
  
  .classwork-card {
    background: white;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 15px;
    border: 1px solid #e9ecef;
    transition: all 0.3s;
  }
  
  .classwork-card:hover {
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  }
  
  .classwork-card-head {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 12px;
  }
  
  .classwork-meta {
    display: flex;
    gap: 15px;
    margin: 10px 0;
    font-size: 13px;
    color: #6c757d;
  }
  
  .submission-status {
    background: #e8f5e9;
    border-radius: 8px;
    padding: 15px;
    margin-top: 15px;
  }
  
  .submission-status.submitted {
    background: #e8f5e9;
  }
  
  .graded-box {
    background: #fff3e0;
    border-radius: 6px;
    padding: 10px;
    margin-top: 10px;
  }
  
  .submit-form {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 15px;
    margin-top: 15px;
  }
  
  .table {
    background: white;
    border-radius: 8px;
    overflow: hidden;
  }
  
  .table thead th {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    font-weight: 600;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 12px;
    border: none;
  }
  
  .table tbody td {
    padding: 12px;
    vertical-align: middle;
    border-bottom: 1px solid #e9ecef;
  }
  
  .table tbody tr:last-child td {
    border-bottom: none;
  }
  
  .recommendation-item {
    background: white;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 15px;
    border: 1px solid #e9ecef;
    transition: all 0.3s;
  }
  
  .recommendation-item:hover {
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  }
</style>

<div class="classroom-header">
  <div class="classroom-header-main">
    <a href="index.php?q=hub-classroom" class="classroom-back"><i class="fa fa-arrow-left"></i> My Classes</a>
    <h1><i class="fa fa-graduation-cap" style="margin-right: 12px;"></i> <?php echo htmlspecialchars($class->ClassName); ?></h1>
  </div>
  <?php if (!empty($class->Description)) : ?>
    <p class="classroom-desc"><?php echo htmlspecialchars($class->Description); ?></p>
  <?php endif; ?>
  <div class="classroom-header-meta">
    <span><i class="fa fa-key" style="margin-right: 8px;"></i> <?php echo htmlspecialchars($class->ClassCode); ?></span>
    <span><i class="fa fa-users" style="margin-right: 8px;"></i> <?php echo count($members); ?> members</span>
  </div>
</div>

<ul class="classroom-tabs">
  <li class="<?php echo $tab === 'home' ? 'active' : ''; ?>"><a href="<?php echo $tabUrl('home'); ?>"><i class="fa fa-home"></i> Home</a></li>
  <li class="<?php echo $tab === 'announcements' ? 'active' : ''; ?>"><a href="<?php echo $tabUrl('announcements'); ?>"><i class="fa fa-bullhorn"></i> Announcements</a></li>
  <li class="<?php echo $tab === 'lessons' ? 'active' : ''; ?>"><a href="<?php echo $tabUrl('lessons'); ?>"><i class="fa fa-book"></i> Lessons</a></li>
  <li class="<?php echo $tab === 'exercises' ? 'active' : ''; ?>"><a href="<?php echo $tabUrl('exercises'); ?>"><i class="fa fa-pencil"></i> Exercises</a></li>
  <li class="<?php echo $tab === 'video_call' ? 'active' : ''; ?>"><a href="<?php echo $tabUrl('video_call'); ?>"><i class="fa fa-video-camera"></i> Video Call</a></li>
  <li class="<?php echo $tab === 'classwork' ? 'active' : ''; ?>"><a href="<?php echo $tabUrl('classwork'); ?>"><i class="fa fa-tasks"></i> Classwork</a></li>
  <li class="<?php echo $tab === 'people' ? 'active' : ''; ?>"><a href="<?php echo $tabUrl('people'); ?>"><i class="fa fa-users"></i> People</a></li>
  <li class="<?php echo $tab === 'attendance' ? 'active' : ''; ?>"><a href="<?php echo $tabUrl('attendance'); ?>"><i class="fa fa-calendar-check-o"></i> Attendance</a></li>
  <li class="<?php echo $tab === 'results' ? 'active' : ''; ?>"><a href="<?php echo $tabUrl('results'); ?>"><i class="fa fa-bar-chart"></i> Results</a></li>
  <li class="<?php echo $tab === 'ai_tutor' ? 'active' : ''; ?>"><a href="<?php echo $tabUrl('ai_tutor'); ?>"><i class="fa fa-robot"></i> AI Tutor</a></li>
  <li class="<?php echo $tab === 'recommendations' ? 'active' : ''; ?>"><a href="<?php echo $tabUrl('recommendations'); ?>"><i class="fa fa-lightbulb-o"></i> Recommendations</a></li>
</ul>

<div class="classroom-tab-content">

<?php if ($tab === 'home') : ?>
  <div class="content-card">
    <h3><i class="fa fa-bullhorn"></i> Recent Announcements</h3>
    <?php if (count($announcements)) : ?>
      <?php foreach (array_slice($announcements, 0, 3) as $item) : ?>
        <div class="announcement-item">
          <h4><?php echo htmlspecialchars($item->Title); ?></h4>
          <p><?php echo nl2br(htmlspecialchars($item->Content)); ?></p>
          <small class="text-muted"><?php echo date('M d, Y h:i A', strtotime($item->CreatedAt)); ?></small>
        </div>
      <?php endforeach; ?>
      <?php if (count($announcements) > 3) : ?>
        <a href="<?php echo $tabUrl('announcements'); ?>" class="btn btn-default btn-sm">View all announcements</a>
      <?php endif; ?>
    <?php else : ?>
      <p class="text-muted">No announcements yet.</p>
    <?php endif; ?>
  </div>

  <div class="content-card">
    <h3><i class="fa fa-tasks"></i> Upcoming Classwork</h3>
    <?php
    $upcoming = array_filter($classwork, function ($w) {
      return $w->WorkType !== 'material';
    });
    ?>
    <?php if (count($upcoming)) : ?>
      <?php foreach (array_slice($upcoming, 0, 5) as $work) :
        $submission = Classroom::student_submission($work->ClassworkID, $studentId);
      ?>
        <div class="classwork-item">
          <div class="classwork-item-head">
            <span class="work-type-badge work-type-<?php echo htmlspecialchars($work->WorkType); ?>">
              <?php echo Classroom::work_type_label($work->WorkType); ?>
            </span>
            <strong><?php echo htmlspecialchars($work->Title); ?></strong>
          </div>
          <?php if (!empty($work->DueDate)) : ?>
            <small class="text-muted">Due: <?php echo date('M d, Y h:i A', strtotime($work->DueDate)); ?></small>
          <?php endif; ?>
          <?php if ($submission) : ?>
            <span class="label label-success">Submitted</span>
          <?php else : ?>
            <span class="label label-warning">Pending</span>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
      <a href="<?php echo $tabUrl('classwork'); ?>" class="btn btn-default btn-sm">View all classwork</a>
    <?php else : ?>
      <p class="text-muted">No assignments or quizzes posted yet.</p>
    <?php endif; ?>
  </div>

<?php elseif ($tab === 'exercises') : ?>
  <div class="content-card">
    <h3><i class="fa fa-pencil"></i> Subject Exercises</h3>
    <div class="table-responsive">
      <table class="table table-bordered table-striped table-hover">
        <thead>
          <tr>
            <th width="5%">#</th>
            <th>Chapter</th>
            <th>Title</th>
            <th width="15%">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $mydb->setQuery("SELECT DISTINCT l.* FROM tbllesson l INNER JOIN tblexercise e ON l.LessonID = e.LessonID WHERE l.ClassID = '{$classId}' ORDER BY l.LessonID DESC");
          $classLessons = $mydb->loadResultList();
          if (count($classLessons) > 0) :
            foreach ($classLessons as $index => $result) :
          ?>
              <tr>
                <td align="center"><?php echo $index + 1; ?></td>
                <td><?php echo htmlspecialchars($result->LessonChapter); ?></td>
                <td><?php echo htmlspecialchars($result->LessonTitle); ?></td>
                <td align="center">
                  <a href="index.php?q=question&id=<?php echo $result->LessonID; ?>" class="btn btn-xs btn-info">
                    <i class="fa fa-pencil"></i> Start Quiz
                  </a>
                </td>
              </tr>
          <?php
            endforeach;
          else :
          ?>
            <tr>
              <td colspan="4" align="center" class="text-muted">No exercises available for this subject.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

<?php elseif ($tab === 'lessons') : ?>
  <div class="content-card">
    <h3><i class="fa fa-book"></i> Lessons</h3>
    <?php if (count($lessons)) : ?>
      <div class="table-responsive">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>Chapter</th>
              <th>Title</th>
              <th>Type</th>
              <th>Video Call</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($lessons as $lesson) : ?>
              <tr>
                <td><?php echo htmlspecialchars($lesson->LessonChapter); ?></td>
                <td><?php echo htmlspecialchars($lesson->LessonTitle); ?></td>
                <td>
                  <?php if ($lesson->Category == 'Video') : ?>
                    <span class="label label-info"><i class="fa fa-play-circle"></i> Video</span>
                  <?php else : ?>
                    <span class="label label-success"><i class="fa fa-file-pdf-o"></i> PDF</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?php if (!empty($lesson->MeetingLink)) : ?>
                    <a href="<?php echo htmlspecialchars($lesson->MeetingLink); ?>" target="_blank" class="btn btn-info btn-xs" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                      <i class="fa fa-video-camera"></i> Join Call
                    </a>
                    <?php if (!empty($lesson->MeetingTime)) : ?>
                      <small class="text-muted" style="display: block; margin-top: 5px;">
                        <i class="fa fa-clock-o"></i> <?php echo date('M d, Y h:i A', strtotime($lesson->MeetingTime)); ?>
                      </small>
                    <?php endif; ?>
                  <?php else : ?>
                    <span class="text-muted" style="font-size: 12px;">No call scheduled</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?php if ($lesson->Category == 'Video') : ?>
                    <a href="index.php?q=playvideo&id=<?php echo $lesson->LessonID; ?>" class="btn btn-primary btn-xs">
                      <i class="fa fa-play"></i> Watch
                    </a>
                  <?php else : ?>
                    <a href="index.php?q=viewpdf&id=<?php echo $lesson->LessonID; ?>" class="btn btn-primary btn-xs">
                      <i class="fa fa-eye"></i> View
                    </a>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else : ?>
      <p class="text-muted">No lessons posted yet. Check back later.</p>
    <?php endif; ?>
  </div>

<?php elseif ($tab === 'announcements') : ?>
  <div class="content-card">
    <h3><i class="fa fa-bullhorn"></i> Announcements</h3>
    <?php if (count($announcements)) : ?>
      <?php foreach ($announcements as $item) : ?>
        <div class="announcement-item">
          <h4><?php echo htmlspecialchars($item->Title); ?></h4>
          <p><?php echo nl2br(htmlspecialchars($item->Content)); ?></p>
          <small class="text-muted"><?php echo date('M d, Y h:i A', strtotime($item->CreatedAt)); ?></small>
        </div>
      <?php endforeach; ?>
    <?php else : ?>
      <p class="text-muted">No announcements yet. Check back later.</p>
    <?php endif; ?>
  </div>

<?php elseif ($tab === 'classwork') : ?>
  <div class="content-card">
    <h3><i class="fa fa-tasks"></i> Classwork</h3>
    <?php if (count($classwork)) : ?>
      <?php foreach ($classwork as $work) :
        $submission = Classroom::student_submission($work->ClassworkID, $studentId);
        $isMaterial = ($work->WorkType === 'material');
      ?>
        <div class="classwork-card">
          <div class="classwork-card-head">
            <span class="work-type-badge work-type-<?php echo htmlspecialchars($work->WorkType); ?>">
              <?php echo Classroom::work_type_label($work->WorkType); ?>
            </span>
            <h4><?php echo htmlspecialchars($work->Title); ?></h4>
          </div>
          <?php if (!empty($work->Description)) : ?>
            <p><?php echo nl2br(htmlspecialchars($work->Description)); ?></p>
          <?php endif; ?>
          <div class="classwork-meta">
            <?php if (!empty($work->DueDate)) : ?>
              <span><i class="fa fa-clock-o"></i> Due: <?php echo date('M d, Y h:i A', strtotime($work->DueDate)); ?></span>
            <?php endif; ?>
            <?php if (!$isMaterial) : ?>
              <span><i class="fa fa-star"></i> Max marks: <?php echo (float) $work->MaxMarks; ?></span>
            <?php endif; ?>
            <?php if (!empty($work->AttachmentPath)) : ?>
              <a href="<?php echo web_root . htmlspecialchars($work->AttachmentPath); ?>" target="_blank" class="btn btn-info btn-xs">
                <i class="fa fa-download"></i> Download Material
              </a>
            <?php endif; ?>
          </div>

          <?php if ($isMaterial) : ?>
            <p class="text-muted"><i class="fa fa-book"></i> Study material — no submission required.</p>
          <?php elseif ($submission) : ?>
            <div class="submission-status submitted">
              <strong><i class="fa fa-check-circle"></i> Submitted</strong>
              <p><?php echo nl2br(htmlspecialchars($submission->Content)); ?></p>
              <?php if (!empty($submission->FilePath)) : ?>
                <a href="<?php echo web_root . htmlspecialchars($submission->FilePath); ?>" target="_blank"><i class="fa fa-paperclip"></i> View uploaded file</a>
              <?php endif; ?>
              <small class="text-muted">Submitted: <?php echo date('M d, Y h:i A', strtotime($submission->SubmittedAt)); ?></small>
              <?php if ($submission->Status === 'graded') : ?>
                <div class="graded-box">
                  <strong>Marks: <?php echo (float) $submission->Marks; ?> / <?php echo (float) $work->MaxMarks; ?></strong>
                  <?php if (!empty($submission->Feedback)) : ?>
                    <p><em>Feedback:</em> <?php echo nl2br(htmlspecialchars($submission->Feedback)); ?></p>
                  <?php endif; ?>
                </div>
              <?php endif; ?>
            </div>
          <?php else : ?>
            <form action="process_classroom.php?action=submit" method="POST" enctype="multipart/form-data" class="submit-form">
              <input type="hidden" name="work_id" value="<?php echo (int) $work->ClassworkID; ?>">
              <input type="hidden" name="class_id" value="<?php echo (int) $classId; ?>">
              <div class="form-group">
                <label>Your response</label>
                <textarea name="content" class="form-control" rows="4" placeholder="Type your answer or notes here..."></textarea>
              </div>
              <div class="form-group">
                <label>Upload file (optional)</label>
                <input type="file" name="submission_file" class="form-control">
              </div>
              <button type="submit" class="btn btn-primary"><i class="fa fa-upload"></i> Submit</button>
            </form>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php else : ?>
      <p class="text-muted">No classwork posted yet.</p>
    <?php endif; ?>
  </div>

<?php elseif ($tab === 'video_call') : ?>
  <div class="content-card">
    <h3><i class="fa fa-video-camera"></i> Virtual Class / Live Video Calls</h3>
    <p class="text-muted">Join the live video call sessions scheduled for this subject.</p>
    
    <?php
    $hasMeetings = false;
    foreach ($lessons as $lesson) {
      if (!empty($lesson->MeetingLink)) {
        $hasMeetings = true;
        break;
      }
    }
    if (count($subjectCalls) > 0) {
      $hasMeetings = true;
    }
    ?>
    
    <?php if ($hasMeetings) : ?>
      <?php if (count($subjectCalls) > 0) : ?>
        <h4 style="margin-top: 0; margin-bottom: 15px; font-weight: 700; color: #475569;"><i class="fa fa-calendar-check-o"></i> Subject Live Sessions</h4>
        <div class="row" style="margin-bottom: 20px;">
          <?php foreach ($subjectCalls as $call) : ?>
            <div class="col-md-6" style="margin-bottom: 20px;">
              <div class="content-card" style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); height: 100%; display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                  <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                    <span class="label label-success" style="font-size: 11px; padding: 4px 10px; border-radius: 12px; font-weight: 600; text-transform: uppercase;">
                      Class Meet
                    </span>
                    <?php if (!empty($call->scheduled_at)) : ?>
                      <span style="font-size: 12px; color: #64748b; font-weight: 500;">
                        <i class="fa fa-calendar" style="margin-right: 5px;"></i>
                        <?php echo date('M d, Y h:i A', strtotime($call->scheduled_at)); ?>
                      </span>
                    <?php endif; ?>
                  </div>
                  <h4 style="margin: 0 0 10px 0; font-weight: 700; color: #1e293b; font-size: 16px;">
                    <?php echo htmlspecialchars($call->title); ?>
                  </h4>
                  <p style="color: #64748b; font-size: 13px; margin: 0 0 20px 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                    Live class session for this subject. Click join below to connect.
                  </p>
                </div>
                <a href="<?php echo htmlspecialchars($call->description); ?>" target="_blank" class="btn btn-primary btn-block" style="font-weight: 600; padding: 10px; border-radius: 8px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none;">
                  <i class="fa fa-video-camera" style="margin-right: 8px;"></i> Join Call
                </a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php
      $lessonMeetings = array_filter($lessons, function($l) { return !empty($l->MeetingLink); });
      if (count($lessonMeetings) > 0) :
      ?>
        <h4 style="margin-top: 20px; margin-bottom: 15px; font-weight: 700; color: #475569;"><i class="fa fa-book"></i> Chapter Video Calls</h4>
        <div class="row">
          <?php foreach ($lessonMeetings as $lesson) : ?>
            <div class="col-md-6" style="margin-bottom: 20px;">
              <div class="content-card" style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); height: 100%; display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                  <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                    <span class="label label-info" style="font-size: 11px; padding: 4px 10px; border-radius: 12px; font-weight: 600; text-transform: uppercase;">
                      <?php echo htmlspecialchars($lesson->LessonChapter); ?>
                    </span>
                    <?php if (!empty($lesson->MeetingTime)) : ?>
                      <span style="font-size: 12px; color: #64748b; font-weight: 500;">
                        <i class="fa fa-calendar" style="margin-right: 5px;"></i>
                        <?php echo date('M d, Y h:i A', strtotime($lesson->MeetingTime)); ?>
                      </span>
                    <?php endif; ?>
                  </div>
                  <h4 style="margin: 0 0 10px 0; font-weight: 700; color: #1e293b; font-size: 16px;">
                    <?php echo htmlspecialchars($lesson->LessonTitle); ?>
                  </h4>
                  <p style="color: #64748b; font-size: 13px; margin: 0 0 20px 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                    Live class session for this chapter. Click join below to connect.
                  </p>
                </div>
                <a href="<?php echo htmlspecialchars($lesson->MeetingLink); ?>" target="_blank" class="btn btn-primary btn-block" style="font-weight: 600; padding: 10px; border-radius: 8px;">
                  <i class="fa fa-video-camera" style="margin-right: 8px;"></i> Join Class
                </a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    <?php else : ?>
      <div style="text-align: center; padding: 40px 20px;">
        <div style="font-size: 48px; margin-bottom: 15px;">🎥</div>
        <h4 style="margin: 0 0 8px 0; font-weight: 600;">No Active Live Classes</h4>
        <p class="text-muted" style="margin-bottom: 0;">There are no video call links scheduled for this subject at the moment. Please check back later.</p>
      </div>
    <?php endif; ?>
  </div>

<?php elseif ($tab === 'people') : ?>
  <div class="content-card">
    <h3><i class="fa fa-users"></i> People (<?php echo count($members); ?>)</h3>
    <table class="table table-bordered table-hover">
      <thead>
        <tr>
          <th>Name</th>
          <th>Register No</th>
          <th>Department</th>
          <th>Year</th>
          <th>Joined</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($members as $member) : ?>
          <tr>
            <td><?php echo htmlspecialchars($member->Fname . ' ' . $member->Lname); ?></td>
            <td><?php echo htmlspecialchars(!empty($member->RegisterNo) ? $member->RegisterNo : '—'); ?></td>
            <td><?php echo htmlspecialchars(!empty($member->Department) ? $member->Department : '—'); ?></td>
            <td><?php echo htmlspecialchars(!empty($member->YearLevel) ? $member->YearLevel : '—'); ?></td>
            <td><?php echo date('M d, Y', strtotime($member->JoinedAt)); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

<?php elseif ($tab === 'attendance') : ?>
  <div class="content-card">
    <h3><i class="fa fa-calendar-check-o"></i> My Attendance</h3>
    <p class="text-muted">Track your attendance records and statistics for this subject.</p>
    
    <?php if ($studentAttendanceSummary) : ?>
      <div class="row" style="margin-bottom: 30px;">
        <div class="col-md-3">
          <div class="content-card" style="text-align: center; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px;">
            <h4 style="color: #64748b; font-size: 13px; font-weight: 600; text-transform: uppercase; margin-top: 0;">Attendance Rate</h4>
            <div style="font-size: 32px; font-weight: 700; color: <?php echo $studentAttendanceSummary->AttendancePercentage >= 75 ? '#10b981' : ($studentAttendanceSummary->AttendancePercentage >= 50 ? '#f59e0b' : '#ef4444'); ?>">
              <?php echo number_format($studentAttendanceSummary->AttendancePercentage, 1); ?>%
            </div>
            <div style="margin-top: 5px;">
              <?php if ($studentAttendanceSummary->AttendancePercentage >= 75) : ?>
                <span class="label label-success">Good</span>
              <?php elseif ($studentAttendanceSummary->AttendancePercentage >= 50) : ?>
                <span class="label label-warning">Warning</span>
              <?php else : ?>
                <span class="label label-danger">Critical</span>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <div class="col-md-9">
          <div class="row">
            <div class="col-xs-3" style="text-align: center;">
              <div style="font-size: 24px; font-weight: 700; color: #1e293b;"><?php echo $studentAttendanceSummary->TotalDays; ?></div>
              <small class="text-muted">Total Classes</small>
            </div>
            <div class="col-xs-3" style="text-align: center;">
              <div style="font-size: 24px; font-weight: 700; color: #10b981;"><?php echo $studentAttendanceSummary->PresentDays; ?></div>
              <small class="text-muted" style="color: #10b981;">Present</small>
            </div>
            <div class="col-xs-3" style="text-align: center;">
              <div style="font-size: 24px; font-weight: 700; color: #ef4444;"><?php echo $studentAttendanceSummary->AbsentDays; ?></div>
              <small class="text-muted" style="color: #ef4444;">Absent</small>
            </div>
            <div class="col-xs-3" style="text-align: center;">
              <div style="font-size: 24px; font-weight: 700; color: #f59e0b;"><?php echo $studentAttendanceSummary->LateDays; ?></div>
              <small class="text-muted" style="color: #f59e0b;">Late / Excused</small>
            </div>
          </div>
          <div class="progress" style="height: 12px; margin-top: 20px; border-radius: 6px;">
            <div class="progress-bar progress-bar-success" role="progressbar" style="width: <?php echo $studentAttendanceSummary->AttendancePercentage; ?>%"></div>
          </div>
        </div>
      </div>
    <?php endif; ?>
    
    <h4><i class="fa fa-list"></i> Detailed History</h4>
    <?php if (count($studentAttendanceLogs) > 0) : ?>
      <div class="table-responsive">
        <table class="table table-striped table-bordered table-hover">
          <thead>
            <tr>
              <th>Date</th>
              <th>Status</th>
              <th>Notes</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($studentAttendanceLogs as $log) : ?>
              <tr>
                <td><strong><?php echo date('M d, Y', strtotime($log->AttendanceDate)); ?></strong></td>
                <td>
                  <?php if (strtolower($log->Status) === 'present') : ?>
                    <span class="label label-success"><i class="fa fa-check"></i> Present</span>
                  <?php elseif (strtolower($log->Status) === 'absent') : ?>
                    <span class="label label-danger"><i class="fa fa-times"></i> Absent</span>
                  <?php elseif (strtolower($log->Status) === 'late') : ?>
                    <span class="label label-warning"><i class="fa fa-clock-o"></i> Late</span>
                  <?php else : ?>
                    <span class="label label-info"><i class="fa fa-info-circle"></i> Excused</span>
                  <?php endif; ?>
                </td>
                <td style="color: #64748b;"><?php echo !empty($log->Notes) ? htmlspecialchars($log->Notes) : '—'; ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else : ?>
      <p class="text-muted">No attendance logs found for this classroom yet.</p>
    <?php endif; ?>
  </div>

<?php elseif ($tab === 'results') : ?>
  <div class="content-card">
    <h3 style="margin-top: 0; margin-bottom: 20px; font-weight: 700; color: #2c3e50;"><i class="fa fa-bar-chart"></i> My Classroom Results</h3>
    
    <h4 style="font-weight: 700; color: #475569; margin-bottom: 15px;"><i class="fa fa-tasks"></i> Assignments &amp; Quizzes</h4>
    <?php if (count($results)) : ?>
      <div class="table-responsive" style="margin-bottom: 30px;">
        <table class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>Title</th>
              <th>Type</th>
              <th>Max Marks</th>
              <th>Your Marks</th>
              <th>Status</th>
              <th>Feedback</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($results as $row) : ?>
              <tr>
                <td><?php echo htmlspecialchars($row->Title); ?></td>
                <td><?php echo Classroom::work_type_label($row->WorkType); ?></td>
                <td><?php echo (float) $row->MaxMarks; ?></td>
                <td>
                  <?php if ($row->Status === 'graded') : ?>
                    <strong><?php echo (float) $row->Marks; ?></strong>
                  <?php elseif ($row->Status === 'submitted') : ?>
                    <span class="text-muted">Awaiting grading</span>
                  <?php else : ?>
                    <span class="text-muted">Not submitted</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?php if ($row->Status === 'graded') : ?>
                    <span class="label label-success">Graded</span>
                  <?php elseif ($row->Status === 'submitted') : ?>
                    <span class="label label-info">Submitted</span>
                  <?php else : ?>
                    <span class="label label-default">Pending</span>
                  <?php endif; ?>
                </td>
                <td><?php echo !empty($row->Feedback) ? nl2br(htmlspecialchars($row->Feedback)) : '—'; ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else : ?>
      <p class="text-muted" style="margin-bottom: 30px;">No graded assignment or classroom quiz results yet.</p>
    <?php endif; ?>

    <h4 style="font-weight: 700; color: #475569; margin-bottom: 15px;"><i class="fa fa-pencil"></i> Lesson Exercises &amp; Chapter Quizzes</h4>
    <?php if (count($classroomExerciseResults) > 0) : ?>
      <div class="table-responsive">
        <table class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>Chapter</th>
              <th>Lesson Title</th>
              <th>Total Questions</th>
              <th>Your Score</th>
              <th>Percentage</th>
              <th width="15%" style="text-align: center;">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($classroomExerciseResults as $row) : ?>
              <?php 
                $pct = $row->total_items > 0 ? round(($row->obtained_score / $row->total_items) * 100) : 0;
              ?>
              <tr>
                <td><?php echo htmlspecialchars($row->LessonChapter); ?></td>
                <td><?php echo htmlspecialchars($row->LessonTitle); ?></td>
                <td><?php echo (int) $row->total_items; ?></td>
                <td><strong><?php echo (int) $row->obtained_score; ?></strong> / <?php echo (int) $row->total_items; ?></td>
                <td>
                  <span class="label <?php echo $pct >= 75 ? 'label-success' : ($pct >= 50 ? 'label-warning' : 'label-danger'); ?>">
                    <?php echo $pct; ?>%
                  </span>
                </td>
                <td align="center">
                  <a href="index.php?q=quizresult&id=<?php echo $row->LessonID; ?>" class="btn btn-xs btn-info">
                    <i class="fa fa-search"></i> Review
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else : ?>
      <p class="text-muted">No completed lesson exercises or chapter quiz scores yet. Start an exercise in the Exercises tab.</p>
    <?php endif; ?>
  </div>

<?php elseif ($tab === 'ai_tutor') : ?>
  <?php
  global $mydb;
  $mydb->setQuery("SELECT * FROM tblaitutor WHERE StudentID = '{$studentId}' AND ClassID = '{$classId}' ORDER BY CreatedAt ASC LIMIT 50");
  $tutorChats = $mydb->loadResultList() ?: array();
  ?>
  <div class="content-card">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; border-bottom: 1px solid #e2e8f0; padding-bottom: 12px; margin-bottom: 15px;">
      <div>
        <h3 style="margin: 0; font-weight: 800; color: #1e293b;">
          <i class="fa fa-robot" style="color: #6366f1;"></i> RAG AI Course Tutor
        </h3>
        <p class="text-muted" style="margin: 4px 0 0 0; font-size: 13px;">
          Ask questions about lessons, assignments, or concepts. Responses are augmented with your classroom curriculum.
        </p>
      </div>
      <a href="index.php?q=ai_tutor&class_id=<?php echo $classId; ?>" class="btn btn-default btn-xs" style="font-weight: 600;">
        <i class="fa fa-expand"></i> Open Full AI Tutor Hub
      </a>
    </div>

    <!-- Suggested Query Pills -->
    <div style="margin-bottom: 12px; display: flex; gap: 6px; flex-wrap: wrap; align-items: center;">
      <span style="font-size: 12px; font-weight: 700; color: #64748b;"><i class="fa fa-lightbulb-o"></i> Suggested:</span>
      <button type="button" class="btn btn-default btn-xs" onclick="fillTutorPrompt('Explain the core lessons in this classroom')" style="border-radius: 20px; font-size: 11px;">📖 Explain Lessons</button>
      <button type="button" class="btn btn-default btn-xs" onclick="fillTutorPrompt('What assignments or homework are due?')" style="border-radius: 20px; font-size: 11px;">📝 Assignments Due</button>
      <button type="button" class="btn btn-default btn-xs" onclick="fillTutorPrompt('Explain OOP Inheritance and Polymorphism in Java')" style="border-radius: 20px; font-size: 11px;">☕ Java OOP</button>
      <button type="button" class="btn btn-default btn-xs" onclick="fillTutorPrompt('Explain 1NF, 2NF and 3NF database normalization')" style="border-radius: 20px; font-size: 11px;">🗄️ SQL 3NF</button>
      <button type="button" class="btn btn-default btn-xs" onclick="fillTutorPrompt('Explain Deadlocks and how to prevent them in Operating Systems')" style="border-radius: 20px; font-size: 11px;">⚙️ OS Deadlocks</button>
    </div>
    
    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px;">
      <div id="tutorChat" style="height: 380px; overflow-y: auto; margin-bottom: 15px; padding: 15px; background: white; border-radius: 8px; border: 1px solid #e2e8f0;">
        <?php if (count($tutorChats) > 0) : ?>
          <?php foreach ($tutorChats as $tc) : ?>
            <div style="text-align: right; margin: 10px 0;">
              <span style="background: #4f46e5; color: white; padding: 10px 15px; border-radius: 14px 14px 2px 14px; display: inline-block; max-width: 75%; text-align: left; font-size: 13.5px;">
                <?php echo htmlspecialchars($tc->Message); ?>
              </span>
            </div>
            <div style="text-align: left; margin: 10px 0;">
              <div style="background: #f8fafc; border: 1px solid #e2e8f0; color: #1e293b; padding: 14px 16px; border-radius: 14px 14px 14px 2px; display: inline-block; max-width: 90%; text-align: left; font-size: 13.5px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
                <div style="display: flex; align-items: center; gap: 6px; font-weight: 700; color: #4f46e5; margin-bottom: 8px; font-size: 12px;">
                  <i class="fa fa-robot"></i> AI Tutor (RAG Engine)
                </div>
                <?php echo $tc->Response; ?>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else : ?>
          <div id="tutorEmptyState" style="text-align: center; color: #94a3b8; padding: 40px 20px;">
            <div style="width: 56px; height: 56px; border-radius: 50%; background: #e0e7ff; color: #4338ca; display: inline-flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 12px;">
              <i class="fa fa-robot"></i>
            </div>
            <h4 style="color: #1e293b; font-weight: 700; margin: 0 0 6px 0;">RAG AI Course Tutor is Ready</h4>
            <p style="max-width: 420px; margin: 0 auto; font-size: 13px;">Ask any question about this course or general curriculum topics. The tutor retrieves relevant lessons, classwork, and curriculum knowledge to answer.</p>
          </div>
        <?php endif; ?>
      </div>
      
      <form onsubmit="sendTutorMessage(event)" id="tutorForm">
        <div style="display: flex; gap: 10px;">
          <input type="text" id="tutorMessage" class="form-control" placeholder="Ask a question about this course or subject..." required autocomplete="off" style="border-radius: 8px; padding: 10px 14px;">
          <button type="submit" id="tutorSendBtn" class="btn btn-primary" style="font-weight: 700; border-radius: 8px; padding: 0 20px; background: linear-gradient(135deg, #4f46e5, #7c3aed); border: none;">
            <i class="fa fa-paper-plane"></i> Send
          </button>
        </div>
      </form>
    </div>
  </div>

<?php elseif ($tab === 'recommendations') : ?>
  <?php
  global $mydb;
  $mydb->setQuery("SELECT * FROM tblrecommendation WHERE StudentID = '{$studentId}' AND (ClassID = '{$classId}' OR ClassID IS NULL) AND IsCompleted = 0 ORDER BY Priority DESC, CreatedAt DESC");
  $recommendations = $mydb->loadResultList();
  ?>
  <div class="content-card">
    <h3><i class="fa fa-lightbulb-o"></i> Personalized Recommendations</h3>
    <p class="text-muted">Based on your performance and activity, here are personalized recommendations to help you succeed.</p>
    
    <?php if (count($recommendations)) : ?>
      <?php foreach ($recommendations as $rec) : ?>
        <div class="recommendation-item" style="background: #f9f9f9; border-left: 4px solid <?php echo $rec->Priority == 'high' ? '#d9534f' : ($rec->Priority == 'medium' ? '#f0ad4e' : '#5bc0de'); ?>; padding: 15px; margin-bottom: 15px; border-radius: 4px;">
          <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
              <h4 style="margin: 0 0 5px 0;">
                <i class="fa fa-<?php echo $rec->Type == 'study' ? 'book' : ($rec->Type == 'practice' ? 'pencil' : 'star'); ?>"></i>
                <?php echo htmlspecialchars($rec->Title); ?>
              </h4>
              <span class="label label-<?php echo $rec->Priority == 'high' ? 'danger' : ($rec->Priority == 'medium' ? 'warning' : 'info'); ?>">
                <?php echo ucfirst($rec->Priority); ?> Priority
              </span>
            </div>
            <button class="btn btn-success btn-xs" onclick="markRecommendationComplete(<?php echo $rec->RecommendationID; ?>)">
              <i class="fa fa-check"></i> Complete
            </button>
          </div>
          <p style="margin: 10px 0;"><?php echo nl2br(htmlspecialchars($rec->Content)); ?></p>
          <small class="text-muted">Added: <?php echo date('M d, Y', strtotime($rec->CreatedAt)); ?></small>
        </div>
      <?php endforeach; ?>
    <?php else : ?>
      <div class="alert alert-info" style="margin-top: 15px;">
        <i class="fa fa-info-circle"></i> No recommendations at the moment. Keep completing assignments and lessons to receive personalized suggestions!
      </div>
    <?php endif; ?>
  </div>
<?php endif; ?>

</div>

<script>
function fillTutorPrompt(text) {
  const input = document.getElementById('tutorMessage');
  if (input) {
    input.value = text;
    input.focus();
  }
}

function sendTutorMessage(event) {
  event.preventDefault();
  
  const messageInput = document.getElementById('tutorMessage');
  const chatDiv = document.getElementById('tutorChat');
  const sendBtn = document.getElementById('tutorSendBtn');
  const emptyState = document.getElementById('tutorEmptyState');
  const message = messageInput.value.trim();
  
  if (!message) return;
  if (emptyState) emptyState.remove();
  
  // Add user message
  const userMsg = document.createElement('div');
  userMsg.style.cssText = 'text-align: right; margin: 12px 0;';
  userMsg.innerHTML = '<span style="background: #4f46e5; color: white; padding: 10px 15px; border-radius: 14px 14px 2px 14px; display: inline-block; max-width: 75%; text-align: left; font-size: 13.5px; box-shadow: 0 1px 2px rgba(0,0,0,0.08);">' + 
    $('<div>').text(message).html() + '</span>';
  chatDiv.appendChild(userMsg);
  
  messageInput.value = '';
  chatDiv.scrollTop = chatDiv.scrollHeight;

  // Add Loading indicator
  const loadingId = 'loading_' + Date.now();
  const loadingMsg = document.createElement('div');
  loadingMsg.id = loadingId;
  loadingMsg.style.cssText = 'text-align: left; margin: 12px 0;';
  loadingMsg.innerHTML = '<div style="background: #f1f5f9; border: 1px solid #e2e8f0; color: #64748b; padding: 12px 16px; border-radius: 14px 14px 14px 2px; display: inline-block; font-size: 13px;">' +
    '<i class="fa fa-spinner fa-spin" style="color: #4f46e5;"></i> Retrieving course knowledge & generating response...</div>';
  chatDiv.appendChild(loadingMsg);
  chatDiv.scrollTop = chatDiv.scrollHeight;

  if (sendBtn) sendBtn.disabled = true;
  
  // Send to server
  const formData = new FormData();
  formData.append('message', message);
  formData.append('class_id', '<?php echo $classId; ?>');
  
  fetch('process_classroom.php?action=ai_tutor', {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    const loadingElem = document.getElementById(loadingId);
    if (loadingElem) loadingElem.remove();
    if (sendBtn) sendBtn.disabled = false;

    if (data.success) {
      const aiMsg = document.createElement('div');
      aiMsg.style.cssText = 'text-align: left; margin: 12px 0;';
      aiMsg.innerHTML = '<div style="background: #f8fafc; border: 1px solid #e2e8f0; color: #1e293b; padding: 14px 16px; border-radius: 14px 14px 14px 2px; display: inline-block; max-width: 90%; text-align: left; font-size: 13.5px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">' + 
        '<div style="display: flex; align-items: center; gap: 6px; font-weight: 700; color: #4f46e5; margin-bottom: 8px; font-size: 12px;">' +
        '<i class="fa fa-robot"></i> AI Tutor (RAG Engine)' +
        '</div>' +
        data.response + '</div>';
      chatDiv.appendChild(aiMsg);
      chatDiv.scrollTop = chatDiv.scrollHeight;
    } else {
      const errMsg = document.createElement('div');
      errMsg.style.cssText = 'text-align: left; margin: 12px 0;';
      errMsg.innerHTML = '<span style="background: #fee2e2; color: #b91c1c; padding: 10px 15px; border-radius: 14px; display: inline-block; font-size: 13px;">' +
        '<i class="fa fa-exclamation-triangle"></i> ' + (data.message || 'Unable to generate response. Please try again.') + '</span>';
      chatDiv.appendChild(errMsg);
      chatDiv.scrollTop = chatDiv.scrollHeight;
    }
  })
  .catch(error => {
    const loadingElem = document.getElementById(loadingId);
    if (loadingElem) loadingElem.remove();
    if (sendBtn) sendBtn.disabled = false;
    console.error('Error:', error);
  });
}

function markRecommendationComplete(recId) {
  if (confirm('Mark this recommendation as complete?')) {
    const formData = new FormData();
    formData.append('mark_complete', '1');
    formData.append('recommendation_id', recId);
    
    fetch('process_classroom.php?action=mark_recommendation', {
      method: 'POST',
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        location.reload();
      }
    })
    .catch(error => {
      console.error('Error:', error);
    });
  }
}
</script>
