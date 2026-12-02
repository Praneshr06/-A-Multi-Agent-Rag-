<?php
if (!isset($_SESSION['StudentID'])) {
    redirect("index.php");
}

$studentId = (int)$_SESSION['StudentID'];
$profile = get_student_display_profile();

global $mydb;
// Fetch classrooms the student belongs to
$mydb->setQuery("SELECT c.ClassID, c.ClassName 
                 FROM tblclassroommember cm 
                 INNER JOIN tblclassroom c ON cm.ClassID = c.ClassID 
                 WHERE cm.StudentID = '{$studentId}' AND c.Status = 'Active' 
                 ORDER BY c.ClassName ASC");
$myClassrooms = $mydb->loadResultList();

// Fetch peer students
$mydb->setQuery("SELECT DISTINCT s.StudentID, s.Fname, s.Lname, s.RegisterNo, s.Department 
                 FROM tblclassroommember cm1 
                 INNER JOIN tblclassroommember cm2 ON cm1.ClassID = cm2.ClassID 
                 INNER JOIN tblstudent s ON cm2.StudentID = s.StudentID 
                 WHERE cm1.StudentID = '{$studentId}' AND s.StudentID != '{$studentId}' 
                 ORDER BY s.Fname ASC");
$peerStudents = $mydb->loadResultList();
if (!$peerStudents) {
    $mydb->setQuery("SELECT StudentID, Fname, Lname, RegisterNo, Department FROM tblstudent WHERE StudentID != '{$studentId}' ORDER BY Fname ASC LIMIT 50");
    $peerStudents = $mydb->loadResultList();
}
?>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
  <div>
    <h1><i class="fa fa-video-camera" style="color: #6366f1;"></i> Start Live Meeting / Study Call</h1>
    <ol class="breadcrumb">
      <li><a href="index.php">Home</a></li>
      <li><a href="index.php?q=hub-meet">Meet</a></li>
      <li class="active">Create Call</li>
    </ol>
  </div>
  <a href="index.php?q=hub-meet" class="btn btn-default" style="font-weight: 600; border-radius: 8px;">
    <i class="fa fa-arrow-left"></i> Back to Meet Hub
  </a>
</div>

<div class="row">
  <!-- Left Panel: Meeting Config -->
  <div class="col-md-4">
    <div class="content-card" style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); margin-bottom: 20px;">
      <h3 style="margin-top: 0; font-weight: 700; color: #1e293b; border-bottom: 1px solid #f1f5f9; padding-bottom: 12px; margin-bottom: 20px;">
        <i class="fa fa-sliders"></i> Meeting Setup
      </h3>

      <div class="form-group">
        <label style="font-weight: 600; color: #334155;">Meeting Title <span class="text-danger">*</span></label>
        <input type="text" id="meetTitle" class="form-control" value="Study Group Discussion" placeholder="e.g. Capstone Project Sync" style="border-radius: 8px;">
      </div>

      <div class="form-group">
        <label style="font-weight: 600; color: #334155;">Call Type / Recipient</label>
        <select id="targetTypeSelect" class="form-control" style="border-radius: 8px;">
          <option value="class">👥 Broadcast to Classroom</option>
          <option value="private">👤 1-on-1 Private Call with Peer</option>
        </select>
      </div>

      <div class="form-group" id="classSelectGroup">
        <label style="font-weight: 600; color: #334155;">Select Classroom</label>
        <select id="classIdSelect" class="form-control" style="border-radius: 8px;">
          <option value="0">🌐 All Classmates / Open Session</option>
          <?php if ($myClassrooms) : ?>
            <?php foreach ($myClassrooms as $c) : ?>
              <option value="<?php echo $c->ClassID; ?>">
                🎓 <?php echo htmlspecialchars($c->ClassName); ?>
              </option>
            <?php endforeach; ?>
          <?php endif; ?>
        </select>
      </div>

      <div class="form-group" id="peerSelectGroup" style="display: none;">
        <label style="font-weight: 600; color: #334155;">Select Classmate</label>
        <select id="peerIdSelect" class="form-control" style="border-radius: 8px;">
          <option value="">-- Choose Classmate --</option>
          <?php if ($peerStudents) : ?>
            <?php foreach ($peerStudents as $st) : ?>
              <option value="<?php echo $st->StudentID; ?>">
                <?php echo htmlspecialchars($st->Fname . ' ' . $st->Lname . ' (' . ($st->RegisterNo ?: 'ID:' . $st->StudentID) . ')'); ?>
              </option>
            <?php endforeach; ?>
          <?php endif; ?>
        </select>
      </div>

      <div class="form-group">
        <label style="font-weight: 600; color: #334155;">Scheduled Time (Optional)</label>
        <input type="datetime-local" id="meetTime" class="form-control" style="border-radius: 8px;">
        <small class="text-muted">Leave empty to launch an instant live call right now.</small>
      </div>

      <div class="form-group" style="margin-top: 20px;">
        <label style="font-weight: 600; color: #334155;">Generated Meeting Link</label>
        <div style="display: flex; gap: 6px;">
          <input type="text" id="meetingUrlInput" class="form-control input-sm" readonly style="border-radius: 6px; font-size: 12px; background: #f8fafc;">
          <button type="button" class="btn btn-default btn-sm" id="btnCopyLink" title="Copy Link" style="border-radius: 6px;">
            <i class="fa fa-copy"></i>
          </button>
        </div>
      </div>

      <button type="button" id="btnPublishCall" class="btn btn-primary btn-block btn-lg" style="margin-top: 20px; font-weight: 700; border-radius: 8px; background: linear-gradient(135deg, #4f46e5, #7c3aed); border: none;">
        <i class="fa fa-bullhorn"></i> Publish &amp; Invite Classmates
      </button>
      <div id="publishAlert" style="margin-top: 15px; display: none;"></div>
    </div>
  </div>

  <!-- Right Panel: Embedded Jitsi Video Call Studio -->
  <div class="col-md-8">
    <div class="content-card" style="background: #0f172a; border-radius: 12px; border: 1px solid #1e293b; padding: 0; overflow: hidden; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.3); margin-bottom: 20px;">
      <div style="background: #1e293b; color: white; padding: 12px 20px; display: flex; justify-content: space-between; align-items: center;">
        <div style="display: flex; align-items: center; gap: 8px;">
          <span style="display: inline-block; width: 10px; height: 10px; background: #22c55e; border-radius: 50%; animation: pulse 1.5s infinite;"></span>
          <strong style="font-size: 14px;"><i class="fa fa-video-camera"></i> Live Conference Room</strong>
        </div>
        <span class="badge" id="roomCodeBadge" style="background: rgba(255,255,255,0.15); font-size: 12px;">Room: Generating...</span>
      </div>

      <div id="jitsiContainer" style="width: 100%; height: 560px; background: #0f172a;"></div>
    </div>
  </div>
</div>

<script src="https://meet.jit.si/external_api.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  const domain = "meet.jit.si";
  let jitsiApi = null;
  let currentRoomName = "ThinkFix_Meet_" + Math.floor(Math.random() * 900000 + 100000);
  const studentName = "<?php echo addslashes($profile->fullName); ?>";

  const targetTypeSelect = document.getElementById('targetTypeSelect');
  const classGroup = document.getElementById('classSelectGroup');
  const peerGroup = document.getElementById('peerSelectGroup');
  const meetingUrlInput = document.getElementById('meetingUrlInput');
  const roomCodeBadge = document.getElementById('roomCodeBadge');

  targetTypeSelect.addEventListener('change', function() {
    if (this.value === 'private') {
      classGroup.style.display = 'none';
      peerGroup.style.display = 'block';
    } else {
      classGroup.style.display = 'block';
      peerGroup.style.display = 'none';
    }
  });

  function initJitsi(roomName) {
    currentRoomName = roomName;
    const meetingUrl = "https://" + domain + "/" + roomName;
    meetingUrlInput.value = meetingUrl;
    roomCodeBadge.innerText = "Room: " + roomName;

    if (jitsiApi) {
      jitsiApi.dispose();
    }

    const options = {
      roomName: roomName,
      width: "100%",
      height: "100%",
      parentNode: document.querySelector("#jitsiContainer"),
      userInfo: {
        displayName: studentName
      },
      interfaceConfigOverwrite: {
        SHOW_JITSI_WATERMARK: false,
        SHOW_WATERMARK_FOR_GUESTS: false,
        TOOLBAR_BUTTONS: [
          'microphone', 'camera', 'closedcaptions', 'desktop', 'fullscreen',
          'fodeviceselection', 'hangup', 'profile', 'chat', 'recording',
          'livestreaming', 'etherpad', 'sharedvideo', 'settings', 'raisehand',
          'videoquality', 'filmstrip', 'feedback', 'stats', 'shortcuts',
          'tileview', 'videobackgroundblur', 'download', 'help', 'mute-everyone'
        ]
      },
      configOverwrite: {
        enableWelcomePage: false,
        prejoinPageEnabled: false
      }
    };

    jitsiApi = new JitsiMeetExternalAPI(domain, options);
  }

  // Initialize conference room
  initJitsi(currentRoomName);

  // Copy link
  document.getElementById('btnCopyLink').addEventListener('click', function() {
    meetingUrlInput.select();
    document.execCommand('copy');
    alert('✓ Meeting link copied to clipboard!');
  });

  // Publish Call
  document.getElementById('btnPublishCall').addEventListener('click', function() {
    const title = document.getElementById('meetTitle').value.trim();
    const targetType = targetTypeSelect.value;
    const classId = document.getElementById('classIdSelect').value;
    const targetStudentId = document.getElementById('peerIdSelect').value;
    const meetingTime = document.getElementById('meetTime').value;
    const meetingLink = meetingUrlInput.value;
    const alertDiv = document.getElementById('publishAlert');

    if (!title) {
      alert('Please enter a meeting title.');
      return;
    }

    if (targetType === 'private' && !targetStudentId) {
      alert('Please select a classmate for the private call.');
      return;
    }

    const formData = new FormData();
    formData.append('title', title);
    formData.append('meeting_link', meetingLink);
    formData.append('target_type', targetType);
    formData.append('class_id', classId);
    formData.append('target_student_id', targetStudentId);
    formData.append('meeting_time', meetingTime);
    formData.append('room_code', currentRoomName);

    fetch('process_student_call.php', {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      if (data.status === 'success') {
        alertDiv.style.display = 'block';
        alertDiv.className = 'alert alert-success';
        alertDiv.innerHTML = '<i class="fa fa-check-circle"></i> <strong>Success!</strong> ' + data.message + ' <a href="index.php?q=meet-upcoming" class="alert-link">View Upcoming Meetings</a>';
      } else {
        alertDiv.style.display = 'block';
        alertDiv.className = 'alert alert-danger';
        alertDiv.innerHTML = '<i class="fa fa-exclamation-triangle"></i> ' + (data.message || 'Error publishing call');
      }
    })
    .catch(err => {
      console.error(err);
      alertDiv.style.display = 'block';
      alertDiv.className = 'alert alert-danger';
      alertDiv.innerHTML = '<i class="fa fa-exclamation-triangle"></i> Error publishing meeting.';
    });
  });
});
</script>
