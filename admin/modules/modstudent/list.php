<?php
check_message();
ensure_student_profile_columns();
?>
<style type="text/css">
	#studentTable {
		white-space: nowrap;
	}
</style>
<div class="row">
  <div class="col-lg-12">
    <h1 class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
      <span>
        List of Students
        <small>| <a href="index.php?view=add"><i class="fa fa-plus-circle"></i> New</a> |</small>
      </span>
      <a href="index.php?view=permissions" class="btn btn-sm btn-primary" style="font-weight: 700; border-radius: 6px;">
        <i class="fa fa-shield"></i> Manage Student Access &amp; Permissions
      </a>
    </h1>
  </div>
</div>

<form action="controller.php?action=delete" method="POST">
  <table id="studentTable" class="table table-striped table-bordered table-hover" cellspacing="0" style="font-size:12px">
    <thead>
      <tr>
        <th width="3%"><input type="checkbox" id="chkall" onclick="checkall('selector')"></th>
        <th>Name</th>
        <th>Register No</th>
        <th>Department</th>
        <th>Year</th>
        <th>Username</th>
        <th style="text-align:center;">Form Access</th>
        <th style="text-align:center;">Sheet Access</th>
        <th width="14%">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $mydb->setQuery("SELECT * FROM `tblstudent` ORDER BY Fname, Lname");
      $cur = $mydb->loadResultList();

      foreach ($cur as $result) {
        $registerNo = !empty($result->RegisterNo) ? $result->RegisterNo : '—';
        $department = !empty($result->Department) ? $result->Department : '—';
        $yearLevel = !empty($result->YearLevel) ? $result->YearLevel : '—';
        $username = !empty($result->STUDUSERNAME) ? $result->STUDUSERNAME : '—';
        $canForm = !empty($result->CanCreateForm);
        $canSheet = !empty($result->CanCreateSheet);

        echo '<tr>';
        echo '<td align="center"><input type="checkbox" name="selector[]" value="' . (int) $result->StudentID . '"></td>';
        echo '<td><strong>' . htmlspecialchars($result->Fname . ' ' . $result->Lname) . '</strong></td>';
        echo '<td>' . htmlspecialchars($registerNo) . '</td>';
        echo '<td>' . htmlspecialchars($department) . '</td>';
        echo '<td>' . htmlspecialchars($yearLevel) . '</td>';
        echo '<td>' . htmlspecialchars($username) . '</td>';
        echo '<td align="center">';
        if ($canForm) {
          echo '<a href="controller.php?action=toggle_permission&type=form&id=' . (int) $result->StudentID . '" class="btn btn-success btn-xs" title="Click to Revoke Form Creation"><i class="fa fa-check-circle"></i> Allowed</a>';
        } else {
          echo '<a href="controller.php?action=toggle_permission&type=form&id=' . (int) $result->StudentID . '" class="btn btn-default btn-xs" style="color:#b91c1c; background:#fee2e2; border-color:#fca5a5;" title="Click to Grant Form Creation"><i class="fa fa-ban"></i> Restricted</a>';
        }
        echo '</td>';
        echo '<td align="center">';
        if ($canSheet) {
          echo '<a href="controller.php?action=toggle_permission&type=sheet&id=' . (int) $result->StudentID . '" class="btn btn-success btn-xs" title="Click to Revoke Sheet Creation"><i class="fa fa-check-circle"></i> Allowed</a>';
        } else {
          echo '<a href="controller.php?action=toggle_permission&type=sheet&id=' . (int) $result->StudentID . '" class="btn btn-default btn-xs" style="color:#b91c1c; background:#fee2e2; border-color:#fca5a5;" title="Click to Grant Sheet Creation"><i class="fa fa-ban"></i> Restricted</a>';
        }
        echo '</td>';
        echo '<td align="center">';
        echo '<a href="../report/index.php?view=student-report&id=' . (int) $result->StudentID . '" class="btn btn-warning btn-xs" title="View 360° Academic & Performance Report" style="background:#f59e0b; border-color:#f59e0b; color:white;"><i class="fa fa-bar-chart"></i></a> ';
        echo '<a href="index.php?view=view&id=' . (int) $result->StudentID . '" class="btn btn-info btn-xs" title="View Profile"><i class="fa fa-eye"></i></a> ';
        echo '<a href="index.php?view=edit&id=' . (int) $result->StudentID . '" class="btn btn-primary btn-xs" title="Edit"><i class="fa fa-pencil"></i></a> ';
        echo '<a href="../lesson/index.php?view=createcall&student_id=' . (int) $result->StudentID . '" class="btn btn-success btn-xs" title="Create 1-on-1 Call"><i class="fa fa-video-camera"></i></a>';
        echo '</td>';
        echo '</tr>';
      }
      ?>
    </tbody>
  </table>

  <div class="btn-group">
    <a href="index.php?view=add" class="btn btn-default"><i class="fa fa-plus"></i> New Student</a>
    <button type="submit" class="btn btn-default" name="delete"><span class="glyphicon glyphicon-trash"></span> Delete Selected</button>
  </div>
</form>

<script>
$(function () {
  if ($('#studentTable').length) {
    $('#studentTable').DataTable({
      bSort: false,
      scrollCollapse: true
    });
  }
});
</script>
