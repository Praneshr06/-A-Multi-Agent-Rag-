<?php
if (!isset($_SESSION['USERID'])) {
    redirect(web_root . "admin/index.php");
}
?>
<div class="row">
  <div class="col-lg-12">
    <h1 class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
      <span>
        Student Forms
        <small>| <label class="label label-xs" style="font-size: 12px">
          <a href="index.php?view=add"><i class="fa fa-plus-circle fw-fa"></i> Create Form</a>
        </label> |</small>
      </span>
      <a href="../modstudent/index.php?view=permissions" class="btn btn-sm btn-warning" style="font-weight: 700; border-radius: 6px;">
        <i class="fa fa-shield"></i> Manage Student Creation Access
      </a>
    </h1>
  </div>
</div>

<table id="example" class="table table-bordered table-hover" cellspacing="0" style="font-size:12px">
  <thead>
    <tr>
      <th>No.</th>
      <th>Form Title</th>
      <th>Category</th>
      <th>Description</th>
      <th>Status</th>
      <th>Fields</th>
      <th>Submissions</th>
      <th>Created</th>
      <th width="15%">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $mydb->setQuery("SELECT f.*,
        (SELECT COUNT(*) FROM tblformfield ff WHERE ff.FormID = f.FormID) AS FieldCount,
        (SELECT COUNT(*) FROM tblformsubmission fs WHERE fs.FormID = f.FormID) AS SubmissionCount
        FROM tblform f
        ORDER BY f.FormID DESC");
    $cur = $mydb->loadResultList();

    $categoryLabels = array(
        'assignment' => 'Assignment',
        'feedback' => 'Feedback',
        'quiz' => 'Quiz',
        'registration' => 'Registration'
    );

    foreach ($cur as $result) {
        echo '<tr>';
        echo '<td width="5%" align="center"></td>';
        echo '<td>' . htmlspecialchars($result->FormTitle) . '</td>';
        $cat = isset($result->FormCategory) ? $result->FormCategory : 'assignment';
        echo '<td>' . htmlspecialchars(isset($categoryLabels[$cat]) ? $categoryLabels[$cat] : ucfirst($cat)) . '</td>';
        echo '<td class="tds">' . htmlspecialchars($result->FormDescription) . '</td>';
        echo '<td><span class="label label-' . ($result->Status == 'Active' ? 'success' : 'default') . '">' . htmlspecialchars($result->Status) . '</span></td>';
        echo '<td>' . (int) $result->FieldCount . '</td>';
        echo '<td><a href="index.php?view=submissions&id=' . $result->FormID . '">' . (int) $result->SubmissionCount . ' response(s)</a></td>';
        echo '<td>' . date('M d, Y', strtotime($result->CreatedAt)) . '</td>';
        echo '<td>
            <a title="View Submissions" href="index.php?view=submissions&id=' . $result->FormID . '" class="btn btn-info btn-xs"><i class="fa fa-list"></i></a>
            <a title="Export as Sheet (.csv)" href="controller.php?action=export_sheet&id=' . $result->FormID . '" class="btn btn-success btn-xs" style="background:#107c41; border-color:#107c41;"><i class="fa fa-file-excel-o"></i></a>
            <a title="Edit" href="index.php?view=edit&id=' . $result->FormID . '" class="btn btn-primary btn-xs"><i class="fa fa-pencil fa-fw"></i></a>
            <a title="Delete" href="controller.php?action=delete&id=' . $result->FormID . '" class="btn btn-danger btn-xs" onclick="return confirm(\'Delete this form and all submissions?\');"><i class="fa fa-bitbucket fa-fw"></i></a>
          </td>';
        echo '</tr>';
    }
    ?>
  </tbody>
</table>
