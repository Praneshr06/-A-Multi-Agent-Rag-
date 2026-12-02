<?php
$sheets = CustomSheet::get_all();

$totalSheets = count($sheets);
$activeSheets = 0;
$totalResponses = 0;
foreach ($sheets as $s) {
    if ($s->Status === 'Active') $activeSheets++;
    $totalResponses += (int)$s->ResponseCount;
}
?>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
  <div>
    <h1><i class="fa fa-table" style="color: #6366f1;"></i> Custom Data Sheets</h1>
    <ol class="breadcrumb">
      <li><a href="<?php echo web_root; ?>admin/index.php">Admin</a></li>
      <li><a href="route.php">Sheets</a></li>
      <li class="active">Custom Sheets</li>
    </ol>
  </div>
  <div style="display: flex; gap: 10px; flex-wrap: wrap;">
    <a href="../modstudent/index.php?view=permissions" class="btn btn-warning" style="font-weight: 700; border-radius: 6px;">
      <i class="fa fa-shield"></i> Manage Student Sheet Access
    </a>
    <a href="route.php" class="btn btn-default" style="font-weight: 600;">
      <i class="fa fa-arrow-left"></i> Sheets Hub
    </a>
    <a href="route.php?view=add_sheet" class="btn btn-primary" style="font-weight: 600; background: linear-gradient(135deg, #4f46e5, #7c3aed); border: none;">
      <i class="fa fa-plus-circle"></i> Create New Sheet
    </a>
  </div>
</div>

<div class="row" style="margin-bottom: 25px;">
  <div class="col-md-4">
    <div class="info-card" style="background: white; border-radius: 12px; padding: 20px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 16px;">
      <div style="width: 52px; height: 52px; border-radius: 12px; background: #e0e7ff; color: #4338ca; display: flex; align-items: center; justify-content: center; font-size: 24px;">
        <i class="fa fa-file-text"></i>
      </div>
      <div>
        <span style="font-size: 13px; color: #64748b; font-weight: 600; text-transform: uppercase;">Total Sheets</span>
        <h2 style="margin: 4px 0 0; color: #1e293b; font-weight: 800; font-size: 24px;"><?php echo $totalSheets; ?></h2>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="info-card" style="background: white; border-radius: 12px; padding: 20px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 16px;">
      <div style="width: 52px; height: 52px; border-radius: 12px; background: #dcfce7; color: #15803d; display: flex; align-items: center; justify-content: center; font-size: 24px;">
        <i class="fa fa-check-circle"></i>
      </div>
      <div>
        <span style="font-size: 13px; color: #64748b; font-weight: 600; text-transform: uppercase;">Active Sheets</span>
        <h2 style="margin: 4px 0 0; color: #16a34a; font-weight: 800; font-size: 24px;"><?php echo $activeSheets; ?></h2>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="info-card" style="background: white; border-radius: 12px; padding: 20px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 16px;">
      <div style="width: 52px; height: 52px; border-radius: 12px; background: #fef3c7; color: #b45309; display: flex; align-items: center; justify-content: center; font-size: 24px;">
        <i class="fa fa-users"></i>
      </div>
      <div>
        <span style="font-size: 13px; color: #64748b; font-weight: 600; text-transform: uppercase;">Total Filled Responses</span>
        <h2 style="margin: 4px 0 0; color: #d97706; font-weight: 800; font-size: 24px;"><?php echo $totalResponses; ?></h2>
      </div>
    </div>
  </div>
</div>

<div class="content-card" style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #f1f5f9; padding-bottom: 15px;">
    <h3 style="margin: 0; font-weight: 700; color: #1e293b;"><i class="fa fa-list-alt"></i> Available Custom Sheets</h3>
    <span class="badge" style="background: #6366f1; padding: 6px 12px; font-size: 13px;"><?php echo count($sheets); ?> Sheets Found</span>
  </div>

  <?php if (count($sheets) > 0) : ?>
    <div class="table-responsive">
      <table id="example" class="table table-hover table-bordered" style="vertical-align: middle;">
        <thead>
          <tr style="background: #f8fafc;">
            <th style="width: 50px; text-align: center;">#</th>
            <th>Sheet Title &amp; Description</th>
            <th>Classroom Target</th>
            <th style="text-align: center;">Academic Info</th>
            <th style="text-align: center;">Columns</th>
            <th style="text-align: center;">Submissions</th>
            <th style="text-align: center;">Status</th>
            <th style="text-align: center; width: 220px;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($sheets as $index => $s) : ?>
            <tr>
              <td style="text-align: center; font-weight: 600;"><?php echo $index + 1; ?></td>
              <td>
                <a href="route.php?view=view_sheet&id=<?php echo $s->SheetID; ?>" style="font-weight: 700; font-size: 15px; color: #4f46e5; text-decoration: none;">
                  <?php echo htmlspecialchars($s->SheetTitle); ?>
                </a>
                <?php if (!empty($s->SheetDescription)) : ?>
                  <p style="margin: 4px 0 0; font-size: 12px; color: #64748b; line-height: 1.4;">
                    <?php echo htmlspecialchars(mb_strimwidth($s->SheetDescription, 0, 90, '...')); ?>
                  </p>
                <?php endif; ?>
                <small style="color: #94a3b8; font-size: 11px; display: block; margin-top: 4px;">
                  Created on <?php echo date('M d, Y', strtotime($s->CreatedAt)); ?>
                </small>
              </td>
              <td>
                <span class="label label-default" style="font-size: 12px; background: #e2e8f0; color: #334155; padding: 4px 8px; border-radius: 4px;">
                  <i class="fa fa-graduation-cap"></i> <?php echo htmlspecialchars($s->ClassName); ?>
                </span>
              </td>
              <td style="text-align: center;">
                <span style="font-size: 12px; font-weight: 600; color: #475569;">
                  Year <?php echo htmlspecialchars($s->AcademicYear); ?> (T<?php echo htmlspecialchars($s->Term); ?>)
                </span>
              </td>
              <td style="text-align: center;">
                <span class="badge" style="background: #818cf8;"><?php echo (int)$s->ColumnCount; ?> Cols</span>
              </td>
              <td style="text-align: center;">
                <a href="route.php?view=view_sheet&id=<?php echo $s->SheetID; ?>" class="badge" style="background: #10b981; text-decoration: none; padding: 5px 10px; font-size: 12px;">
                  <i class="fa fa-users"></i> <?php echo (int)$s->ResponseCount; ?> Filled
                </a>
              </td>
              <td style="text-align: center;">
                <?php if ($s->Status === 'Active') : ?>
                  <span class="label label-success" style="padding: 4px 10px; border-radius: 20px; font-size: 11px;">Active</span>
                <?php else : ?>
                  <span class="label label-danger" style="padding: 4px 10px; border-radius: 20px; font-size: 11px;">Closed</span>
                <?php endif; ?>
              </td>
              <td style="text-align: center;">
                <div class="btn-group btn-group-sm">
                  <a href="route.php?view=view_sheet&id=<?php echo $s->SheetID; ?>" class="btn btn-info" title="View Spreadsheet">
                    <i class="fa fa-eye"></i> View
                  </a>
                  <a href="custom_sheet_controller.php?action=export_csv&id=<?php echo $s->SheetID; ?>" class="btn btn-success" title="Export CSV">
                    <i class="fa fa-file-excel-o"></i>
                  </a>
                  <a href="route.php?view=edit_sheet&id=<?php echo $s->SheetID; ?>" class="btn btn-warning" title="Edit Schema">
                    <i class="fa fa-pencil"></i>
                  </a>
                  <a href="custom_sheet_controller.php?action=delete&id=<?php echo $s->SheetID; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this sheet and all student responses?');" title="Delete">
                    <i class="fa fa-trash"></i>
                  </a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else : ?>
    <div style="text-align: center; padding: 50px 20px; color: #94a3b8;">
      <i class="fa fa-table" style="font-size: 56px; margin-bottom: 20px; color: #cbd5e1;"></i>
      <h3 style="color: #64748b; font-weight: 700; margin-bottom: 10px;">No Custom Sheets Created Yet</h3>
      <p style="max-width: 500px; margin: 0 auto 20px; font-size: 14px;">
        Create a customized data sheet with dynamic columns (e.g. project registrations, internship info, elective topic selections) for your students to fill.
      </p>
      <a href="route.php?view=add_sheet" class="btn btn-primary btn-md" style="font-weight: 700; border-radius: 8px;">
        <i class="fa fa-plus-circle"></i> Create First Sheet
      </a>
    </div>
  <?php endif; ?>
</div>
