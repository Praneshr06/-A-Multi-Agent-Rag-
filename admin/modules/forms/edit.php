<?php
if (!isset($_SESSION['USERID'])) {
    redirect(web_root . "admin/index.php");
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$form = new Form();
$record = $form->single_form($id);
if (!$record) {
    message("Form not found.", "error");
    redirect("index.php");
}
$fields = Form::get_fields($id);
?>
<form class="form-horizontal span6" action="controller.php?action=edit" method="POST" style="margin-top: 20px;">
  <input type="hidden" name="FormID" value="<?php echo $record->FormID; ?>">

  <div class="row">
    <div class="col-lg-12">
      <h1 class="page-header">Edit Student Form</h1>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="FormTitle">Form Title:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="FormTitle" name="FormTitle" value="<?php echo htmlspecialchars($record->FormTitle); ?>" type="text" required>
      </div>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="FormDescription">Description:</label>
      <div class="col-md-8">
        <textarea class="form-control input-sm" id="FormDescription" name="FormDescription" rows="3"><?php echo htmlspecialchars($record->FormDescription); ?></textarea>
      </div>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="FormCategory">Category:</label>
      <div class="col-md-8">
        <select class="form-control input-sm" name="FormCategory" id="FormCategory">
          <?php
          $categories = array(
            'assignment' => 'Assignment Submission',
            'feedback' => 'Feedback Form',
            'quiz' => 'Quiz',
            'registration' => 'Registration'
          );
          $currentCategory = isset($record->FormCategory) ? $record->FormCategory : 'assignment';
          foreach ($categories as $value => $label) :
          ?>
          <option value="<?php echo $value; ?>" <?php echo $currentCategory === $value ? 'selected' : ''; ?>><?php echo $label; ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="Status">Status:</label>
      <div class="col-md-8">
        <select class="form-control input-sm" name="Status" id="Status">
          <option value="Active" <?php echo $record->Status == 'Active' ? 'selected' : ''; ?>>Active</option>
          <option value="Inactive" <?php echo $record->Status == 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
        </select>
      </div>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-10">
      <label class="col-md-3 control-label">Form Fields:</label>
      <div class="col-md-9">
        <div id="fieldRows">
          <?php if (count($fields)) : ?>
            <?php foreach ($fields as $index => $field) : ?>
              <div class="field-row panel panel-default" style="padding:12px; margin-bottom:10px;">
                <div class="row">
                  <div class="col-md-4">
                    <label>Label</label>
                    <input class="form-control input-sm" name="FieldLabel[<?php echo $index; ?>]" value="<?php echo htmlspecialchars($field->FieldLabel); ?>" type="text" required>
                  </div>
                  <div class="col-md-3">
                    <label>Type</label>
                    <select class="form-control input-sm field-type" name="FieldType[<?php echo $index; ?>]">
                      <?php
                      $types = array('text', 'textarea', 'number', 'email', 'date', 'select');
                      foreach ($types as $type) {
                          $selected = $field->FieldType == $type ? 'selected' : '';
                          echo '<option value="' . $type . '" ' . $selected . '>' . ucfirst($type) . '</option>';
                      }
                      ?>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label>Options (for dropdown)</label>
                    <input class="form-control input-sm" name="FieldOptions[<?php echo $index; ?>]" value="<?php echo htmlspecialchars($field->FieldOptions); ?>">
                  </div>
                  <div class="col-md-2">
                    <label>Required</label><br>
                    <input type="checkbox" name="FieldRequired[<?php echo $index; ?>]" value="1" <?php echo $field->IsRequired ? 'checked' : ''; ?>>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else : ?>
            <div class="field-row panel panel-default" style="padding:12px; margin-bottom:10px;">
              <div class="row">
                <div class="col-md-4">
                  <label>Label</label>
                    <input class="form-control input-sm" name="FieldLabel[0]" type="text" required>
                  </div>
                  <div class="col-md-3">
                    <label>Type</label>
                    <select class="form-control input-sm field-type" name="FieldType[0]">
                    <option value="text">Text</option>
                    <option value="textarea">Long Text</option>
                    <option value="number">Number</option>
                    <option value="email">Email</option>
                    <option value="date">Date</option>
                    <option value="select">Dropdown</option>
                  </select>
                </div>
                <div class="col-md-3">
                  <label>Options (for dropdown)</label>
                    <input class="form-control input-sm" name="FieldOptions[0]">
                  </div>
                  <div class="col-md-2">
                    <label>Required</label><br>
                    <input type="checkbox" name="FieldRequired[0]" value="1" checked>
                </div>
              </div>
            </div>
          <?php endif; ?>
        </div>
        <button type="button" class="btn btn-default btn-sm" id="addFieldBtn"><i class="fa fa-plus"></i> Add Field</button>
      </div>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label"></label>
      <div class="col-md-8">
        <button class="btn btn-primary btn-sm" name="save" type="submit"><span class="fa fa-save fw-fa"></span> Update Form</button>
        <a href="index.php" class="btn btn-default btn-sm">Cancel</a>
      </div>
    </div>
  </div>
</form>

<script>
function reindexFieldRows() {
  document.querySelectorAll('#fieldRows .field-row').forEach(function (row, index) {
    row.querySelector('input[name^="FieldLabel"]').setAttribute('name', 'FieldLabel[' + index + ']');
    row.querySelector('select[name^="FieldType"]').setAttribute('name', 'FieldType[' + index + ']');
    row.querySelector('input[name^="FieldOptions"]').setAttribute('name', 'FieldOptions[' + index + ']');
    row.querySelector('input[type="checkbox"]').setAttribute('name', 'FieldRequired[' + index + ']');
  });
}

document.getElementById('addFieldBtn').addEventListener('click', function () {
  var row = document.querySelector('.field-row').cloneNode(true);
  row.querySelectorAll('input[type="text"]').forEach(function (input) { input.value = ''; });
  row.querySelector('input[type="checkbox"]').checked = true;
  document.getElementById('fieldRows').appendChild(row);
  reindexFieldRows();
});

reindexFieldRows();
</script>
