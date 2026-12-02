<?php
ensure_form_tables();
$studentId = (int) $_SESSION['StudentID'];
$categoryFilter = isset($formCategory) && $formCategory !== '' ? $formCategory : '';
$pageTitle = isset($formPageTitle) ? $formPageTitle : 'Student Forms';

$categorySql = '';
if ($categoryFilter !== '') {
    $escapedCategory = $mydb->escape_value($categoryFilter);
    $categorySql = " AND f.FormCategory = '{$escapedCategory}'";
}

// 1. Query Assigned Forms (Created by admin/teachers)
$mydb->setQuery("SELECT f.*,
    (SELECT COUNT(*) FROM tblformfield ff WHERE ff.FormID = f.FormID) AS FieldCount,
    (SELECT SubmissionID FROM tblformsubmission fs WHERE fs.FormID = f.FormID AND fs.StudentID = {$studentId} LIMIT 1) AS SubmissionID
    FROM tblform f
    WHERE f.Status = 'Active' AND f.CreatedBy >= 0{$categorySql}
    ORDER BY f.FormID DESC");
$assignedForms = $mydb->loadResultList();

// 2. Query Peer Surveys (Created by fellow students)
$mydb->setQuery("SELECT f.*,
    (SELECT COUNT(*) FROM tblformfield ff WHERE ff.FormID = f.FormID) AS FieldCount,
    (SELECT SubmissionID FROM tblformsubmission fs WHERE fs.FormID = f.FormID AND fs.StudentID = {$studentId} LIMIT 1) AS SubmissionID
    FROM tblform f
    WHERE f.Status = 'Active' AND f.CreatedBy < 0 AND f.CreatedBy != -{$studentId}{$categorySql}
    ORDER BY f.FormID DESC");
$peerForms = $mydb->loadResultList();

// 3. Query Forms Created by this Student (My Forms)
$mydb->setQuery("SELECT f.*,
    (SELECT COUNT(*) FROM tblformfield ff WHERE ff.FormID = f.FormID) AS FieldCount,
    (SELECT COUNT(*) FROM tblformsubmission fs WHERE fs.FormID = f.FormID) AS SubmissionCount
    FROM tblform f
    WHERE f.CreatedBy = -{$studentId}{$categorySql}
    ORDER BY f.FormID DESC");
$myForms = $mydb->loadResultList();

$categoryIcons = array(
    'assignment' => 'fa-file-text-o',
    'feedback' => 'fa-comments-o',
    'quiz' => 'fa-question-circle',
    'registration' => 'fa-id-card-o'
);
$icon = isset($categoryIcons[$categoryFilter]) ? $categoryIcons[$categoryFilter] : 'fa-wpforms';
$activeTab = isset($_GET['tab']) ? $_GET['tab'] : 'assigned';
$canCreateForm = can_student_create_form($studentId);
?>

<div class="page-header">
  <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
    <div>
      <h1><i class="fa <?php echo $icon; ?>"></i> <?php echo htmlspecialchars($pageTitle); ?></h1>
      <p class="text-muted" style="margin-bottom: 0;">Fill forms and create surveys for your peers.</p>
    </div>
    <div>
      <?php if ($canCreateForm) : ?>
        <a href="index.php?q=studentform-add" class="btn btn-primary" style="font-weight: 600; border-radius: 8px;"><i class="fa fa-plus-circle"></i> Create Survey Form</a>
      <?php else : ?>
        <span class="btn btn-default disabled" style="font-weight: 600; border-radius: 8px; cursor: not-allowed; opacity: 0.8; background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1;" title="Creation permission is managed by the Administrator"><i class="fa fa-lock"></i> Create Form (Admin Permission Required)</span>
      <?php endif; ?>
    </div>
  </div>
</div>

<div style="margin-bottom: 25px;">
  <ul class="nav nav-pills" role="tablist">
    <li class="<?php echo $activeTab === 'assigned' ? 'active' : ''; ?>">
      <a href="index.php?q=studentforms<?php echo $categoryFilter !== '' ? '&category=' . $categoryFilter : ''; ?>&tab=assigned"><i class="fa fa-tasks"></i> Assigned Forms (<?php echo count($assignedForms); ?>)</a>
    </li>
    <li class="<?php echo $activeTab === 'peer' ? 'active' : ''; ?>">
      <a href="index.php?q=studentforms<?php echo $categoryFilter !== '' ? '&category=' . $categoryFilter : ''; ?>&tab=peer"><i class="fa fa-users"></i> Peer Surveys (<?php echo count($peerForms); ?>)</a>
    </li>
    <li class="<?php echo $activeTab === 'my' ? 'active' : ''; ?>">
      <a href="index.php?q=studentforms<?php echo $categoryFilter !== '' ? '&category=' . $categoryFilter : ''; ?>&tab=my"><i class="fa fa-folder-open"></i> My Surveys (<?php echo count($myForms); ?>)</a>
    </li>
  </ul>
</div>

<div class="tab-content" style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 25px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
  <?php if ($activeTab === 'assigned') : ?>
    <!-- Assigned Forms Tab -->
    <?php if (count($assignedForms)) : ?>
      <div class="row">
        <?php foreach ($assignedForms as $form) : ?>
          <div class="col-md-4 col-sm-6" style="margin-bottom: 20px;">
            <div style="border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; background: #fff; height: 100%; display: flex; flex-direction: column; justify-content: space-between; min-height: 160px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
              <div>
                <h4 style="margin-top: 0; font-weight: 700; color: #1e293b;"><?php echo htmlspecialchars($form->FormTitle); ?></h4>
                <p style="color: #64748b; font-size: 12px; line-height: 1.5; height: 36px; overflow: hidden;"><?php echo htmlspecialchars($form->FormDescription); ?></p>
              </div>
              <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f5f9; padding-top: 10px; margin-top: 10px;">
                <small class="text-muted"><i class="fa fa-list"></i> <?php echo (int) $form->FieldCount; ?> field(s)</small>
                <?php if ($form->SubmissionID) : ?>
                  <span class="label label-success" style="padding: 4px 8px;"><i class="fa fa-check"></i> Submitted</span>
                <?php else : ?>
                  <a href="index.php?q=formfill&id=<?php echo $form->FormID; ?>" class="btn btn-primary btn-xs" style="border-radius: 4px; padding: 4px 10px;">
                    <i class="fa fa-pencil"></i> Fill Form
                  </a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else : ?>
      <div class="alert alert-info" style="margin-bottom: 0;">
        <i class="fa fa-info-circle"></i> No assigned admin/teacher forms available.
      </div>
    <?php endif; ?>

  <?php elseif ($activeTab === 'peer') : ?>
    <!-- Peer Surveys Tab -->
    <?php if (count($peerForms)) : ?>
      <div class="row">
        <?php foreach ($peerForms as $form) : ?>
          <div class="col-md-4 col-sm-6" style="margin-bottom: 20px;">
            <div style="border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; background: #fff; height: 100%; display: flex; flex-direction: column; justify-content: space-between; min-height: 160px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
              <div>
                <h4 style="margin-top: 0; font-weight: 700; color: #1e293b;"><?php echo htmlspecialchars($form->FormTitle); ?></h4>
                <p style="color: #64748b; font-size: 12px; line-height: 1.5; height: 36px; overflow: hidden;"><?php echo htmlspecialchars($form->FormDescription); ?></p>
              </div>
              <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f5f9; padding-top: 10px; margin-top: 10px;">
                <small class="text-muted"><i class="fa fa-list"></i> <?php echo (int) $form->FieldCount; ?> field(s)</small>
                <?php if ($form->SubmissionID) : ?>
                  <span class="label label-success" style="padding: 4px 8px;"><i class="fa fa-check"></i> Submitted</span>
                <?php else : ?>
                  <a href="index.php?q=formfill&id=<?php echo $form->FormID; ?>" class="btn btn-primary btn-xs" style="border-radius: 4px; padding: 4px 10px;">
                    <i class="fa fa-pencil"></i> Fill Form
                  </a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else : ?>
      <div class="alert alert-info" style="margin-bottom: 0;">
        <i class="fa fa-info-circle"></i> No peer surveys available at this time.
      </div>
    <?php endif; ?>

  <?php elseif ($activeTab === 'my') : ?>
    <!-- My Created Forms Tab -->
    <?php if (count($myForms)) : ?>
      <div class="row">
        <?php foreach ($myForms as $form) : ?>
          <div class="col-md-4 col-sm-6" style="margin-bottom: 20px;">
            <div style="border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; background: #fff; height: 100%; display: flex; flex-direction: column; justify-content: space-between; min-height: 190px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
              <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                  <span class="label <?php echo $form->Status === 'Active' ? 'label-success' : 'label-default'; ?>"><?php echo htmlspecialchars($form->Status); ?></span>
                  <small class="text-muted"><i class="fa fa-calendar"></i> <?php echo date('M d, Y', strtotime($form->CreatedAt)); ?></small>
                </div>
                <h4 style="margin-top: 0; font-weight: 700; color: #1e293b;"><?php echo htmlspecialchars($form->FormTitle); ?></h4>
                <p style="color: #64748b; font-size: 12px; line-height: 1.5; height: 36px; overflow: hidden;"><?php echo htmlspecialchars($form->FormDescription); ?></p>
              </div>
              <div style="border-top: 1px solid #f1f5f9; padding-top: 12px; margin-top: 12px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                  <span style="font-size: 11px; color: #475569;"><i class="fa fa-list"></i> <?php echo (int) $form->FieldCount; ?> Field(s)</span>
                  <a href="index.php?q=studentform-submissions&id=<?php echo $form->FormID; ?>" style="font-weight: 600; font-size: 12px; color: #4f46e5;">
                    <i class="fa fa-comments-o"></i> <?php echo (int) $form->SubmissionCount; ?> response(s)
                  </a>
                </div>
                <div style="display: flex; justify-content: space-between; gap: 6px;">
                  <a href="studentform_controller.php?action=export_sheet&id=<?php echo $form->FormID; ?>" class="btn btn-success btn-xs" style="flex: 1; border-radius: 4px; padding: 4px; background: #107c41; border-color: #107c41;" title="Export responses as CSV Sheet"><i class="fa fa-file-excel-o"></i> Sheet</a>
                  <a href="index.php?q=studentform-edit&id=<?php echo $form->FormID; ?>" class="btn btn-default btn-xs" style="flex: 1; border-radius: 4px; padding: 4px;"><i class="fa fa-pencil"></i> Edit</a>
                  <a href="studentform_controller.php?action=delete&id=<?php echo $form->FormID; ?>" onclick="return confirm('Delete this form and all responses?');" class="btn btn-danger btn-xs" style="flex: 1; border-radius: 4px; padding: 4px;"><i class="fa fa-trash"></i> Delete</a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else : ?>
      <?php if ($canCreateForm) : ?>
        <div class="alert alert-info" style="margin-bottom: 0;">
          <i class="fa fa-info-circle"></i> You have not created any surveys yet. Click the "Create Survey Form" button to get started!
        </div>
      <?php else : ?>
        <div class="alert alert-warning" style="margin-bottom: 0; background-color: #fffbeb; border-color: #fde68a; color: #92400e; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
          <div>
            <i class="fa fa-lock"></i> <strong>Permission Required:</strong> Form and survey creation is restricted by the Administrator. If you need permission to create surveys, please contact your instructor or administrator.
          </div>
          <a href="index.php?q=contact" class="btn btn-warning btn-sm" style="font-weight: 600; border-radius: 6px; background: #d97706; border-color: #b45309; color: #fff;">
            <i class="fa fa-envelope"></i> Contact Administrator
          </a>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  <?php endif; ?>
</div>
