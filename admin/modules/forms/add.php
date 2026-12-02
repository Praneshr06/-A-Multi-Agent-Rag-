<?php
if (!isset($_SESSION['USERID'])) {
    redirect(web_root . "admin/index.php");
}
?>
<form class="form-horizontal span6" action="controller.php?action=add" method="POST" style="margin-top: 20px;">
  <div class="row">
    <div class="col-lg-12">
      <h1 class="page-header">Create Student Form</h1>
      <p class="text-muted">Build a form that students can fill after logging in. Submissions will appear in the admin panel.</p>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="FormTitle">Form Title:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="FormTitle" name="FormTitle" placeholder="e.g. Student Information Update" type="text" required>
      </div>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="FormDescription">Description:</label>
      <div class="col-md-8">
        <textarea class="form-control input-sm" id="FormDescription" name="FormDescription" placeholder="Instructions for students" rows="3"></textarea>
      </div>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="FormCategory">Category:</label>
      <div class="col-md-8">
        <select class="form-control input-sm" name="FormCategory" id="FormCategory">
          <option value="assignment">Assignment Submission</option>
          <option value="feedback">Feedback Form</option>
          <option value="quiz">Quiz</option>
          <option value="registration">Registration</option>
        </select>
      </div>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="Status">Status:</label>
      <div class="col-md-8">
        <select class="form-control input-sm" name="Status" id="Status">
          <option value="Active">Active (visible to students)</option>
          <option value="Inactive">Inactive (hidden)</option>
        </select>
      </div>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-10">
      <label class="col-md-3 control-label">Form Fields:</label>
      <div class="col-md-9">
        <div id="fieldRows">
          <div class="field-row panel panel-default" style="padding:12px; margin-bottom:10px;">
            <div class="row">
              <div class="col-md-4">
                <label>Label</label>
                <input class="form-control input-sm" name="FieldLabel[0]" placeholder="Field label" type="text" required>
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
                <input class="form-control input-sm" name="FieldOptions[0]" placeholder="Option1, Option2">
              </div>
              <div class="col-md-2">
                <label>Required</label><br>
                <input type="checkbox" name="FieldRequired[0]" value="1" checked>
              </div>
            </div>
          </div>
        </div>
        <button type="button" class="btn btn-default btn-sm" id="addFieldBtn"><i class="fa fa-plus"></i> Add Field</button>
      </div>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label"></label>
      <div class="col-md-8">
        <button class="btn btn-primary btn-sm" name="save" type="submit"><span class="fa fa-save fw-fa"></span> Publish Form</button>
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
    var checkbox = row.querySelector('input[type="checkbox"]');
    checkbox.setAttribute('name', 'FieldRequired[' + index + ']');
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
