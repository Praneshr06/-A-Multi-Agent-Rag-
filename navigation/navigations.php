<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="ThinkFix Education - Learn Smart, Learn Easier">
<meta name="author" content="ThinkFix Education">
<title><?php echo $title; ?> | ThinkFix Education</title>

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
$currentView = isset($_GET['q']) ? $_GET['q'] : 'home';
if ($currentView === '') {
  $currentView = 'home';
}

function navActive($view, $current) {
  return ($view === $current) ? 'active' : '';
}

$profile = get_student_display_profile();
$studentName = $profile->firstName;
$studentFullName = $profile->fullName;
$registerNo = $profile->registerNo;
$department = $profile->department;
$yearLevel = $profile->yearLevel;
$studentSessionId = isset($_SESSION['StudentID']) ? (int) $_SESSION['StudentID'] : 0;
$notifications = get_student_notifications($studentSessionId, 5);
$notifCount = count($notifications);
?>

<header class="app-header app-header-wireframe">
  <div class="logo">
    <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">
      <i class="fa fa-bars"></i>
    </button>
    <span class="brand-name header-brand-only">Think<span>Fix</span> Education</span>
  </div>

  <div class="header-actions">
    <div class="header-dropdown" id="notifDropdown">
      <button type="button" class="header-icon-btn" id="notifToggle" aria-label="Notifications">
        <i class="fa fa-bell"></i>
        <?php if ($notifCount > 0) : ?>
          <span class="notif-badge"><?php echo $notifCount; ?></span>
        <?php endif; ?>
        <span class="header-btn-label">Notifications</span>
      </button>
      <div class="header-dropdown-menu notif-menu">
        <div class="dropdown-title"><i class="fa fa-bell"></i> Notifications</div>
        <?php if ($notifCount > 0) : ?>
          <?php foreach ($notifications as $notif) : ?>
            <?php if ($notif->type === 'classroom_code' && !empty($notif->class_code)) : ?>
              <div class="dropdown-item notif-item classroom-invite-item" data-call-id="<?php echo (int) $notif->id; ?>" style="padding: 12px 15px; border-bottom: 1px solid #f1f5f9; background: #faf5ff;">
                <div style="font-weight: 700; color: #581c87; margin-bottom: 5px; font-size:12px;"><i class="fa fa-graduation-cap"></i> Classroom Invitation</div>
                <p style="margin: 0 0 10px 0; font-size: 11px; color: #4b5563; line-height:1.4;"><?php echo htmlspecialchars($notif->message); ?></p>
                <div style="display: flex; gap: 8px;">
                  <a href="process_classroom.php?action=join_code_direct&code=<?php echo urlencode($notif->class_code); ?>&notif_id=<?php echo (int)$notif->id; ?>" class="btn btn-primary btn-xs" style="border-radius: 4px; font-weight:600; padding: 3px 10px; background:#6366f1; border-color:#6366f1; color: white; display: inline-block;">
                    <i class="fa fa-plus-circle"></i> Join
                  </a>
                  <button type="button" class="btn btn-default btn-xs notif-ignore-btn" data-call-id="<?php echo (int)$notif->id; ?>" style="border-radius: 4px; font-weight:600; padding: 3px 10px;">
                    Ignore
                  </button>
                </div>
                <small class="text-muted" style="display:block; margin-top:8px; font-size:10px;"><?php echo date('M d, h:i A', strtotime($notif->created_at)); ?></small>
              </div>
            <?php else : ?>
              <a href="<?php echo htmlspecialchars($notif->link); ?>" target="_blank" class="dropdown-item notif-item" data-call-id="<?php echo (int) $notif->id; ?>">
                <strong><?php echo htmlspecialchars($notif->message); ?></strong>
                <small><?php echo date('M d, h:i A', strtotime($notif->created_at)); ?></small>
              </a>
            <?php endif; ?>
          <?php endforeach; ?>
        <?php else : ?>
          <div class="dropdown-empty notif-empty">No new notifications.</div>
        <?php endif; ?>
      </div>
    </div>

    <div class="header-dropdown" id="userDropdown">
      <button type="button" class="header-user-btn" id="userToggle">
        <span class="user-avatar"><?php echo strtoupper(substr($studentName, 0, 1)); ?></span>
        <span class="header-user-name"><?php echo htmlspecialchars($studentName); ?></span>
        <i class="fa fa-chevron-down"></i>
      </button>
      <div class="header-dropdown-menu user-menu" style="min-width: 260px;">
        <div class="dropdown-profile-card" style="padding: 15px; border-bottom: 1px solid #f1f5f9; background: #f8fafc; border-top-left-radius: 8px; border-top-right-radius: 8px;">
          <div style="font-weight: 700; color: #1e293b; font-size: 13px; margin-bottom: 10px; display: flex; align-items: center; gap: 8px;">
            <i class="fa fa-user-circle" style="color: #4f46e5; font-size: 15px;"></i> Student Profile
          </div>
          <div style="font-size: 11px; color: #64748b; line-height: 1.6;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 4px; border-bottom: 1px dashed #f1f5f9; padding-bottom: 2px;">
              <strong style="color: #475569;">Name:</strong> <span style="color: #334155; font-weight: 500; text-align: right; max-width: 140px; word-break: break-all;"><?php echo htmlspecialchars($studentFullName); ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 4px; border-bottom: 1px dashed #f1f5f9; padding-bottom: 2px;">
              <strong style="color: #475569;">Register No:</strong> <span style="color: #334155; font-weight: 500; text-align: right;"><?php echo htmlspecialchars($registerNo); ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 4px; border-bottom: 1px dashed #f1f5f9; padding-bottom: 2px;">
              <strong style="color: #475569;">Department:</strong> <span style="color: #334155; font-weight: 500; text-align: right;"><?php echo htmlspecialchars($department); ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; padding-bottom: 2px;">
              <strong style="color: #475569;">Year:</strong> <span style="color: #334155; font-weight: 500; text-align: right;"><?php echo htmlspecialchars($yearLevel); ?></span>
            </div>
          </div>
        </div>
        <a href="<?php echo web_root; ?>index.php" class="dropdown-item"><i class="fa fa-home"></i> Home</a>
        <a href="<?php echo web_root; ?>index.php?q=about" class="dropdown-item"><i class="fa fa-info-circle"></i> About</a>
        <a href="logout.php" class="dropdown-item logout-item"><i class="fa fa-sign-out"></i> Logout</a>
      </div>
    </div>
  </div>
</header>

<aside class="app-sidebar app-sidebar-wireframe" id="sidebar">
  <div class="sidebar-brand-card">
    <div class="sidebar-brand-icon">
      <i class="fa fa-graduation-cap"></i>
    </div>
    <div class="sidebar-brand-text">
      <span class="sidebar-brand-title">Think<span class="brand-highlight">Fix</span></span>
      <span class="sidebar-brand-caption">Learning Platform</span>
    </div>
  </div>

  <ul class="sidebar-utility-links sidebar-main-links">
    <li class="sidebar-nav-heading">MAIN MENU</li>
    <li>
      <a href="<?php echo web_root; ?>index.php" class="<?php echo navActive('home', $currentView); ?>">
        <i class="fa fa-home"></i> <span>Home</span>
      </a>
    </li>

    <li class="sidebar-nav-heading">SUPPORT &amp; LEGAL</li>
    <li>
      <a href="<?php echo web_root; ?>index.php?q=about" class="<?php echo navActive('about', $currentView); ?>">
        <i class="fa fa-info-circle"></i> <span>About</span>
      </a>
    </li>
    <li>
      <a href="<?php echo web_root; ?>index.php?q=contact" class="<?php echo navActive('contact', $currentView); ?>">
        <i class="fa fa-phone"></i> <span>Contact</span>
      </a>
    </li>
    <li>
      <a href="<?php echo web_root; ?>index.php?q=privacy" class="<?php echo navActive('privacy', $currentView); ?>">
        <i class="fa fa-lock"></i> <span>Privacy Policy</span>
      </a>
    </li>
    <li class="sidebar-nav-logout">
      <a href="logout.php" class="logout-link">
        <i class="fa fa-sign-out"></i> <span>Logout</span>
      </a>
    </li>
  </ul>
</aside>

<main class="app-main">
  <?php check_message(); ?>
  <div class="container">
    <?php if ($currentView !== 'home') : ?>
      <div class="tf-back-bar">
        <div class="tf-back-bar-actions">
          <button type="button" onclick="if(window.history.length > 1 && document.referrer && document.referrer.indexOf(window.location.host) !== -1){ history.back(); } else { window.location.href='<?php echo web_root; ?>index.php'; }" class="tf-global-back-btn">
            <i class="fa fa-arrow-left"></i> Back
          </button>
          <a href="<?php echo web_root; ?>index.php" class="tf-global-home-btn">
            <i class="fa fa-home"></i> Home Dashboard
          </a>
        </div>
        <div class="tf-back-bar-title hidden-xs">
          <span><i class="fa fa-compass" style="color: #6366f1;"></i> <?php echo htmlspecialchars(isset($title) ? $title : ucfirst($currentView)); ?></span>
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
      <img src="logo1.png" alt="ThinkFix Education">
      <h3>Think<span>Fix</span> Education</h3>
      <p>Providing advanced instruction and professional training through innovative digital learning.</p>
    </div>

    <div class="footer-col">
      <h4>Quick Links</h4>
      <ul class="footer-links">
        <li><a href="<?php echo web_root; ?>index.php"><i class="fa fa-angle-right"></i> Home</a></li>
        <li><a href="<?php echo web_root; ?>index.php?q=hub-classroom"><i class="fa fa-angle-right"></i> Classroom</a></li>
        <li><a href="<?php echo web_root; ?>index.php?q=hub-meet"><i class="fa fa-angle-right"></i> Meet</a></li>
        <li><a href="<?php echo web_root; ?>index.php?q=contact"><i class="fa fa-angle-right"></i> Contact</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h4>Contact Us</h4>
      <div class="footer-contact-item">
        <i class="fa fa-map-marker"></i>
        <span>OMR IT Corridor, Chennai, India</span>
      </div>
      <div class="footer-contact-item">
        <i class="fa fa-envelope"></i>
        <a href="mailto:info@thinkfixeducation.com" style="color: inherit; text-decoration: none;">info@thinkfixeducation.com</a>
      </div>
      <div class="footer-contact-item">
        <i class="fa fa-phone"></i>
        <span>+91 (044) 4892-1100 / 1800-425-9988</span>
      </div>
    </div>
  </div>

  <div class="footer-bottom">
    <p>&copy; <?php echo date('Y'); ?> ThinkFix Education. All rights reserved.</p>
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
<script src="<?php echo web_root; ?>assets/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>

<script>
$(function () {
  $("#compose-textarea").wysihtml5();

  $('#menuToggle').on('click', function () {
    $('#sidebar').toggleClass('open');
  });

  $('#notifToggle, #userToggle').on('click', function (e) {
    e.stopPropagation();
    var $parent = $(this).closest('.header-dropdown');
    $('.header-dropdown').not($parent).removeClass('open');
    $parent.toggleClass('open');
  });

  $('.sidebar-profile-toggle').on('click', function () {
    var $group = $(this).closest('.sidebar-profile-group');
    var isOpen = $group.hasClass('open');
    $group.toggleClass('open');
    $(this).attr('aria-expanded', !isOpen);
  });

  $(document).on('click', function (e) {
    if (!$(e.target).closest('.header-dropdown').length) {
      $('.header-dropdown').removeClass('open');
    }
    if ($(window).width() <= 768) {
      if (!$(e.target).closest('#sidebar, #menuToggle').length) {
        $('#sidebar').removeClass('open');
      }
    }
  });

  $(document).on('click', '.notif-item', function () {
    var $item = $(this);
    var callId = $item.data('call-id');
    if (!callId) {
      return;
    }

    $.post('mark_notification_read.php', { call_id: callId });

    $item.slideUp(200, function () {
      $(this).remove();
      var remaining = $('.notif-menu .notif-item').length;
      if (remaining === 0) {
        $('.notif-menu .notif-empty').remove();
        $('.notif-menu').append('<div class="dropdown-empty notif-empty">No new notifications.</div>');
        $('#notifDropdown .notif-badge').remove();
      } else {
        $('#notifDropdown .notif-badge').text(remaining);
      }
    });
  });

  $(document).on('click', '.notif-ignore-btn', function (e) {
    e.preventDefault();
    e.stopPropagation();
    var $btn = $(this);
    var callId = $btn.data('call-id');
    if (!callId) {
      return;
    }

    $.post('mark_notification_read.php', { call_id: callId });

    $btn.closest('.classroom-invite-item').slideUp(200, function () {
      $(this).remove();
      var remaining = $('.notif-menu .notif-item').length;
      if (remaining === 0) {
        $('.notif-menu .notif-empty').remove();
        $('.notif-menu').append('<div class="dropdown-empty notif-empty">No new notifications.</div>');
        $('#notifDropdown .notif-badge').remove();
      } else {
        $('#notifDropdown .notif-badge').text(remaining);
      }
    });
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

$('#date_picker').datetimepicker({
  format: 'mm/dd/yyyy',
  language: 'en',
  weekStart: 1,
  todayBtn: 1,
  autoclose: 1,
  todayHighlight: 1,
  startView: 2,
  minView: 2,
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

$(document).on("change", ".radios", function() {
  var exerciseid = $(this).data('id');
  var value = $(this).val();
  if ($(this).is(':checked')) {
    $.ajax({
      type: "POST",
      url: "validation.php",
      dataType: "text",
      data: {ExerciseID: exerciseid, Value: value},
      success: function(data) {}
    });
  }
});
</script>

</body>
</html>
