<?php
ensure_student_profile_columns();
$selectedStudentId = isset($_GET['student_id']) ? (int) $_GET['student_id'] : 0;
$mydb->setQuery("SELECT StudentID, Fname, Lname, RegisterNo, Department, YearLevel FROM tblstudent ORDER BY Fname, Lname");
$students = $mydb->loadResultList();
?>
<div class="page-header">
  <h1>Create Live Call</h1>
  <ol class="breadcrumb">
    <li><a href="index.php">Lessons</a></li>
    <li class="active">Create Call</li>
  </ol>
</div>

<div class="content-card" style="margin-bottom: 20px;">
  <p>Start a live session below. Choose <strong>All Students</strong> to broadcast on the Lessons page, or pick one student for a private 1-on-1 call.</p>
</div>

<div class="content-card" style="margin-bottom: 20px;">
  <div class="form-group">
    <label for="studentSelect"><i class="fa fa-user"></i> Call recipient</label>
    <select id="studentSelect" class="form-control">
      <option value="">All Students (broadcast)</option>
      <?php foreach ($students as $student) :
        $label = $student->Fname . ' ' . $student->Lname;
        if (!empty($student->RegisterNo)) {
          $label .= ' (' . $student->RegisterNo . ')';
        }
        if (!empty($student->Department) || !empty($student->YearLevel)) {
          $label .= ' — ' . trim($student->Department . ' ' . $student->YearLevel);
        }
      ?>
        <option value="<?php echo (int) $student->StudentID; ?>" <?php echo ($selectedStudentId === (int) $student->StudentID) ? 'selected' : ''; ?>>
          <?php echo htmlspecialchars($label); ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
</div>

<div class="content-card" style="padding: 0; overflow: hidden;">
  <div id="meet" style="width: 100%; height: 520px; background: #0f172a;"></div>
</div>

<div class="content-card" style="margin-top: 20px;">
  <div class="form-group">
    <label for="linkUpload">Live session link</label>
    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
      <input type="text" id="linkUpload" class="form-control" placeholder="Meeting link will appear here..." style="flex: 1; min-width: 240px;">
      <button type="button" class="btn btn-success" onclick="uploadCallLink()">
        <i class="fa fa-upload"></i> Publish Link
      </button>
    </div>
    <p id="uploadStatus" style="margin-top: 10px; display: none;"></p>
  </div>
</div>

<script src="https://meet.jit.si/external_api.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const domain = "meet.jit.si";
  const studentSelect = document.getElementById("studentSelect");
  const selectedStudent = studentSelect.value || "all";
  const roomName = "Live_" + selectedStudent + "_" + Math.floor(Math.random() * 100000);
  const meetingUrl = "https://" + domain + "/" + roomName;
  const linkInput = document.getElementById("linkUpload");

  linkInput.value = meetingUrl;

  studentSelect.addEventListener("change", function () {
    const studentId = this.value || "all";
    const newRoom = "Live_" + studentId + "_" + Math.floor(Math.random() * 100000);
    linkInput.value = "https://" + domain + "/" + newRoom;
  });

  const options = {
    roomName: roomName,
    width: "100%",
    height: "100%",
    parentNode: document.querySelector("#meet"),
    interfaceConfigOverwrite: {
      SHOW_JITSI_WATERMARK: false,
      SHOW_WATERMARK_FOR_GUESTS: false
    },
    configOverwrite: {
      enableWelcomePage: false,
      prejoinPageEnabled: false
    }
  };

  new JitsiMeetExternalAPI(domain, options);
});

function uploadCallLink() {
  const linkInput = document.getElementById("linkUpload");
  const studentSelect = document.getElementById("studentSelect");
  const statusEl = document.getElementById("uploadStatus");
  const link = linkInput.value.trim();
  const studentId = studentSelect.value;

  if (link === "") {
    alert("Please enter a meeting link.");
    return;
  }

  statusEl.style.display = "block";
  statusEl.className = "text-muted";
  statusEl.textContent = "Publishing link...";

  fetch("save_call.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
      link: link,
      student_id: studentId !== "" ? studentId : null
    })
  })
  .then(function (response) { return response.json(); })
  .then(function (data) {
    if (data.message) {
      statusEl.className = "text-success";
      statusEl.textContent = data.message;
      alert("Success: " + data.message);
    } else {
      statusEl.className = "text-danger";
      statusEl.textContent = data.error || "Upload failed.";
      alert("Error: " + (data.error || "Upload failed."));
    }
  })
  .catch(function (error) {
    statusEl.className = "text-danger";
    statusEl.textContent = "Upload failed. Please try again.";
    console.error("Error:", error);
  });
}
</script>
