<?php
if (!isset($_SESSION['USERID'])) {
    redirect(web_root . "admin/index.php");
}

$formId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$form = new Form();
$record = $form->single_form($formId);

if (!$record) {
    message("Form not found.", "error");
    redirect("index.php");
}

$fields = Form::get_fields($formId);
$submissions = Form::get_submissions($formId);
?>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
  <div>
    <h1><i class="fa fa-wpforms" style="color: #6366f1;"></i> Submissions: <?php echo htmlspecialchars($record->FormTitle); ?></h1>
    <ol class="breadcrumb">
      <li><a href="<?php echo web_root; ?>admin/index.php">Admin</a></li>
      <li><a href="index.php">Student Forms</a></li>
      <li class="active">Submissions</li>
    </ol>
  </div>
  <div style="display: flex; gap: 8px; flex-wrap: wrap;">
    <a href="index.php" class="btn btn-default" style="font-weight: 600;">
      <i class="fa fa-arrow-left"></i> Back to Forms
    </a>
    <a href="controller.php?action=export_sheet&id=<?php echo $formId; ?>" class="btn btn-success" style="font-weight: 700; background: #107c41; border-color: #107c41;">
      <i class="fa fa-file-excel-o"></i> Export as Sheet (.csv)
    </a>
    <a href="controller.php?action=convert_to_sheet&id=<?php echo $formId; ?>" class="btn btn-primary" style="font-weight: 600; background: #4f46e5; border-color: #4f46e5;" onclick="return confirm('Convert this form and all responses into a live Custom Sheet in Sheets module?');">
      <i class="fa fa-table"></i> Convert to Interactive Sheet
    </a>
  </div>
</div>

<div class="content-card" style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 20px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); margin-bottom: 20px;">
  <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
    <div>
      <span class="label label-primary" style="font-size: 11px; padding: 3px 8px; border-radius: 4px; text-transform: uppercase;">
        <?php echo htmlspecialchars($record->FormCategory); ?>
      </span>
      <span class="label <?php echo $record->Status === 'Active' ? 'label-success' : 'label-default'; ?>" style="font-size: 11px; padding: 3px 8px; border-radius: 4px;">
        <?php echo htmlspecialchars($record->Status); ?>
      </span>
      <?php if (!empty($record->FormDescription)) : ?>
        <p style="margin: 8px 0 0; color: #64748b; font-size: 13px;"><?php echo nl2br(htmlspecialchars($record->FormDescription)); ?></p>
      <?php endif; ?>
    </div>
    <div style="text-align: right;">
      <span style="font-size: 26px; font-weight: 800; color: #4f46e5;"><?php echo count($submissions); ?></span>
      <span style="display: block; font-size: 11px; color: #64748b; font-weight: 600; text-transform: uppercase;">Total Responses</span>
    </div>
  </div>
</div>

<div class="content-card" style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #f1f5f9; padding-bottom: 12px;">
    <h3 style="margin: 0; font-weight: 700; color: #1e293b;"><i class="fa fa-table"></i> Form Response Spreadsheet Matrix</h3>
    <a href="controller.php?action=export_sheet&id=<?php echo $formId; ?>" class="btn btn-success btn-xs" style="background: #107c41; border: none; padding: 4px 10px; font-weight: 600;">
      <i class="fa fa-download"></i> Download Excel (.csv)
    </a>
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
                      <i class="fa fa-download"></i> View File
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
                <a title="View Individual Form" href="index.php?view=view&submission=<?php echo $submission->SubmissionID; ?>&form=<?php echo $formId; ?>" class="btn btn-info btn-xs">
                  <i class="fa fa-eye"></i> View
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else : ?>
    <div style="text-align: center; padding: 40px 20px; color: #94a3b8;">
      <i class="fa fa-inbox" style="font-size: 48px; margin-bottom: 15px; color: #cbd5e1;"></i>
      <h4 style="color: #64748b; font-weight: 700; margin-bottom: 6px;">No Submissions Yet</h4>
      <p style="font-size: 13px; max-width: 400px; margin: 0 auto;">
        As students fill and submit this form, responses will automatically populate this spreadsheet matrix and be exportable to Excel.
      </p>
    </div>
  <?php endif; ?>
</div>
