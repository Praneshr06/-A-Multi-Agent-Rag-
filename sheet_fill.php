<?php
if (!isset($_SESSION['StudentID'])) {
    redirect("index.php");
}

$studentId = (int)$_SESSION['StudentID'];
$sheetId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sheet = CustomSheet::find($sheetId);
if (!$sheet) {
    message("Sheet not found or is currently closed.", "error");
    redirect("index.php?q=hub-sheets");
}

// Check classroom access if targeted
if ($sheet->ClassID > 0) {
    global $mydb;
    $mydb->setQuery("SELECT MemberID FROM tblclassroommember WHERE ClassID = '{$sheet->ClassID}' AND StudentID = '{$studentId}' LIMIT 1");
    if (!$mydb->loadSingleResult()) {
        message("You do not have access to this sheet.", "error");
        redirect("index.php?q=hub-sheets");
    }
}

$profile = get_student_display_profile();
$columns = CustomSheet::get_columns($sheetId);
$existingRows = CustomSheet::get_rows($sheetId);
$myRow = CustomSheet::get_student_row($sheetId, $studentId);

$mySavedData = array();
if ($myRow) {
    $mySavedData = json_decode($myRow->RowData, true);
    if (!is_array($mySavedData)) $mySavedData = array();
}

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

// Build student row list (ensure current student is always at row index 1 / top)
$displayedRows = array();

// 1. Current student row
$myDisplayData = array(
    'isMyRow' => true,
    'studentId' => $studentId,
    'name' => $profile->fullName,
    'regno' => $profile->registerNo ?: '-',
    'dept' => $profile->department ?: '-',
    'year' => $profile->yearLevel ?: '-',
    'submitted' => $myRow ? date('Y-m-d', strtotime($myRow->UpdatedAt ?: $myRow->SubmittedAt)) : date('Y-m-d'),
    'custom' => $mySavedData
);
$displayedRows[] = $myDisplayData;

// 2. Other submitted rows
foreach ($existingRows as $r) {
    if ((int)$r->StudentID === $studentId) continue;
    $rData = json_decode($r->RowData, true);
    if (!is_array($rData)) $rData = array();
    $displayedRows[] = array(
        'isMyRow' => false,
        'studentId' => $r->StudentID,
        'name' => trim($r->Fname . ' ' . $r->Lname),
        'regno' => $r->RegisterNo ?: '-',
        'dept' => $r->Department ?: '-',
        'year' => $r->YearLevel ?: '-',
        'submitted' => date('Y-m-d', strtotime($r->UpdatedAt ?: $r->SubmittedAt)),
        'custom' => $rData
    );
}

// 3. Pad empty spreadsheet rows up to 30 rows
$totalRowsCount = count($displayedRows);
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

/* Student Editable Row Highlight */
.excel-my-row .excel-cell {
  background-color: #ffffff;
}
.excel-my-row .excel-cell.editable-cell {
  background-color: #fafffa;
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
          <i class="fa fa-cloud"></i> <span id="cloudStatusText">Ready to edit</span>
        </span>
      </div>
    </div>

    <div class="excel-actions-group">
      <button type="button" class="excel-btn" id="btnSaveSheet">
        <i class="fa fa-floppy-o"></i> Save Sheet
      </button>
      <a href="admin/modules/sheets/custom_sheet_controller.php?action=export_csv&id=<?php echo $sheet->SheetID; ?>" class="excel-btn excel-btn-secondary" title="Export Excel / CSV">
        <i class="fa fa-download"></i> Export (.csv)
      </a>
      <a href="index.php?q=hub-sheets" class="excel-btn excel-btn-secondary">
        <i class="fa fa-arrow-left"></i> Sheets Hub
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
          $rowNum = $r + 2; // Row 2, Row 3...
          $hasData = isset($displayedRows[$r]);
          $rowData = $hasData ? $displayedRows[$r] : null;
          $isMyRow = ($hasData && !empty($rowData['isMyRow']));
          ?>
          <tr class="<?php echo $isMyRow ? 'excel-my-row' : ''; ?>" data-row-idx="<?php echo $rowNum; ?>">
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
                  // Standard column
                  if ($h['key'] === 'index') $cellVal = $r + 1;
                  elseif ($h['key'] === 'name') $cellVal = $rowData['name'];
                  elseif ($h['key'] === 'regno') $cellVal = $rowData['regno'];
                  elseif ($h['key'] === 'dept') $cellVal = $rowData['dept'];
                  elseif ($h['key'] === 'year') $cellVal = $rowData['year'];
                  elseif ($h['key'] === 'submitted') $cellVal = $rowData['submitted'];
                } else {
                  // Custom column
                  $cellVal = isset($rowData['custom'][$colId]) ? $rowData['custom'][$colId] : '';
                  if ($isMyRow && ($sheet->AllowEdit || empty($myRow))) {
                    $isEditable = true;
                  }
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
                  data-type="<?php echo $colType; ?>"
                  data-editable="<?php echo $isEditable ? 'true' : 'false'; ?>">
                
                <?php if ($isEditable) : ?>
                  <?php if ($colType === 'select') : ?>
                    <?php $opts = array_map('trim', explode(',', $h['options'])); ?>
                    <select class="excel-in-cell-select cell-input" data-col-id="<?php echo $colId; ?>">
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
                           value="<?php echo htmlspecialchars($cellVal); ?>">
                  <?php elseif ($colType === 'number') : ?>
                    <input type="number" step="any" class="excel-in-cell-input cell-input" 
                           data-col-id="<?php echo $colId; ?>" 
                           placeholder="0" 
                           value="<?php echo htmlspecialchars($cellVal); ?>">
                  <?php else : ?>
                    <input type="text" class="excel-in-cell-input cell-input" 
                           data-col-id="<?php echo $colId; ?>" 
                           placeholder="<?php echo htmlspecialchars($h['title']); ?>" 
                           value="<?php echo htmlspecialchars($cellVal); ?>">
                  <?php endif; ?>
                <?php else : ?>
                  <span class="cell-static-text"><?php echo htmlspecialchars($cellVal); ?></span>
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
    <span style="color: #888; font-size: 11px; margin-left: auto;">
      <i class="fa fa-keyboard-o"></i> Press <strong>Tab</strong> or <strong>Enter</strong> to move cells. Click <strong>Save Sheet</strong> to store entries.
    </span>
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
  var isSaving = false;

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

    // Get current cell value
    var input = cell.querySelector('.cell-input');
    var staticText = cell.querySelector('.cell-static-text');
    var val = input ? input.value : (staticText ? staticText.innerText : cell.innerText);
    formulaInput.value = val ? val.trim() : '';

    if (input && document.activeElement !== input) {
      input.focus();
    }
  }

  // Cell click handlers
  document.querySelectorAll('.excel-cell').forEach(function(cell) {
    cell.addEventListener('click', function(e) {
      selectCell(this);
    });
  });

  // Cell input typing sync with formula bar
  document.querySelectorAll('.cell-input').forEach(function(input) {
    input.addEventListener('input', function() {
      formulaInput.value = this.value;
      setModified();
    });

    input.addEventListener('focus', function() {
      selectCell(this.closest('.excel-cell'));
    });

    input.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' || e.key === 'Tab') {
        e.preventDefault();
        saveSheetData(false);
        // Move to next editable cell in row
        var nextCell = findNextEditableCell(this.closest('.excel-cell'), e.shiftKey ? -1 : 1);
        if (nextCell) {
          selectCell(nextCell);
        }
      }
    });
  });

  // Formula input typing sync with active cell
  formulaInput.addEventListener('input', function() {
    if (!activeCell) return;
    var input = activeCell.querySelector('.cell-input');
    if (input) {
      input.value = this.value;
      setModified();
    }
  });

  formulaInput.addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
      e.preventDefault();
      saveSheetData(false);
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

  function saveSheetData(showAlert) {
    if (isSaving) return;
    isSaving = true;

    var rowData = {};
    document.querySelectorAll('.excel-my-row .cell-input').forEach(function(input) {
      var colId = input.getAttribute('data-col-id');
      if (colId) {
        rowData['col_' + colId] = input.value;
      }
    });

    cloudStatusText.innerText = 'Saving...';
    cloudBadge.style.background = 'rgba(59, 130, 246, 0.35)';

    var formData = new FormData();
    formData.append('action', 'save_row');
    formData.append('sheet_id', sheetId);
    for (var key in rowData) {
      formData.append('row_data[' + key + ']', rowData[key]);
    }

    fetch('process_sheet.php', {
      method: 'POST',
      body: formData
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
      isSaving = false;
      if (data.status === 'success') {
        setSaved();
        if (showAlert) {
          alert('✓ Sheet entry saved successfully!');
        }
      } else {
        cloudStatusText.innerText = 'Save error';
        cloudBadge.style.background = 'rgba(239, 68, 68, 0.4)';
        alert('Error saving: ' + (data.message || 'Unknown error'));
      }
    })
    .catch(function(err) {
      isSaving = false;
      cloudStatusText.innerText = 'Save error';
      cloudBadge.style.background = 'rgba(239, 68, 68, 0.4)';
      console.error(err);
    });
  }

  document.getElementById('btnSaveSheet').addEventListener('click', function() {
    saveSheetData(true);
  });

  // Keyboard shortcut Ctrl+S
  window.addEventListener('keydown', function(e) {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') {
      e.preventDefault();
      saveSheetData(true);
    }
  });

  // Initial selection at A1
  var initialCell = document.querySelector('.excel-cell[data-addr="A1"]');
  if (initialCell) {
    selectCell(initialCell);
  }
});
</script>
