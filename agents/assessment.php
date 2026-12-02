<?php
if (!isset($_SESSION['StudentID'])) {
    redirect("index.php");
}
$studentId = (int)$_SESSION['StudentID'];

// Check Status of Agent
$agentConfig = Agent::get_by_name('assessment');
if (!$agentConfig || $agentConfig->Status !== 'Active') {
    message("The Assessment Agent is currently disabled.", "error");
    redirect("index.php?q=ai-hub");
}

$myClasses = Classroom::student_classes($studentId);
$classId = isset($_POST['class_id']) ? (int)$_POST['class_id'] : 0;
$lessonId = isset($_POST['lesson_id']) ? (int)$_POST['lesson_id'] : 0;

$quizGenerated = false;
$quizOutput = '';
$parsedQuestions = [];
$correctAnswers = [];

function parse_markdown_quiz($markdown) {
    $questions = [];
    $lines = explode("\n", $markdown);
    $currentQuestion = null;
    
    foreach ($lines as $line) {
        $line = trim($line);
        if (empty($line)) continue;
        
        if (preg_match('/^(?:\*?\*?Question\s+(\d+)[:\.]|(?:\*?\*?(\d+)[:\.]\s+))\s*(.*?)\*?\*?$/i', $line, $matches)) {
            $num = !empty($matches[1]) ? (int)$matches[1] : (int)$matches[2];
            $text = trim($matches[3]);
            if ($currentQuestion) {
                $questions[] = $currentQuestion;
            }
            $currentQuestion = [
                'num' => $num,
                'question' => $text,
                'options' => []
            ];
        }
        elseif ($currentQuestion && preg_match('/^(?:-\s+)?([A-D])\)\s*(.*)$/i', $line, $matches)) {
            $letter = strtoupper($matches[1]);
            $currentQuestion['options'][$letter] = trim($matches[2]);
        }
    }
    if ($currentQuestion) {
        $questions[] = $currentQuestion;
    }
    return $questions;
}

function get_correct_answers($markdown) {
    $answers = [];
    if (preg_match('/Correct\s+Answer:\s*([A-D\d\-,\s]+)/i', $markdown, $matches)) {
        $parts = explode(',', $matches[1]);
        foreach ($parts as $part) {
            $sub = explode('-', trim($part));
            if (count($sub) === 2) {
                $qNum = (int)$sub[0];
                $ans = strtoupper(trim($sub[1]));
                $answers[$qNum] = $ans;
            }
        }
    }
    // Default fallback if not matched
    if (empty($answers)) {
        $answers = [1 => 'B', 2 => 'B'];
    }
    return $answers;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate'])) {
    $prompt = "Generate active multiple-choice assessment for Classroom {$classId} and Lesson {$lessonId}.";
    $quizOutput = Agent::generate_response('assessment', $prompt, $studentId, $classId, $lessonId);
    $parsedQuestions = parse_markdown_quiz($quizOutput);
    $correctAnswers = get_correct_answers($quizOutput);
    $quizGenerated = true;
}
?>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
  <div>
    <h1><i class="fa fa-pencil-square" style="color: #10b981;"></i> Assessment Agent</h1>
    <ol class="breadcrumb" style="margin-bottom: 0;">
      <li><a href="index.php">Home</a></li>
      <li><a href="index.php?q=ai-hub">AI Hub</a></li>
      <li class="active">AI Assessment</li>
    </ol>
  </div>
  <a href="index.php?q=ai-hub" class="btn btn-default btn-md" style="font-weight: 600; border-radius: 8px;">
    <i class="fa fa-arrow-left"></i> Back to AI Hub
  </a>
</div>

<div class="row">
  <div class="col-md-4">
    <div class="content-card" style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); margin-bottom: 20px;">
      <h3 style="margin-top: 0; font-weight: 700; color: #1e293b; margin-bottom: 20px;"><i class="fa fa-sliders"></i> Generator Config</h3>
      
      <form action="index.php?q=ai-assessment" method="POST">
        <div class="form-group">
          <label style="color: #475569; font-weight: 600;">Select Classroom:</label>
          <select name="class_id" class="form-control" required style="border-radius: 8px;">
            <option value="">-- Choose Classroom --</option>
            <?php foreach ($myClasses as $class) : ?>
              <option value="<?php echo $class->ClassID; ?>" <?php echo $classId === (int)$class->ClassID ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($class->ClassName); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group" style="margin-top: 15px;">
          <label style="color: #475569; font-weight: 600;">Assessment Topic/Type:</label>
          <select name="lesson_id" class="form-control" style="border-radius: 8px;">
            <option value="0">General Syllabus Assessment</option>
            <option value="1">Logical Reasoning</option>
            <option value="2">Core Concepts Revision</option>
          </select>
        </div>

        <button type="submit" name="generate" class="btn btn-success btn-block" style="margin-top: 25px; font-weight: 700; border-radius: 8px; padding: 10px; background: #10b981; border-color: #10b981;">
          <i class="fa fa-cogs"></i> Generate AI Assessment
        </button>
      </form>
    </div>
  </div>

  <div class="col-md-8">
    <div class="content-card" style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 30px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); min-height: 350px;">
      <?php if ($quizGenerated) : ?>
        <h3 style="margin-top: 0; font-weight: 700; color: #1e293b; border-bottom: 2px solid #f1f5f9; padding-bottom: 10px;"><i class="fa fa-graduation-cap"></i> Practice Quiz</h3>
        
        <div id="quizContainer" style="margin-top: 20px;">
          <div class="alert alert-warning" style="border-radius: 8px;"><i class="fa fa-info-circle"></i> Complete this AI-generated assessment below to check your score.</div>
          
          <?php if (!empty($parsedQuestions)) : ?>
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 20px; margin-bottom: 20px;">
              <?php foreach ($parsedQuestions as $q) : ?>
                <div style="margin-bottom: 20px;" class="quiz-q" data-qnum="<?php echo $q['num']; ?>">
                  <p style="font-weight: 700; color: #1e293b; font-size: 15px;"><?php echo $q['num']; ?>. <?php echo htmlspecialchars($q['question']); ?></p>
                  <?php foreach ($q['options'] as $letter => $optText) : ?>
                    <div class="radio" style="margin-left: 15px;">
                      <label><input type="radio" name="q<?php echo $q['num']; ?>" value="<?php echo $letter; ?>"> <?php echo $letter; ?>) <?php echo htmlspecialchars($optText); ?></label>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php endforeach; ?>
            </div>

            <button onclick="gradeQuiz()" class="btn btn-primary" style="font-weight: bold; border-radius: 6px; padding: 8px 20px;"><i class="fa fa-check"></i> Submit Answers</button>
          <?php else : ?>
            <!-- Fallback if markdown doesn't match standard question formats (e.g. general custom text override from teacher) -->
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 20px; margin-bottom: 20px; font-size: 14px; line-height: 1.6; color: #334155;">
              <?php echo nl2br(htmlspecialchars($quizOutput)); ?>
            </div>
          <?php endif; ?>
          
          <div id="quizResult" style="display: none; margin-top: 20px; padding: 15px; border-radius: 8px;"></div>
        </div>

        <script>
        var correctAnswers = <?php echo json_encode($correctAnswers); ?>;
        function gradeQuiz() {
          var score = 0;
          var total = Object.keys(correctAnswers).length;
          var unanswered = false;
          
          for (var qnum in correctAnswers) {
            var selected = document.querySelector('input[name="q' + qnum + '"]:checked');
            if (!selected) {
              unanswered = true;
              break;
            }
            if (selected.value === correctAnswers[qnum]) {
              score++;
            }
          }
          
          if (unanswered) {
            alert('Please answer all questions before submitting.');
            return;
          }
          
          var resDiv = document.getElementById('quizResult');
          resDiv.style.display = 'block';
          
          if (score === total) {
            resDiv.className = 'alert alert-success';
            resDiv.innerHTML = '<strong style="font-size:16px;"><i class="fa fa-star"></i> Perfect Score! ' + score + '/' + total + ' Correct</strong><br>Excellent job! You have fully understood the core learning concepts.';
          } else {
            resDiv.className = 'alert alert-info';
            resDiv.innerHTML = '<strong style="font-size:16px;"><i class="fa fa-info-circle"></i> Result: ' + score + '/' + total + ' Correct</strong><br>Keep practicing! Review the lesson resources to master these topics.';
          }
        }
        </script>
      <?php else : ?>
        <div style="text-align: center; padding: 50px 20px; color: #94a3b8;">
          <i class="fa fa-pencil-square" style="font-size: 56px; margin-bottom: 20px;"></i>
          <p style="font-size: 16px; font-weight: 600; margin-bottom: 5px;">No Quiz Generated Yet</p>
          <p>Select a classroom and click the generate button to begin your AI practice quiz.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
