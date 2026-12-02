<?php
if (!isset($_SESSION['StudentID'])) {
    redirect("index.php");
}

if (!can_student_create_form($_SESSION['StudentID'])) {
    message("Access Denied: You do not have permission from the Administrator to create forms.", "error");
    redirect("index.php?q=studentforms");
}
?>
<div class="page-header">
  <h1><i class="fa fa-plus-circle"></i> Create Form</h1>
  <ol class="breadcrumb">
    <li><a href="index.php">Home</a></li>
    <li><a href="index.php?q=studentforms">Forms</a></li>
    <li class="active">Create Form</li>
  </ol>
</div>

<div class="content-card">
  <form class="form-horizontal" action="studentform_controller.php?action=add" method="POST">
    <div class="form-group">
      <label class="col-md-3 control-label" for="FormTitle">Form Title:</label>
      <div class="col-md-7">
        <input class="form-control" id="FormTitle" name="FormTitle" placeholder="e.g. Peer Feedback Survey" type="text" required>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-3 control-label" for="FormDescription">Description:</label>
      <div class="col-md-7">
        <textarea class="form-control" id="FormDescription" name="FormDescription" placeholder="Provide instructions for other students..." rows="3"></textarea>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-3 control-label" for="FormCategory">Category:</label>
      <div class="col-md-7">
        <select class="form-control" name="FormCategory" id="FormCategory">
          <option value="feedback">Feedback Form</option>
          <option value="quiz">Quiz</option>
          <option value="assignment">Assignment</option>
          <option value="registration">Registration</option>
        </select>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-3 control-label" for="Status">Status:</label>
      <div class="col-md-7">
        <select class="form-control" name="Status" id="Status">
          <option value="Active">Active (visible to others)</option>
          <option value="Inactive">Inactive (draft)</option>
        </select>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-3 control-label">Form Fields:</label>
      <div class="col-md-9">
        <div id="fieldRows" style="max-width: 90%;">
          <div class="field-row panel panel-default" style="padding: 15px; margin-bottom: 12px; border-radius: 8px; border: 1px solid #e2e8f0; position: relative;">
            <button type="button" class="close delete-field-btn" style="position: absolute; top: 10px; right: 15px; display: none;" aria-label="Close">&times;</button>
            <div class="row">
              <div class="col-md-4">
                <label style="font-size: 11px; color: #64748b;">Field Label</label>
                <input class="form-control input-sm" name="FieldLabel[0]" placeholder="Question or field name" type="text" required>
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
        </div>
        <button type="button" class="btn btn-default btn-sm" id="addFieldBtn" style="border-radius: 6px;"><i class="fa fa-plus-circle"></i> Add Field</button>
      </div>
    </div>

    <div class="form-group" style="margin-top: 30px;">
      <div class="col-md-offset-3 col-md-9">
        <button class="btn btn-primary btn-sm" name="save" type="submit" style="border-radius: 6px; padding: 6px 16px;"><i class="fa fa-save"></i> Publish Form</button>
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
    
    // Toggle options field based on selection type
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
