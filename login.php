<?php 
require_once ("include/initialize.php");   
if (isset($_SESSION['StudentID'])) {
  redirect('index.php');
}
?> 

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Login | ThinkFix Education</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/png" href="images/icons/favicon.ico"/>
  <link href="<?php echo web_root; ?>css/bootstrap.min.css" rel="stylesheet"> 
  <link href="<?php echo web_root; ?>fonts/font-awesome.min.css" rel="stylesheet" media="screen">  
  <link rel="stylesheet" href="<?php echo web_root; ?>css/theme.css">
  <link rel="stylesheet" href="<?php echo web_root; ?>css/auth.css">
  <style>
    .auth-role-selector {
      display: flex;
      gap: 15px;
      margin-top: 10px;
    }
    .auth-role-option {
      flex: 1;
      cursor: pointer;
    }
    .auth-role-option input[type="radio"] {
      display: none;
    }
    .auth-role-label {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      padding: 15px;
      border: 2px solid #e0e0e0;
      border-radius: 8px;
      background: #f8f9fa;
      transition: all 0.3s;
      font-weight: 500;
    }
    .auth-role-option input[type="radio"]:checked + .auth-role-label {
      border-color: #667eea;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
    }
    .auth-role-option:hover .auth-role-label {
      border-color: #667eea;
    }
  </style>
</head>
<body>

<div class="auth-page">
  <div class="auth-bg">
    <div class="auth-orb auth-orb-1"></div>
    <div class="auth-orb auth-orb-2"></div>
    <div class="auth-orb auth-orb-3"></div>
  </div>

  <div class="auth-container">
    <div class="auth-brand-panel">
      <div class="auth-logo-wrap">
        <img src="logo.png" alt="ThinkFix Education">
      </div>
      <h1 class="auth-brand-title">Think<span>Fix</span> Education</h1>
      <p class="auth-brand-subtitle">Computer Aided Instruction in World Literature — learn smarter, grow faster.</p>
      <ul class="auth-features">
        <li>
          <span class="auth-feature-icon"><i class="fa fa-book"></i></span>
          Interactive lessons &amp; exercises
        </li>
        <li>
          <span class="auth-feature-icon"><i class="fa fa-video-camera"></i></span>
          Video tutorials &amp; study materials
        </li>
        <li>
          <span class="auth-feature-icon"><i class="fa fa-trophy"></i></span>
          Track your progress with quizzes
        </li>
      </ul>
    </div>

    <div class="auth-form-panel">
      <div class="auth-form-header">
        <span class="auth-badge"><i class="fa fa-sign-in"></i> Welcome back</span>
        <h2>Sign in to your account</h2>
        <p>Enter your credentials to continue learning</p>
      </div>

      <?php check_message(); ?>

      <form action="" method="POST">
        <div class="auth-field">
          <label>I am a:</label>
          <div class="auth-role-selector">
            <label class="auth-role-option">
              <input type="radio" name="user_role" value="student" checked>
              <span class="auth-role-label"><i class="fa fa-graduation-cap"></i> Student</span>
            </label>
            <label class="auth-role-option">
              <input type="radio" name="user_role" value="admin">
              <span class="auth-role-label"><i class="fa fa-shield"></i> Administrator</span>
            </label>
          </div>
        </div>

        <div class="auth-field">
          <label for="user_email">Username</label>
          <div class="auth-input-wrap">
            <input class="auth-input" id="user_email" type="text" name="user_email" placeholder="Enter your username" required>
            <i class="fa fa-user"></i>
          </div>
        </div>

        <div class="auth-field">
          <label for="user_pass">Password</label>
          <div class="auth-input-wrap">
            <input class="auth-input has-toggle" id="user_pass" type="password" name="user_pass" placeholder="Enter your password" required>
            <i class="fa fa-lock"></i>
            <button type="button" class="auth-password-toggle" onclick="togglePassword('user_pass', this)" aria-label="Show password">
              <i class="fa fa-eye"></i>
            </button>
          </div>
        </div>

        <button class="auth-btn" type="submit" name="btnLogin">
          <i class="fa fa-sign-in"></i> Sign In
        </button>
      </form>

      <div class="auth-switch">
        Don't have an account?
        <a href="register.php">
          Create one now <i class="fa fa-arrow-right"></i>
        </a>
      </div>
    </div>
  </div>
</div>

<?php 
if(isset($_POST['btnLogin'])){
  $email = trim($_POST['user_email']);
  $upass  = trim($_POST['user_pass']);
  $role   = isset($_POST['user_role']) ? $_POST['user_role'] : 'student';
  
   if ($email == '' OR $upass == '') {
      message("Invalid Username and Password!", "error");
      redirect (web_root."login.php");
         
    } else {  
        if ($role == 'student') {
            $student = new Student();
            $h_upass = sha1($upass);
            $res = $student::studentAuthentication($email, $h_upass);
            if ($res==true) {  
                 redirect(web_root."index.php"); 
            }else{
              message("Student account does not exist! Please check your credentials.", "error");
              redirect (web_root."login.php");
            }
        } elseif ($role == 'admin') {
            $h_upass = sha1($upass);
            $user = new User();
            $res = $user::userAuthentication($email, $h_upass);
            if ($res==true) {
                if ($_SESSION['TYPE']=='Administrator'){
                    message("Welcome Administrator!", "success");
                    redirect(web_root."admin/index.php");
                }else{
                    message("You do not have admin privileges.", "error");
                    redirect(web_root."login.php");
                }
            }else{
              message("Admin account does not exist! Please check your credentials.", "error");
              redirect (web_root."login.php");
            }
        }
   }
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
