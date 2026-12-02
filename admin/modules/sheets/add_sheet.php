<?php
global $mydb;
$mydb->setQuery("SELECT ClassID, ClassName FROM tblclassroom WHERE Status = 'Active' ORDER BY ClassName ASC");
$classrooms = $mydb->loadResultList();
?>

<div class="page-header">
  <h1><i class="fa fa-plus-circle" style="color: #6366f1;"></i> Create Custom Data Sheet</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo web_root; ?>admin/index.php">Admin</a></li>
    <li><a href="route.php">Sheets</a></li>
    <li><a href="route.php?view=custom_sheets">Custom Sheets</a></li>
    <li class="active">Create Sheet</li>
  </ol>
</div>

<form action="custom_sheet_controller.php?action=add" method="POST" id="sheetForm">
  <div class="row">
    <!-- Left: Sheet Metadata -->
    <div class="col-md-4">
      <div class="content-card" style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); margin-bottom: 20px;">
        <h3 style="margin-top: 0; font-weight: 700; color: #1e293b; border-bottom: 1px solid #f1f5f9; padding-bottom: 12px; margin-bottom: 20px;">
          <i class="fa fa-sliders"></i> Sheet Settings
        </h3>

        <div class="form-group">
          <label style="font-weight: 600; color: #334155;">Sheet Title <span class="text-danger">*</span></label>
          <input type="text" name="SheetTitle" class="form-control" placeholder="e.g. Final Year Project Registration" required style="border-radius: 8px;">
        </div>

        <div class="form-group">
          <label style="font-weight: 600; color: #334155;">Target Classroom</label>
          <select name="ClassID" class="form-control" style="border-radius: 8px;">
            <option value="0">🌐 All Classrooms (General Access)</option>
            <?php if ($classrooms) : ?>
              <?php foreach ($classrooms as $c) : ?>
                <option value="<?php echo $c->ClassID; ?>">
                  🎓 <?php echo htmlspecialchars($c->ClassName); ?>
                </option>
              <?php endforeach; ?>
            <?php endif; ?>
          </select>
          <small class="text-muted">Target which classroom students can view &amp; fill this sheet.</small>
        </div>

        <div class="row">
          <div class="col-xs-6 form-group">
            <label style="font-weight: 600; color: #334155;">Academic Year</label>
            <input type="text" name="AcademicYear" class="form-control" value="<?php echo date('Y'); ?>" style="border-radius: 8px;">
          </div>
          <div class="col-xs-6 form-group">
            <label style="font-weight: 600; color: #334155;">Term</label>
            <select name="Term" class="form-control" style="border-radius: 8px;">
              <option value="1">Term 1</option>
              <option value="2">Term 2</option>
              <option value="3">Term 3</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label style="font-weight: 600; color: #334155;">Description / Instructions</label>
          <textarea name="SheetDescription" class="form-control" rows="3" placeholder="Provide instructions for students on how to fill this sheet..." style="border-radius: 8px;"></textarea>
        </div>

        <div class="form-group" style="background: #f8fafc; padding: 12px; border-radius: 8px; border: 1px solid #e2e8f0;">
          <div class="checkbox" style="margin: 0;">
            <label style="font-weight: 600; color: #334155;">
              <input type="checkbox" name="AllowEdit" value="1" checked> Allow students to update their submitted entry
            </label>
          </div>
        </div>

        <div class="form-group">
          <label style="font-weight: 600; color: #334155;">Status</label>
          <select name="Status" class="form-control" style="border-radius: 8px;">
            <option value="Active">🟢 Active (Published to Students)</option>
            <option value="Closed">🔴 Closed (Read Only)</option>
          </select>
        </div>

        <button type="submit" name="save_sheet" class="btn btn-primary btn-block btn-lg" style="margin-top: 25px; font-weight: 700; border-radius: 8px; background: linear-gradient(135deg, #4f46e5, #7c3aed); border: none;">
          <i class="fa fa-save"></i> Save &amp; Publish Sheet
        </button>
      </div>
    </div>

    <!-- Right: Dynamic Column Builder -->
    <div class="col-md-8">
      <div class="content-card" style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f1f5f9; padding-bottom: 15px; margin-bottom: 20px;">
          <div>
            <h3 style="margin: 0; font-weight: 700; color: #1e293b;"><i class="fa fa-columns"></i> Custom Columns / Fields</h3>
            <p style="margin: 4px 0 0; color: #64748b; font-size: 13px;">Define the columns students will fill in this spreadsheet.</p>
          </div>
          <button type="button" class="btn btn-success" id="btnAddColumn" style="font-weight: 700; border-radius: 8px;">
            <i class="fa fa-plus"></i> Add Column
          </button>
        </div>

        <div class="alert alert-info" style="border-radius: 8px; font-size: 13px; margin-bottom: 20px;">
          <i class="fa fa-info-circle"></i> <strong>Note:</strong> Standard student details (<em>Student Name, Register No, Department, Submission Timestamp</em>) are automatically recorded for each row.
        </div>

        <div id="columnContainer">
          <!-- Preset Column 1 -->
          <div class="column-row" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px; margin-bottom: 14px; position: relative;">
            <div class="row">
              <div class="col-md-5 form-group" style="margin-bottom: 10px;">
                <label style="font-weight: 600; font-size: 12px; color: #475569;">Column Name <span class="text-danger">*</span></label>
                <input type="text" name="column_name[]" class="form-control input-sm" value="Project Title" required placeholder="e.g. Project Title" style="border-radius: 6px;">
              </div>
              <div class="col-md-4 form-group" style="margin-bottom: 10px;">
                <label style="font-weight: 600; font-size: 12px; color: #475569;">Field Type</label>
                <select name="column_type[]" class="form-control input-sm col-type-select" style="border-radius: 6px;">
                  <option value="text" selected>Text (Single Line)</option>
                  <option value="number">Number</option>
                  <option value="date">Date</option>
                  <option value="select">Dropdown Select</option>
                  <option value="url">URL / Link</option>
                  <option value="textarea">Long Text (Paragraph)</option>
                </select>
              </div>
              <div class="col-md-3 form-group" style="margin-bottom: 10px; display: flex; align-items: center; justify-content: space-between; padding-top: 22px;">
                <label style="font-weight: 600; font-size: 12px; color: #475569; margin: 0;">
                  <input type="checkbox" name="column_required[0]" value="1" checked> Required
                </label>
                <button type="button" class="btn btn-danger btn-xs btn-remove-col" title="Remove Column" style="border-radius: 4px;">
                  <i class="fa fa-trash"></i>
                </button>
              </div>
            </div>
            <div class="options-wrapper" style="display: none; margin-top: 8px;">
              <label style="font-weight: 600; font-size: 11px; color: #64748b;">Dropdown Options (Comma-separated)</label>
              <input type="text" name="column_options[]" class="form-control input-sm" placeholder="e.g. Web Development, Artificial Intelligence, Cybersecurity, Cloud" style="border-radius: 6px;">
            </div>
          </div>

          <!-- Preset Column 2 -->
          <div class="column-row" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px; margin-bottom: 14px; position: relative;">
            <div class="row">
              <div class="col-md-5 form-group" style="margin-bottom: 10px;">
                <label style="font-weight: 600; font-size: 12px; color: #475569;">Column Name <span class="text-danger">*</span></label>
                <input type="text" name="column_name[]" class="form-control input-sm" value="Domain / Category" required placeholder="e.g. Domain" style="border-radius: 6px;">
              </div>
              <div class="col-md-4 form-group" style="margin-bottom: 10px;">
                <label style="font-weight: 600; font-size: 12px; color: #475569;">Field Type</label>
                <select name="column_type[]" class="form-control input-sm col-type-select" style="border-radius: 6px;">
                  <option value="text">Text (Single Line)</option>
                  <option value="number">Number</option>
                  <option value="date">Date</option>
                  <option value="select" selected>Dropdown Select</option>
                  <option value="url">URL / Link</option>
                  <option value="textarea">Long Text (Paragraph)</option>
                </select>
              </div>
              <div class="col-md-3 form-group" style="margin-bottom: 10px; display: flex; align-items: center; justify-content: space-between; padding-top: 22px;">
                <label style="font-weight: 600; font-size: 12px; color: #475569; margin: 0;">
                  <input type="checkbox" name="column_required[1]" value="1" checked> Required
                </label>
                <button type="button" class="btn btn-danger btn-xs btn-remove-col" title="Remove Column" style="border-radius: 4px;">
                  <i class="fa fa-trash"></i>
                </button>
              </div>
            </div>
            <div class="options-wrapper" style="display: block; margin-top: 8px;">
              <label style="font-weight: 600; font-size: 11px; color: #64748b;">Dropdown Options (Comma-separated)</label>
              <input type="text" name="column_options[]" class="form-control input-sm" value="Artificial Intelligence, Web Application, Mobile App, Cloud Computing, IoT" placeholder="e.g. AI, Web, Mobile" style="border-radius: 6px;">
            </div>
          </div>

          <!-- Preset Column 3 -->
          <div class="column-row" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px; margin-bottom: 14px; position: relative;">
            <div class="row">
              <div class="col-md-5 form-group" style="margin-bottom: 10px;">
                <label style="font-weight: 600; font-size: 12px; color: #475569;">Column Name <span class="text-danger">*</span></label>
                <input type="text" name="column_name[]" class="form-control input-sm" value="GitHub Repository Link" required placeholder="e.g. GitHub Link" style="border-radius: 6px;">
              </div>
              <div class="col-md-4 form-group" style="margin-bottom: 10px;">
                <label style="font-weight: 600; font-size: 12px; color: #475569;">Field Type</label>
                <select name="column_type[]" class="form-control input-sm col-type-select" style="border-radius: 6px;">
                  <option value="text">Text (Single Line)</option>
                  <option value="number">Number</option>
                  <option value="date">Date</option>
                  <option value="select">Dropdown Select</option>
                  <option value="url" selected>URL / Link</option>
                  <option value="textarea">Long Text (Paragraph)</option>
                </select>
              </div>
              <div class="col-md-3 form-group" style="margin-bottom: 10px; display: flex; align-items: center; justify-content: space-between; padding-top: 22px;">
                <label style="font-weight: 600; font-size: 12px; color: #475569; margin: 0;">
                  <input type="checkbox" name="column_required[2]" value="1"> Required
                </label>
                <button type="button" class="btn btn-danger btn-xs btn-remove-col" title="Remove Column" style="border-radius: 4px;">
                  <i class="fa fa-trash"></i>
                </button>
              </div>
            </div>
            <div class="options-wrapper" style="display: none; margin-top: 8px;">
              <label style="font-weight: 600; font-size: 11px; color: #64748b;">Dropdown Options (Comma-separated)</label>
              <input type="text" name="column_options[]" class="form-control input-sm" placeholder="Options..." style="border-radius: 6px;">
            </div>
          </div>
        </div>

        <div style="text-align: center; margin-top: 15px;">
          <button type="button" class="btn btn-default" id="btnAddColumnBottom" style="font-weight: 600; border-radius: 8px;">
            <i class="fa fa-plus"></i> Add Another Column
          </button>
        </div>
      </div>
    </div>
  </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
  var container = document.getElementById('columnContainer');
  var colIndex = 3;

  function bindTypeChange(selectElem) {
    selectElem.addEventListener('change', function() {
      var row = this.closest('.column-row');
      var optWrapper = row.querySelector('.options-wrapper');
      if (this.value === 'select') {
        optWrapper.style.display = 'block';
      } else {
        optWrapper.style.display = 'none';
      }
    });
  }

  function bindRemoveBtn(btn) {
    btn.addEventListener('click', function() {
      var rows = container.querySelectorAll('.column-row');
      if (rows.length <= 1) {
        alert('A sheet must have at least one column!');
        return;
      }
      this.closest('.column-row').remove();
    });
  }

  // Bind existing
  document.querySelectorAll('.col-type-select').forEach(bindTypeChange);
  document.querySelectorAll('.btn-remove-col').forEach(bindRemoveBtn);

  function addColumnRow() {
    var newRow = document.createElement('div');
    newRow.className = 'column-row';
    newRow.style.cssText = 'background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px; margin-bottom: 14px; position: relative;';
    
    newRow.innerHTML = `
      <div class="row">
        <div class="col-md-5 form-group" style="margin-bottom: 10px;">
          <label style="font-weight: 600; font-size: 12px; color: #475569;">Column Name <span class="text-danger">*</span></label>
          <input type="text" name="column_name[]" class="form-control input-sm" required placeholder="e.g. Remarks" style="border-radius: 6px;">
        </div>
        <div class="col-md-4 form-group" style="margin-bottom: 10px;">
          <label style="font-weight: 600; font-size: 12px; color: #475569;">Field Type</label>
          <select name="column_type[]" class="form-control input-sm col-type-select" style="border-radius: 6px;">
            <option value="text" selected>Text (Single Line)</option>
            <option value="number">Number</option>
            <option value="date">Date</option>
            <option value="select">Dropdown Select</option>
            <option value="url">URL / Link</option>
            <option value="textarea">Long Text (Paragraph)</option>
          </select>
        </div>
        <div class="col-md-3 form-group" style="margin-bottom: 10px; display: flex; align-items: center; justify-content: space-between; padding-top: 22px;">
          <label style="font-weight: 600; font-size: 12px; color: #475569; margin: 0;">
            <input type="checkbox" name="column_required[${colIndex}]" value="1"> Required
          </label>
          <button type="button" class="btn btn-danger btn-xs btn-remove-col" title="Remove Column" style="border-radius: 4px;">
            <i class="fa fa-trash"></i>
          </button>
        </div>
      </div>
      <div class="options-wrapper" style="display: none; margin-top: 8px;">
        <label style="font-weight: 600; font-size: 11px; color: #64748b;">Dropdown Options (Comma-separated)</label>
        <input type="text" name="column_options[]" class="form-control input-sm" placeholder="e.g. Option 1, Option 2, Option 3" style="border-radius: 6px;">
      </div>
    `;

    container.appendChild(newRow);
    bindTypeChange(newRow.querySelector('.col-type-select'));
    bindRemoveBtn(newRow.querySelector('.btn-remove-col'));
    colIndex++;
  }

  document.getElementById('btnAddColumn').addEventListener('click', addColumnRow);
  document.getElementById('btnAddColumnBottom').addEventListener('click', addColumnRow);
});
</script>
