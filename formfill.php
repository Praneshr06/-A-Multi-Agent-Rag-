<?php
$formId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$studentId = (int) $_SESSION['StudentID'];

$formModel = new Form();
$form = $formModel->single_form($formId);

if (!$form || $form->Status != 'Active') {
    message('Form not found or unavailable.', 'error');
    redirect('index.php?q=studentforms');
}

if (Form::student_has_submitted($formId, $studentId)) {
    message('You have already submitted this form.', 'info');
    redirect('index.php?q=studentforms');
}

$fields = Form::get_fields($formId);

if (!count($fields)) {
    message('This form has no fields yet.', 'error');
    redirect('index.php?q=studentforms');
}
?>
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
  <div>
    <h1><i class="fa fa-wpforms" style="color: #6366f1;"></i> <?php echo htmlspecialchars($form->FormTitle); ?></h1>
    <p class="text-muted" style="margin-bottom: 0;"><?php echo htmlspecialchars($form->FormDescription); ?></p>
  </div>
  <div>
    <a href="index.php?q=studentforms" class="btn btn-default btn-sm" style="border-radius: 6px; font-weight: 600;">
      <i class="fa fa-arrow-left"></i> Back to Forms
    </a>
  </div>
</div>

<div class="content-card">
  <form action="processsubmission.php" method="POST">
    <input type="hidden" name="FormID" value="<?php echo $formId; ?>">

    <?php foreach ($fields as $field) : ?>
      <div class="form-group">
        <label for="field_<?php echo $field->FieldID; ?>">
          <?php echo htmlspecialchars($field->FieldLabel); ?>
          <?php if ($field->IsRequired) : ?><span style="color:#ef4444;">*</span><?php endif; ?>
        </label>

        <?php if ($field->FieldType == 'textarea') : ?>
          <textarea class="form-control" id="field_<?php echo $field->FieldID; ?>" name="answers[<?php echo $field->FieldID; ?>]" rows="4" <?php echo $field->IsRequired ? 'required' : ''; ?>></textarea>

        <?php elseif ($field->FieldType == 'select') : ?>
          <select class="form-control" id="field_<?php echo $field->FieldID; ?>" name="answers[<?php echo $field->FieldID; ?>]" <?php echo $field->IsRequired ? 'required' : ''; ?>>
            <option value="">Select an option</option>
            <?php
            $options = array_filter(array_map('trim', explode(',', $field->FieldOptions)));
            foreach ($options as $option) {
                echo '<option value="' . htmlspecialchars($option) . '">' . htmlspecialchars($option) . '</option>';
            }
            ?>
          </select>

        <?php else : ?>
          <input class="form-control"
            id="field_<?php echo $field->FieldID; ?>"
            name="answers[<?php echo $field->FieldID; ?>]"
            type="<?php echo htmlspecialchars($field->FieldType); ?>"
            <?php echo $field->IsRequired ? 'required' : ''; ?>>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>

    <div style="margin-top: 24px;">
      <button type="submit" name="submitForm" class="btn btn-primary btn-md">
        <i class="fa fa-paper-plane"></i> Submit Form
      </button>
      <a href="index.php?q=studentforms" class="btn btn-default btn-md" style="margin-left: 8px;">Cancel</a>
    </div>
  </form>
</div>
