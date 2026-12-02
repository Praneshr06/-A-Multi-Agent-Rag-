<?php
ensure_student_profile_columns();

$studentId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($studentId <= 0) {
  redirect("index.php");
}

$student = new Student();
$record = $student->single_students($studentId);

if (!$record) {
  message("Student not found.", "error");
  redirect("index.php");
}

$departmentLabels = array(
  'IT' => 'Information Technology',
  'CSE' => 'Computer Science',
  'ECE' => 'Electronics & Communication',
  'EEE' => 'Electrical & Electronics',
  'MECH' => 'Mechanical',
  'CIVIL' => 'Civil',
  'Other' => 'Other'
);

$display = function ($value) {
  return ($value !== null && $value !== '') ? htmlspecialchars($value) : '—';
};

$department = !empty($record->Department)
  ? (isset($departmentLabels[$record->Department]) ? $departmentLabels[$record->Department] : $record->Department)
  : '—';
?>

<div class="row">
  <div class="col-lg-12">
    <h1 class="page-header">
      Student Profile
      <small>
        | <a href="../report/index.php?view=student-report&id=<?php echo (int) $record->StudentID; ?>" style="color: #4f46e5; font-weight: 700;"><i class="fa fa-bar-chart"></i> 360° Comprehensive Report</a>
        | <a href="index.php?view=edit&id=<?php echo (int) $record->StudentID; ?>"><i class="fa fa-pencil"></i> Edit</a>
        | <a href="index.php"><i class="fa fa-arrow-left"></i> Back</a>
        |
      </small>
    </h1>
  </div>
</div>

<div class="row">
  <div class="col-md-4">
    <div class="panel panel-default">
      <div class="panel-body text-center">
        <div style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,#4f46e5,#06b6d4);color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:2rem;font-weight:700;margin-bottom:12px;">
          <?php echo strtoupper(substr($record->Fname, 0, 1)); ?>
        </div>
        <h3 style="margin:0 0 6px;"><?php echo htmlspecialchars($record->Fname . ' ' . $record->Lname); ?></h3>
        <p class="text-muted" style="margin:0;"><?php echo $display($record->STUDUSERNAME); ?></p>
      </div>
      <ul class="list-group">
        <li class="list-group-item"><strong>Register No:</strong> <?php echo $display($record->RegisterNo); ?></li>
        <li class="list-group-item"><strong>Department:</strong> <?php echo htmlspecialchars($department); ?></li>
        <li class="list-group-item"><strong>Year:</strong> <?php echo $display($record->YearLevel); ?></li>
      </ul>
    </div>
  </div>

  <div class="col-md-8">
    <div class="panel panel-default">
      <div class="panel-heading"><strong><i class="fa fa-user"></i> Personal Information</strong></div>
      <div class="panel-body">
        <div class="row">
          <div class="col-sm-6">
            <p><strong>First Name:</strong> <?php echo $display($record->Fname); ?></p>
            <p><strong>Last Name:</strong> <?php echo $display($record->Lname); ?></p>
            <p><strong>Address:</strong> <?php echo $display($record->Address); ?></p>
          </div>
          <div class="col-sm-6">
            <p><strong>Contact Number:</strong> <?php echo $display($record->MobileNo); ?></p>
            <p><strong>Username:</strong> <?php echo $display($record->STUDUSERNAME); ?></p>
            <p><strong>Student ID:</strong> <?php echo (int) $record->StudentID; ?></p>
          </div>
        </div>
      </div>
    </div>

    <div class="panel panel-default">
      <div class="panel-heading"><strong><i class="fa fa-graduation-cap"></i> Academic Details</strong></div>
      <div class="panel-body">
        <div class="row">
          <div class="col-sm-6">
            <p><strong>Register No:</strong> <?php echo $display($record->RegisterNo); ?></p>
            <p><strong>Department:</strong> <?php echo htmlspecialchars($department); ?></p>
          </div>
          <div class="col-sm-6">
            <p><strong>Year:</strong> <?php echo $display($record->YearLevel); ?></p>
          </div>
        </div>
      </div>
    </div>

    <div class="panel panel-default">
      <div class="panel-heading"><strong><i class="fa fa-shield"></i> Feature Access &amp; Permissions</strong></div>
      <div class="panel-body">
        <div class="row">
          <div class="col-sm-6" style="margin-bottom: 12px;">
            <div style="padding: 10px 14px; border: 1px solid #e2e8f0; border-radius: 6px; display: flex; justify-content: space-between; align-items: center;">
              <div>
                <strong><i class="fa fa-wpforms" style="color:#6366f1;"></i> Form Creation:</strong>
                <div style="font-size: 12px; color: #64748b;">Peer surveys &amp; feedback forms</div>
              </div>
              <div>
                <?php if (!empty($record->CanCreateForm)): ?>
                  <a href="controller.php?action=toggle_permission&type=form&id=<?php echo (int)$record->StudentID; ?>&return=view" class="btn btn-success btn-xs" title="Click to Revoke"><i class="fa fa-check"></i> Enabled</a>
                <?php else: ?>
                  <a href="controller.php?action=toggle_permission&type=form&id=<?php echo (int)$record->StudentID; ?>&return=view" class="btn btn-default btn-xs" style="color:#b91c1c; background:#fee2e2; border-color:#fca5a5;" title="Click to Grant"><i class="fa fa-ban"></i> Disabled</a>
                <?php endif; ?>
              </div>
            </div>
          </div>
          <div class="col-sm-6" style="margin-bottom: 12px;">
            <div style="padding: 10px 14px; border: 1px solid #e2e8f0; border-radius: 6px; display: flex; justify-content: space-between; align-items: center;">
              <div>
                <strong><i class="fa fa-table" style="color:#10b981;"></i> Sheet Creation:</strong>
                <div style="font-size: 12px; color: #64748b;">Custom data sheets &amp; tables</div>
              </div>
              <div>
                <?php if (!empty($record->CanCreateSheet)): ?>
                  <a href="controller.php?action=toggle_permission&type=sheet&id=<?php echo (int)$record->StudentID; ?>&return=view" class="btn btn-success btn-xs" title="Click to Revoke"><i class="fa fa-check"></i> Enabled</a>
                <?php else: ?>
                  <a href="controller.php?action=toggle_permission&type=sheet&id=<?php echo (int)$record->StudentID; ?>&return=view" class="btn btn-default btn-xs" style="color:#b91c1c; background:#fee2e2; border-color:#fca5a5;" title="Click to Grant"><i class="fa fa-ban"></i> Disabled</a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="btn-group">
      <a href="index.php?view=edit&id=<?php echo (int) $record->StudentID; ?>" class="btn btn-primary"><i class="fa fa-pencil"></i> Edit Student</a>
      <a href="../lesson/index.php?view=createcall&student_id=<?php echo (int) $record->StudentID; ?>" class="btn btn-success"><i class="fa fa-video-camera"></i> Create Call</a>
      <a href="index.php" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back to List</a>
    </div>
  </div>
</div>
