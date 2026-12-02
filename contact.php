<?php
// Ensure database table exists for contact inquiries
global $mydb;
$mydb->setQuery("CREATE TABLE IF NOT EXISTS `tbl_contact_inquiries` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) DEFAULT 0,
  `ticket_code` varchar(50) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(50) DEFAULT '',
  `department` varchar(100) DEFAULT '',
  `category` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `priority` varchar(50) DEFAULT 'Normal',
  `message` text NOT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
@$mydb->executeQuery();

$student = function_exists('get_logged_in_student') ? get_logged_in_student() : null;
$profile = function_exists('get_student_display_profile') ? get_student_display_profile() : null;

$studentName = $profile ? $profile->fullName : (isset($_SESSION['Fname']) ? $_SESSION['Fname'] : '');
$studentEmail = ($student && !empty($student->STUDUSERNAME)) ? $student->STUDUSERNAME : (isset($_SESSION['USERNAME']) ? $_SESSION['USERNAME'] : '');
$studentPhone = ($student && !empty($student->MobileNo)) ? $student->MobileNo : '';
$studentDept = ($profile && !empty($profile->department) && $profile->department !== '—') ? $profile->department : '';
$studentReg = ($profile && !empty($profile->registerNo) && $profile->registerNo !== '—') ? $profile->registerNo : '';

// Pre-fill parameters if redirected from elsewhere (e.g. permission request from hub-sheets or studentforms)
$prefillCategory = isset($_GET['category']) ? trim($_GET['category']) : '';
$prefillSubject = isset($_GET['subject']) ? trim($_GET['subject']) : '';

if (isset($_GET['ref']) && $_GET['ref'] === 'permission_request' && empty($prefillSubject)) {
    $prefillSubject = 'Permission Request for Creating Forms / Sheets';
    $prefillCategory = 'Permissions & Admin Approvals';
}

$feedbackMessage = '';
$feedbackType = '';
$ticketCodeCreated = '';

if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_submit_contact'])) {
    $senderName = isset($_POST['name']) ? trim($_POST['name']) : '';
    $senderEmail = isset($_POST['email']) ? trim($_POST['email']) : '';
    $senderPhone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $senderDept = isset($_POST['department']) ? trim($_POST['department']) : '';
    $inquiryCategory = isset($_POST['category']) ? trim($_POST['category']) : 'General Inquiry';
    $inquirySubject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
    $inquiryPriority = isset($_POST['priority']) ? trim($_POST['priority']) : 'Normal';
    $inquiryMessage = isset($_POST['message']) ? trim($_POST['message']) : '';
    $currentStudentId = isset($_SESSION['StudentID']) ? (int)$_SESSION['StudentID'] : 0;

    if (empty($senderName) || empty($senderEmail) || empty($inquirySubject) || empty($inquiryMessage)) {
        $feedbackMessage = "Please complete all mandatory fields: Full Name, Email Address, Subject, and Message.";
        $feedbackType = "danger";
    } else {
        $ticketCode = 'TK-' . strtoupper(substr(uniqid(), 8, 4)) . '-' . rand(100, 999);
        $safeTicket = $mydb->escape_value($ticketCode);
        $safeName = $mydb->escape_value($senderName);
        $safeEmail = $mydb->escape_value($senderEmail);
        $safePhone = $mydb->escape_value($senderPhone);
        $safeDept = $mydb->escape_value($senderDept);
        $safeCategory = $mydb->escape_value($inquiryCategory);
        $safeSubject = $mydb->escape_value($inquirySubject);
        $safePriority = $mydb->escape_value($inquiryPriority);
        $safeMessage = $mydb->escape_value($inquiryMessage);

        $sql = "INSERT INTO `tbl_contact_inquiries` 
                (`student_id`, `ticket_code`, `name`, `email`, `phone`, `department`, `category`, `subject`, `priority`, `message`, `status`)
                VALUES 
                ('{$currentStudentId}', '{$safeTicket}', '{$safeName}', '{$safeEmail}', '{$safePhone}', '{$safeDept}', '{$safeCategory}', '{$safeSubject}', '{$safePriority}', '{$safeMessage}', 'Pending')";
        
        $mydb->setQuery($sql);
        $res = $mydb->executeQuery();

        if ($res) {
            $ticketCodeCreated = $ticketCode;
            $feedbackMessage = "Your inquiry ticket <strong>#" . htmlspecialchars($ticketCode) . "</strong> has been logged successfully! An acknowledgment has been generated and our academic support team will respond to <strong>" . htmlspecialchars($senderEmail) . "</strong> shortly.";
            $feedbackType = "success";

            // Push notification to student if logged in
            if ($currentStudentId > 0 && function_exists('create_notification')) {
                $notifTitle = "Ticket #" . $ticketCode . " Submitted";
                $notifMsg = "Your inquiry regarding '" . mb_strimwidth($inquirySubject, 0, 32, '...') . "' was logged.";
                create_notification('contact_ticket', $notifTitle, $notifMsg, 'index.php?q=contact', 'ticket', 0, $currentStudentId);
            }
        } else {
            $feedbackMessage = "We were unable to save your inquiry at this moment. Please email support@thinkfixeducation.com directly.";
            $feedbackType = "danger";
        }
    }
}

// Fetch past inquiries for this student
$studentInquiries = array();
if (isset($_SESSION['StudentID'])) {
    $sId = (int)$_SESSION['StudentID'];
    $mydb->setQuery("SELECT * FROM `tbl_contact_inquiries` WHERE `student_id` = '{$sId}' ORDER BY id DESC LIMIT 5");
    $studentInquiries = $mydb->loadResultList();
}
?>

<!-- Custom Contact Styles -->
<style>
.contact-hero {
  background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%);
  color: #ffffff;
  padding: 30px 32px;
  border-radius: 16px;
  margin-bottom: 25px;
  position: relative;
  overflow: hidden;
  box-shadow: 0 10px 25px -5px rgba(49, 46, 129, 0.25);
}
.contact-hero::after {
  content: '';
  position: absolute;
  top: -40px;
  right: -40px;
  width: 220px;
  height: 220px;
  background: radial-gradient(circle, rgba(129, 140, 248, 0.25) 0%, transparent 70%);
  border-radius: 50%;
  pointer-events: none;
}
.contact-hero-content {
  position: relative;
  z-index: 1;
}
.contact-hero-badge {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: rgba(255, 255, 255, 0.15);
  border: 1px solid rgba(255, 255, 255, 0.25);
  padding: 5px 14px;
  border-radius: 50px;
  font-size: 0.85rem;
  font-weight: 600;
  letter-spacing: 0.03em;
  margin-bottom: 12px;
  backdrop-filter: blur(4px);
}
.contact-hero h1 {
  margin: 0 0 10px 0;
  font-size: 2rem;
  font-weight: 800;
  letter-spacing: -0.02em;
  color: #ffffff;
}
.contact-hero p {
  margin: 0;
  color: #c7d2fe;
  font-size: 1.05rem;
  max-width: 720px;
  line-height: 1.5;
}
.contact-hero-actions {
  margin-top: 18px;
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
}
.contact-hero-btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 8px 16px;
  border-radius: 8px;
  font-weight: 600;
  font-size: 0.9rem;
  text-decoration: none;
  transition: all 0.2s ease;
}
.contact-hero-btn-primary {
  background: #ffffff;
  color: #312e81 !important;
}
.contact-hero-btn-primary:hover {
  background: #f1f5f9;
  transform: translateY(-1px);
}
.contact-hero-btn-glass {
  background: rgba(255, 255, 255, 0.12);
  color: #ffffff !important;
  border: 1px solid rgba(255, 255, 255, 0.25);
}
.contact-hero-btn-glass:hover {
  background: rgba(255, 255, 255, 0.2);
  color: #ffffff !important;
}

/* Quick Channels Grid */
.contact-channels-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
  gap: 20px;
  margin-bottom: 30px;
}
.contact-card-channel {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 14px;
  padding: 24px;
  box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
  transition: all 0.25s ease;
  position: relative;
  display: flex;
  flex-direction: column;
}
.contact-card-channel:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 22px rgba(15, 23, 42, 0.09);
  border-color: #cbd5e1;
}
.channel-icon-wrap {
  width: 52px;
  height: 52px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.4rem;
  margin-bottom: 16px;
}
.icon-indigo { background: #e0e7ff; color: #4338ca; }
.icon-emerald { background: #d1fae5; color: #059669; }
.icon-sky { background: #e0f2fe; color: #0284c7; }
.icon-amber { background: #fef3c7; color: #d97706; }

.channel-title {
  font-size: 1.15rem;
  font-weight: 700;
  color: #1e293b;
  margin: 0 0 8px 0;
}
.channel-desc {
  font-size: 0.9rem;
  color: #64748b;
  margin-bottom: 14px;
  line-height: 1.45;
}
.channel-details {
  list-style: none;
  padding: 0;
  margin: 0;
  font-size: 0.92rem;
  color: #334155;
  display: flex;
  flex-direction: column;
  gap: 8px;
}
.channel-details li {
  display: flex;
  align-items: flex-start;
  gap: 8px;
  word-break: break-word;
}
.channel-details a {
  color: #4f46e5;
  font-weight: 600;
  text-decoration: none;
}
.channel-details a:hover {
  text-decoration: underline;
  color: #3730a3;
}

/* Form & Directory Layout */
.contact-main-grid {
  display: grid;
  grid-template-columns: 1.55fr 1fr;
  gap: 25px;
  margin-bottom: 30px;
}
@media (max-width: 991px) {
  .contact-main-grid {
    grid-template-columns: 1fr;
  }
}

.contact-card-box {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 14px;
  padding: 28px;
  box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
}
.box-header-title {
  font-size: 1.3rem;
  font-weight: 800;
  color: #0f172a;
  margin: 0 0 6px 0;
  display: flex;
  align-items: center;
  gap: 10px;
}
.box-header-subtitle {
  color: #64748b;
  font-size: 0.95rem;
  margin-bottom: 22px;
}

/* Form Elements */
.tf-form-group {
  margin-bottom: 18px;
}
.tf-form-group label {
  display: block;
  font-size: 0.88rem;
  font-weight: 700;
  color: #334155;
  margin-bottom: 6px;
}
.tf-form-group label .req {
  color: #ef4444;
}
.tf-form-control {
  width: 100%;
  padding: 10px 14px;
  border: 1.5px solid #cbd5e1;
  border-radius: 8px;
  font-size: 0.95rem;
  color: #1e293b;
  background: #ffffff;
  transition: all 0.2s ease;
  outline: none;
  font-family: inherit;
}
.tf-form-control:focus {
  border-color: #4f46e5;
  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
}
.tf-form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 15px;
}
@media (max-width: 640px) {
  .tf-form-row {
    grid-template-columns: 1fr;
  }
}

/* Quick Subject Badges */
.quick-tag-wrap {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-bottom: 18px;
}
.quick-tag-btn {
  background: #f1f5f9;
  border: 1px solid #e2e8f0;
  padding: 5px 11px;
  border-radius: 20px;
  font-size: 0.8rem;
  font-weight: 600;
  color: #475569;
  cursor: pointer;
  transition: all 0.15s ease;
}
.quick-tag-btn:hover {
  background: #e0e7ff;
  color: #4338ca;
  border-color: #c7d2fe;
}

/* Department Directory Items */
.dept-item {
  border: 1px solid #f1f5f9;
  background: #f8fafc;
  border-radius: 10px;
  padding: 15px 16px;
  margin-bottom: 12px;
  transition: all 0.2s ease;
}
.dept-item:hover {
  background: #ffffff;
  border-color: #cbd5e1;
  box-shadow: 0 3px 10px rgba(0,0,0,0.04);
}
.dept-item-title {
  font-size: 0.98rem;
  font-weight: 700;
  color: #1e293b;
  margin-bottom: 4px;
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.dept-item-officer {
  font-size: 0.86rem;
  color: #64748b;
  margin-bottom: 8px;
}
.dept-item-links {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  font-size: 0.84rem;
}
.dept-item-links a {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  color: #4f46e5;
  font-weight: 600;
  text-decoration: none;
}
.dept-item-links a:hover {
  text-decoration: underline;
}

/* FAQ Accordion */
.faq-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
  margin-top: 15px;
}
@media (max-width: 768px) {
  .faq-grid {
    grid-template-columns: 1fr;
  }
}
.faq-card {
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  padding: 18px 20px;
}
.faq-card h4 {
  font-size: 0.98rem;
  font-weight: 700;
  color: #1e293b;
  margin: 0 0 8px 0;
  display: flex;
  align-items: flex-start;
  gap: 8px;
}
.faq-card h4 i {
  color: #4f46e5;
  margin-top: 3px;
}
.faq-card p {
  margin: 0;
  font-size: 0.88rem;
  color: #475569;
  line-height: 1.5;
}

/* Campus Map & Transit Card */
.transit-strip {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 15px;
  margin-top: 20px;
}
.transit-box {
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  padding: 14px;
  display: flex;
  align-items: flex-start;
  gap: 12px;
}
.transit-box-icon {
  font-size: 1.4rem;
  color: #4f46e5;
  margin-top: 2px;
}
.transit-box-title {
  font-weight: 700;
  font-size: 0.9rem;
  color: #1e293b;
  margin-bottom: 2px;
}
.transit-box-desc {
  font-size: 0.82rem;
  color: #64748b;
  margin: 0;
}
</style>

<!-- Hero Section -->
<div class="contact-hero">
  <div class="contact-hero-content">
    <div class="contact-hero-badge">
      <i class="fa fa-life-ring"></i> ThinkFix Student Helpdesk &amp; Directory
    </div>
    <h1>Comprehensive Contact &amp; Support Center</h1>
    <p>Reach out to administration, departmental mentors, IT helpdesk, or submit an official inquiry ticket directly to our resolution team.</p>
    
    <div class="contact-hero-actions">
      <a href="tel:+914448921100" class="contact-hero-btn contact-hero-btn-primary">
        <i class="fa fa-phone"></i> Call Direct: +91 (044) 4892-1100
      </a>
      <a href="mailto:info@thinkfixeducation.com" class="contact-hero-btn contact-hero-btn-glass">
        <i class="fa fa-envelope-o"></i> Email Us
      </a>
      <a href="index.php?q=ai-tutor" class="contact-hero-btn contact-hero-btn-glass">
        <i class="fa fa-lightbulb-o"></i> 24/7 AI Tutor Assistance
      </a>
      <a href="index.php" class="contact-hero-btn contact-hero-btn-glass">
        <i class="fa fa-arrow-left"></i> Back to Dashboard
      </a>
    </div>
  </div>
</div>

<!-- Quick Channels Grid -->
<div class="contact-channels-grid">
  <!-- Campus Headquarters -->
  <div class="contact-card-channel">
    <div class="channel-icon-wrap icon-indigo">
      <i class="fa fa-university"></i>
    </div>
    <h3 class="channel-title">Main Campus</h3>
    <p class="channel-desc">Our physical learning center and administrative offices.</p>
    <ul class="channel-details">
      <li>
        <i class="fa fa-map-marker" style="color: #4f46e5; margin-top: 4px;"></i>
        <span><strong>ThinkFix Education Campus</strong><br>Rajiv Gandhi IT Corridor, OMR<br>Chennai, Tamil Nadu – 600119, India</span>
      </li>
      <li style="margin-top: 4px;">
        <i class="fa fa-compass" style="color: #64748b;"></i>
        <small class="text-muted">Landmark: Opp. Innovation Tech Hub</small>
      </li>
    </ul>
  </div>

  <!-- Direct Helplines -->
  <div class="contact-card-channel">
    <div class="channel-icon-wrap icon-emerald">
      <i class="fa fa-phone"></i>
    </div>
    <h3 class="channel-title">Phone &amp; Helplines</h3>
    <p class="channel-desc">Immediate telephone assistance during operational hours.</p>
    <ul class="channel-details">
      <li>
        <i class="fa fa-phone" style="color: #059669;"></i>
        <span>Reception: <a href="tel:+914448921100">+91 (044) 4892-1100</a></span>
      </li>
      <li>
        <i class="fa fa-headphones" style="color: #059669;"></i>
        <span>Toll-Free: <a href="tel:18004259988">1800-425-9988</a> (Free)</span>
      </li>
      <li>
        <i class="fa fa-mobile" style="color: #059669; font-size: 1.2rem;"></i>
        <span>Mobile / Tech: <a href="tel:+919876543210">+91 98765 43210</a></span>
      </li>
      <li>
        <i class="fa fa-whatsapp" style="color: #25d366;"></i>
        <span>WhatsApp: <a href="https://wa.me/919876543211" target="_blank">+91 98765 43211</a></span>
      </li>
    </ul>
  </div>

  <!-- Email Communication -->
  <div class="contact-card-channel">
    <div class="channel-icon-wrap icon-sky">
      <i class="fa fa-envelope"></i>
    </div>
    <h3 class="channel-title">Email Channels</h3>
    <p class="channel-desc">Official departmental email desks with fast response times.</p>
    <ul class="channel-details">
      <li>
        <i class="fa fa-envelope-o" style="color: #0284c7;"></i>
        <span>General: <a href="mailto:info@thinkfixeducation.com">info@thinkfixeducation.com</a></span>
      </li>
      <li>
        <i class="fa fa-graduation-cap" style="color: #0284c7;"></i>
        <span>Academics: <a href="mailto:academics@thinkfixeducation.com">academics@thinkfixeducation.com</a></span>
      </li>
      <li>
        <i class="fa fa-laptop" style="color: #0284c7;"></i>
        <span>Tech Portal: <a href="mailto:support@thinkfixeducation.com">support@thinkfixeducation.com</a></span>
      </li>
      <li>
        <i class="fa fa-file-text-o" style="color: #0284c7;"></i>
        <span>Admissions: <a href="mailto:admissions@thinkfixeducation.com">admissions@thinkfixeducation.com</a></span>
      </li>
    </ul>
  </div>

  <!-- Operational Timings -->
  <div class="contact-card-channel">
    <div class="channel-icon-wrap icon-amber">
      <i class="fa fa-clock-o"></i>
    </div>
    <h3 class="channel-title">Service Hours</h3>
    <p class="channel-desc">Standard working schedules for on-campus and desk services.</p>
    <ul class="channel-details">
      <li>
        <i class="fa fa-calendar-check-o" style="color: #d97706;"></i>
        <span><strong>Mon – Fri:</strong> 8:30 AM – 5:30 PM (IST)</span>
      </li>
      <li>
        <i class="fa fa-calendar-o" style="color: #d97706;"></i>
        <span><strong>Saturday:</strong> 9:00 AM – 2:00 PM (IST)</span>
      </li>
      <li>
        <i class="fa fa-times-circle-o" style="color: #94a3b8;"></i>
        <span><strong>Sunday:</strong> Closed (Office Desk)</span>
      </li>
      <li>
        <i class="fa fa-bolt" style="color: #10b981;"></i>
        <span><strong>Online LMS &amp; AI:</strong> 24/7 / 365 Days</span>
      </li>
    </ul>
  </div>
</div>

<!-- Main Contact Section: Left Form & Right Directory -->
<div class="contact-main-grid">
  <!-- Left Side: Interactive Contact Form -->
  <div class="contact-card-box">
    <div class="box-header-title">
      <i class="fa fa-paper-plane" style="color: #4f46e5;"></i> Submit an Inquiry / Support Ticket
    </div>
    <div class="box-header-subtitle">
      Have a question regarding classrooms, forms permission, examination results, or system bugs? Fill out the form below.
    </div>

    <?php if (!empty($feedbackMessage)) : ?>
      <div class="alert alert-<?php echo $feedbackType; ?>" style="border-radius: 8px; font-weight: 500; font-size: 0.95rem; line-height: 1.5;">
        <i class="fa fa-<?php echo ($feedbackType === 'success') ? 'check-circle' : 'exclamation-circle'; ?>"></i>
        <?php echo $feedbackMessage; ?>
      </div>
    <?php endif; ?>

    <!-- Quick Inquiry Type Helper Pills -->
    <div style="margin-bottom: 8px; font-size: 0.85rem; font-weight: 700; color: #475569;">
      Quick Topic Select:
    </div>
    <div class="quick-tag-wrap">
      <button type="button" class="quick-tag-btn" onclick="applyQuickTopic('Permissions & Admin Approvals', 'Request for Form & Custom Sheet Creation Permission')">
        <i class="fa fa-key"></i> Form &amp; Sheet Permission
      </button>
      <button type="button" class="quick-tag-btn" onclick="applyQuickTopic('Technical Support & Portal Bugs', 'Technical Issue: Trouble accessing virtual classroom / meet')">
        <i class="fa fa-wrench"></i> Classroom / Meeting Issue
      </button>
      <button type="button" class="quick-tag-btn" onclick="applyQuickTopic('Lesson, Video & Exercise Materials', 'Inquiry regarding literature exercise study materials')">
        <i class="fa fa-book"></i> Lesson / Study Notes
      </button>
      <button type="button" class="quick-tag-btn" onclick="applyQuickTopic('Quiz & Marks Discrepancy', 'Verification request for recent quiz assessment score')">
        <i class="fa fa-calculator"></i> Quiz Marks Discrepancy
      </button>
      <button type="button" class="quick-tag-btn" onclick="applyQuickTopic('General Academic Query', 'General Academic Mentorship & Syllabus Query')">
        <i class="fa fa-question-circle"></i> General Academic Query
      </button>
    </div>

    <form method="POST" action="index.php?q=contact" id="contactInquiryForm">
      <div class="tf-form-row">
        <div class="tf-form-group">
          <label for="c_name">Full Name <span class="req">*</span></label>
          <input type="text" class="tf-form-control" id="c_name" name="name" required 
                 value="<?php echo htmlspecialchars($studentName); ?>" placeholder="Enter your full name">
        </div>
        <div class="tf-form-group">
          <label for="c_email">Official Email Address <span class="req">*</span></label>
          <input type="email" class="tf-form-control" id="c_email" name="email" required 
                 value="<?php echo htmlspecialchars($studentEmail); ?>" placeholder="name@domain.com">
        </div>
      </div>

      <div class="tf-form-row">
        <div class="tf-form-group">
          <label for="c_phone">Contact Phone / Mobile</label>
          <input type="text" class="tf-form-control" id="c_phone" name="phone" 
                 value="<?php echo htmlspecialchars($studentPhone); ?>" placeholder="+91 XXXXX XXXXX">
        </div>
        <div class="tf-form-group">
          <label for="c_dept">Department / Program</label>
          <input type="text" class="tf-form-control" id="c_dept" name="department" 
                 value="<?php echo htmlspecialchars($studentDept); ?>" placeholder="e.g. IT, CSE, World Literature">
        </div>
      </div>

      <div class="tf-form-row">
        <div class="tf-form-group">
          <label for="c_category">Inquiry Category <span class="req">*</span></label>
          <select class="tf-form-control" id="c_category" name="category" required>
            <option value="General Inquiry" <?php echo ($prefillCategory === 'General Inquiry' || empty($prefillCategory)) ? 'selected' : ''; ?>>General Inquiry</option>
            <option value="Permissions & Admin Approvals" <?php echo ($prefillCategory === 'Permissions & Admin Approvals' || $prefillCategory === 'permissions') ? 'selected' : ''; ?>>Permissions &amp; Admin Approvals</option>
            <option value="Technical Support & Portal Bugs" <?php echo ($prefillCategory === 'Technical Support & Portal Bugs' || $prefillCategory === 'technical') ? 'selected' : ''; ?>>Technical Support &amp; Portal Bugs</option>
            <option value="Lesson, Video & Exercise Materials" <?php echo ($prefillCategory === 'Lesson, Video & Exercise Materials') ? 'selected' : ''; ?>>Lesson, Video &amp; Exercise Materials</option>
            <option value="Live Meeting & Classroom Access" <?php echo ($prefillCategory === 'Live Meeting & Classroom Access') ? 'selected' : ''; ?>>Live Meeting &amp; Classroom Access</option>
            <option value="Quiz & Marks Discrepancy" <?php echo ($prefillCategory === 'Quiz & Marks Discrepancy') ? 'selected' : ''; ?>>Quiz &amp; Marks Discrepancy</option>
            <option value="Student Profile & Registration Update" <?php echo ($prefillCategory === 'Student Profile & Registration Update') ? 'selected' : ''; ?>>Student Profile &amp; Registration Update</option>
          </select>
        </div>
        <div class="tf-form-group">
          <label for="c_priority">Priority Level</label>
          <select class="tf-form-control" id="c_priority" name="priority">
            <option value="Normal" selected>Normal (Reply within 24-48 hrs)</option>
            <option value="High">High (Reply within 12-24 hrs)</option>
            <option value="Urgent">Urgent (Immediate attention required)</option>
          </select>
        </div>
      </div>

      <div class="tf-form-group">
        <label for="c_subject">Subject Line <span class="req">*</span></label>
        <input type="text" class="tf-form-control" id="c_subject" name="subject" required 
               value="<?php echo htmlspecialchars($prefillSubject); ?>" placeholder="Brief summary of your question or issue">
      </div>

      <div class="tf-form-group">
        <label for="c_message">Detailed Message &amp; Description <span class="req">*</span></label>
        <textarea class="tf-form-control" id="c_message" name="message" rows="5" required 
                  placeholder="Provide all relevant details, including error messages, class codes, or specific requirements so we can assist you quickly..."></textarea>
      </div>

      <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-top: 24px;">
        <div style="font-size: 0.84rem; color: #64748b; display: flex; align-items: center; gap: 6px;">
          <i class="fa fa-lock" style="color: #10b981;"></i>
          <span>Protected under ThinkFix Student Privacy Guarantee</span>
        </div>
        <div style="display: flex; gap: 10px;">
          <button type="reset" class="btn btn-default" style="border-radius: 8px; font-weight: 600; padding: 10px 18px;">
            <i class="fa fa-eraser"></i> Clear
          </button>
          <button type="submit" name="btn_submit_contact" class="btn btn-primary" style="border-radius: 8px; font-weight: 700; padding: 10px 24px; background: #4f46e5; border-color: #4338ca; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);">
            <i class="fa fa-paper-plane"></i> Submit Ticket
          </button>
        </div>
      </div>
    </form>

    <!-- Recent Student Tickets Table (if logged in) -->
    <?php if (!empty($studentInquiries)) : ?>
      <div style="margin-top: 35px; border-top: 1px solid #e2e8f0; padding-top: 22px;">
        <h4 style="font-size: 1.05rem; font-weight: 700; color: #1e293b; margin-bottom: 14px; display: flex; align-items: center; gap: 8px;">
          <i class="fa fa-history" style="color: #4f46e5;"></i> Your Recent Support Submissions
        </h4>
        <div class="table-responsive">
          <table class="table table-bordered table-hover" style="font-size: 0.88rem; background: #ffffff;">
            <thead style="background: #f8fafc; color: #475569; font-weight: 700;">
              <tr>
                <th>Ticket ID</th>
                <th>Category</th>
                <th>Subject</th>
                <th>Date Logged</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($studentInquiries as $inq) : ?>
                <tr>
                  <td><span class="label label-default" style="font-family: monospace; font-size: 0.85rem;"><?php echo htmlspecialchars($inq->ticket_code); ?></span></td>
                  <td><?php echo htmlspecialchars($inq->category); ?></td>
                  <td style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?php echo htmlspecialchars($inq->subject); ?></td>
                  <td><?php echo date('M d, Y', strtotime($inq->created_at)); ?></td>
                  <td>
                    <?php if ($inq->status === 'Resolved') : ?>
                      <span class="label label-success" style="border-radius: 12px;"><i class="fa fa-check"></i> Resolved</span>
                    <?php elseif ($inq->status === 'In Review') : ?>
                      <span class="label label-info" style="border-radius: 12px;"><i class="fa fa-refresh"></i> In Review</span>
                    <?php else : ?>
                      <span class="label label-warning" style="border-radius: 12px;"><i class="fa fa-clock-o"></i> Pending</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <!-- Right Side: Department Directory & Officers -->
  <div>
    <div class="contact-card-box" style="margin-bottom: 24px;">
      <div class="box-header-title">
        <i class="fa fa-users" style="color: #4f46e5;"></i> Department Directory
      </div>
      <div class="box-header-subtitle">
        Direct extensions and contact leads for specialized campus departments.
      </div>

      <!-- Item 1: Dean & Academics -->
      <div class="dept-item">
        <div class="dept-item-title">
          <span><i class="fa fa-briefcase" style="color: #4f46e5;"></i> Dean of Academics</span>
          <span class="badge" style="background: #e0e7ff; color: #4338ca; font-weight: 600;">Ext: 101</span>
        </div>
        <div class="dept-item-officer">Dr. R. Sundaram, Ph.D. &bull; Room A-204, Admin Wing</div>
        <div class="dept-item-links">
          <a href="mailto:dean@thinkfixeducation.com"><i class="fa fa-envelope-o"></i> dean@thinkfixeducation.com</a>
          <a href="tel:+914448921101"><i class="fa fa-phone"></i> +91 (044) 4892-1101</a>
        </div>
      </div>

      <!-- Item 2: IT & Computer Science -->
      <div class="dept-item">
        <div class="dept-item-title">
          <span><i class="fa fa-code" style="color: #059669;"></i> Dept of Computer Science &amp; IT</span>
          <span class="badge" style="background: #d1fae5; color: #047857; font-weight: 600;">Ext: 204</span>
        </div>
        <div class="dept-item-officer">Prof. K. Meenakshi &bull; Tech Block, Floor 3</div>
        <div class="dept-item-links">
          <a href="mailto:cs.dept@thinkfixeducation.com"><i class="fa fa-envelope-o"></i> cs.dept@thinkfixeducation.com</a>
          <a href="tel:+914448921102"><i class="fa fa-phone"></i> +91 (044) 4892-1102</a>
        </div>
      </div>

      <!-- Item 3: Examination Cell -->
      <div class="dept-item">
        <div class="dept-item-title">
          <span><i class="fa fa-calculator" style="color: #d97706;"></i> Examination &amp; Evaluation Cell</span>
          <span class="badge" style="background: #fef3c7; color: #b45309; font-weight: 600;">Ext: 310</span>
        </div>
        <div class="dept-item-officer">Controller of Examinations (COE) &bull; Evaluation Wing G-05</div>
        <div class="dept-item-links">
          <a href="mailto:examcell@thinkfixeducation.com"><i class="fa fa-envelope-o"></i> examcell@thinkfixeducation.com</a>
          <a href="tel:+914448921103"><i class="fa fa-phone"></i> +91 (044) 4892-1103</a>
        </div>
      </div>

      <!-- Item 4: IT Helpdesk & LMS Support -->
      <div class="dept-item">
        <div class="dept-item-title">
          <span><i class="fa fa-server" style="color: #0284c7;"></i> IT Portal &amp; LMS Helpdesk</span>
          <span class="badge" style="background: #e0f2fe; color: #0369a1; font-weight: 600;">Ext: 405</span>
        </div>
        <div class="dept-item-officer">Systems &amp; Platform Admin &bull; Server Operations Lab</div>
        <div class="dept-item-links">
          <a href="mailto:helpdesk@thinkfixeducation.com"><i class="fa fa-envelope-o"></i> helpdesk@thinkfixeducation.com</a>
          <a href="tel:+914448921105"><i class="fa fa-phone"></i> +91 (044) 4892-1105</a>
        </div>
      </div>

      <!-- Item 5: Student Welfare & Grievance Cell -->
      <div class="dept-item">
        <div class="dept-item-title">
          <span><i class="fa fa-heart" style="color: #ec4899;"></i> Student Affairs &amp; Grievance Cell</span>
          <span class="badge" style="background: #fce7f3; color: #be185d; font-weight: 600;">Ext: 512</span>
        </div>
        <div class="dept-item-officer">Mrs. S. Priya, M.A. &bull; Student Amenities Center, 1st Floor</div>
        <div class="dept-item-links">
          <a href="mailto:grievance@thinkfixeducation.com"><i class="fa fa-envelope-o"></i> grievance@thinkfixeducation.com</a>
          <a href="tel:+914448921106"><i class="fa fa-phone"></i> +91 (044) 4892-1106</a>
        </div>
      </div>
    </div>

    <!-- 24/7 AI Tutor Card -->
    <div class="contact-card-box" style="background: linear-gradient(135deg, #f5f3ff 0%, #ede9fe 100%); border-color: #ddd6fe;">
      <div style="display: flex; gap: 14px; align-items: flex-start;">
        <div style="width: 48px; height: 48px; border-radius: 12px; background: #7c3aed; color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; flex-shrink: 0;">
          <i class="fa fa-lightbulb-o"></i>
        </div>
        <div>
          <h4 style="margin: 0 0 6px 0; font-weight: 800; color: #4c1d95; font-size: 1.1rem;">Need Instant Homework &amp; Lesson Help?</h4>
          <p style="margin: 0 0 12px 0; color: #5b21b6; font-size: 0.88rem; line-height: 1.45;">
            You don't need to wait for office hours! Ask our smart <strong>RAG AI Tutor</strong> anytime for step-by-step explanations, literature analysis, and practice quizzes.
          </p>
          <a href="index.php?q=ai-tutor" class="btn btn-primary btn-sm" style="background: #7c3aed; border-color: #6d28d9; border-radius: 6px; font-weight: 700;">
            <i class="fa fa-bolt"></i> Launch AI Tutor Now
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Campus Map, Directions & Transit Info -->
<div class="contact-card-box" style="margin-bottom: 30px;">
  <div class="box-header-title">
    <i class="fa fa-map-o" style="color: #4f46e5;"></i> Campus Location &amp; Transit Directions
  </div>
  <div class="box-header-subtitle">
    Find your way to the ThinkFix Education Campus easily by public transit or personal transport.
  </div>

  <div class="row">
    <div class="col-md-7">
      <div style="border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; height: 320px; box-shadow: 0 2px 6px rgba(0,0,0,0.06);">
        <!-- Interactive Map Embed -->
        <iframe 
          title="ThinkFix Education Campus Location"
          width="100%" 
          height="100%" 
          style="border:0;" 
          loading="lazy" 
          allowfullscreen 
          referrerpolicy="no-referrer-when-downgrade"
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d124430.70617307842!2d80.14073356616428!3d12.942767185011707!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a525d6f85108ab1%3A0x8dd8a32b982165c0!2sOMR%2C%20Chennai%2C%20Tamil%20Nadu!5e0!3m2!1sen!2sin!4v1690000000000!5m2!1sen!2sin">
        </iframe>
      </div>
    </div>

    <div class="col-md-5">
      <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; height: 320px; overflow-y: auto;">
        <h4 style="margin: 0 0 12px 0; font-size: 1.05rem; font-weight: 800; color: #1e293b;">
          <i class="fa fa-compass" style="color: #4f46e5;"></i> How to Reach the Campus
        </h4>

        <div style="margin-bottom: 14px;">
          <strong style="color: #334155; font-size: 0.9rem; display: block; margin-bottom: 3px;">
            <i class="fa fa-subway" style="color: #4f46e5;"></i> By Metro / Rail
          </strong>
          <p style="margin: 0; font-size: 0.84rem; color: #64748b; line-height: 1.45;">
            Take the Blue Line to <strong>Knowledge City Metro Station</strong>. Use Exit Gate 2. Campus is a 5-minute walk (approx. 450 meters) toward IT Expressway.
          </p>
        </div>

        <div style="margin-bottom: 14px;">
          <strong style="color: #334155; font-size: 0.9rem; display: block; margin-bottom: 3px;">
            <i class="fa fa-bus" style="color: #059669;"></i> By City Bus
          </strong>
          <p style="margin: 0; font-size: 0.84rem; color: #64748b; line-height: 1.45;">
            Get down at <strong>Tech Horizon Campus Main Gate Stop</strong>. Direct buses available: 19B, 570, 21H, 102, 519 from all central stations.
          </p>
        </div>

        <div style="margin-bottom: 14px;">
          <strong style="color: #334155; font-size: 0.9rem; display: block; margin-bottom: 3px;">
            <i class="fa fa-plane" style="color: #0284c7;"></i> From Airport
          </strong>
          <p style="margin: 0; font-size: 0.84rem; color: #64748b; line-height: 1.45;">
            Chennai International Airport (MAA) is 14 km away (approx. 25-30 minutes via 200 Feet Radial Road). Prepaid cabs available 24/7.
          </p>
        </div>

        <div>
          <strong style="color: #334155; font-size: 0.9rem; display: block; margin-bottom: 3px;">
            <i class="fa fa-car" style="color: #d97706;"></i> Parking Facilities
          </strong>
          <p style="margin: 0; font-size: 0.84rem; color: #64748b; line-height: 1.45;">
            Designated 2-wheeler and 4-wheeler visitor parking is free of charge at <strong>Campus Visitor Gate 2</strong>. Please carry student/guest ID.
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Frequently Asked Questions (FAQ) Section -->
<div class="contact-card-box">
  <div class="box-header-title">
    <i class="fa fa-question-circle" style="color: #4f46e5;"></i> Frequently Asked Questions
  </div>
  <div class="box-header-subtitle">
    Quick solutions to common queries before submitting an inquiry ticket.
  </div>

  <div class="faq-grid">
    <div class="faq-card">
      <h4><i class="fa fa-shield"></i> How do I get permission to create custom forms or spreadsheets?</h4>
      <p>Custom form and spreadsheet creation is restricted to prevent spam. Simply submit an inquiry with the category <em>"Permissions &amp; Admin Approvals"</em> detailing your academic purpose, and the admin team will approve your account within 12 business hours.</p>
    </div>

    <div class="faq-card">
      <h4><i class="fa fa-clock-o"></i> How fast will I receive a reply to my support ticket?</h4>
      <p>Standard tickets are resolved within 24 to 48 hours. Urgent issues regarding classroom live meetings, login locks, or exam submission errors are addressed with high priority within 2 to 4 hours during operating hours.</p>
    </div>

    <div class="faq-card">
      <h4><i class="fa fa-video-camera"></i> Who do I contact if a live meeting link is not connecting?</h4>
      <p>You can immediately contact the IT Helpdesk at extension <strong>405</strong> or call <strong>+91 98765 43210</strong>. Also check that your browser has camera/mic permissions granted and that you have entered the correct room code.</p>
    </div>

    <div class="faq-card">
      <h4><i class="fa fa-graduation-cap"></i> Can parents or guardians reach faculty members?</h4>
      <p>Yes! Parents may contact the Student Affairs Desk at <strong>+91 (044) 4892-1106</strong> or schedule a virtual or physical conference during visiting hours (Fridays, 3:00 PM – 5:00 PM IST) by prior appointment.</p>
    </div>
  </div>
</div>

<!-- JavaScript to support quick topic selection -->
<script>
function applyQuickTopic(category, subject) {
  var catSelect = document.getElementById('c_category');
  var subjInput = document.getElementById('c_subject');
  var msgInput = document.getElementById('c_message');
  
  if (catSelect) {
    for (var i = 0; i < catSelect.options.length; i++) {
      if (catSelect.options[i].value === category) {
        catSelect.selectedIndex = i;
        break;
      }
    }
  }
  
  if (subjInput) {
    subjInput.value = subject;
  }
  
  if (msgInput) {
    msgInput.focus();
    if (!msgInput.value) {
      msgInput.placeholder = "Please explain the details regarding '" + subject + "' here...";
    }
  }

  // Smooth scroll to form if clicked
  var formElem = document.getElementById('contactInquiryForm');
  if (formElem) {
    formElem.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }
}
</script>
