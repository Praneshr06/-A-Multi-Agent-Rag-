<?php
global $mydb;

$testQuery = isset($_POST['test_query']) ? trim($_POST['test_query']) : '';
$studentId = isset($_POST['student_id']) ? (int)$_POST['student_id'] : 1;
$classId = isset($_POST['class_id']) ? (int)$_POST['class_id'] : 0;

$result = null;
if (!empty($testQuery)) {
    $result = RagTutorEngine::process_query($studentId, $testQuery, $classId);
}

// Fetch all students for selector
$mydb->setQuery("SELECT StudentID, Fname, Lname, Department FROM `tblstudent` ORDER BY StudentID ASC LIMIT 20");
$students = $mydb->loadResultList() ?: array();

// Fetch classrooms
$mydb->setQuery("SELECT ClassID, ClassName FROM `tblclassroom` ORDER BY ClassID DESC");
$classrooms = $mydb->loadResultList() ?: array();
?>

<div class="row">
  <div class="col-lg-12">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
      <div>
        <h2 style="margin: 0; font-weight: 800; color: #1e293b;">
          <i class="fa fa-flask" style="color: #06b6d4;"></i> Live RAG Knowledge Test Bench
        </h2>
        <p style="color: #64748b; margin: 4px 0 0 0; font-size: 13.5px;">
          Simulate student prompts to inspect multi-source retrieval, keyword matching, confidence scores, and synthesis.
        </p>
      </div>
      <a href="index.php" class="btn btn-default" style="font-weight: 600; border-radius: 8px;">
        <i class="fa fa-arrow-left"></i> Back to Knowledge Base
      </a>
    </div>

    <div class="row">
      <!-- Left: Test Query Form -->
      <div class="col-md-5">
        <div class="content-card" style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.04); margin-bottom: 20px;">
          <h4 style="margin: 0 0 15px 0; font-weight: 700; color: #1e293b; font-size: 15px;">
            <i class="fa fa-play-circle" style="color: #6366f1;"></i> Query Simulator
          </h4>

          <form action="index.php?view=test_bench" method="POST">
            <div class="form-group">
              <label style="font-weight: 700; font-size: 12px; color: #475569;">Simulate Student Account:</label>
              <select name="student_id" class="form-control" style="border-radius: 8px;">
                <?php foreach ($students as $s) : ?>
                  <option value="<?php echo $s->StudentID; ?>" <?php echo ($studentId == $s->StudentID) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($s->Fname . ' ' . $s->Lname . ' (' . ($s->Department ?: 'General') . ')'); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="form-group">
              <label style="font-weight: 700; font-size: 12px; color: #475569;">Classroom Context (Optional):</label>
              <select name="class_id" class="form-control" style="border-radius: 8px;">
                <option value="0" <?php echo ($classId == 0) ? 'selected' : ''; ?>>All Enrolled Courses &amp; Global Corpus</option>
                <?php foreach ($classrooms as $c) : ?>
                  <option value="<?php echo $c->ClassID; ?>" <?php echo ($classId == $c->ClassID) ? 'selected' : ''; ?>>
                    🎓 <?php echo htmlspecialchars($c->ClassName); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="form-group">
              <label style="font-weight: 700; font-size: 12px; color: #475569;">Student Question / Prompt:</label>
              <textarea name="test_query" rows="4" class="form-control" placeholder="Type or paste any student question to test RAG retrieval..." required style="border-radius: 8px; font-size: 13.5px;"><?php echo htmlspecialchars($testQuery); ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-block" style="font-weight: 700; border-radius: 8px; background: linear-gradient(135deg, #4f46e5, #7c3aed); border: none; padding: 10px;">
              <i class="fa fa-search"></i> Execute RAG Retrieval &amp; Synthesis
            </button>
          </form>

          <!-- Quick Test Presets -->
          <div style="margin-top: 20px; border-top: 1px dashed #e2e8f0; padding-top: 15px;">
            <div style="font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 8px;">
              Quick Test Presets:
            </div>
            <div style="display: flex; flex-direction: column; gap: 6px;">
              <a href="javascript:void(0)" onclick="setTestQuery('How does backpropagation work in neural networks?')" style="font-size: 12px; color: #4f46e5; text-decoration: none; padding: 4px 8px; background: #f8fafc; border-radius: 6px; border: 1px solid #e2e8f0;">
                🧠 Neural Networks &amp; Backpropagation
              </a>
              <a href="javascript:void(0)" onclick="setTestQuery('What are the SOLID principles of software design?')" style="font-size: 12px; color: #4f46e5; text-decoration: none; padding: 4px 8px; background: #f8fafc; border-radius: 6px; border: 1px solid #e2e8f0;">
                📐 SOLID Design Principles
              </a>
              <a href="javascript:void(0)" onclick="setTestQuery('Explain the TCP 3-way handshake process.')" style="font-size: 12px; color: #4f46e5; text-decoration: none; padding: 4px 8px; background: #f8fafc; border-radius: 6px; border: 1px solid #e2e8f0;">
                🌐 TCP 3-Way Handshake
              </a>
              <a href="javascript:void(0)" onclick="setTestQuery('How to solve the 0/1 Knapsack problem using Dynamic Programming?')" style="font-size: 12px; color: #4f46e5; text-decoration: none; padding: 4px 8px; background: #f8fafc; border-radius: 6px; border: 1px solid #e2e8f0;">
                ⚡ 0/1 Knapsack Dynamic Programming
              </a>
              <a href="javascript:void(0)" onclick="setTestQuery('What is Ohm\'s Law and how to calculate total resistance in parallel?')" style="font-size: 12px; color: #4f46e5; text-decoration: none; padding: 4px 8px; background: #f8fafc; border-radius: 6px; border: 1px solid #e2e8f0;">
                ⚡ Ohm's Law &amp; Circuit Resistance
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Right: Live Synthesis Output -->
      <div class="col-md-7">
        <?php if ($result) : ?>
          <div class="content-card" style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 25px; box-shadow: 0 2px 4px rgba(0,0,0,0.04); margin-bottom: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 12px; margin-bottom: 15px;">
              <h4 style="margin: 0; font-weight: 800; color: #1e293b; font-size: 16px;">
                <i class="fa fa-check-circle" style="color: #10b981;"></i> RAG Synthesis Result
              </h4>
              <div style="display: flex; gap: 8px; align-items: center;">
                <span class="label label-success" style="font-size: 11.5px; padding: 4px 10px; border-radius: 4px;">
                  Confidence: <?php echo $result['confidence']; ?>%
                </span>
                <span class="label label-info" style="font-size: 11.5px; padding: 4px 10px; border-radius: 4px;">
                  Chunks Used: <?php echo $result['context_used']; ?>
                </span>
              </div>
            </div>

            <div style="margin-bottom: 15px; font-size: 12px; color: #64748b;">
              <strong><i class="fa fa-link"></i> Retrieved Sources:</strong> <?php echo htmlspecialchars($result['sources']); ?>
            </div>

            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px;">
              <?php echo $result['response']; ?>
            </div>
          </div>
        <?php else : ?>
          <div style="background: #f8fafc; border: 2px dashed #cbd5e1; border-radius: 12px; padding: 50px 20px; text-align: center; color: #64748b;">
            <i class="fa fa-flask" style="font-size: 48px; color: #94a3b8; margin-bottom: 15px;"></i>
            <h4 style="margin: 0 0 8px 0; font-weight: 700; color: #334155;">Live Test Bench Ready</h4>
            <p style="margin: 0; font-size: 13px;">Enter a student query on the left or click a preset to test the RAG engine live.</p>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script>
function setTestQuery(text) {
  $('textarea[name="test_query"]').val(text);
  $('form').submit();
}
</script>
