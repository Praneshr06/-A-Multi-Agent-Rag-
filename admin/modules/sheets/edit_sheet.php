<?php
$sheetId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$sheet = CustomSheet::find($sheetId);

if (!$sheet) {
    message("Sheet not found!", "error");
    redirect("route.php?view=custom_sheets");
}

$columns = CustomSheet::get_columns($sheetId);

global $mydb;
$mydb->setQuery("SELECT ClassID, ClassName FROM tblclassroom WHERE Status = 'Active' ORDER BY ClassName ASC");
$classrooms = $mydb->loadResultList();
?>

<div class="page-header">
  <h1><i class="fa fa-pencil-square" style="color: #6366f1;"></i> Edit Sheet Schema</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo web_root; ?>admin/index.php">Admin</a></li>
    <li><a href="route.php">Sheets</a></li>
    <li><a href="route.php?view=custom_sheets">Custom Sheets</a></li>
    <li class="active">Edit Sheet</li>
  </ol>
</div>

<form action="custom_sheet_controller.php?action=edit" method="POST" id="sheetForm">
  <input type="hidden" name="SheetID" value="<?php echo $sheet->SheetID; ?>">

  <div class="row">
    <!-- Left: Sheet Metadata -->
    <div class="col-md-4">
      <div class="content-card" style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); margin-bottom: 20px;">
        <h3 style="margin-top: 0; font-weight: 700; color: #1e293b; border-bottom: 1px solid #f1f5f9; padding-bottom: 12px; margin-bottom: 20px;">
          <i class="fa fa-sliders"></i> Sheet Settings
        </h3>

        <div class="form-group">
          <label style="font-weight: 600; color: #334155;">Sheet Title <span class="text-danger">*</span></label>
          <input type="text" name="SheetTitle" class="form-control" value="<?php echo htmlspecialchars($sheet->SheetTitle); ?>" required style="border-radius: 8px;">
        </div>

        <div class="form-group">
          <label style="font-weight: 600; color: #334155;">Target Classroom</label>
          <select name="ClassID" class="form-control" style="border-radius: 8px;">
            <option value="0" <?php echo $sheet->ClassID == 0 ? 'selected' : ''; ?>>🌐 All Classrooms (General Access)</option>
            <?php if ($classrooms) : ?>
              <?php foreach ($classrooms as $c) : ?>
                <option value="<?php echo $c->ClassID; ?>" <?php echo $sheet->ClassID == $c->ClassID ? 'selected' : ''; ?>>
                  🎓 <?php echo htmlspecialchars($c->ClassName); ?>
                </option>
              <?php endforeach; ?>
            <?php endif; ?>
          </select>
        </div>

        <div class="row">
          <div class="col-xs-6 form-group">
            <label style="font-weight: 600; color: #334155;">Academic Year</label>
            <input type="text" name="AcademicYear" class="form-control" value="<?php echo htmlspecialchars($sheet->AcademicYear); ?>" style="border-radius: 8px;">
          </div>
          <div class="col-xs-6 form-group">
            <label style="font-weight: 600; color: #334155;">Term</label>
            <select name="Term" class="form-control" style="border-radius: 8px;">
              <option value="1" <?php echo $sheet->Term == '1' ? 'selected' : ''; ?>>Term 1</option>
              <option value="2" <?php echo $sheet->Term == '2' ? 'selected' : ''; ?>>Term 2</option>
              <option value="3" <?php echo $sheet->Term == '3' ? 'selected' : ''; ?>>Term 3</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label style="font-weight: 600; color: #334155;">Description / Instructions</label>
          <textarea name="SheetDescription" class="form-control" rows="3" style="border-radius: 8px;"><?php echo htmlspecialchars($sheet->SheetDescription); ?></textarea>
        </div>

        <div class="form-group" style="background: #f8fafc; padding: 12px; border-radius: 8px; border: 1px solid #e2e8f0;">
          <div class="checkbox" style="margin: 0;">
            <label style="font-weight: 600; color: #334155;">
              <input type="checkbox" name="AllowEdit" value="1" <?php echo $sheet->AllowEdit ? 'checked' : ''; ?>> Allow students to update their submitted entry
            </label>
          </div>
        </div>

        <div class="form-group">
          <label style="font-weight: 600; color: #334155;">Status</label>
          <select name="Status" class="form-control" style="border-radius: 8px;">
            <option value="Active" <?php echo $sheet->Status === 'Active' ? 'selected' : ''; ?>>🟢 Active (Published)</option>
            <option value="Closed" <?php echo $sheet->Status === 'Closed' ? 'selected' : ''; ?>>🔴 Closed (Read Only)</option>
          </select>
        </div>

        <button type="submit" name="update_sheet" class="btn btn-primary btn-block btn-lg" style="margin-top: 25px; font-weight: 700; border-radius: 8px; background: linear-gradient(135deg, #4f46e5, #7c3aed); border: none;">
          <i class="fa fa-save"></i> Save Changes
        </button>
        <a href="route.php?view=custom_sheets" class="btn btn-default btn-block" style="margin-top: 10px; font-weight: 600; border-radius: 8px;">Cancel</a>
      </div>
    </div>

    <!-- Right: Dynamic Column Builder -->
    <div class="col-md-8">
      <div class="content-card" style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f1f5f9; padding-bottom: 15px; margin-bottom: 20px;">
          <div>
            <h3 style="margin: 0; font-weight: 700; color: #1e293b;"><i class="fa fa-columns"></i> Custom Columns</h3>
            <p style="margin: 4px 0 0; color: #64748b; font-size: 13px;">Manage columns for this sheet.</p>
          </div>
          <button type="button" class="btn btn-success" id="btnAddColumn" style="font-weight: 700; border-radius: 8px;">
            <i class="fa fa-plus"></i> Add Column
          </button>
        </div>

        <div id="columnContainer">
          <?php if ($columns) : ?>
            <?php foreach ($columns as $idx => $col) : ?>
              <div class="column-row" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px; margin-bottom: 14px; position: relative;">
                <div class="row">
                  <div class="col-md-5 form-group" style="margin-bottom: 10px;">
                    <label style="font-weight: 600; font-size: 12px; color: #475569;">Column Name <span class="text-danger">*</span></label>
                    <input type="text" name="column_name[]" class="form-control input-sm" value="<?php echo htmlspecialchars($col->ColumnName); ?>" required style="border-radius: 6px;">
                  </div>
                  <div class="col-md-4 form-group" style="margin-bottom: 10px;">
                    <label style="font-weight: 600; font-size: 12px; color: #475569;">Field Type</label>
                    <select name="column_type[]" class="form-control input-sm col-type-select" style="border-radius: 6px;">
                      <option value="text" <?php echo $col->ColumnType === 'text' ? 'selected' : ''; ?>>Text (Single Line)</option>
                      <option value="number" <?php echo $col->ColumnType === 'number' ? 'selected' : ''; ?>>Number</option>
                      <option value="date" <?php echo $col->ColumnType === 'date' ? 'selected' : ''; ?>>Date</option>
                      <option value="select" <?php echo $col->ColumnType === 'select' ? 'selected' : ''; ?>>Dropdown Select</option>
                      <option value="url" <?php echo $col->ColumnType === 'url' ? 'selected' : ''; ?>>URL / Link</option>
                      <option value="textarea" <?php echo $col->ColumnType === 'textarea' ? 'selected' : ''; ?>>Long Text (Paragraph)</option>
                    </select>
                  </div>
                  <div class="col-md-3 form-group" style="margin-bottom: 10px; display: flex; align-items: center; justify-content: space-between; padding-top: 22px;">
                    <label style="font-weight: 600; font-size: 12px; color: #475569; margin: 0;">
                      <input type="checkbox" name="column_required[<?php echo $idx; ?>]" value="1" <?php echo $col->IsRequired ? 'checked' : ''; ?>> Required
                    </label>
                    <button type="button" class="btn btn-danger btn-xs btn-remove-col" title="Remove Column" style="border-radius: 4px;">
                      <i class="fa fa-trash"></i>
                    </button>
                  </div>
                </div>
                <div class="options-wrapper" style="display: <?php echo $col->ColumnType === 'select' ? 'block' : 'none'; ?>; margin-top: 8px;">
                  <label style="font-weight: 600; font-size: 11px; color: #64748b;">Dropdown Options (Comma-separated)</label>
                  <input type="text" name="column_options[]" class="form-control input-sm" value="<?php echo htmlspecialchars($col->ColumnOptions); ?>" placeholder="e.g. Option 1, Option 2, Option 3" style="border-radius: 6px;">
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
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
  var colIndex = <?php echo count($columns) + 1; ?>;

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
          <input type="text" name="column_name[]" class="form-control input-sm" required placeholder="e.g. Field Name" style="border-radius: 6px;">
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
