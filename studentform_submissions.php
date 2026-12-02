<?php
if (!isset($_SESSION['StudentID'])) {
    redirect("index.php");
}

$formId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$form = new Form();
$record = $form->single_form($formId);

if (!$record || (int)$record->CreatedBy !== -(int)$_SESSION['StudentID']) {
    message("Form not found or you do not have permission to view its submissions.", "error");
    redirect("index.php?q=studentforms");
}

$fields = Form::get_fields($formId);
$submissions = Form::get_submissions($formId);
?>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
  <div>
    <h1><i class="fa fa-list" style="color: #6366f1;"></i> Submissions: <?php echo htmlspecialchars($record->FormTitle); ?></h1>
    <ol class="breadcrumb">
      <li><a href="index.php">Home</a></li>
      <li><a href="index.php?q=studentforms">Forms</a></li>
      <li class="active">Submissions</li>
    </ol>
  </div>
  <div style="display: flex; gap: 8px; flex-wrap: wrap;">
    <a href="index.php?q=studentforms&tab=my" class="btn btn-default" style="font-weight: 600; border-radius: 6px;">
      <i class="fa fa-arrow-left"></i> Back to My Forms
    </a>
    <a href="studentform_controller.php?action=export_sheet&id=<?php echo $formId; ?>" class="btn btn-success" style="font-weight: 700; background: #107c41; border-color: #107c41; border-radius: 6px;">
      <i class="fa fa-file-excel-o"></i> Export as Sheet (.csv)
    </a>
  </div>
</div>

<div class="content-card" style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #f1f5f9; padding-bottom: 12px;">
    <div>
      <h3 style="margin: 0; font-weight: 700; color: #1e293b;"><i class="fa fa-table"></i> Response Spreadsheet Matrix</h3>
      <p style="margin: 4px 0 0; color: #64748b; font-size: 13px;">View peer survey responses across all questions in a spreadsheet format.</p>
    </div>
    <span class="badge" style="background: #6366f1; padding: 6px 12px; font-size: 13px;">
      <?php echo count($submissions); ?> Responses
    </span>
  </div>

  <?php if (count($submissions)) : ?>
    <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
      <table id="example" class="table table-bordered table-hover" style="font-size: 12px; vertical-align: middle;">
        <thead>
          <tr style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%); color: white;">
            <th style="width: 40px; text-align: center;">#</th>
            <th style="min-width: 140px;">Student Name</th>
            <th style="min-width: 100px;">Register No</th>
            <th style="min-width: 90px;">Dept</th>
            <th style="min-width: 80px;">Year</th>
            <?php foreach ($fields as $field) : ?>
              <th style="min-width: 130px;"><?php echo htmlspecialchars($field->FieldLabel); ?></th>
            <?php endforeach; ?>
            <th style="min-width: 120px; text-align: center;">Submitted At</th>
            <th style="width: 70px; text-align: center;">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($submissions as $index => $submission) : ?>
            <?php
            global $mydb;
            $mydb->setQuery("SELECT RegisterNo, Department, YearLevel FROM tblstudent WHERE StudentID='{$submission->StudentID}' LIMIT 1");
            $stInfo = $mydb->loadSingleResult();

            $answers = Form::get_submission_answers($submission->SubmissionID);
            $answerMap = array();
            if ($answers) {
                foreach ($answers as $ans) {
                    $answerMap[$ans->FieldID] = $ans->AnswerValue;
                }
            }
            ?>
            <tr>
              <td style="text-align: center; font-weight: 700; color: #64748b;"><?php echo $index + 1; ?></td>
              <td><strong style="color: #1e293b;"><?php echo htmlspecialchars($submission->Fname . ' ' . $submission->Lname); ?></strong></td>
              <td><span class="label label-default" style="background: #f1f5f9; color: #334155;"><?php echo htmlspecialchars(($stInfo && $stInfo->RegisterNo) ? $stInfo->RegisterNo : '-'); ?></span></td>
              <td><?php echo htmlspecialchars(($stInfo && $stInfo->Department) ? $stInfo->Department : '-'); ?></td>
              <td><?php echo htmlspecialchars(($stInfo && $stInfo->YearLevel) ? $stInfo->YearLevel : '-'); ?></td>
              <?php foreach ($fields as $field) : ?>
                <?php $val = isset($answerMap[$field->FieldID]) ? $answerMap[$field->FieldID] : ''; ?>
                <td>
                  <?php if ($field->FieldType === 'file' && !empty($val)) : ?>
                    <a href="<?php echo web_root . htmlspecialchars($val); ?>" target="_blank" class="btn btn-link btn-xs" style="padding: 0;">
                      <i class="fa fa-download"></i> File
                    </a>
                  <?php else : ?>
                    <?php echo htmlspecialchars($val ?: '-'); ?>
                  <?php endif; ?>
                </td>
              <?php endforeach; ?>
              <td style="text-align: center; color: #64748b; font-size: 11px;">
                <?php echo date('M d, Y h:i A', strtotime($submission->SubmittedAt)); ?>
              </td>
              <td style="text-align: center;">
                <a title="View Individual Form" href="index.php?q=studentform-view-submission&submission=<?php echo $submission->SubmissionID; ?>&form=<?php echo $formId; ?>" class="btn btn-info btn-xs" style="border-radius: 4px;">
                  <i class="fa fa-eye"></i> View
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else : ?>
    <div class="alert alert-info" style="margin-bottom: 0;">
      <i class="fa fa-info-circle"></i> No student submissions yet for this form.
    </div>
  <?php endif; ?>
</div>
