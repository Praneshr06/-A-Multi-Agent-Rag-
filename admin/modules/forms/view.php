<?php
if (!isset($_SESSION['USERID'])) {
    redirect(web_root . "admin/index.php");
}

ensure_student_profile_columns();

$submissionId = isset($_GET['submission']) ? (int) $_GET['submission'] : 0;
$formId = isset($_GET['form']) ? (int) $_GET['form'] : 0;

$form = new Form();
$record = $form->single_form($formId);

if (!$record) {
    message("Form not found.", "error");
    redirect("index.php");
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
    redirect("index.php?view=submissions&id=" . $formId);
}

$answers = Form::get_submission_answers($submissionId);
?>
<div class="row">
  <div class="col-lg-12">
    <h1 class="page-header">
      Submission Details
      <small>| <a href="index.php?view=submissions&id=<?php echo $formId; ?>"><i class="fa fa-arrow-left"></i> Back</a> |</small>
    </h1>
  </div>
</div>

<div class="content-card">
  <h3><i class="fa fa-file-text-o"></i> <?php echo htmlspecialchars($record->FormTitle); ?></h3>

  <div class="row" style="margin-bottom: 20px;">
    <div class="col-md-6">
      <p><strong>Student:</strong> <?php echo htmlspecialchars($submission->Fname . ' ' . $submission->Lname); ?></p>
      <p><strong>Register No:</strong> <?php echo htmlspecialchars(!empty($submission->RegisterNo) ? $submission->RegisterNo : '—'); ?></p>
      <p><strong>Department:</strong> <?php echo htmlspecialchars(!empty($submission->Department) ? $submission->Department : '—'); ?></p>
      <p><strong>Year:</strong> <?php echo htmlspecialchars(!empty($submission->YearLevel) ? $submission->YearLevel : '—'); ?></p>
      <p><strong>Username:</strong> <?php echo htmlspecialchars($submission->STUDUSERNAME); ?></p>
    </div>
    <div class="col-md-6">
      <p><strong>Address:</strong> <?php echo htmlspecialchars($submission->Address); ?></p>
      <p><strong>Contact:</strong> <?php echo htmlspecialchars($submission->MobileNo); ?></p>
      <p><strong>Submitted:</strong> <?php echo date('M d, Y h:i A', strtotime($submission->SubmittedAt)); ?></p>
    </div>
  </div>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Field</th>
        <th>Answer</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($answers as $answer) : ?>
        <tr>
          <td width="35%"><strong><?php echo htmlspecialchars($answer->FieldLabel); ?></strong></td>
          <td><?php echo nl2br(htmlspecialchars($answer->AnswerValue)); ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
