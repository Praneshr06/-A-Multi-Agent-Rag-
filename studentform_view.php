<?php
if (!isset($_SESSION['StudentID'])) {
    redirect("index.php");
}

ensure_student_profile_columns();

$submissionId = isset($_GET['submission']) ? (int) $_GET['submission'] : 0;
$formId = isset($_GET['form']) ? (int) $_GET['form'] : 0;

$form = new Form();
$record = $form->single_form($formId);

if (!$record || (int)$record->CreatedBy !== -(int)$_SESSION['StudentID']) {
    message("Form not found or you do not have permission to view submissions.", "error");
    redirect("index.php?q=studentforms");
}

global $mydb;
$mydb->setQuery("SELECT s.*, st.Fname, st.Lname, st.RegisterNo, st.Department, st.YearLevel, st.STUDUSERNAME, st.Address, st.MobileNo
    FROM tblformsubmission s
    INNER JOIN tblstudent st ON s.StudentID = st.StudentID
    WHERE s.SubmissionID={$submissionId} AND s.FormID={$formId}
    LIMIT 1");
$submission = $mydb->loadSingleResult();

if (!$submission) {
    message("Submission not found.", "error");
    redirect("index.php?q=studentform-submissions&id=" . $formId);
}

$answers = Form::get_submission_answers($submissionId);
?>
<div class="page-header">
  <h1><i class="fa fa-eye"></i> Submission Details</h1>
  <ol class="breadcrumb">
    <li><a href="index.php">Home</a></li>
    <li><a href="index.php?q=studentforms">Forms</a></li>
    <li><a href="index.php?q=studentform-submissions&id=<?php echo $formId; ?>">Submissions</a></li>
    <li class="active">Details</li>
  </ol>
</div>

<div class="content-card">
  <div style="margin-bottom: 20px;">
    <a href="index.php?q=studentform-submissions&id=<?php echo $formId; ?>" class="btn btn-default btn-sm" style="border-radius: 6px;"><i class="fa fa-arrow-left"></i> Back to Submissions</a>
  </div>

  <h3><i class="fa fa-file-text-o"></i> <?php echo htmlspecialchars($record->FormTitle); ?></h3>

  <div class="row" style="margin-top: 20px; margin-bottom: 25px; background: #f8fafc; padding: 15px; border-radius: 8px; border: 1px solid #e2e8f0;">
    <div class="col-md-6">
      <p><strong>Student:</strong> <?php echo htmlspecialchars($submission->Fname . ' ' . $submission->Lname); ?></p>
      <p><strong>Register No:</strong> <?php echo htmlspecialchars(!empty($submission->RegisterNo) ? $submission->RegisterNo : '—'); ?></p>
      <p><strong>Department:</strong> <?php echo htmlspecialchars(!empty($submission->Department) ? $submission->Department : '—'); ?></p>
      <p><strong>Year:</strong> <?php echo htmlspecialchars(!empty($submission->YearLevel) ? $submission->YearLevel : '—'); ?></p>
    </div>
    <div class="col-md-6">
      <p><strong>Username:</strong> <?php echo htmlspecialchars($submission->STUDUSERNAME); ?></p>
      <p><strong>Contact:</strong> <?php echo htmlspecialchars(!empty($submission->MobileNo) ? $submission->MobileNo : '—'); ?></p>
      <p><strong>Submitted At:</strong> <?php echo date('M d, Y h:i A', strtotime($submission->SubmittedAt)); ?></p>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead>
        <tr style="background: #f1f5f9;">
          <th width="35%">Field Question / Label</th>
          <th>Answer Value</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($answers as $answer) : ?>
          <tr>
            <td><strong><?php echo htmlspecialchars($answer->FieldLabel); ?></strong></td>
            <td><?php echo nl2br(htmlspecialchars($answer->AnswerValue)); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
