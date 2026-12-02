<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="ThinkFix Education Admin Panel">
<meta name="author" content="ThinkFix Education">
<title><?php echo isset($title) ? $title : 'Admin'; ?> | ThinkFix Education</title>

<link href="<?php echo web_root; ?>css/bootstrap.min.css" rel="stylesheet">
<link href="<?php echo web_root; ?>css/bootstrap-datetimepicker.min.css" rel="stylesheet" media="screen">
<link href="<?php echo web_root; ?>css/dataTables.bootstrap.css" rel="stylesheet" media="screen">
<link href="<?php echo web_root; ?>fonts/font-awesome.min.css" rel="stylesheet" media="screen">
<link rel="stylesheet" href="<?php echo web_root; ?>assets/iCheck/flat/blue.css">
<link rel="stylesheet" href="<?php echo web_root; ?>assets/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
<link rel="stylesheet" href="<?php echo web_root; ?>css/jquery-ui.css">
<link rel="stylesheet" href="<?php echo web_root; ?>css/theme.css?v=<?php echo @filemtime(SITE_ROOT.DS.'css'.DS.'theme.css') ?: '2.5'; ?>">
<style>
/* Critical Global Back Navigation Bar */
.tf-back-bar {
  display: flex !important;
  align-items: center !important;
  justify-content: space-between !important;
  gap: 12px !important;
  margin-bottom: 20px !important;
  padding: 10px 16px !important;
  background: #ffffff !important;
  border: 1px solid #e2e8f0 !important;
  border-radius: 10px !important;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04) !important;
}

.tf-back-bar-actions {
  display: flex !important;
  align-items: center !important;
  gap: 10px !important;
}

.tf-global-back-btn {
  display: inline-flex !important;
  align-items: center !important;
  gap: 8px !important;
  padding: 6px 14px !important;
  font-size: 0.92rem !important;
  font-weight: 700 !important;
  color: #334155 !important;
  background: #f8fafc !important;
  border: 1px solid #cbd5e1 !important;
  border-radius: 8px !important;
  cursor: pointer !important;
  outline: none !important;
  transition: all 0.2s ease !important;
  text-decoration: none !important;
  line-height: 1.5 !important;
  font-family: inherit !important;
}

.tf-global-back-btn:hover {
  background: #4f46e5 !important;
  color: #ffffff !important;
  border-color: #4f46e5 !important;
  transform: translateX(-2px) !important;
  box-shadow: 0 2px 6px rgba(79, 70, 229, 0.25) !important;
}

.tf-global-home-btn {
  display: inline-flex !important;
  align-items: center !important;
  gap: 6px !important;
  padding: 6px 12px !important;
  font-size: 0.88rem !important;
  font-weight: 600 !important;
  color: #64748b !important;
  background: #ffffff !important;
  border: 1px solid #e2e8f0 !important;
  border-radius: 8px !important;
  transition: all 0.2s ease !important;
  text-decoration: none !important;
  line-height: 1.5 !important;
  font-family: inherit !important;
}

.tf-global-home-btn:hover {
  background: #f1f5f9 !important;
  color: #1e293b !important;
  border-color: #cbd5e1 !important;
}

.tf-back-bar-title {
  font-size: 0.92rem !important;
  font-weight: 700 !important;
  color: #475569 !important;
  display: flex !important;
  align-items: center !important;
  gap: 6px !important;
}
</style>
</head>
<body>

<?php
admin_confirm_logged_in();

$adminModule = basename(dirname($_SERVER['SCRIPT_NAME']));
function adminNavActive($module, $current) {
  return ($module === $current) ? 'active' : '';
}
?>

<header class="app-header">
  <div class="logo">
    <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">
      <i class="fa fa-bars"></i>
    </button>
    <img src="<?php echo web_root; ?>logo1.png" alt="ThinkFix Education Logo">
    <div class="brand-block">
      <span class="brand-name">Think<span>Fix</span> Education</span>
      <span class="brand-sub">Admin Panel</span>
    </div>
  </div>

  <div class="header-center">
    <div class="tagline-pill">
      <i class="fa fa-shield"></i>
      Manage lessons, students, and live sessions
    </div>
  </div>

  <div class="header-actions">
    <?php if (isset($_SESSION['NAME'])) : ?>
    <div class="user-chip">
      <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['NAME'], 0, 1)); ?></div>
      <div class="user-info">
        <span class="user-greeting">Admin</span>
        <span class="user-name"><?php echo htmlspecialchars($_SESSION['NAME']); ?></span>
      </div>
    </div>
    <?php endif; ?>
    <a href="<?php echo web_root; ?>admin/logout.php" class="bot-link" title="Logout">
      <i class="fa fa-sign-out"></i>
      <span>Logout</span>
    </a>
  </div>
</header>

<aside class="app-sidebar app-sidebar-wireframe" id="sidebar">
  <div class="sidebar-brand-card">
    <div class="sidebar-brand-icon">
      <i class="fa fa-shield"></i>
    </div>
    <div class="sidebar-brand-text">
      <span class="sidebar-brand-title">Think<span class="brand-highlight">Fix</span></span>
      <span class="sidebar-brand-caption">Admin Console</span>
    </div>
  </div>

  <ul class="sidebar-nav sidebar-utility-links sidebar-main-links">
    <li class="sidebar-nav-heading">MAIN MENU</li>
    <li>
      <a href="<?php echo web_root; ?>admin/index.php" class="<?php echo adminNavActive('admin', $adminModule); ?>">
        <i class="fa fa-dashboard"></i> <span>Dashboard</span>
      </a>
    </li>

    <li class="sidebar-nav-heading">STUDENT PORTALS</li>
    <li>
      <a href="<?php echo web_root; ?>admin/modules/modstudent/index.php" class="<?php echo adminNavActive('modstudent', $adminModule); ?>">
        <i class="fa fa-users"></i> <span>Students</span>
      </a>
    </li>
    <li>
      <a href="<?php echo web_root; ?>admin/modules/modstudent/index.php?view=permissions" class="<?php echo ($adminModule === 'modstudent' && isset($_GET['view']) && $_GET['view'] === 'permissions') ? 'active' : ''; ?>">
        <i class="fa fa-shield"></i> <span>Student Permissions</span>
      </a>
    </li>
    <li>
      <a href="<?php echo web_root; ?>admin/modules/report/index.php" class="<?php echo adminNavActive('report', $adminModule); ?>">
        <i class="fa fa-bar-chart-o"></i> <span>Student Reports</span>
      </a>
    </li>
    <li>
      <a href="<?php echo web_root; ?>admin/modules/forms/index.php" class="<?php echo adminNavActive('forms', $adminModule); ?>">
        <i class="fa fa-file-text-o"></i> <span>Student Forms</span>
      </a>
    </li>
    <li>
      <a href="<?php echo web_root; ?>admin/modules/sheets/route.php" class="<?php echo adminNavActive('sheets', $adminModule); ?>">
        <i class="fa fa-table"></i> <span>Sheets</span>
      </a>
    </li>

    <li class="sidebar-nav-heading">INTELLIGENT LEARNING</li>
    <li>
      <a href="<?php echo web_root; ?>admin/modules/agents/route.php" class="<?php echo adminNavActive('agents', $adminModule); ?>">
        <i class="fa fa-cogs"></i> <span>AI Agents</span>
      </a>
    </li>
    <li>
      <a href="<?php echo web_root; ?>admin/modules/aitutor/index.php" class="<?php echo adminNavActive('aitutor', $adminModule); ?>">
        <i class="fa fa-lightbulb-o"></i> <span>AI Tutor Training</span>
      </a>
    </li>
    <li>
      <a href="<?php echo web_root; ?>index.php?q=knowledge-graph" target="_blank">
        <i class="fa fa-sitemap"></i> <span>Knowledge Graph</span>
      </a>
    </li>

    <li class="sidebar-nav-heading">SYSTEM</li>
    <li>
      <a href="<?php echo web_root; ?>admin/modules/user/index.php" class="<?php echo adminNavActive('user', $adminModule); ?>">
        <i class="fa fa-user"></i> <span>Manage Users</span>
      </a>
    </li>
    <li class="sidebar-nav-logout">
      <a href="<?php echo web_root; ?>admin/logout.php" class="logout-link">
        <i class="fa fa-sign-out"></i> <span>Logout</span>
      </a>
    </li>
  </ul>
</aside>

<main class="app-main">
  <?php check_message(); ?>
  <div class="container">
    <?php 
    $isHomeDashboard = ($adminModule === 'admin' && (empty($_GET['page']) || $_GET['page'] === 'home'));
    if (!$isHomeDashboard) : 
    ?>
      <div class="tf-back-bar">
        <div class="tf-back-bar-actions">
          <button type="button" onclick="if(window.history.length > 1 && document.referrer && document.referrer.indexOf(window.location.host) !== -1){ history.back(); } else { window.location.href='<?php echo web_root; ?>admin/index.php'; }" class="tf-global-back-btn">
            <i class="fa fa-arrow-left"></i> Back
          </button>
          <a href="<?php echo web_root; ?>admin/index.php" class="tf-global-home-btn">
            <i class="fa fa-dashboard"></i> Admin Dashboard
          </a>
        </div>
        <div class="tf-back-bar-title hidden-xs">
          <span><i class="fa fa-shield" style="color: #6366f1;"></i> <?php echo htmlspecialchars(isset($title) ? $title : ucfirst($adminModule)); ?></span>
        </div>
      </div>
    <?php endif; ?>
    <?php require_once $content; ?>
  </div>
</main>

<footer class="app-footer">
  <svg class="footer-wave" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 48" preserveAspectRatio="none">
    <path d="M0,32 C240,64 480,0 720,16 C960,32 1200,64 1440,32 L1440,48 L0,48 Z"></path>
  </svg>

  <div class="footer-inner">
    <div class="footer-brand">
      <img src="<?php echo web_root; ?>logo1.png" alt="ThinkFix Education">
      <h3>Think<span>Fix</span> Education</h3>
      <p>Admin dashboard for managing lessons, exercises, students, and live session links.</p>
      <div class="footer-social">
        <a href="#" title="Facebook"><i class="fa fa-facebook"></i></a>
        <a href="#" title="Twitter"><i class="fa fa-twitter"></i></a>
        <a href="#" title="YouTube"><i class="fa fa-youtube-play"></i></a>
        <a href="#" title="Email"><i class="fa fa-envelope"></i></a>
      </div>
    </div>

    <div class="footer-col">
      <h4>Quick Links</h4>
      <ul class="footer-links">
        <li><a href="<?php echo web_root; ?>admin/modules/lesson/index.php"><i class="fa fa-angle-right"></i> Lessons</a></li>
        <li><a href="<?php echo web_root; ?>admin/modules/exercises/index.php"><i class="fa fa-angle-right"></i> Exercises</a></li>
        <li><a href="<?php echo web_root; ?>admin/modules/modstudent/index.php"><i class="fa fa-angle-right"></i> Students</a></li>
        <li><a href="<?php echo web_root; ?>admin/modules/forms/index.php"><i class="fa fa-angle-right"></i> Student Forms</a></li>
        <li><a href="<?php echo web_root; ?>admin/modules/user/index.php"><i class="fa fa-angle-right"></i> Manage Users</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h4>Contact Us</h4>
      <div class="footer-contact-item">
        <i class="fa fa-map-marker"></i>
        <span>ThinkFix Education Campus, India</span>
      </div>
      <div class="footer-contact-item">
        <i class="fa fa-envelope"></i>
        <span>info@thinkfixeducation.com</span>
      </div>
      <div class="footer-contact-item">
        <i class="fa fa-phone"></i>
        <span>+91 00000 00000</span>
      </div>
      <div class="footer-contact-item">
        <i class="fa fa-clock-o"></i>
        <span>Mon – Fri: 9:00 AM – 5:00 PM</span>
      </div>
    </div>
  </div>

  <div class="footer-bottom">
    <p>&copy; <?php echo date('Y'); ?> ThinkFix Education. All rights reserved.</p>
    <span class="footer-badge"><i class="fa fa-heart"></i> Made for learners everywhere</span>
  </div>
</footer>

<script type="text/javascript" src="<?php echo web_root; ?>jquery/jquery.min.js"></script>
<script src="<?php echo web_root; ?>js/bootstrap.min.js"></script>
<script type="text/javascript" src="<?php echo web_root; ?>js/bootstrap-datetimepicker.js" charset="UTF-8"></script>
<script type="text/javascript" src="<?php echo web_root; ?>js/locales/bootstrap-datetimepicker.uk.js" charset="UTF-8"></script>
<script type="text/javascript" src="<?php echo web_root; ?>js/jquery.dataTables.js"></script>
<script src="<?php echo web_root; ?>assets/iCheck/icheck.min.js"></script>
<script type="text/javascript" src="<?php echo web_root; ?>js/jquery-ui.js"></script>
<script type="text/javascript" src="<?php echo web_root; ?>js/autofunc.js"></script>
<script type="text/javascript" src="<?php echo web_root; ?>js/kcctc.js"></script>
<script src="<?php echo web_root; ?>assets/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>

<script>
$(function () {
  $("#ANNOUNCEMENT_WHAT").wysihtml5();
  $("#EVENT_WHAT").wysihtml5();
  $("#compose-textarea").wysihtml5();

  $('#menuToggle').on('click', function () {
    $('#sidebar').toggleClass('open');
  });

  $(document).on('click', function (e) {
    if ($(window).width() <= 768) {
      if (!$(e.target).closest('#sidebar, #menuToggle').length) {
        $('#sidebar').removeClass('open');
      }
    }
  });

  $(".tds").each(function () {
    var len = $(this).text().length;
    if (len > 80) {
      $(this).text($(this).text().substr(0, 80) + '...');
    }
  });
});

$(document).ready(function() {
  if ($('#example').length) {
    var t = $('#example').DataTable({
      "bSort": false,
      "columnDefs": [{ "searchable": false, "orderable": false, "targets": 0 }],
      "scrollCollapse": true,
      "order": [[1, 'desc']]
    });
    t.on('order.dt search.dt', function () {
      t.column(0, {search:'applied', order:'applied'}).nodes().each(function (cell, i) {
        cell.innerHTML = i + 1;
      });
    }).draw();
  }

  if ($('#example2').length) {
    var t2 = $('#example2').DataTable({
      "bSort": false,
      "columnDefs": [{ "searchable": false, "orderable": false, "targets": 0 }],
      "scrollCollapse": true,
      "order": [[1, 'desc']]
    });
    t2.on('order.dt search.dt', function () {
      t2.column(0, {search:'applied', order:'applied'}).nodes().each(function (cell, i) {
        cell.innerHTML = i + 1;
      });
    }).draw();
  }
});

$('#datetimepicker2').datetimepicker({
  locale: 'ru',
  autoclose: 1
});

$("#retype_user_pass").focusout(function(){
  var pass = $("#user_pass").val();
  var repass = $(this).val();
  if (pass != repass) {
    alert("Password does not match");
  }
});

function validatedpass(){
  var pass = $("#user_pass").val();
  var repass = $("#retype_user_pass").val();
  if (pass != repass) {
    alert("Password does not match");
    return false;
  }
  return true;
}

$('#date_pickerfrom').datetimepicker({
  format: 'yyyy',
  language: 'en',
  weekStart: 1,
  todayBtn: 1,
  autoclose: 1,
  todayHighlight: 1,
  startView: 4,
  minView: 4,
  forceParse: 0
});

$('#date_pickerto').datetimepicker({
  format: 'yyyy',
  language: 'en',
  weekStart: 1,
  todayBtn: 1,
  autoclose: 1,
  todayHighlight: 1,
  startView: 4,
  minView: 4,
  forceParse: 0
});

function checkall(selector) {
  var checked = document.getElementById('chkall').checked;
  var chkelement = document.getElementsByName(selector);
  for (var i = 0; i < chkelement.length; i++) {
    chkelement.item(i).checked = checked;
  }
}

function checkNumber(textBox) {
  while (textBox.value.length > 0 && isNaN(textBox.value)) {
    textBox.value = textBox.value.substring(0, textBox.value.length - 1);
  }
  textBox.value = trim(textBox.value);
}

function checkText(textBox) {
  var alphaExp = /^[a-zA-Z]+$/;
  while (textBox.value.length > 0 && !textBox.value.match(alphaExp)) {
    textBox.value = textBox.value.substring(0, textBox.value.length - 1);
  }
  textBox.value = trim(textBox.value);
}
</script>

</body>
</html>
