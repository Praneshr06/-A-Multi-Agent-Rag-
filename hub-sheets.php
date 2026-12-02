<?php
$studentId = isset($_SESSION['StudentID']) ? (int)$_SESSION['StudentID'] : 0;

$assignedSheets = CustomSheet::get_assigned_for_student($studentId);
$peerSheets = CustomSheet::get_peer_for_student($studentId);
$mySheets = CustomSheet::get_my_for_student($studentId);

$canCreateSheet = can_student_create_sheet($studentId);
$activeTab = isset($_GET['tab']) ? $_GET['tab'] : 'assigned';
?>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
  <div>
    <h1><i class="fa fa-table" style="color: #6366f1;"></i> Sheets &amp; Academic Records</h1>
    <ol class="breadcrumb">
      <li><a href="index.php">Home</a></li>
      <li class="active">Sheets</li>
    </ol>
  </div>
  <div>
    <?php if ($canCreateSheet) : ?>
      <a href="index.php?q=studentsheet-add" class="btn btn-primary" style="font-weight: 700; border-radius: 8px; background: linear-gradient(135deg, #4f46e5, #7c3aed); border: none; padding: 8px 18px;">
        <i class="fa fa-plus-circle"></i> Create Custom Sheet
      </a>
    <?php else : ?>
      <span class="btn btn-default disabled" style="font-weight: 600; border-radius: 8px; cursor: not-allowed; opacity: 0.8; background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1; padding: 8px 18px;" title="Custom sheet creation is managed by the Administrator">
        <i class="fa fa-lock"></i> Create Sheet (Admin Permission Required)
      </span>
    <?php endif; ?>
  </div>
</div>

<!-- Academic Reports & Records Quick Tiles -->
<div class="dashboard-section" style="margin-bottom: 25px;">
  <h3 class="dashboard-section-title"><i class="fa fa-folder-open"></i> Academic Records</h3>
  <div class="dashboard-grid">
    <a href="index.php?q=attendance" class="dashboard-tile tile-classroom">
      <span class="tile-icon">✅</span>
      <span class="tile-label">Attendance</span>
      <span class="tile-desc">Daily attendance records</span>
    </a>
    <a href="index.php?q=marks" class="dashboard-tile tile-meet">
      <span class="tile-icon">📈</span>
      <span class="tile-label">Marks</span>
      <span class="tile-desc">Lesson &amp; quiz scores</span>
    </a>
    <a href="index.php?q=timetable" class="dashboard-tile tile-forms">
      <span class="tile-icon">🗓️</span>
      <span class="tile-label">Timetable</span>
      <span class="tile-desc">Weekly class schedule</span>
    </a>
    <a href="index.php?q=reports" class="dashboard-tile tile-sheets">
      <span class="tile-icon">📑</span>
      <span class="tile-label">Reports</span>
      <span class="tile-desc">Progress &amp; performance</span>
    </a>
  </div>
</div>

<!-- Interactive Custom Sheets Navigation Tabs -->
<div style="margin-bottom: 20px;">
  <ul class="nav nav-pills" role="tablist">
    <li class="<?php echo $activeTab === 'assigned' ? 'active' : ''; ?>">
      <a href="index.php?q=hub-sheets&tab=assigned" style="font-weight: 600; border-radius: 8px;">
        <i class="fa fa-tasks"></i> Assigned Sheets (<?php echo count($assignedSheets); ?>)
      </a>
    </li>
    <li class="<?php echo $activeTab === 'peer' ? 'active' : ''; ?>">
      <a href="index.php?q=hub-sheets&tab=peer" style="font-weight: 600; border-radius: 8px;">
        <i class="fa fa-users"></i> Peer Sheets (<?php echo count($peerSheets); ?>)
      </a>
    </li>
    <li class="<?php echo $activeTab === 'my' ? 'active' : ''; ?>">
      <a href="index.php?q=hub-sheets&tab=my" style="font-weight: 600; border-radius: 8px;">
        <i class="fa fa-folder-open"></i> My Created Sheets (<?php echo count($mySheets); ?>)
      </a>
    </li>
  </ul>
</div>

<div class="content-card" style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
  <?php if ($activeTab === 'assigned') : ?>
    <!-- Assigned Sheets -->
    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f1f5f9; padding-bottom: 12px; margin-bottom: 20px;">
      <div>
        <h3 style="margin: 0; font-weight: 700; color: #1e293b;"><i class="fa fa-pencil-square"></i> Teacher &amp; Admin Assigned Sheets</h3>
        <p style="margin: 4px 0 0; color: #64748b; font-size: 13px;">Data sheets assigned by your instructors and administration.</p>
      </div>
      <span class="badge" style="background: #6366f1; padding: 6px 12px; font-size: 13px;"><?php echo count($assignedSheets); ?> Sheets</span>
    </div>

    <?php if (count($assignedSheets) > 0) : ?>
      <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px;">
        <?php foreach ($assignedSheets as $s) : ?>
          <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; display: flex; flex-direction: column; justify-content: space-between; transition: all 0.2s ease;"
               onmouseover="this.style.borderColor='#818cf8'; this.style.transform='translateY(-2px)';" 
               onmouseout="this.style.borderColor='#e2e8f0'; this.style.transform='none';">
            <div>
              <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px; gap: 8px;">
                <span class="label label-primary" style="font-size: 11px; padding: 3px 8px; border-radius: 4px;">
                  <i class="fa fa-graduation-cap"></i> <?php echo htmlspecialchars($s->ClassName); ?>
                </span>
                <?php if ($s->IsFilled > 0) : ?>
                  <span class="label label-success" style="font-size: 11px; padding: 3px 8px; border-radius: 20px;">
                    <i class="fa fa-check"></i> Filled
                  </span>
                <?php else : ?>
                  <span class="label label-warning" style="font-size: 11px; padding: 3px 8px; border-radius: 20px;">
                    <i class="fa fa-clock-o"></i> Pending
                  </span>
                <?php endif; ?>
              </div>

              <h4 style="margin: 0 0 8px; font-weight: 800; color: #1e293b; font-size: 16px;">
                <?php echo htmlspecialchars($s->SheetTitle); ?>
              </h4>

              <?php if (!empty($s->SheetDescription)) : ?>
                <p style="margin: 0 0 14px; font-size: 13px; color: #64748b; line-height: 1.5;">
                  <?php echo htmlspecialchars(mb_strimwidth($s->SheetDescription, 0, 110, '...')); ?>
                </p>
              <?php endif; ?>

              <div style="font-size: 12px; color: #94a3b8; margin-bottom: 15px; display: flex; gap: 15px;">
                <span><i class="fa fa-columns"></i> <?php echo (int)$s->ColumnCount; ?> Columns</span>
                <span><i class="fa fa-users"></i> <?php echo (int)$s->TotalSubmissions; ?> Responses</span>
              </div>
            </div>

            <div style="display: flex; gap: 10px; border-top: 1px solid #f1f5f9; padding-top: 15px;">
              <a href="index.php?q=sheet-fill&id=<?php echo $s->SheetID; ?>" class="btn <?php echo ($s->IsFilled > 0) ? 'btn-default' : 'btn-primary'; ?> btn-sm" style="flex: 1; font-weight: 700; border-radius: 6px; <?php echo ($s->IsFilled == 0) ? 'background: #4f46e5; border-color: #4f46e5;' : ''; ?>">
                <i class="fa fa-pencil"></i> <?php echo ($s->IsFilled > 0) ? 'Edit Entry' : 'Fill Sheet'; ?>
              </a>
              <a href="index.php?q=sheet-view&id=<?php echo $s->SheetID; ?>" class="btn btn-info btn-sm" style="font-weight: 600; border-radius: 6px;" title="View Shared Sheet">
                <i class="fa fa-table"></i> View
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else : ?>
      <div style="text-align: center; padding: 40px 20px; color: #94a3b8;">
        <i class="fa fa-table" style="font-size: 48px; margin-bottom: 15px; color: #cbd5e1;"></i>
        <h4 style="color: #64748b; font-weight: 700; margin-bottom: 6px;">No Assigned Sheets Yet</h4>
        <p style="font-size: 13px; max-width: 420px; margin: 0 auto;">When instructors publish data sheets, they will appear here.</p>
      </div>
    <?php endif; ?>

  <?php elseif ($activeTab === 'peer') : ?>
    <!-- Peer Sheets -->
    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f1f5f9; padding-bottom: 12px; margin-bottom: 20px;">
      <div>
        <h3 style="margin: 0; font-weight: 700; color: #1e293b;"><i class="fa fa-users"></i> Peer Student Data Sheets</h3>
        <p style="margin: 4px 0 0; color: #64748b; font-size: 13px;">Collaborative spreadsheets created by your classmates.</p>
      </div>
      <span class="badge" style="background: #10b981; padding: 6px 12px; font-size: 13px;"><?php echo count($peerSheets); ?> Peer Sheets</span>
    </div>

    <?php if (count($peerSheets) > 0) : ?>
      <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px;">
        <?php foreach ($peerSheets as $s) : ?>
          <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; display: flex; flex-direction: column; justify-content: space-between; transition: all 0.2s ease;"
               onmouseover="this.style.borderColor='#10b981'; this.style.transform='translateY(-2px)';" 
               onmouseout="this.style.borderColor='#e2e8f0'; this.style.transform='none';">
            <div>
              <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px; gap: 8px;">
                <span class="label label-success" style="font-size: 11px; padding: 3px 8px; border-radius: 4px; background: #10b981;">
                  <i class="fa fa-user"></i> Peer Shared
                </span>
                <?php if ($s->IsFilled > 0) : ?>
                  <span class="label label-success" style="font-size: 11px; padding: 3px 8px; border-radius: 20px;">
                    <i class="fa fa-check"></i> Filled
                  </span>
                <?php else : ?>
                  <span class="label label-warning" style="font-size: 11px; padding: 3px 8px; border-radius: 20px;">
                    <i class="fa fa-clock-o"></i> Pending
                  </span>
                <?php endif; ?>
              </div>

              <h4 style="margin: 0 0 8px; font-weight: 800; color: #1e293b; font-size: 16px;">
                <?php echo htmlspecialchars($s->SheetTitle); ?>
              </h4>

              <?php if (!empty($s->SheetDescription)) : ?>
                <p style="margin: 0 0 14px; font-size: 13px; color: #64748b; line-height: 1.5;">
                  <?php echo htmlspecialchars(mb_strimwidth($s->SheetDescription, 0, 110, '...')); ?>
                </p>
              <?php endif; ?>

              <div style="font-size: 12px; color: #94a3b8; margin-bottom: 15px; display: flex; gap: 15px;">
                <span><i class="fa fa-columns"></i> <?php echo (int)$s->ColumnCount; ?> Columns</span>
                <span><i class="fa fa-users"></i> <?php echo (int)$s->TotalSubmissions; ?> Responses</span>
              </div>
            </div>

            <div style="display: flex; gap: 10px; border-top: 1px solid #f1f5f9; padding-top: 15px;">
              <a href="index.php?q=sheet-fill&id=<?php echo $s->SheetID; ?>" class="btn <?php echo ($s->IsFilled > 0) ? 'btn-default' : 'btn-success'; ?> btn-sm" style="flex: 1; font-weight: 700; border-radius: 6px; <?php echo ($s->IsFilled == 0) ? 'background: #10b981; border-color: #10b981;' : ''; ?>">
                <i class="fa fa-pencil"></i> <?php echo ($s->IsFilled > 0) ? 'Edit Entry' : 'Fill Sheet'; ?>
              </a>
              <a href="index.php?q=sheet-view&id=<?php echo $s->SheetID; ?>" class="btn btn-info btn-sm" style="font-weight: 600; border-radius: 6px;" title="View Shared Sheet">
                <i class="fa fa-table"></i> View
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else : ?>
      <div style="text-align: center; padding: 40px 20px; color: #94a3b8;">
        <i class="fa fa-users" style="font-size: 48px; margin-bottom: 15px; color: #cbd5e1;"></i>
        <h4 style="color: #64748b; font-weight: 700; margin-bottom: 6px;">No Peer Sheets Available</h4>
        <p style="font-size: 13px; max-width: 420px; margin: 0 auto;">Sheets created by your fellow classmates will appear here.</p>
      </div>
    <?php endif; ?>

  <?php elseif ($activeTab === 'my') : ?>
    <!-- My Created Sheets -->
    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f1f5f9; padding-bottom: 12px; margin-bottom: 20px;">
      <div>
        <h3 style="margin: 0; font-weight: 700; color: #1e293b;"><i class="fa fa-folder-open"></i> My Created Custom Sheets</h3>
        <p style="margin: 4px 0 0; color: #64748b; font-size: 13px;">Manage your custom spreadsheets, view responses, and export data.</p>
      </div>
      <a href="index.php?q=studentsheet-add" class="btn btn-primary btn-sm" style="font-weight: 700; border-radius: 6px;">
        <i class="fa fa-plus"></i> Create New Sheet
      </a>
    </div>

    <?php if (count($mySheets) > 0) : ?>
      <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px;">
        <?php foreach ($mySheets as $s) : ?>
          <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
              <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px; gap: 8px;">
                <span class="label <?php echo $s->Status === 'Active' ? 'label-success' : 'label-default'; ?>" style="font-size: 11px; padding: 3px 8px; border-radius: 4px;">
                  <?php echo htmlspecialchars($s->Status); ?>
                </span>
                <span class="label label-primary" style="font-size: 11px; padding: 3px 8px; border-radius: 4px;">
                  🎓 <?php echo htmlspecialchars($s->ClassName); ?>
                </span>
              </div>

              <h4 style="margin: 0 0 8px; font-weight: 800; color: #1e293b; font-size: 16px;">
                <?php echo htmlspecialchars($s->SheetTitle); ?>
              </h4>

              <?php if (!empty($s->SheetDescription)) : ?>
                <p style="margin: 0 0 14px; font-size: 13px; color: #64748b; line-height: 1.5;">
                  <?php echo htmlspecialchars(mb_strimwidth($s->SheetDescription, 0, 110, '...')); ?>
                </p>
              <?php endif; ?>

              <div style="font-size: 12px; color: #94a3b8; margin-bottom: 15px; display: flex; gap: 15px;">
                <span><i class="fa fa-columns"></i> <?php echo (int)$s->ColumnCount; ?> Columns</span>
                <span><i class="fa fa-users"></i> <?php echo (int)$s->TotalSubmissions; ?> Responses</span>
              </div>
            </div>

            <div style="border-top: 1px solid #f1f5f9; padding-top: 12px;">
              <div style="display: flex; gap: 6px; margin-bottom: 8px;">
                <a href="index.php?q=sheet-view&id=<?php echo $s->SheetID; ?>" class="btn btn-info btn-xs" style="flex: 1; font-weight: 600; border-radius: 4px; padding: 5px;">
                  <i class="fa fa-table"></i> View Grid
                </a>
                <a href="studentsheet_controller.php?action=export_csv&id=<?php echo $s->SheetID; ?>" class="btn btn-success btn-xs" style="flex: 1; font-weight: 600; border-radius: 4px; padding: 5px; background: #107c41; border-color: #107c41;">
                  <i class="fa fa-file-excel-o"></i> Export CSV
                </a>
              </div>
              <div style="display: flex; gap: 6px;">
                <a href="index.php?q=studentsheet-edit&id=<?php echo $s->SheetID; ?>" class="btn btn-default btn-xs" style="flex: 1; font-weight: 600; border-radius: 4px; padding: 4px;">
                  <i class="fa fa-pencil"></i> Edit
                </a>
                <a href="studentsheet_controller.php?action=delete&id=<?php echo $s->SheetID; ?>" class="btn btn-danger btn-xs" onclick="return confirm('Delete this sheet and all peer responses?');" style="flex: 1; font-weight: 600; border-radius: 4px; padding: 4px;">
                  <i class="fa fa-trash"></i> Delete
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else : ?>
      <div style="text-align: center; padding: 40px 20px; color: #94a3b8;">
        <?php if ($canCreateSheet) : ?>
          <i class="fa fa-plus-square-o" style="font-size: 48px; margin-bottom: 15px; color: #cbd5e1;"></i>
          <h4 style="color: #64748b; font-weight: 700; margin-bottom: 6px;">You Haven't Created Any Custom Sheets Yet</h4>
          <p style="font-size: 13px; max-width: 420px; margin: 0 auto 15px;">
            Create a collaborative data sheet with dynamic columns to collect info from your project team or classmates.
          </p>
          <a href="index.php?q=studentsheet-add" class="btn btn-primary btn-md" style="font-weight: 700; border-radius: 8px;">
            <i class="fa fa-plus-circle"></i> Create Your First Sheet
          </a>
        <?php else : ?>
          <i class="fa fa-lock" style="font-size: 48px; margin-bottom: 15px; color: #f59e0b;"></i>
          <h4 style="color: #b45309; font-weight: 700; margin-bottom: 6px;">Sheet Creation Permission Required</h4>
          <p style="font-size: 13px; max-width: 460px; margin: 0 auto 15px; color: #78716c;">
            Custom sheet creation is restricted by the Administrator. If you need permission to create spreadsheets or data tables for your team, please contact your instructor or administrator.
          </p>
          <a href="index.php?q=contact" class="btn btn-warning btn-md" style="font-weight: 700; border-radius: 8px; background: #d97706; border-color: #b45309; color: #fff;">
            <i class="fa fa-envelope"></i> Contact Administrator
          </a>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</div>
