<?php 
require_once("include/initialize.php");  
if (!isset($_SESSION['StudentID'])) {
  redirect('login.php');
}

$content = 'home.php';
$view = (isset($_GET['q']) && $_GET['q'] != '') ? $_GET['q'] : '';
$formCategory = '';
$formPageTitle = 'Student Forms';

switch ($view) { 
  case 'hub-classroom':
    $title = "Classroom";
    $content = 'hub-classroom.php';
    break;
  case 'classroom':
    $title = "Classroom";
    $content = 'classroom.php';
    break;
  case 'classroom-join':
    $title = "Join Classroom";
    $content = 'classroom-join.php';
    break;
  case 'hub-meet':
    $title = "Meet";
    $content = 'hub-meet.php';
    break;
  case 'hub-forms':
    $title = "Forms";
    $content = 'hub-forms.php';
    break;
  case 'hub-sheets':
  case 'sheets':
    $title = "Sheets";
    $content = 'hub-sheets.php';
    break;
  case 'sheet-fill':
    $title = "Fill Sheet";
    $content = 'sheet_fill.php';
    break;
  case 'sheet-view':
    $title = "View Sheet";
    $content = 'sheet_view.php';
    break;
  case 'studentsheet-add':
    $title = "Create Custom Sheet";
    $content = 'studentsheet_add.php';
    break;
  case 'studentsheet-edit':
    $title = "Edit Custom Sheet";
    $content = 'studentsheet_edit.php';
    break;
  case 'contact':
    $title = "Contact";
    $content = 'contact.php';
    break;
  case 'privacy':
    $title = "Privacy Policy";
    $content = 'privacy.php';
    break;
  case 'lesson':
    $title = "Lessons";
    $content = 'lesson.php';
    break;
  case 'join_lesson_code':
    $title = "Join Lesson by Code";
    $content = 'join-lesson-code.php';
    break; 
  case 'exercises':
    $title = "Exercises";
    $content = 'exercises.php';
    break; 
  case 'download':
    $title = "Downloads";
    $content = 'download.php';
    break;
  case 'results':
    $title = "Results";
    $content = 'results.php';
    break;
  case 'meet-create':
    $title = "Start Meeting";
    $content = 'meet-create.php';
    break;
  case 'meet-join':
    $title = "Join Meeting";
    $content = 'meet-join.php';
    break;
  case 'meet-upcoming':
    $title = "Upcoming Meetings";
    $content = 'meet-upcoming.php';
    break;
  case 'meet-history':
    $title = "Meeting History";
    $content = 'meet-history.php';
    break;
  case 'forms-assignment':
    $title = "Assignment Submission";
    $formCategory = 'assignment';
    $formPageTitle = 'Assignment Submission';
    $content = 'studentforms.php';
    break;
  case 'forms-feedback':
    $title = "Feedback Form";
    $formCategory = 'feedback';
    $formPageTitle = 'Feedback Forms';
    $content = 'studentforms.php';
    break;
  case 'forms-quiz':
    $title = "Quiz Forms";
    $formCategory = 'quiz';
    $formPageTitle = 'Quiz Forms';
    $content = 'studentforms.php';
    break;
  case 'forms-registration':
    $title = "Registration Forms";
    $formCategory = 'registration';
    $formPageTitle = 'Registration Forms';
    $content = 'studentforms.php';
    break;
  case 'attendance':
    $title = "Attendance";
    $content = 'attendance.php';
    break;
  case 'marks':
    $title = "Marks";
    $content = 'marks.php';
    break;
  case 'timetable':
    $title = "Timetable";
    $content = 'timetable.php';
    break;
  case 'reports':
    $title = "Reports";
    $content = 'reports.php';
    break;
  case 'about':
    $title = "About";
    $content = 'about.php';
    break; 
  case 'playvideo':
    $title = "Play Video";
    $content = 'playvideo.php';
    break; 
  case 'viewpdf':
    $title = "View File";
    $content = 'viewpdf.php';
    break; 
  case 'question':
    $title = "Quiz";
    $content = 'question.php';
    break; 
  case 'quizresult':
    $title = "Quiz Result";
    $content = 'quizresult.php';
    break; 
  case 'studentforms':
    $title = "Forms";
    $content = 'studentforms.php';
    break;
  case 'studentform-add':
    $title = "Create Form";
    $content = 'studentform_add.php';
    break;
  case 'studentform-edit':
    $title = "Edit Form";
    $content = 'studentform_edit.php';
    break;
  case 'studentform-submissions':
    $title = "Form Submissions";
    $content = 'studentform_submissions.php';
    break;
  case 'studentform-view-submission':
    $title = "Submission Details";
    $content = 'studentform_view.php';
    break;
  case 'formfill':
    $title = "Fill Form";
    $content = 'formfill.php';
    break;
  case 'agents':
  case 'ai-hub':
    $title = "AI Hub";
    $content = 'agents/index.php';
    break;
  case 'ai_tutor':
  case 'ai-tutor':
    $title = "RAG AI Smart Tutor";
    $content = 'ai_tutor.php';
    break;
  case 'knowledge-graph':
  case 'knowledge_graph':
  case 'kg':
    $title = "Academic Knowledge Graph";
    $content = 'knowledge_graph.php';
    break;
  case 'ai-profile':
    $title = "Student Profile Agent";
    $content = 'agents/student_profile.php';
    break;
  case 'ai-assessment':
    $title = "Assessment Agent";
    $content = 'agents/assessment.php';
    break;
  case 'ai-evaluator':
    $title = "Evaluator Agent";
    $content = 'agents/evaluator.php';
    break;
  case 'ai-optimizer':
    $title = "Optimizer Agent";
    $content = 'agents/optimizer.php';
    break;
  case 'ai-feedback':
    $title = "Feedback Agent";
    $content = 'agents/feedback.php';
    break;
  case 'ai-analyst':
    $title = "Analyst Agent";
    $content = 'agents/analyst.php';
    break;
  case 'games':
  case 'game':
    redirect('g.html');
    break;
  default:
    $title = "Home";
    $content = 'home.php';
}

require_once("navigation/navigations.php");
?>
