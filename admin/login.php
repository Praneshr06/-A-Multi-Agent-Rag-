<?php
require_once("../include/initialize.php");

if(isset($_SESSION['USERID'])){
  redirect(web_root."admin/index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Admin Login | ThinkFix Education</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/png" href="../images/icons/favicon.ico"/>
  <link href="<?php echo web_root; ?>css/bootstrap.min.css" rel="stylesheet">
  <link href="<?php echo web_root; ?>fonts/font-awesome.min.css" rel="stylesheet" media="screen">
  <link rel="stylesheet" href="<?php echo web_root; ?>css/theme.css">
  <link rel="stylesheet" href="<?php echo web_root; ?>css/auth.css">
</head>
<body>

<div class="auth-page admin-variant">
  <div class="auth-bg">
    <div class="auth-orb auth-orb-1"></div>
    <div class="auth-orb auth-orb-2"></div>
    <div class="auth-orb auth-orb-3"></div>
  </div>

  <div class="auth-container">
    <div class="auth-brand-panel">
      <div class="auth-logo-wrap">
        <img src="../logo.png" alt="ThinkFix Education">
      </div>
      <span class="auth-admin-tag"><i class="fa fa-shield"></i> Admin Portal</span>
      <h1 class="auth-brand-title">Think<span>Fix</span> Education</h1>
      <p class="auth-brand-subtitle">Manage courses, students, and content from one central dashboard.</p>
      <ul class="auth-features">
        <li>
          <span class="auth-feature-icon"><i class="fa fa-users"></i></span>
          Manage student accounts
        </li>
        <li>
          <span class="auth-feature-icon"><i class="fa fa-book"></i></span>
          Create &amp; edit lessons
        </li>
        <li>
          <span class="auth-feature-icon"><i class="fa fa-bar-chart"></i></span>
          Monitor platform activity
        </li>
      </ul>
    </div>

    <div class="auth-form-panel">
      <div class="auth-form-header">
        <span class="auth-badge"><i class="fa fa-lock"></i> Secure Access</span>
        <h2>Administrator Login</h2>
        <p>Sign in with your admin credentials</p>
      </div>

      <?php check_message(); ?>

      <form action="" method="POST">
        <div class="auth-field">
          <label for="user_email">Username</label>
          <div class="auth-input-wrap">
            <input class="auth-input" id="user_email" type="text" name="user_email" placeholder="Enter admin username" required>
            <i class="fa fa-user"></i>
          </div>
        </div>

        <div class="auth-field">
          <label for="user_pass">Password</label>
          <div class="auth-input-wrap">
            <input class="auth-input has-toggle" id="user_pass" type="password" name="user_pass" placeholder="Enter admin password" required>
            <i class="fa fa-lock"></i>
            <button type="button" class="auth-password-toggle" onclick="togglePassword('user_pass', this)" aria-label="Show password">
              <i class="fa fa-eye"></i>
            </button>
          </div>
        </div>

        <button class="auth-btn" type="submit" name="btnLogin">
          <i class="fa fa-sign-in"></i> Sign In to Dashboard
        </button>
      </form>

      <div class="auth-switch">
        <a href="../index.php">
          <i class="fa fa-arrow-left"></i> Back to Student Portal
        </a>
      </div>
    </div>
  </div>
</div>

<?php
if(isset($_POST['btnLogin'])){
  $email = trim($_POST['user_email']);
  $upass  = trim($_POST['user_pass']);
  $h_upass = sha1($upass);

   if ($email == '' OR $upass == '') {
      message("Invalid Username and Password!", "error");
      redirect("login.php");
    } else {
    $user = new User();
    $res = $user::userAuthentication($email, $h_upass);
    if ($res==true) {
       message("You login as ".$_SESSION['TYPE'].".","success");
      if ($_SESSION['TYPE']=='Administrator'){
         redirect(web_root."admin/index.php");
      }else{
           redirect(web_root."admin/login.php");
      }
    }else{
      message("Account does not exist! Please contact Administrator.", "error");
       redirect(web_root."admin/login.php");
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
