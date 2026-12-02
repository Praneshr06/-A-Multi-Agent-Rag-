<?php ensure_student_profile_columns(); ?>
<div class="container">
  <form class="form-horizontal span6" action="controller.php?action=add" method="POST">
    <div class="row">
      <div class="col-lg-12">
        <h1 class="page-header">New Student</h1>
      </div>
    </div>

    <?php include 'form_fields.php'; ?>

    <div class="form-group">
      <div class="col-md-8">
        <label class="col-md-4 control-label" for="idno"></label>
        <div class="col-md-8">
          <button class="btn btn_kcctc" name="studsave" type="submit"><strong>Save</strong></button>
          <a href="index.php" class="btn btn_kcctc"><span class="glyphicon glyphicon-arrow-left"></span>&nbsp;List Of Students</a>
        </div>
      </div>
    </div>
  </form>
</div>
