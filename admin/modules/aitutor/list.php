<?php
global $mydb;

// Fetch Stats
$mydb->setQuery("SELECT COUNT(*) AS c FROM `tblaitutor_knowledge`");
$totalTopics = (int)$mydb->loadSingleResult()->c;

$mydb->setQuery("SELECT COUNT(DISTINCT `Domain`) AS c FROM `tblaitutor_knowledge`");
$totalDomains = (int)$mydb->loadSingleResult()->c;

$mydb->setQuery("SELECT COUNT(*) AS c, AVG(Confidence) AS avg_conf FROM `tblaitutor`");
$chatStats = $mydb->loadSingleResult();
$totalChats = $chatStats ? (int)$chatStats->c : 0;
$avgConf = $chatStats && $chatStats->avg_conf ? round((float)$chatStats->avg_conf, 1) : 95.0;

// Filter by Category
$catFilter = isset($_GET['cat']) ? trim($_GET['cat']) : '';
$whereSql = "";
if (!empty($catFilter) && $catFilter !== 'all') {
    $catEsc = $mydb->escape_value($catFilter);
    $whereSql = "WHERE `Category` = '{$catEsc}'";
}

$mydb->setQuery("SELECT * FROM `tblaitutor_knowledge` {$whereSql} ORDER BY `KnowledgeID` ASC");
$knowledgeList = $mydb->loadResultList() ?: array();

// Categories for pill filter
$mydb->setQuery("SELECT DISTINCT `Category` FROM `tblaitutor_knowledge` ORDER BY `Category` ASC");
$categories = $mydb->loadResultList() ?: array();
?>

<div class="row" style="margin-bottom: 20px;">
  <div class="col-lg-12">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
      <div>
        <h2 style="margin: 0; font-weight: 800; color: #1e293b;">
          <i class="fa fa-graduation-cap" style="color: #6366f1;"></i> AI Tutor Training &amp; Knowledge Base
        </h2>
        <p style="color: #64748b; margin: 4px 0 0 0; font-size: 13.5px;">
          Manage the multi-domain RAG retrieval knowledge corpora, train custom curriculum topics, and test synthesis.
        </p>
      </div>
      <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <a href="index.php?view=add" class="btn btn-success" style="font-weight: 700; border-radius: 8px;">
          <i class="fa fa-plus-circle"></i> Train New Topic
        </a>
        <a href="controller.php?action=seed_all" onclick="return confirm('This will re-train and seed all 40+ verified multi-domain curriculum training modules into the RAG database. Continue?');" class="btn btn-primary" style="font-weight: 700; border-radius: 8px; background: linear-gradient(135deg, #4f46e5, #7c3aed); border: none;">
          <i class="fa fa-rocket"></i> Auto-Seed All Packs (43 Topics)
        </a>
        <a href="../../../index.php?q=knowledge-graph" target="_blank" class="btn btn-default" style="font-weight: 700; border-radius: 8px; border: 1px solid #c7d2fe; color: #4338ca; background: #eef2ff;">
          <i class="fa fa-sitemap"></i> View Knowledge Graph
        </a>
        <a href="index.php?view=test_bench" class="btn btn-info" style="font-weight: 700; border-radius: 8px;">
          <i class="fa fa-flask"></i> Live Test Bench
        </a>
        <a href="index.php?view=analytics" class="btn btn-default" style="font-weight: 700; border-radius: 8px;">
          <i class="fa fa-bar-chart"></i> Query Logs
        </a>
      </div>
    </div>

    <!-- Stats Row -->
    <div class="row" style="margin-bottom: 20px;">
      <div class="col-md-3 col-sm-6">
        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 15px;">
          <div style="background: #eef2ff; color: #4f46e5; width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
            <i class="fa fa-book"></i>
          </div>
          <div>
            <div style="font-size: 22px; font-weight: 800; color: #1e293b;"><?php echo $totalTopics; ?></div>
            <div style="font-size: 12px; font-weight: 600; color: #64748b;">Trained Modules</div>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 15px;">
          <div style="background: #f0fdf4; color: #16a34a; width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
            <i class="fa fa-cubes"></i>
          </div>
          <div>
            <div style="font-size: 22px; font-weight: 800; color: #1e293b;"><?php echo $totalDomains; ?></div>
            <div style="font-size: 12px; font-weight: 600; color: #64748b;">Academic Domains</div>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 15px;">
          <div style="background: #fdf4ff; color: #a855f7; width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
            <i class="fa fa-comments"></i>
          </div>
          <div>
            <div style="font-size: 22px; font-weight: 800; color: #1e293b;"><?php echo $totalChats; ?></div>
            <div style="font-size: 12px; font-weight: 600; color: #64748b;">Student Queries</div>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 15px;">
          <div style="background: #fffbeb; color: #d97706; width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
            <i class="fa fa-bolt"></i>
          </div>
          <div>
            <div style="font-size: 22px; font-weight: 800; color: #1e293b;"><?php echo $avgConf; ?>%</div>
            <div style="font-size: 12px; font-weight: 600; color: #64748b;">Avg RAG Match</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Category Filter Pills -->
    <div style="margin-bottom: 20px; display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
      <span style="font-size: 12px; font-weight: 700; color: #475569; text-transform: uppercase;">Filter Discipline:</span>
      <a href="index.php" class="btn btn-xs <?php echo empty($catFilter) || $catFilter === 'all' ? 'btn-primary' : 'btn-default'; ?>" style="border-radius: 20px; padding: 5px 12px; font-weight: 600;">
        All Disciplines (<?php echo $totalTopics; ?>)
      </a>
      <?php foreach ($categories as $cat) : ?>
        <a href="index.php?cat=<?php echo urlencode($cat->Category); ?>" class="btn btn-xs <?php echo ($catFilter === $cat->Category) ? 'btn-primary' : 'btn-default'; ?>" style="border-radius: 20px; padding: 5px 12px; font-weight: 600;">
          <?php echo htmlspecialchars($cat->Category); ?>
        </a>
      <?php endforeach; ?>
    </div>

    <!-- Knowledge Base Table Card -->
    <div class="content-card" style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.04);">
      <div class="table-responsive">
        <table id="example" class="table table-hover table-striped" style="margin-bottom: 0;">
          <thead>
            <tr style="background: #f8fafc; color: #334155; font-size: 13px;">
              <th style="width: 50px;">#</th>
              <th>Academic Domain</th>
              <th>Topic Title</th>
              <th>Category</th>
              <th>Keywords &amp; Tags</th>
              <th>Difficulty</th>
              <th>Code Sample</th>
              <th style="width: 110px; text-align: center;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($knowledgeList as $idx => $item) : ?>
              <tr>
                <td><?php echo $idx + 1; ?></td>
                <td>
                  <span style="font-weight: 700; color: #4338ca; font-size: 13px;">
                    <i class="fa fa-folder-open-o"></i> <?php echo htmlspecialchars($item->Domain); ?>
                  </span>
                </td>
                <td>
                  <strong style="color: #1e293b; font-size: 13.5px;"><?php echo htmlspecialchars($item->Topic); ?></strong>
                  <div style="font-size: 11.5px; color: #64748b; margin-top: 2px;">
                    <?php echo htmlspecialchars(substr($item->Content, 0, 90)); ?>...
                  </div>
                </td>
                <td>
                  <span class="label label-info" style="font-size: 11px; padding: 4px 8px; border-radius: 4px;">
                    <?php echo htmlspecialchars($item->Category); ?>
                  </span>
                </td>
                <td>
                  <div style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 11.5px; color: #475569;">
                    <i class="fa fa-tags text-muted"></i> <?php echo htmlspecialchars($item->Keywords); ?>
                  </div>
                </td>
                <td>
                  <?php 
                  $diff = strtolower($item->Difficulty);
                  $badgeClass = ($diff === 'beginner') ? 'label-success' : (($diff === 'advanced') ? 'label-danger' : 'label-warning');
                  ?>
                  <span class="label <?php echo $badgeClass; ?>" style="font-size: 10.5px; padding: 3px 8px; border-radius: 4px;">
                    <?php echo htmlspecialchars($item->Difficulty); ?>
                  </span>
                </td>
                <td style="text-align: center;">
                  <?php if (!empty($item->CodeSnippet)) : ?>
                    <span class="label label-default" style="font-size: 10.5px; background: #0f172a; color: #38bdf8;">
                      <i class="fa fa-code"></i> Code
                    </span>
                  <?php else : ?>
                    <span style="color: #cbd5e1; font-size: 12px;">—</span>
                  <?php endif; ?>
                </td>
                <td style="text-align: center;">
                  <div class="btn-group">
                    <a href="index.php?view=edit&id=<?php echo $item->KnowledgeID; ?>" class="btn btn-xs btn-primary" title="Edit Training Content">
                      <i class="fa fa-pencil"></i>
                    </a>
                    <a href="controller.php?action=delete&id=<?php echo $item->KnowledgeID; ?>" onclick="return confirm('Delete topic \'<?php echo addslashes($item->Topic); ?>\'?');" class="btn btn-xs btn-danger" title="Delete Topic">
                      <i class="fa fa-trash"></i>
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
