<?php
?>
<div class="row">
  <div class="col-md-10 col-md-offset-1">
    <div class="content-card" style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 25px 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.04);">
      <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 15px; margin-bottom: 20px;">
        <h3 style="margin: 0; font-weight: 800; color: #1e293b;">
          <i class="fa fa-plus-circle" style="color: #10b981;"></i> Train New Curriculum Knowledge Module
        </h3>
        <a href="index.php" class="btn btn-default" style="font-weight: 600; border-radius: 8px;">
          <i class="fa fa-arrow-left"></i> Back to Knowledge Base
        </a>
      </div>

      <form action="controller.php?action=add" method="POST" class="form-horizontal">
        <div class="form-group">
          <label class="col-sm-3 control-label">Academic Domain *</label>
          <div class="col-sm-9">
            <input type="text" name="Domain" class="form-control" placeholder="e.g. Computer Science / Python, AI &amp; Machine Learning, Database Systems" required style="border-radius: 8px;">
          </div>
        </div>

        <div class="form-group">
          <label class="col-sm-3 control-label">Topic Title *</label>
          <div class="col-sm-9">
            <input type="text" name="Topic" class="form-control" placeholder="e.g. Neural Networks &amp; Backpropagation" required style="border-radius: 8px;">
          </div>
        </div>

        <div class="form-group">
          <label class="col-sm-3 control-label">Category</label>
          <div class="col-sm-5">
            <select name="Category" class="form-control" style="border-radius: 8px;">
              <option value="Programming">Programming</option>
              <option value="AI &amp; Data Science">AI &amp; Data Science</option>
              <option value="Web &amp; Cloud">Web &amp; Cloud</option>
              <option value="Database Systems">Database Systems</option>
              <option value="Engineering">Engineering</option>
              <option value="Networks &amp; Security">Networks &amp; Security</option>
              <option value="Algorithms">Algorithms</option>
              <option value="Mathematics">Mathematics</option>
              <option value="Physics">Physics</option>
              <option value="Chemistry">Chemistry</option>
              <option value="Biology">Biology</option>
              <option value="Economics">Economics</option>
              <option value="Literature">Literature</option>
              <option value="Study Skills">Study Skills</option>
              <option value="Core Curriculum" selected>Core Curriculum</option>
            </select>
          </div>
          <label class="col-sm-2 control-label">Difficulty</label>
          <div class="col-sm-2">
            <select name="Difficulty" class="form-control" style="border-radius: 8px;">
              <option value="Beginner">Beginner</option>
              <option value="Intermediate" selected>Intermediate</option>
              <option value="Advanced">Advanced</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label class="col-sm-3 control-label">Keywords &amp; Synonyms *</label>
          <div class="col-sm-9">
            <input type="text" name="Keywords" class="form-control" placeholder="e.g. neural network, backpropagation, relu, sigmoid, deep learning" required style="border-radius: 8px;">
            <span class="help-block" style="font-size: 11.5px; color: #64748b;">Comma-separated search keywords for RAG retrieval matching.</span>
          </div>
        </div>

        <div class="form-group">
          <label class="col-sm-3 control-label">Explanatory Content *</label>
          <div class="col-sm-9">
            <textarea name="Content" rows="7" class="form-control" placeholder="Enter deep, comprehensive pedagogical explanation of the concept, theorems, definitions, and key takeaways..." required style="border-radius: 8px; font-family: inherit; font-size: 13.5px;"></textarea>
          </div>
        </div>

        <div class="form-group">
          <label class="col-sm-3 control-label">Code / Formula Example</label>
          <div class="col-sm-9">
            <textarea name="CodeSnippet" rows="5" class="form-control" placeholder="Enter runnable code snippet, formula, or architectural layout..." style="border-radius: 8px; font-family: Consolas, Monaco, monospace; font-size: 12.5px; background: #0f172a; color: #38bdf8;"></textarea>
          </div>
        </div>

        <div class="form-group">
          <label class="col-sm-3 control-label">Concept Check Question</label>
          <div class="col-sm-9">
            <input type="text" name="PracticeQuestion" class="form-control" placeholder="e.g. What is the difference between ReLU and Sigmoid activation functions in deep networks?" style="border-radius: 8px;">
          </div>
        </div>

        <div class="form-group" style="margin-top: 25px;">
          <div class="col-sm-9 col-sm-offset-3" style="display: flex; gap: 10px;">
            <button type="submit" name="save" class="btn btn-success" style="font-weight: 700; padding: 8px 24px; border-radius: 8px;">
              <i class="fa fa-save"></i> Save &amp; Train Topic
            </button>
            <a href="index.php" class="btn btn-default" style="font-weight: 600; border-radius: 8px;">Cancel</a>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
