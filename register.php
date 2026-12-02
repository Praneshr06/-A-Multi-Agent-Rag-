<?php  
require_once ("include/initialize.php"); 
if (isset($_SESSION['StudentID'])) {
  redirect('index.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | ThinkFix Education</title>
<link href="<?php echo web_root; ?>css/bootstrap.min.css" rel="stylesheet">
<link href="<?php echo web_root; ?>fonts/font-awesome.min.css" rel="stylesheet" media="screen">
<link rel="stylesheet" href="<?php echo web_root; ?>css/theme.css">
<link rel="stylesheet" href="<?php echo web_root; ?>css/auth.css">
</head>
<body>

<div class="auth-page register-variant">
  <div class="auth-bg">
    <div class="auth-orb auth-orb-1"></div>
    <div class="auth-orb auth-orb-2"></div>
    <div class="auth-orb auth-orb-3"></div>
  </div>

  <div class="auth-top-bar">
    <h1 class="auth-brand-title">Think<span>Fix</span> Education</h1>
    <p class="auth-brand-subtitle">Computer Aided Instruction in World Literature</p>
  </div>

  <div class="auth-container">
    <div class="auth-brand-panel">
      <div class="auth-logo-wrap">
        <img src="logo.png" alt="ThinkFix Education">
      </div>
      <h1 class="auth-brand-title" style="font-size: 1.4rem;">Join Our Learning Community</h1>
      <p class="auth-brand-subtitle" style="margin-bottom: 0;">Create your free student account in minutes</p>
    </div>

    <div class="auth-form-panel wide">
      <div class="auth-form-header">
        <span class="auth-badge"><i class="fa fa-user-plus"></i> New Student</span>
        <h2>Create Your Account</h2>
        <p>Fill in your details below to get started</p>
      </div>

      <?php check_message(); ?>

      <form action="" method="POST" enctype="multipart/form-data">

        <div class="auth-form-section">
          <p class="auth-form-section-title"><i class="fa fa-id-card"></i> Personal Information</p>
          <div class="auth-form-grid">
            <div class="auth-field">
              <label for="FNAME">First Name</label>
              <div class="auth-input-wrap">
                <input class="auth-input" id="FNAME" name="FNAME" placeholder="First Name" type="text" required>
                <i class="fa fa-user"></i>
              </div>
            </div>
            <div class="auth-field">
              <label for="LNAME">Last Name</label>
              <div class="auth-input-wrap">
                <input class="auth-input" id="LNAME" name="LNAME" placeholder="Last Name" type="text" required>
                <i class="fa fa-user"></i>
              </div>
            </div>
            <div class="auth-field full-width">
              <label for="ADDRESS">Address</label>
              <div class="auth-input-wrap">
                <input class="auth-input" id="ADDRESS" name="ADDRESS" placeholder="Your address" type="text" required>
                <i class="fa fa-map-marker"></i>
              </div>
            </div>
            <div class="auth-field full-width">
              <label for="PHONE">Contact Number</label>
              <div class="auth-input-wrap">
                <input class="auth-input" id="PHONE" name="PHONE" placeholder="Contact Number" type="text" required>
                <i class="fa fa-phone"></i>
              </div>
            </div>
          </div>
        </div>

        <div class="auth-form-section">
          <p class="auth-form-section-title"><i class="fa fa-graduation-cap"></i> Academic Details</p>
          <div class="auth-form-grid">
            <div class="auth-field">
              <label for="REGISTERNO">Register No</label>
              <div class="auth-input-wrap">
                <input class="auth-input" id="REGISTERNO" name="REGISTERNO" placeholder="e.g. 22IT001" type="text" required>
                <i class="fa fa-id-card"></i>
              </div>
            </div>
            <div class="auth-field">
              <label for="DEPARTMENT">Department</label>
              <div class="auth-input-wrap">
                <select class="auth-input" id="DEPARTMENT" name="DEPARTMENT" required>
                  <option value="">Select department</option>
                  <option value="IT">Information Technology</option>
                  <option value="CSE">Computer Science</option>
                  <option value="ECE">Electronics &amp; Communication</option>
                  <option value="EEE">Electrical &amp; Electronics</option>
                  <option value="MECH">Mechanical</option>
                  <option value="CIVIL">Civil</option>
                  <option value="Other">Other</option>
                </select>
                <i class="fa fa-building"></i>
              </div>
            </div>
            <div class="auth-field full-width">
              <label for="YEARLEVEL">Year</label>
              <div class="auth-input-wrap">
                <select class="auth-input" id="YEARLEVEL" name="YEARLEVEL" required>
                  <option value="">Select year</option>
                  <option value="I Year">I Year</option>
                  <option value="II Year">II Year</option>
                  <option value="III Year">III Year</option>
                  <option value="IV Year">IV Year</option>
                </select>
                <i class="fa fa-graduation-cap"></i>
              </div>
            </div>
          </div>
        </div>

        <div class="auth-form-section">
          <p class="auth-form-section-title"><i class="fa fa-key"></i> Account Credentials</p>
          <div class="auth-form-grid">
            <div class="auth-field">
              <label for="USERNAME">Username</label>
              <div class="auth-input-wrap">
                <input class="auth-input" id="USERNAME" name="USERNAME" placeholder="Choose a username" type="text">
                <i class="fa fa-at"></i>
              </div>
            </div>
            <div class="auth-field">
              <label for="PASS">Password</label>
              <div class="auth-input-wrap">
                <input class="auth-input has-toggle" id="PASS" name="PASS" placeholder="Create a password" type="password">
                <i class="fa fa-lock"></i>
                <button type="button" class="auth-password-toggle" onclick="togglePassword('PASS', this)" aria-label="Show password">
                  <i class="fa fa-eye"></i>
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="auth-actions">
          <button type="submit" name="btnRegister" class="auth-btn">
            <i class="fa fa-user-plus"></i> Create Account
          </button>
          <a href="login.php" class="auth-back-link">
            <i class="fa fa-arrow-left"></i> Back to Login
          </a>
        </div>

      </form>
    </div>
  </div>

  <footer class="auth-footer">
    <p>&copy; <?php echo date('Y'); ?> ThinkFix Education. All rights reserved.</p>
  </footer>
</div>

<?php 
if (isset($_POST['btnRegister'])) {
    ensure_student_profile_columns();
    $student = New Student(); 
    $student->Fname         = $_POST['FNAME']; 
    $student->Lname         = $_POST['LNAME'];
    $student->RegisterNo    = $_POST['REGISTERNO'];
    $student->Department    = $_POST['DEPARTMENT'];
    $student->YearLevel     = $_POST['YEARLEVEL'];
    $student->Address       = $_POST['ADDRESS']; 
    $student->MobileNo      = $_POST['PHONE'];  
    $student->STUDUSERNAME  = $_POST['USERNAME'];
    $student->STUDPASS      = sha1($_POST['PASS']); 
    
    if ($student->create()) {
        $newStudentId = $mydb->insert_id();
        
        // Notify new student of all active classroom codes
        $mydb->setQuery("SELECT ClassID, ClassName, ClassCode FROM tblclassroom");
        $classrooms = $mydb->loadResultList();
        if ($classrooms) {
            foreach ($classrooms as $class) {
                $msg = "Welcome! You can join the '" . $class->ClassName . "' classroom using the code: " . $class->ClassCode;
                create_notification('classroom_code', 'Classroom Invitation', $msg, 'index.php?q=hub-classroom', 'Classroom', $class->ClassID, $newStudentId);
            }
        }
        
        message("You are now successfully registered. You can login now!","success");
    } else {
        message("Registration failed. Please try again.","error");
    }
    redirect("register.php");
}
?>

<script src="<?php echo web_root; ?>js/jquery.js"></script>
<script src="<?php echo web_root; ?>js/bootstrap.min.js"></script>
<script>
function togglePassword(inputId, btn) {
  var input = document.getElementById(inputId);
  var icon = btn.querySelector('i');
  if (input.type === 'password') {
    input.type = 'text';
    icon.className = 'fa fa-eye-slash';
  } else {
    input.type = 'password';
    icon.className = 'fa fa-eye';
  }
}
</script>

</body>
</html>
