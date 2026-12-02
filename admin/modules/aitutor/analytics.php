<?php
global $mydb;

// Fetch Recent AI Tutor Chats with Student Names
$sql = "SELECT a.*, s.Fname, s.Lname, s.Department, c.ClassName 
        FROM `tblaitutor` a
        LEFT JOIN `tblstudent` s ON a.StudentID = s.StudentID
        LEFT JOIN `tblclassroom` c ON a.ClassID = c.ClassID
        ORDER BY a.CreatedAt DESC LIMIT 100";
$mydb->setQuery($sql);
$chats = $mydb->loadResultList() ?: array();

// Summary Stats
$mydb->setQuery("SELECT COUNT(*) AS total_queries, AVG(Confidence) AS avg_conf FROM `tblaitutor`");
$stats = $mydb->loadSingleResult();
$totalQ = $stats ? (int)$stats->total_queries : 0;
$avgC = $stats && $stats->avg_conf ? round((float)$stats->avg_conf, 1) : 95.0;
?>

<div class="row">
  <div class="col-lg-12">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
      <div>
        <h2 style="margin: 0; font-weight: 800; color: #1e293b;">
          <i class="fa fa-bar-chart" style="color: #6366f1;"></i> AI Tutor Query Analytics &amp; Student Logs
        </h2>
        <p style="color: #64748b; margin: 4px 0 0 0; font-size: 13.5px;">
          Inspect real-time student interactions, retrieved context sources, and system confidence scores.
        </p>
      </div>
      <div style="display: flex; gap: 10px;">
        <a href="index.php" class="btn btn-default" style="font-weight: 600; border-radius: 8px;">
          <i class="fa fa-arrow-left"></i> Knowledge Base
        </a>
        <a href="index.php?view=test_bench" class="btn btn-info" style="font-weight: 600; border-radius: 8px;">
          <i class="fa fa-flask"></i> Live Test Bench
        </a>
      </div>
    </div>

    <!-- Summary Metrics -->
    <div class="row" style="margin-bottom: 20px;">
      <div class="col-md-6 col-sm-6">
        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 16px;">
          <div style="background: #eef2ff; color: #4f46e5; width: 52px; height: 52px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 22px;">
            <i class="fa fa-comments-o"></i>
          </div>
          <div>
            <div style="font-size: 26px; font-weight: 800; color: #1e293b;"><?php echo $totalQ; ?></div>
            <div style="font-size: 13px; font-weight: 600; color: #64748b;">Total Student Questions Logged</div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-sm-6">
        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 16px;">
          <div style="background: #f0fdf4; color: #16a34a; width: 52px; height: 52px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 22px;">
            <i class="fa fa-shield"></i>
          </div>
          <div>
            <div style="font-size: 26px; font-weight: 800; color: #1e293b;"><?php echo $avgC; ?>%</div>
            <div style="font-size: 13px; font-weight: 600; color: #64748b;">Average RAG Retrieval Match</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Logs Table -->
    <div class="content-card" style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.04);">
      <div class="table-responsive">
        <table id="example" class="table table-hover table-striped" style="margin-bottom: 0;">
          <thead>
            <tr style="background: #f8fafc; color: #334155; font-size: 13px;">
              <th style="width: 50px;">#</th>
              <th>Student</th>
              <th>Classroom Scope</th>
              <th>Question / Prompt</th>
              <th>Retrieved Sources</th>
              <th>Confidence</th>
              <th>Timestamp</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($chats as $idx => $chat) : ?>
              <tr>
                <td><?php echo $idx + 1; ?></td>
                <td>
                  <strong style="color: #1e293b; font-size: 13px;">
                    <?php echo htmlspecialchars(($chat->Fname . ' ' . $chat->Lname) ?: 'Student #' . $chat->StudentID); ?>
                  </strong>
                  <div style="font-size: 11px; color: #64748b;">
                    <?php echo htmlspecialchars($chat->Department ?: 'General'); ?>
                  </div>
                </td>
                <td>
                  <?php if (!empty($chat->ClassName)) : ?>
                    <span class="label label-primary" style="font-size: 11px;">
                      🎓 <?php echo htmlspecialchars($chat->ClassName); ?>
                    </span>
                  <?php else : ?>
                    <span class="label label-default" style="font-size: 11px;">Global Corpus</span>
                  <?php endif; ?>
                </td>
                <td>
                  <div style="max-width: 250px; font-weight: 600; color: #334155; font-size: 12.5px;">
                    <?php echo htmlspecialchars($chat->Message); ?>
                  </div>
                </td>
                <td>
                  <div style="max-width: 220px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 11.5px; color: #475569;">
                    <i class="fa fa-database text-muted"></i> <?php echo htmlspecialchars($chat->Sources ?: 'Core Curriculum'); ?>
                  </div>
                </td>
                <td>
                  <span class="label label-success" style="font-size: 11px; padding: 3px 8px; border-radius: 4px;">
                    <?php echo $chat->Confidence ?: 95; ?>%
                  </span>
                </td>
                <td style="font-size: 12px; color: #64748b; white-space: nowrap;">
                  <?php echo date('M d, Y h:i A', strtotime($chat->CreatedAt)); ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
