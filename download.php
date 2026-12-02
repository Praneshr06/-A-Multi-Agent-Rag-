<div class="page-header">
  <h1><?php echo $title; ?></h1>
  <ol class="breadcrumb">
    <li><a href="index.php">Home</a></li>
    <li class="active">Downloads</li>
  </ol>
</div>

<div class="two-col">
  <div class="content-card">
    <h3><i class="fa fa-file-pdf-o"></i> PDF Downloads</h3>
    <div class="table-responsive">
      <table id="example" class="table table-bordered">
        <thead>
          <tr>
            <th width="2%">#</th>
            <th>Chapter</th>
            <th>Title</th>
            <th width="10%">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sql = "SELECT * FROM tbllesson WHERE Category='Docs'";
          $mydb->setQuery($sql);
          $cur = $mydb->loadResultList();
          foreach ($cur as $result) {
              echo '<tr>';
              echo '<td></td>';
              echo '<td>'.$result->LessonChapter.'</td>';
              echo '<td>'.$result->LessonTitle.'</td>';
              echo '<td><a href="'.web_root.'admin/modules/lesson/'.$result->FileLocation.'" class="btn btn-xs btn-info" download><i class="fa fa-download"></i> Download</a></td>';
              echo '</tr>';
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="content-card">
    <h3><i class="fa fa-film"></i> Video Downloads</h3>
    <div class="table-responsive">
      <table id="example2" class="table table-bordered">
        <thead>
          <tr>
            <th width="2%">#</th>
            <th>Description</th>
            <th width="10%">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sql = "SELECT * FROM tbllesson WHERE Category='Video'";
          $mydb->setQuery($sql);
          $cur = $mydb->loadResultList();
          foreach ($cur as $result) {
              echo '<tr>';
              echo '<td></td>';
              echo '<td>'.$result->LessonTitle.'</td>';
              echo '<td><a href="'.web_root.'admin/modules/lesson/'.$result->FileLocation.'" class="btn btn-xs btn-info" download><i class="fa fa-download"></i> Download</a></td>';
              echo '</tr>';
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
