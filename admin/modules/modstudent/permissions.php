<?php
check_message();
ensure_student_profile_columns();

global $mydb;

// Fetch all students
$mydb->setQuery("SELECT * FROM `tblstudent` ORDER BY Fname, Lname");
$allStudents = $mydb->loadResultList();

$totalStudents = count($allStudents);
$formAllowedCount = 0;
$sheetAllowedCount = 0;
$bothAllowedCount = 0;
$noneAllowedCount = 0;

foreach ($allStudents as $st) {
  $hasForm = !empty($st->CanCreateForm);
  $hasSheet = !empty($st->CanCreateSheet);

  if ($hasForm) $formAllowedCount++;
  if ($hasSheet) $sheetAllowedCount++;
  if ($hasForm && $hasSheet) $bothAllowedCount++;
  if (!$hasForm && !$hasSheet) $noneAllowedCount++;
}
?>

<div class="row" style="margin-bottom: 20px;">
  <div class="col-lg-12">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; border-bottom: 2px solid #e2e8f0; padding-bottom: 15px;">
      <div>
        <h1 style="margin: 0; font-size: 26px; font-weight: 800; color: #1e293b;">
          <i class="fa fa-shield" style="color: #6366f1;"></i> Student Access &amp; Permissions
        </h1>
        <p class="text-muted" style="margin: 4px 0 0; font-size: 13px;">
          Grant or revoke permissions for students to create survey forms and custom data sheets.
        </p>
      </div>
      <div style="display: flex; gap: 8px; flex-wrap: wrap;">
        <a href="index.php" class="btn btn-default btn-sm" style="font-weight: 600;">
          <i class="fa fa-users"></i> All Students List
        </a>
        <a href="../forms/index.php" class="btn btn-default btn-sm" style="font-weight: 600;">
          <i class="fa fa-wpforms"></i> Forms Hub
        </a>
        <a href="../sheets/route.php" class="btn btn-default btn-sm" style="font-weight: 600;">
          <i class="fa fa-table"></i> Sheets Hub
        </a>
      </div>
    </div>
  </div>
</div>

<!-- KPI Summary Cards -->
<div class="row" style="margin-bottom: 25px;">
  <div class="col-md-3 col-sm-6" style="margin-bottom: 15px;">
    <div style="background: white; border-radius: 12px; padding: 18px; border: 1px solid #e2e8f0; box-shadow: 0 2px 4px rgba(0,0,0,0.04); display: flex; align-items: center; gap: 14px;">
      <div style="width: 48px; height: 48px; border-radius: 10px; background: #e0e7ff; color: #4338ca; display: flex; align-items: center; justify-content: center; font-size: 22px;">
        <i class="fa fa-users"></i>
      </div>
      <div>
        <div style="font-size: 12px; color: #64748b; font-weight: 700; text-transform: uppercase;">Total Students</div>
        <div style="margin: 2px 0 0; color: #1e293b; font-weight: 800; font-size: 22px;"><?php echo $totalStudents; ?></div>
      </div>
    </div>
  </div>

  <div class="col-md-3 col-sm-6" style="margin-bottom: 15px;">
    <div style="background: white; border-radius: 12px; padding: 18px; border: 1px solid #e2e8f0; box-shadow: 0 2px 4px rgba(0,0,0,0.04); display: flex; align-items: center; gap: 14px;">
      <div style="width: 48px; height: 48px; border-radius: 10px; background: #e0e7ff; color: #6366f1; display: flex; align-items: center; justify-content: center; font-size: 22px;">
        <i class="fa fa-wpforms"></i>
      </div>
      <div>
        <div style="font-size: 12px; color: #64748b; font-weight: 700; text-transform: uppercase;">Form Creators</div>
        <div style="margin: 2px 0 0; color: #4f46e5; font-weight: 800; font-size: 22px;"><?php echo $formAllowedCount; ?> <span style="font-size: 13px; font-weight: 500; color: #94a3b8;">/ <?php echo $totalStudents; ?></span></div>
      </div>
    </div>
  </div>

  <div class="col-md-3 col-sm-6" style="margin-bottom: 15px;">
    <div style="background: white; border-radius: 12px; padding: 18px; border: 1px solid #e2e8f0; box-shadow: 0 2px 4px rgba(0,0,0,0.04); display: flex; align-items: center; gap: 14px;">
      <div style="width: 48px; height: 48px; border-radius: 10px; background: #dcfce7; color: #15803d; display: flex; align-items: center; justify-content: center; font-size: 22px;">
        <i class="fa fa-table"></i>
      </div>
      <div>
        <div style="font-size: 12px; color: #64748b; font-weight: 700; text-transform: uppercase;">Sheet Creators</div>
        <div style="margin: 2px 0 0; color: #16a34a; font-weight: 800; font-size: 22px;"><?php echo $sheetAllowedCount; ?> <span style="font-size: 13px; font-weight: 500; color: #94a3b8;">/ <?php echo $totalStudents; ?></span></div>
      </div>
    </div>
  </div>

  <div class="col-md-3 col-sm-6" style="margin-bottom: 15px;">
    <div style="background: white; border-radius: 12px; padding: 18px; border: 1px solid #e2e8f0; box-shadow: 0 2px 4px rgba(0,0,0,0.04); display: flex; align-items: center; gap: 14px;">
      <div style="width: 48px; height: 48px; border-radius: 10px; background: #fee2e2; color: #b91c1c; display: flex; align-items: center; justify-content: center; font-size: 22px;">
        <i class="fa fa-lock"></i>
      </div>
      <div>
        <div style="font-size: 12px; color: #64748b; font-weight: 700; text-transform: uppercase;">Restricted</div>
        <div style="margin: 2px 0 0; color: #dc2626; font-weight: 800; font-size: 22px;"><?php echo $noneAllowedCount; ?> <span style="font-size: 13px; font-weight: 500; color: #94a3b8;">students</span></div>
      </div>
    </div>
  </div>
</div>

<!-- Quick Global Access Controls Card -->
<div class="panel panel-default" style="border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 2px 4px rgba(0,0,0,0.04); margin-bottom: 25px;">
  <div class="panel-heading" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; border-radius: 12px 12px 0 0; font-weight: 700; color: #334155;">
    <i class="fa fa-bolt" style="color: #f59e0b;"></i> Quick System-Wide Permission Actions
  </div>
  <div class="panel-body" style="padding: 18px;">
    <div class="row">
      <div class="col-md-6" style="margin-bottom: 10px;">
        <div style="font-weight: 600; font-size: 13px; margin-bottom: 8px; color: #475569;">
          <i class="fa fa-wpforms" style="color: #6366f1;"></i> Form Creation Access (All Students):
        </div>
        <div class="btn-group">
          <a href="controller.php?action=grant_all_form" onclick="return confirm('Grant Form Creation access to ALL students?');" class="btn btn-sm btn-success">
            <i class="fa fa-check"></i> Grant to All Students
          </a>
          <a href="controller.php?action=revoke_all_form" onclick="return confirm('Revoke Form Creation access from ALL students?');" class="btn btn-sm btn-default" style="color: #b91c1c;">
            <i class="fa fa-ban"></i> Revoke from All
          </a>
        </div>
      </div>
      <div class="col-md-6" style="margin-bottom: 10px;">
        <div style="font-weight: 600; font-size: 13px; margin-bottom: 8px; color: #475569;">
          <i class="fa fa-table" style="color: #10b981;"></i> Custom Sheet Creation Access (All Students):
        </div>
        <div class="btn-group">
          <a href="controller.php?action=grant_all_sheet" onclick="return confirm('Grant Sheet Creation access to ALL students?');" class="btn btn-sm btn-success">
            <i class="fa fa-check"></i> Grant to All Students
          </a>
          <a href="controller.php?action=revoke_all_sheet" onclick="return confirm('Revoke Sheet Creation access from ALL students?');" class="btn btn-sm btn-default" style="color: #b91c1c;">
            <i class="fa fa-ban"></i> Revoke from All
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Bulk and Individual Permission Management Form -->
<form action="controller.php?action=bulk_permissions" method="POST" id="permissionsForm">
  <div class="panel panel-default" style="border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 2px 4px rgba(0,0,0,0.04);">
    <div class="panel-heading" style="background: white; border-bottom: 1px solid #e2e8f0; padding: 14px 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
      <div style="font-weight: 700; font-size: 15px; color: #1e293b;">
        <i class="fa fa-list"></i> Individual Student Permission Matrix
      </div>
      <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
        <select name="bulk_action" class="form-control input-sm" style="width: auto; display: inline-block; font-weight: 600; border-radius: 6px;" required>
          <option value="">-- Apply to Selected --</option>
          <option value="grant_both">✅ Grant Both (Form &amp; Sheet)</option>
          <option value="revoke_both">🚫 Revoke Both (Form &amp; Sheet)</option>
          <option value="grant_form">📝 Grant Form Creation Only</option>
          <option value="revoke_form">❌ Revoke Form Creation</option>
          <option value="grant_sheet">📊 Grant Sheet Creation Only</option>
          <option value="revoke_sheet">❌ Revoke Sheet Creation</option>
        </select>
        <button type="submit" class="btn btn-primary btn-sm" style="font-weight: 600; border-radius: 6px;">
          <i class="fa fa-check-square-o"></i> Apply to Selected
        </button>
      </div>
    </div>

    <div class="panel-body" style="padding: 0;">
      <table id="permTable" class="table table-striped table-hover" cellspacing="0" style="margin-bottom: 0; font-size: 13px;">
        <thead style="background: #f8fafc;">
          <tr>
            <th width="3%" style="text-align: center;"><input type="checkbox" id="chkall" onclick="checkall('selector')"></th>
            <th>Student Name</th>
            <th>Register No</th>
            <th>Department &amp; Year</th>
            <th>Username</th>
            <th style="text-align: center; width: 180px;">Form Creation Access</th>
            <th style="text-align: center; width: 180px;">Sheet Creation Access</th>
            <th style="text-align: center; width: 120px;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($allStudents as $res) : 
            $canForm = !empty($res->CanCreateForm);
            $canSheet = !empty($res->CanCreateSheet);
            $regNo = !empty($res->RegisterNo) ? $res->RegisterNo : '—';
            $dept = !empty($res->Department) ? $res->Department : '—';
            $yr = !empty($res->YearLevel) ? $res->YearLevel : '—';
          ?>
            <tr>
              <td align="center" style="vertical-align: middle;">
                <input type="checkbox" name="selector[]" value="<?php echo (int)$res->StudentID; ?>">
              </td>
              <td style="vertical-align: middle;">
                <div style="font-weight: 700; color: #1e293b;">
                  <?php echo htmlspecialchars($res->Fname . ' ' . $res->Lname); ?>
                </div>
              </td>
              <td style="vertical-align: middle;">
                <span class="label label-default" style="font-size: 11px;"><?php echo htmlspecialchars($regNo); ?></span>
              </td>
              <td style="vertical-align: middle;">
                <?php echo htmlspecialchars($dept . ' (' . $yr . ')'); ?>
              </td>
              <td style="vertical-align: middle; color: #64748b;">
                <?php echo htmlspecialchars($res->STUDUSERNAME); ?>
              </td>
              <td align="center" style="vertical-align: middle;">
                <?php if ($canForm) : ?>
                  <a href="controller.php?action=toggle_permission&type=form&id=<?php echo (int)$res->StudentID; ?>&return=permissions" 
                     class="btn btn-success btn-xs" style="font-weight: 600; padding: 4px 10px; border-radius: 6px;" 
                     title="Click to Revoke Form Creation">
                    <i class="fa fa-check-circle"></i> Allowed (Click to Revoke)
                  </a>
                <?php else : ?>
                  <a href="controller.php?action=toggle_permission&type=form&id=<?php echo (int)$res->StudentID; ?>&return=permissions" 
                     class="btn btn-default btn-xs" style="font-weight: 600; padding: 4px 10px; border-radius: 6px; color: #b91c1c; background: #fee2e2; border-color: #fca5a5;" 
                     title="Click to Grant Form Creation">
                    <i class="fa fa-ban"></i> Restricted (Click to Grant)
                  </a>
                <?php endif; ?>
              </td>
              <td align="center" style="vertical-align: middle;">
                <?php if ($canSheet) : ?>
                  <a href="controller.php?action=toggle_permission&type=sheet&id=<?php echo (int)$res->StudentID; ?>&return=permissions" 
                     class="btn btn-success btn-xs" style="font-weight: 600; padding: 4px 10px; border-radius: 6px;" 
                     title="Click to Revoke Sheet Creation">
                    <i class="fa fa-check-circle"></i> Allowed (Click to Revoke)
                  </a>
                <?php else : ?>
                  <a href="controller.php?action=toggle_permission&type=sheet&id=<?php echo (int)$res->StudentID; ?>&return=permissions" 
                     class="btn btn-default btn-xs" style="font-weight: 600; padding: 4px 10px; border-radius: 6px; color: #b91c1c; background: #fee2e2; border-color: #fca5a5;" 
                     title="Click to Grant Sheet Creation">
                    <i class="fa fa-ban"></i> Restricted (Click to Grant)
                  </a>
                <?php endif; ?>
              </td>
              <td align="center" style="vertical-align: middle;">
                <a href="index.php?view=view&id=<?php echo (int)$res->StudentID; ?>" class="btn btn-info btn-xs" title="View Profile"><i class="fa fa-eye"></i></a>
                <a href="index.php?view=edit&id=<?php echo (int)$res->StudentID; ?>" class="btn btn-primary btn-xs" title="Edit Student"><i class="fa fa-pencil"></i></a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</form>

<script>
$(function () {
  if ($('#permTable').length) {
    $('#permTable').DataTable({
      bSort: true,
      pageLength: 25,
      scrollCollapse: true
    });
  }
});
</script>
