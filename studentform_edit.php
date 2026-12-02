<?php
if (!isset($_SESSION['StudentID'])) {
    redirect("index.php");
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$form = new Form();
$record = $form->single_form($id);
if (!$record || (int)$record->CreatedBy !== -(int)$_SESSION['StudentID']) {
    message("Form not found or you do not have permission to edit it.", "error");
    redirect("index.php?q=studentforms");
}
$fields = Form::get_fields($id);
?>
<div class="page-header">
  <h1><i class="fa fa-pencil"></i> Edit Form</h1>
  <ol class="breadcrumb">
    <li><a href="index.php">Home</a></li>
    <li><a href="index.php?q=studentforms">Forms</a></li>
    <li class="active">Edit Form</li>
  </ol>
</div>

<div class="content-card">
  <form class="form-horizontal" action="studentform_controller.php?action=edit" method="POST">
    <input type="hidden" name="FormID" value="<?php echo $record->FormID; ?>">

    <div class="form-group">
      <label class="col-md-3 control-label" for="FormTitle">Form Title:</label>
      <div class="col-md-7">
        <input class="form-control" id="FormTitle" name="FormTitle" value="<?php echo htmlspecialchars($record->FormTitle); ?>" type="text" required>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-3 control-label" for="FormDescription">Description:</label>
      <div class="col-md-7">
        <textarea class="form-control" id="FormDescription" name="FormDescription" rows="3"><?php echo htmlspecialchars($record->FormDescription); ?></textarea>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-3 control-label" for="FormCategory">Category:</label>
      <div class="col-md-7">
        <select class="form-control" name="FormCategory" id="FormCategory">
          <?php
          $categories = array(
            'feedback' => 'Feedback Form',
            'quiz' => 'Quiz',
            'assignment' => 'Assignment',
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

    <div class="form-group">
      <label class="col-md-3 control-label" for="Status">Status:</label>
      <div class="col-md-7">
        <select class="form-control" name="Status" id="Status">
          <option value="Active" <?php echo $record->Status == 'Active' ? 'selected' : ''; ?>>Active (visible to others)</option>
          <option value="Inactive" <?php echo $record->Status == 'Inactive' ? 'selected' : ''; ?>>Inactive (draft)</option>
        </select>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-3 control-label">Form Fields:</label>
      <div class="col-md-9">
        <div id="fieldRows" style="max-width: 90%;">
          <?php if (count($fields)) : ?>
            <?php foreach ($fields as $index => $field) : ?>
              <div class="field-row panel panel-default" style="padding: 15px; margin-bottom: 12px; border-radius: 8px; border: 1px solid #e2e8f0; position: relative;">
                <button type="button" class="close delete-field-btn" style="position: absolute; top: 10px; right: 15px;" aria-label="Close">&times;</button>
                <div class="row">
                  <div class="col-md-4">
                    <label style="font-size: 11px; color: #64748b;">Field Label</label>
                    <input class="form-control input-sm" name="FieldLabel[<?php echo $index; ?>]" value="<?php echo htmlspecialchars($field->FieldLabel); ?>" type="text" required>
                  </div>
                  <div class="col-md-3">
                    <label style="font-size: 11px; color: #64748b;">Type</label>
                    <select class="form-control input-sm field-type" name="FieldType[<?php echo $index; ?>]">
                      <?php
                      $types = array(
                        'text' => 'Short Text',
                        'textarea' => 'Long Text',
                        'number' => 'Number',
                        'email' => 'Email',
                        'date' => 'Date',
                        'select' => 'Dropdown Menu'
                      );
                      foreach ($types as $typeVal => $typeLbl) {
                          $selected = $field->FieldType == $typeVal ? 'selected' : '';
                          echo '<option value="' . $typeVal . '" ' . $selected . '>' . $typeLbl . '</option>';
                      }
                      ?>
                    </select>
                  </div>
                  <div class="col-md-3 dropdown-options-container">
                    <label style="font-size: 11px; color: #64748b;">Options (Comma-separated)</label>
                    <input class="form-control input-sm" name="FieldOptions[<?php echo $index; ?>]" value="<?php echo htmlspecialchars($field->FieldOptions); ?>" placeholder="Option1, Option2, Option3">
                  </div>
                  <div class="col-md-2">
                    <label style="font-size: 11px; color: #64748b;">Required</label><br>
                    <input type="checkbox" name="FieldRequired[<?php echo $index; ?>]" value="1" <?php echo $field->IsRequired ? 'checked' : ''; ?>>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else : ?>
            <div class="field-row panel panel-default" style="padding: 15px; margin-bottom: 12px; border-radius: 8px; border: 1px solid #e2e8f0; position: relative;">
              <button type="button" class="close delete-field-btn" style="position: absolute; top: 10px; right: 15px; display: none;" aria-label="Close">&times;</button>
              <div class="row">
                <div class="col-md-4">
                  <label style="font-size: 11px; color: #64748b;">Field Label</label>
                  <input class="form-control input-sm" name="FieldLabel[0]" type="text" required>
                </div>
                <div class="col-md-3">
                  <label style="font-size: 11px; color: #64748b;">Type</label>
                  <select class="form-control input-sm field-type" name="FieldType[0]">
                    <option value="text">Short Text</option>
                    <option value="textarea">Long Text</option>
                    <option value="number">Number</option>
                    <option value="email">Email</option>
                    <option value="date">Date</option>
                    <option value="select">Dropdown Menu</option>
                  </select>
                </div>
                <div class="col-md-3 dropdown-options-container" style="display: none;">
                  <label style="font-size: 11px; color: #64748b;">Options (Comma-separated)</label>
                  <input class="form-control input-sm" name="FieldOptions[0]" placeholder="Option1, Option2, Option3">
                </div>
                <div class="col-md-2">
                  <label style="font-size: 11px; color: #64748b;">Required</label><br>
                  <input type="checkbox" name="FieldRequired[0]" value="1" checked>
                </div>
              </div>
            </div>
          <?php endif; ?>
        </div>
        <button type="button" class="btn btn-default btn-sm" id="addFieldBtn" style="border-radius: 6px;"><i class="fa fa-plus-circle"></i> Add Field</button>
      </div>
    </div>

    <div class="form-group" style="margin-top: 30px;">
      <div class="col-md-offset-3 col-md-9">
        <button class="btn btn-primary btn-sm" name="save" type="submit" style="border-radius: 6px; padding: 6px 16px;"><i class="fa fa-save"></i> Save Changes</button>
        <a href="index.php?q=studentforms" class="btn btn-default btn-sm" style="border-radius: 6px; padding: 6px 16px;">Cancel</a>
      </div>
    </div>
  </form>
</div>

<script>
function attachFieldTypeHandlers() {
  document.querySelectorAll('#fieldRows .field-row').forEach(function(row) {
    var select = row.querySelector('.field-type');
    var container = row.querySelector('.dropdown-options-container');
    
    function toggleOptions() {
      if (select.value === 'select') {
        container.style.display = 'block';
        container.querySelector('input').setAttribute('required', 'required');
      } else {
        container.style.display = 'none';
        container.querySelector('input').removeAttribute('required');
      }
    }
    
    select.removeEventListener('change', toggleOptions);
    select.addEventListener('change', toggleOptions);
    toggleOptions();
  });
}

function reindexFieldRows() {
  var rows = document.querySelectorAll('#fieldRows .field-row');
  rows.forEach(function (row, index) {
    row.querySelector('input[name^="FieldLabel"]').setAttribute('name', 'FieldLabel[' + index + ']');
    row.querySelector('select[name^="FieldType"]').setAttribute('name', 'FieldType[' + index + ']');
    row.querySelector('input[name^="FieldOptions"]').setAttribute('name', 'FieldOptions[' + index + ']');
    var checkbox = row.querySelector('input[type="checkbox"]');
    checkbox.setAttribute('name', 'FieldRequired[' + index + ']');
    
    var closeBtn = row.querySelector('.delete-field-btn');
    if (rows.length > 1) {
      closeBtn.style.display = 'block';
      closeBtn.onclick = function() {
        row.remove();
        reindexFieldRows();
      };
    } else {
      closeBtn.style.display = 'none';
    }
  });
  attachFieldTypeHandlers();
}

document.getElementById('addFieldBtn').addEventListener('click', function () {
  var row = document.querySelector('.field-row').cloneNode(true);
  row.querySelectorAll('input[type="text"]').forEach(function (input) { input.value = ''; });
  row.querySelector('.dropdown-options-container input').value = '';
  row.querySelector('input[type="checkbox"]').checked = true;
  document.getElementById('fieldRows').appendChild(row);
  reindexFieldRows();
});

reindexFieldRows();
</script>
