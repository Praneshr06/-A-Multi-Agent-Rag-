<?php  
    if(!isset($_SESSION['USERID'])){
  redirect(web_root."admin/index.php");
}

  @$id = $_GET['id'];
    if($id==''){
  redirect("index.php");
}
  $lesson = New Lesson();
  $res = $lesson->single_lesson($id);

?> 
 
 <form class="form-horizontal span6" action="controller.php?action=edit" method="POST" enctype="multipart/form-data">

           <div class="row">
         <div class="col-lg-12">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; border-bottom: 1px solid #eee; padding-bottom: 9px; margin: 20px 0;">
              <h1 style="margin: 0; font-size: 24px; font-weight: 700;">Update Lesson</h1>
              <a href="index.php" class="btn btn-default" style="font-weight: 600; border-radius: 6px;"><i class="fa fa-arrow-left"></i> Back to Lessons</a>
            </div>
          </div>
          <!-- /.col-lg-12 -->
       </div> 

            <div class="form-group">
                    <div class="col-md-11">
                      <label class="col-md-2 control-label" for=
                      "LessonChapter">Chapter:</label>

                      <div class="col-md-10">
                        <input name="LessonID" type="hidden" value="<?php echo $res->LessonID; ?>">
                         <input class="form-control input-sm" id="LessonChapter" name="LessonChapter" placeholder=
                            "Chapter" type="text" value="<?php echo $res->LessonChapter; ?>">
                      </div>
                    </div>
                  </div>
                      
                   <div class="form-group">
                    <div class="col-md-11">
                      <label class="col-md-2 control-label" for=
                      "LessonTitle">Title:</label>

                      <div class="col-md-10">
                        <input name="deptid" type="hidden" value="">
                         <input class="form-control input-sm" id="LessonTitle" name="LessonTitle" placeholder=
                            "Title" type="text" value="<?php echo $res->LessonTitle; ?>">
                      </div>
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="col-md-11">
                      <label class="col-md-2 control-label" for=
                      "Category">Select File Type:</label>

                      <div class="col-md-10">
                        <input name="deptid" type="hidden" value="">
                         <select class="form-control input-sm" id="Category" name="Category" >
                            <option <?php echo ($res->Category == "Docs") ? "Selected" : ""?>>Docs</option>
                            <option <?php echo ($res->Category == "Video") ? "Selected" : ""?>>Video</option>
                         </select>
                      </div>
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="col-md-11">
                      <label class="col-md-2 control-label" for="ClassroomCode">Classroom Code:</label>
                      <div class="col-md-10">
                        <div class="input-group">
                          <input class="form-control input-sm" id="ClassroomCode" name="ClassroomCode" placeholder="Auto-generated or enter custom code" type="text" value="<?php echo htmlspecialchars($res->ClassroomCode ?? ''); ?>">
                          <span class="input-group-btn">
                            <button class="btn btn-default btn-sm" type="button" onclick="generateCode()"><i class="fa fa-refresh"></i> Generate New</button>
                          </span>
                        </div>
                        <small class="text-muted">Share this code with students to access this lesson</small>
                      </div>
                    </div>
                  </div>

      <!--              <div class="form-group">
                    <div class="col-md-11">
                      <label class="col-md-2" align = "right"for=
                      "file">Upload File:</label>

                      <div class="col-md-10">
                      <input type="file" name="file" value="<?php echo $res->FileLocation; ?>" />
                      </div>
                    </div>
                  </div> -->

                  <script>
                  function generateCode() {
                    fetch('generate_lesson_code.php')
                      .then(response => response.json())
                      .then(data => {
                        if (data.code) {
                          document.getElementById('ClassroomCode').value = data.code;
                        }
                      })
                      .catch(error => console.error('Error:', error));
                  }
                  </script>
 
             <div class="form-group">
                    <div class="col-md-11">
                      <label class="col-md-2 control-label" for=
                      "idno"></label>

                      <div class="col-md-10">
                       <button class="btn btn-primary btn-sm" name="save" type="submit" ><span class="fa fa-save fw-fa"></span>  Save</button> 
                         </div>
                    </div>
                  </div> 
        </form> 