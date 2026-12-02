<?php
require_once('include/initialize.php');

if (!isset($_SESSION['StudentID'])) {
    redirect('login.php');
}

if (!isset($_POST['submitForm'])) {
    redirect('index.php?q=studentforms');
}

$formId = isset($_POST['FormID']) ? (int) $_POST['FormID'] : 0;
$studentId = (int) $_SESSION['StudentID'];
$answers = isset($_POST['answers']) ? $_POST['answers'] : array();

$formModel = new Form();
$form = $formModel->single_form($formId);

if (!$form || $form->Status != 'Active') {
    message('Form not found or unavailable.', 'error');
    redirect('index.php?q=studentforms');
}

if (Form::student_has_submitted($formId, $studentId)) {
    message('You have already submitted this form.', 'info');
    redirect('index.php?q=studentforms');
}

$fields = Form::get_fields($formId);
$cleanAnswers = array();

foreach ($fields as $field) {
    $value = isset($answers[$field->FieldID]) ? trim($answers[$field->FieldID]) : '';

    if ($field->IsRequired && $value === '') {
        message('Please fill all required fields.', 'error');
        redirect('index.php?q=formfill&id=' . $formId);
    }

    $cleanAnswers[$field->FieldID] = $value;
}

if (Form::save_submission($formId, $studentId, $cleanAnswers)) {
    message('Your form has been submitted successfully!', 'success');
} else {
    message('Unable to submit form. Please try again.', 'error');
}

redirect('index.php?q=studentforms');
