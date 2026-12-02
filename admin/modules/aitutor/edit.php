<?php
global $mydb;
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$mydb->setQuery("SELECT * FROM `tblaitutor_knowledge` WHERE `KnowledgeID` = {$id} LIMIT 1");
$topic = $mydb->loadSingleResult();

if (!$topic) {
    message("Topic not found.", "error");
    redirect("index.php");
}
?>

<div class="row">
  <div class="col-md-10 col-md-offset-1">
    <div class="content-card" style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 25px 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.04);">
      <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 15px; margin-bottom: 20px;">
        <h3 style="margin: 0; font-weight: 800; color: #1e293b;">
          <i class="fa fa-pencil" style="color: #6366f1;"></i> Edit Knowledge Module: <?php echo htmlspecialchars($topic->Topic); ?>
        </h3>
        <a href="index.php" class="btn btn-default" style="font-weight: 600; border-radius: 8px;">
          <i class="fa fa-arrow-left"></i> Back to Knowledge Base
        </a>
      </div>

      <form action="controller.php?action=edit" method="POST" class="form-horizontal">
        <input type="hidden" name="KnowledgeID" value="<?php echo $topic->KnowledgeID; ?>">

        <div class="form-group">
          <label class="col-sm-3 control-label">Academic Domain *</label>
          <div class="col-sm-9">
            <input type="text" name="Domain" class="form-control" value="<?php echo htmlspecialchars($topic->Domain); ?>" required style="border-radius: 8px;">
          </div>
        </div>

        <div class="form-group">
          <label class="col-sm-3 control-label">Topic Title *</label>
          <div class="col-sm-9">
            <input type="text" name="Topic" class="form-control" value="<?php echo htmlspecialchars($topic->Topic); ?>" required style="border-radius: 8px;">
          </div>
        </div>

        <div class="form-group">
          <label class="col-sm-3 control-label">Category</label>
          <div class="col-sm-5">
            <select name="Category" class="form-control" style="border-radius: 8px;">
              <?php 
              $cats = array('Programming', 'AI & Data Science', 'Web & Cloud', 'Database Systems', 'Engineering', 'Networks & Security', 'Algorithms', 'Mathematics', 'Physics', 'Chemistry', 'Biology', 'Economics', 'Literature', 'Study Skills', 'Core Curriculum');
              foreach ($cats as $c) :
              ?>
                <option value="<?php echo $c; ?>" <?php echo ($topic->Category === $c) ? 'selected' : ''; ?>><?php echo $c; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <label class="col-sm-2 control-label">Difficulty</label>
          <div class="col-sm-2">
            <select name="Difficulty" class="form-control" style="border-radius: 8px;">
              <option value="Beginner" <?php echo ($topic->Difficulty === 'Beginner') ? 'selected' : ''; ?>>Beginner</option>
              <option value="Intermediate" <?php echo ($topic->Difficulty === 'Intermediate') ? 'selected' : ''; ?>>Intermediate</option>
              <option value="Advanced" <?php echo ($topic->Difficulty === 'Advanced') ? 'selected' : ''; ?>>Advanced</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label class="col-sm-3 control-label">Keywords &amp; Synonyms *</label>
          <div class="col-sm-9">
            <input type="text" name="Keywords" class="form-control" value="<?php echo htmlspecialchars($topic->Keywords); ?>" required style="border-radius: 8px;">
            <span class="help-block" style="font-size: 11.5px; color: #64748b;">Comma-separated keywords for RAG retrieval matching.</span>
          </div>
        </div>

        <div class="form-group">
          <label class="col-sm-3 control-label">Explanatory Content *</label>
          <div class="col-sm-9">
            <textarea name="Content" rows="8" class="form-control" required style="border-radius: 8px; font-family: inherit; font-size: 13.5px;"><?php echo htmlspecialchars($topic->Content); ?></textarea>
          </div>
        </div>

        <div class="form-group">
          <label class="col-sm-3 control-label">Code / Formula Example</label>
          <div class="col-sm-9">
            <textarea name="CodeSnippet" rows="5" class="form-control" style="border-radius: 8px; font-family: Consolas, Monaco, monospace; font-size: 12.5px; background: #0f172a; color: #38bdf8;"><?php echo htmlspecialchars($topic->CodeSnippet); ?></textarea>
          </div>
        </div>

        <div class="form-group">
          <label class="col-sm-3 control-label">Concept Check Question</label>
          <div class="col-sm-9">
            <input type="text" name="PracticeQuestion" class="form-control" value="<?php echo htmlspecialchars($topic->PracticeQuestion); ?>" style="border-radius: 8px;">
          </div>
        </div>

        <div class="form-group" style="margin-top: 25px;">
          <div class="col-sm-9 col-sm-offset-3" style="display: flex; gap: 10px;">
            <button type="submit" name="save" class="btn btn-primary" style="font-weight: 700; padding: 8px 24px; border-radius: 8px;">
              <i class="fa fa-save"></i> Save Changes
            </button>
            <a href="index.php" class="btn btn-default" style="font-weight: 600; border-radius: 8px;">Cancel</a>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
