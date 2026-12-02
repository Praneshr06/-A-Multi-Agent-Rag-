<div class="page-header">
  <h1><?php echo $title; ?></h1>
  <ol class="breadcrumb">
    <li><a href="index.php">Home</a></li>
    <li class="active">Exercises</li>
  </ol>
</div>

<div class="content-card">
  <h3><i class="fa fa-pencil"></i> Available Exercises</h3>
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
        $sql = "SELECT DISTINCT l.* FROM tbllesson l INNER JOIN tblexercise e ON l.LessonID = e.LessonID ORDER BY l.LessonChapter ASC";
        $mydb->setQuery($sql);
        $cur = $mydb->loadResultList();
        foreach ($cur as $result) {
            echo '<tr>';
            echo '<td></td>';
            echo '<td>'.$result->LessonChapter.'</td>';
            echo '<td>'.$result->LessonTitle.'</td>';
            echo '<td><a href="index.php?q=question&id='.$result->LessonID.'" class="btn btn-xs btn-info"><i class="fa fa-pencil"></i> Start Quiz</a></td>';
            echo '</tr>';
        }
        ?>
      </tbody>
    </table>
  </div>
</div>
