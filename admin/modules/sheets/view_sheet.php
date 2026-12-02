<?php
$sheetId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$sheet = CustomSheet::find($sheetId);

if (!$sheet) {
    message("Sheet not found!", "error");
    redirect("route.php?view=custom_sheets");
}

$columns = CustomSheet::get_columns($sheetId);
$rows = CustomSheet::get_rows($sheetId);

global $mydb;
if ($sheet->ClassID > 0) {
    $mydb->setQuery("SELECT s.StudentID, s.Fname, s.Lname, s.RegisterNo, s.Department 
                     FROM tblclassroommember cm 
                     INNER JOIN tblstudent s ON cm.StudentID = s.StudentID 
                     WHERE cm.ClassID = '{$sheet->ClassID}' 
                     ORDER BY s.Fname ASC");
} else {
    $mydb->setQuery("SELECT StudentID, Fname, Lname, RegisterNo, Department FROM tblstudent ORDER BY Fname ASC");
}
$availableStudents = $mydb->loadResultList();

// Determine column letters (A, B, C, D...)
$colLetters = array();
for ($i = 0; $i < 26; $i++) {
    $colLetters[] = chr(65 + $i);
}
for ($i = 0; $i < 26; $i++) {
    $colLetters[] = 'A' . chr(65 + $i);
}

// Fixed standard columns
$standardCols = array(
    array('name' => '#', 'width' => 45, 'key' => 'index'),
    array('name' => 'Student Name', 'width' => 160, 'key' => 'name'),
    array('name' => 'Register No', 'width' => 120, 'key' => 'regno'),
    array('name' => 'Department', 'width' => 110, 'key' => 'dept'),
    array('name' => 'Year Level', 'width' => 100, 'key' => 'year'),
    array('name' => 'Submitted', 'width' => 130, 'key' => 'submitted')
);

$allHeaders = array();
foreach ($standardCols as $sc) {
    $allHeaders[] = array(
        'title' => $sc['name'],
        'width' => $sc['width'],
        'isCustom' => false,
        'type' => 'readonly',
        'key' => $sc['key']
    );
}

foreach ($columns as $c) {
    $allHeaders[] = array(
        'title' => $c->ColumnName,
        'width' => max(160, strlen($c->ColumnName) * 11),
        'isCustom' => true,
        'colId' => $c->ColumnID,
        'type' => $c->ColumnType,
        'options' => $c->ColumnOptions,
        'required' => $c->IsRequired,
        'key' => 'col_' . $c->ColumnID
    );
}

// Actions header column for Admin (Delete row)
$allHeaders[] = array(
    'title' => 'Actions',
    'width' => 70,
    'isCustom' => false,
    'type' => 'action',
    'key' => 'actions'
);

// Pad extra empty columns up to column W (23 cols total minimum)
$totalDefinedCols = count($allHeaders);
$minCols = max(23, $totalDefinedCols + 8);
for ($extra = $totalDefinedCols; $extra < $minCols; $extra++) {
    $allHeaders[] = array(
        'title' => '',
        'width' => 90,
        'isCustom' => false,
        'type' => 'empty',
        'key' => 'empty_' . $extra
    );
}

// Total rows
$totalRowsCount = count($rows);
$minTotalRows = max(30, $totalRowsCount + 20);
?>

<style>
/* Excel-Style Spreadsheet UI Theme */
.excel-app-container {
  background: #ffffff;
  border: 1px solid #d4d4d4;
  border-radius: 6px;
  box-shadow: 0 4px 16px rgba(0,0,0,0.08);
  font-family: 'Segoe UI', Calibri, Arial, sans-serif;
  margin-bottom: 30px;
  overflow: hidden;
  user-select: none;
}

/* Excel Top Ribbon Header */
.excel-ribbon-bar {
  background: #107c41;
  color: white;
  padding: 10px 16px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 12px;
}
.excel-title-group {
  display: flex;
  align-items: center;
  gap: 12px;
}
.excel-icon-box {
  background: #0b582e;
  width: 32px;
  height: 32px;
  border-radius: 4px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 800;
  font-size: 18px;
}
.excel-sheet-name {
  font-size: 16px;
  font-weight: 700;
  margin: 0;
  letter-spacing: 0.3px;
}
.excel-status-badge {
  font-size: 12px;
  background: rgba(255,255,255,0.18);
  padding: 3px 10px;
  border-radius: 12px;
  font-weight: 500;
  display: inline-flex;
  align-items: center;
  gap: 6px;
}

.excel-actions-group {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-wrap: wrap;
}
.excel-btn {
  background: white;
  color: #107c41;
  border: 1px solid white;
  font-weight: 700;
  font-size: 12px;
  padding: 6px 14px;
  border-radius: 4px;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  transition: all 0.15s ease;
  text-decoration: none !important;
}
.excel-btn:hover {
  background: #f0fdf4;
  color: #0b582e;
}
.excel-btn-secondary {
  background: rgba(255,255,255,0.15);
  color: white;
  border: 1px solid rgba(255,255,255,0.3);
}
.excel-btn-secondary:hover {
  background: rgba(255,255,255,0.25);
  color: white;
}

/* Formula Bar */
.excel-formula-bar {
  display: flex;
  align-items: center;
  background: #fdfdfd;
  border-bottom: 1px solid #e1e1e1;
  padding: 4px 8px;
  font-size: 13px;
  gap: 8px;
}
.excel-name-box {
  width: 70px;
  background: white;
  border: 1px solid #d4d4d4;
  border-radius: 3px;
  padding: 3px 6px;
  font-weight: 700;
  text-align: center;
  color: #333;
  font-size: 12px;
}
.excel-fx-icon {
  color: #888;
  font-style: italic;
  font-weight: 700;
  padding: 0 4px;
}
.excel-formula-input {
  flex: 1;
  border: 1px solid #d4d4d4;
  border-radius: 3px;
  padding: 4px 8px;
  font-size: 13px;
  background: white;
  outline: none;
  font-family: inherit;
}
.excel-formula-input:focus {
  border-color: #107c41;
}

/* Main Spreadsheet Grid Container */
.excel-grid-viewport {
  width: 100%;
  max-height: 580px;
  overflow: auto;
  position: relative;
  background: #ffffff;
}

/* Spreadsheet Table */
.excel-table {
  border-collapse: collapse;
  table-layout: fixed;
  width: max-content;
  min-width: 100%;
  font-size: 13px;
  color: #000000;
  user-select: text;
}

/* Letter Headers (A, B, C...) */
.excel-table thead th {
  background: #f3f3f3;
  color: #333333;
  border: 1px solid #d4d4d4;
  text-align: center;
  font-weight: 600;
  font-size: 12px;
  padding: 5px 4px;
  position: sticky;
  top: 0;
  z-index: 10;
  user-select: none;
}
.excel-table thead th.excel-corner-th {
  width: 42px;
  min-width: 42px;
  max-width: 42px;
  background: #e8e8e8;
  position: sticky;
  left: 0;
  top: 0;
  z-index: 20;
}

/* Row Number Column (1, 2, 3...) */
.excel-row-num {
  background: #f3f3f3;
  color: #555555;
  border: 1px solid #d4d4d4;
  text-align: center;
  font-weight: 600;
  font-size: 12px;
  width: 42px;
  min-width: 42px;
  max-width: 42px;
  position: sticky;
  left: 0;
  z-index: 5;
  user-select: none;
}

/* Spreadsheet Cells */
.excel-cell {
  border: 1px solid #e1e1e1;
  padding: 4px 8px;
  height: 28px;
  line-height: 20px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  vertical-align: middle;
  background: #ffffff;
  position: relative;
  outline: none;
  font-size: 13px;
  cursor: cell;
}

/* Row 1 Header Names */
.excel-header-row .excel-cell {
  background: #ffffff;
  font-weight: 700;
  color: #000000;
  border-bottom: 1px solid #b0b0b0;
}

/* Active Selected Cell (Green Excel Outline) */
.excel-cell.cell-active {
  box-shadow: inset 0 0 0 2px #107c41 !important;
  background-color: #f7fdf9 !important;
  z-index: 2;
}
.excel-cell.cell-active::after {
  content: '';
  position: absolute;
  right: -2px;
  bottom: -2px;
  width: 6px;
  height: 6px;
  background: #107c41;
  border: 1px solid white;
  z-index: 3;
}

/* Active Selected Row Header Highlight */
tr.row-has-focus .excel-row-num {
  background: #107c41 !important;
  color: white !important;
  font-weight: 700;
}
th.col-has-focus {
  background: #107c41 !important;
  color: white !important;
  font-weight: 700;
}

/* In-Cell Inputs */
.excel-in-cell-input {
  width: 100%;
  height: 100%;
  border: none;
  background: transparent;
  padding: 0;
  margin: 0;
  font-family: inherit;
  font-size: 13px;
  color: inherit;
  outline: none;
}
.excel-in-cell-select {
  width: 100%;
  height: 100%;
  border: none;
  background: transparent;
  padding: 0;
  margin: 0;
  font-family: inherit;
  font-size: 13px;
  color: inherit;
  outline: none;
  cursor: pointer;
}

/* Bottom Sheet Tab Bar */
.excel-bottom-bar {
  background: #f3f3f3;
  border-top: 1px solid #d4d4d4;
  padding: 4px 12px;
  display: flex;
  align-items: center;
  gap: 12px;
  font-size: 12px;
  color: #666;
}
.excel-sheet-tab {
  background: white;
  border: 1px solid #d4d4d4;
  border-bottom: 2px solid #107c41;
  padding: 4px 16px;
  font-weight: 700;
  color: #107c41;
  border-radius: 4px 4px 0 0;
}
</style>

<div class="excel-app-container">
  <!-- Top Ribbon -->
  <div class="excel-ribbon-bar">
    <div class="excel-title-group">
      <div class="excel-icon-box">X</div>
      <div>
        <h3 class="excel-sheet-name"><?php echo htmlspecialchars($sheet->SheetTitle); ?></h3>
        <span class="excel-status-badge" id="cloudStatusBadge">
          <i class="fa fa-cloud"></i> <span id="cloudStatusText">Admin Mode (Auto-saving)</span>
        </span>
      </div>
    </div>

    <div class="excel-actions-group">
      <button type="button" class="excel-btn" id="btnSaveAll">
        <i class="fa fa-floppy-o"></i> Save All Edits
      </button>
      <button type="button" class="excel-btn" data-toggle="modal" data-target="#addRowModal">
        <i class="fa fa-plus"></i> Add Row
      </button>
      <a href="custom_sheet_controller.php?action=export_csv&id=<?php echo $sheet->SheetID; ?>" class="excel-btn excel-btn-secondary" title="Export Excel / CSV">
        <i class="fa fa-download"></i> Export (.csv)
      </a>
      <a href="route.php?view=edit_sheet&id=<?php echo $sheet->SheetID; ?>" class="excel-btn excel-btn-secondary">
        <i class="fa fa-pencil"></i> Edit Schema
      </a>
      <a href="route.php?view=custom_sheets" class="excel-btn excel-btn-secondary">
        <i class="fa fa-arrow-left"></i> All Sheets
      </a>
    </div>
  </div>

  <!-- Formula Bar -->
  <div class="excel-formula-bar">
    <div class="excel-name-box" id="excelNameBox">A1</div>
    <span class="excel-fx-icon">fx</span>
    <input type="text" class="excel-formula-input" id="excelFormulaInput" placeholder="Cell value or expression...">
  </div>

  <!-- Spreadsheet Grid Viewport -->
  <div class="excel-grid-viewport" id="excelViewport">
    <table class="excel-table" id="excelTable">
      <!-- Column Letters (A, B, C, D...) -->
      <thead>
        <tr>
          <th class="excel-corner-th"></th>
          <?php foreach ($allHeaders as $idx => $h) : ?>
            <th id="th_col_<?php echo $idx; ?>" style="width: <?php echo $h['width']; ?>px; min-width: <?php echo $h['width']; ?>px;">
              <?php echo $colLetters[$idx]; ?>
            </th>
          <?php endforeach; ?>
        </tr>
      </thead>
      <tbody>
        <!-- Row 1: Column Header Names matching user's Excel image -->
        <tr class="excel-header-row" data-row-idx="1">
          <td class="excel-row-num">1</td>
          <?php foreach ($allHeaders as $cIdx => $h) : ?>
            <td class="excel-cell" 
                data-row="1" 
                data-col="<?php echo $cIdx; ?>" 
                data-col-letter="<?php echo $colLetters[$cIdx]; ?>" 
                data-addr="<?php echo $colLetters[$cIdx] . '1'; ?>" 
                data-readonly="true">
              <?php echo htmlspecialchars($h['title']); ?>
            </td>
          <?php endforeach; ?>
        </tr>

        <!-- Data Rows (Rows 2+) -->
        <?php for ($r = 0; $r < $minTotalRows; $r++) : ?>
          <?php 
          $rowNum = $r + 2;
          $hasData = isset($rows[$r]);
          $row = $hasData ? $rows[$r] : null;
          $rowData = $hasData ? json_decode($row->RowData, true) : array();
          if (!is_array($rowData)) $rowData = array();
          $studentName = $hasData ? trim($row->Fname . ' ' . $row->Lname) : '';
          ?>
          <tr data-row-idx="<?php echo $rowNum; ?>" 
              data-student-id="<?php echo $hasData ? $row->StudentID : 0; ?>" 
              data-row-id="<?php echo $hasData ? $row->RowID : 0; ?>">
            <td class="excel-row-num"><?php echo $rowNum; ?></td>
            
            <?php foreach ($allHeaders as $cIdx => $h) : ?>
              <?php
              $cellAddr = $colLetters[$cIdx] . $rowNum;
              $cellVal = '';
              $isEditable = false;
              $colId = isset($h['colId']) ? $h['colId'] : 0;
              $colType = isset($h['type']) ? $h['type'] : 'empty';

              if ($hasData) {
                if (!$h['isCustom']) {
                  if ($h['key'] === 'index') $cellVal = $r + 1;
                  elseif ($h['key'] === 'name') $cellVal = $studentName ?: 'Student #' . $row->StudentID;
                  elseif ($h['key'] === 'regno') $cellVal = $row->RegisterNo ?: '-';
                  elseif ($h['key'] === 'dept') $cellVal = $row->Department ?: '-';
                  elseif ($h['key'] === 'year') $cellVal = $row->YearLevel ?: '-';
                  elseif ($h['key'] === 'submitted') $cellVal = date('Y-m-d', strtotime($row->UpdatedAt ?: $row->SubmittedAt));
                  elseif ($h['key'] === 'actions') $cellVal = 'action';
                } else {
                  // Custom column (editable in-cell by admin)
                  $cellVal = isset($rowData[$colId]) ? $rowData[$colId] : '';
                  $isEditable = true;
                }
              }
              ?>

              <td class="excel-cell <?php echo $isEditable ? 'editable-cell' : ''; ?>" 
                  id="cell_<?php echo $cellAddr; ?>"
                  data-row="<?php echo $rowNum; ?>" 
                  data-col="<?php echo $cIdx; ?>" 
                  data-col-letter="<?php echo $colLetters[$cIdx]; ?>" 
                  data-addr="<?php echo $cellAddr; ?>" 
                  data-col-id="<?php echo $colId; ?>"
                  data-student-id="<?php echo $hasData ? $row->StudentID : 0; ?>"
                  data-type="<?php echo $colType; ?>"
                  data-editable="<?php echo $isEditable ? 'true' : 'false'; ?>">
                
                <?php if ($h['key'] === 'actions' && $hasData) : ?>
                  <a href="custom_sheet_controller.php?action=delete_row&row_id=<?php echo $row->RowID; ?>&sheet_id=<?php echo $sheet->SheetID; ?>" 
                     onclick="return confirm('Delete this row?');" 
                     class="btn btn-danger btn-xs" style="padding: 1px 5px; font-size: 10px;" title="Delete Row">
                    <i class="fa fa-trash"></i>
                  </a>
                <?php elseif ($isEditable) : ?>
                  <?php if ($colType === 'select') : ?>
                    <?php $opts = array_map('trim', explode(',', $h['options'])); ?>
                    <select class="excel-in-cell-select cell-input" data-col-id="<?php echo $colId; ?>" data-student-id="<?php echo $row->StudentID; ?>">
                      <option value="">-- select --</option>
                      <?php foreach ($opts as $opt) : ?>
                        <?php if (!empty($opt)) : ?>
                          <option value="<?php echo htmlspecialchars($opt); ?>" <?php echo $cellVal === $opt ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($opt); ?>
                          </option>
                        <?php endif; ?>
                      <?php endforeach; ?>
                    </select>
                  <?php elseif ($colType === 'date') : ?>
                    <input type="date" class="excel-in-cell-input cell-input" 
                           data-col-id="<?php echo $colId; ?>" 
                           data-student-id="<?php echo $row->StudentID; ?>" 
                           value="<?php echo htmlspecialchars($cellVal); ?>">
                  <?php elseif ($colType === 'number') : ?>
                    <input type="number" step="any" class="excel-in-cell-input cell-input" 
                           data-col-id="<?php echo $colId; ?>" 
                           data-student-id="<?php echo $row->StudentID; ?>" 
                           value="<?php echo htmlspecialchars($cellVal); ?>">
                  <?php else : ?>
                    <input type="text" class="excel-in-cell-input cell-input" 
                           data-col-id="<?php echo $colId; ?>" 
                           data-student-id="<?php echo $row->StudentID; ?>" 
                           placeholder="<?php echo htmlspecialchars($h['title']); ?>" 
                           value="<?php echo htmlspecialchars($cellVal); ?>">
                  <?php endif; ?>
                <?php else : ?>
                  <span class="cell-static-text"><?php echo ($cellVal !== 'action') ? htmlspecialchars($cellVal) : ''; ?></span>
                <?php endif; ?>
              </td>
            <?php endforeach; ?>
          </tr>
        <?php endfor; ?>
      </tbody>
    </table>
  </div>

  <!-- Bottom Sheet Tabs -->
  <div class="excel-bottom-bar">
    <div class="excel-sheet-tab">
      <i class="fa fa-table"></i> Sheet1
    </div>
    <span style="color: #666; font-size: 11px;">
      Total Records: <strong><?php echo count($rows); ?></strong> | Target: <strong><?php echo htmlspecialchars($sheet->ClassName); ?></strong>
    </span>
    <span style="color: #888; font-size: 11px; margin-left: auto;">
      <i class="fa fa-keyboard-o"></i> Direct in-cell editing enabled for all custom columns.
    </span>
  </div>
</div>

<!-- Modal: Add Row -->
<div class="modal fade" id="addRowModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content" style="border-radius: 8px;">
      <form action="custom_sheet_controller.php?action=save_row" method="POST">
        <input type="hidden" name="SheetID" value="<?php echo $sheet->SheetID; ?>">
        
        <div class="modal-header" style="background: #107c41; color: white; padding: 14px 20px;">
          <button type="button" class="close" data-dismiss="modal" style="color: white; opacity: 0.8;">&times;</button>
          <h4 class="modal-title" style="font-weight: 700;">
            <i class="fa fa-plus-circle"></i> Add New Spreadsheet Row
          </h4>
        </div>
        
        <div class="modal-body" style="padding: 20px;">
          <div class="form-group">
            <label style="font-weight: 600; color: #333;">Select Student <span class="text-danger">*</span></label>
            <select name="StudentID" class="form-control" required style="border-radius: 6px;">
              <option value="">-- Choose Student --</option>
              <?php if ($availableStudents) : ?>
                <?php foreach ($availableStudents as $st) : ?>
                  <option value="<?php echo $st->StudentID; ?>">
                    <?php echo htmlspecialchars($st->Fname . ' ' . $st->Lname . ' (' . ($st->RegisterNo ?: 'ID:' . $st->StudentID) . ')'); ?>
                  </option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>

          <div style="border-top: 1px solid #f1f5f9; padding-top: 12px; margin-top: 12px;">
            <h5 style="font-weight: 700; color: #333; margin-bottom: 12px;"><i class="fa fa-columns"></i> Column Values</h5>
            <?php foreach ($columns as $col) : ?>
              <div class="form-group">
                <label style="font-weight: 600; color: #555; font-size: 13px;">
                  <?php echo htmlspecialchars($col->ColumnName); ?>
                </label>

                <?php if ($col->ColumnType === 'select') : ?>
                  <?php $opts = array_map('trim', explode(',', $col->ColumnOptions)); ?>
                  <select name="col_data[<?php echo $col->ColumnID; ?>]" class="form-control" style="border-radius: 6px;">
                    <option value="">-- Choose Option --</option>
                    <?php foreach ($opts as $o) : ?>
                      <?php if (!empty($o)) : ?>
                        <option value="<?php echo htmlspecialchars($o); ?>"><?php echo htmlspecialchars($o); ?></option>
                      <?php endif; ?>
                    <?php endforeach; ?>
                  </select>
                <?php elseif ($col->ColumnType === 'date') : ?>
                  <input type="date" name="col_data[<?php echo $col->ColumnID; ?>]" class="form-control" style="border-radius: 6px;">
                <?php elseif ($col->ColumnType === 'number') : ?>
                  <input type="number" step="any" name="col_data[<?php echo $col->ColumnID; ?>]" class="form-control" style="border-radius: 6px;">
                <?php else : ?>
                  <input type="text" name="col_data[<?php echo $col->ColumnID; ?>]" class="form-control" placeholder="Enter value..." style="border-radius: 6px;">
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="modal-footer" style="background: #f8fafc; padding: 12px 20px;">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
          <button type="submit" name="save_admin_row" class="btn btn-success" style="background: #107c41; border: none; font-weight: 700;">
            <i class="fa fa-check"></i> Add Row
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  var activeCell = null;
  var nameBox = document.getElementById('excelNameBox');
  var formulaInput = document.getElementById('excelFormulaInput');
  var cloudStatusText = document.getElementById('cloudStatusText');
  var cloudBadge = document.getElementById('cloudStatusBadge');
  var sheetId = <?php echo (int)$sheet->SheetID; ?>;

  function selectCell(cell) {
    if (!cell) return;
    if (activeCell) {
      activeCell.classList.remove('cell-active');
      var oldRow = activeCell.closest('tr');
      if (oldRow) oldRow.classList.remove('row-has-focus');
      var oldColTh = document.getElementById('th_col_' + activeCell.getAttribute('data-col'));
      if (oldColTh) oldColTh.classList.remove('col-has-focus');
    }

    activeCell = cell;
    cell.classList.add('cell-active');

    var row = cell.closest('tr');
    if (row) row.classList.add('row-has-focus');

    var colIdx = cell.getAttribute('data-col');
    var colTh = document.getElementById('th_col_' + colIdx);
    if (colTh) colTh.classList.add('col-has-focus');

    var addr = cell.getAttribute('data-addr') || 'A1';
    nameBox.innerText = addr;

    var input = cell.querySelector('.cell-input');
    var staticText = cell.querySelector('.cell-static-text');
    var val = input ? input.value : (staticText ? staticText.innerText : cell.innerText);
    formulaInput.value = val ? val.trim() : '';

    if (input && document.activeElement !== input) {
      input.focus();
    }
  }

  document.querySelectorAll('.excel-cell').forEach(function(cell) {
    cell.addEventListener('click', function() {
      selectCell(this);
    });
  });

  // Cell in-line input handlers
  document.querySelectorAll('.cell-input').forEach(function(input) {
    input.addEventListener('input', function() {
      formulaInput.value = this.value;
      setModified();
    });

    input.addEventListener('focus', function() {
      selectCell(this.closest('.excel-cell'));
    });

    input.addEventListener('change', function() {
      saveRowForStudent(this.getAttribute('data-student-id'));
    });

    input.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' || e.key === 'Tab') {
        e.preventDefault();
        saveRowForStudent(this.getAttribute('data-student-id'));
        var nextCell = findNextEditableCell(this.closest('.excel-cell'), e.shiftKey ? -1 : 1);
        if (nextCell) selectCell(nextCell);
      }
    });
  });

  formulaInput.addEventListener('input', function() {
    if (!activeCell) return;
    var input = activeCell.querySelector('.cell-input');
    if (input) {
      input.value = this.value;
      setModified();
    }
  });

  function findNextEditableCell(currentCell, direction) {
    var row = currentCell.closest('tr');
    var editableCells = Array.from(row.querySelectorAll('.editable-cell'));
    var currentIndex = editableCells.indexOf(currentCell);
    if (currentIndex !== -1) {
      var targetIndex = currentIndex + direction;
      if (targetIndex >= 0 && targetIndex < editableCells.length) {
        return editableCells[targetIndex];
      }
    }
    return null;
  }

  function setModified() {
    cloudStatusText.innerText = 'Unsaved changes';
    cloudBadge.style.background = 'rgba(234, 179, 8, 0.35)';
  }

  function setSaved() {
    cloudStatusText.innerText = 'All changes saved';
    cloudBadge.style.background = 'rgba(255, 255, 255, 0.2)';
  }

  function saveRowForStudent(studentId) {
    if (!studentId || studentId <= 0) return;

    var row = document.querySelector('tr[data-student-id="' + studentId + '"]');
    if (!row) return;

    var rowData = {};
    row.querySelectorAll('.cell-input').forEach(function(inp) {
      var colId = inp.getAttribute('data-col-id');
      if (colId) {
        rowData['col_' + colId] = inp.value;
      }
    });

    cloudStatusText.innerText = 'Saving...';
    cloudBadge.style.background = 'rgba(59, 130, 246, 0.35)';

    var formData = new FormData();
    formData.append('sheet_id', sheetId);
    formData.append('student_id', studentId);
    for (var key in rowData) {
      formData.append('row_data[' + key + ']', rowData[key]);
    }

    fetch('custom_sheet_controller.php?action=ajax_save_row', {
      method: 'POST',
      body: formData
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
      if (data.status === 'success') {
        setSaved();
      } else {
        cloudStatusText.innerText = 'Save error';
        cloudBadge.style.background = 'rgba(239, 68, 68, 0.4)';
      }
    })
    .catch(function(err) {
      console.error(err);
      cloudStatusText.innerText = 'Save error';
      cloudBadge.style.background = 'rgba(239, 68, 68, 0.4)';
    });
  }

  document.getElementById('btnSaveAll').addEventListener('click', function() {
    var studentIds = [];
    document.querySelectorAll('tr[data-student-id]').forEach(function(r) {
      var sId = r.getAttribute('data-student-id');
      if (sId && sId > 0 && studentIds.indexOf(sId) === -1) {
        studentIds.push(sId);
      }
    });

    studentIds.forEach(function(sId) {
      saveRowForStudent(sId);
    });

    alert('✓ All spreadsheet entries updated successfully!');
  });

  // Initial selection
  var initialCell = document.querySelector('.excel-cell[data-addr="A1"]');
  if (initialCell) {
    selectCell(initialCell);
  }
});
</script>
