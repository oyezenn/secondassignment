<?php
header('Content-Type: text/html; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo '<div class="card error"><div class="card-header">Invalid Request</div><div class="card-body"><p>Only POST is allowed.</p></div></div>';
    exit;
}

function h($s) { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

$full_name = filter_input(INPUT_POST, 'full_name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$email     = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
$phone     = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$gender    = filter_input(INPUT_POST, 'gender', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$dob       = filter_input(INPUT_POST, 'dob', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$address   = filter_input(INPUT_POST, 'address', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$city      = filter_input(INPUT_POST, 'city', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$state     = filter_input(INPUT_POST, 'state', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$zip       = filter_input(INPUT_POST, 'zip', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$program   = filter_input(INPUT_POST, 'program', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$skills    = isset($_POST['skills']) && is_array($_POST['skills']) ? $_POST['skills'] : [];

$errors = [];
if (!$full_name) { $errors[] = 'Full name is required.'; }
if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'A valid email is required.'; }
if (!$phone) { $errors[] = 'Phone is required.'; }
if (!$gender) { $errors[] = 'Gender is required.'; }
if (!$dob) { $errors[] = 'Date of Birth is required.'; }
if (!$address) { $errors[] = 'Address is required.'; }
if (!$city) { $errors[] = 'City is required.'; }
if (!$state) { $errors[] = 'State is required.'; }
if (!$zip) { $errors[] = 'ZIP / Postal Code is required.'; }
if (!$program) { $errors[] = 'Program is required.'; }

if (!empty($errors)) {
    http_response_code(422);
    echo '<div class="card error">'
       . '<div class="card-header">Submission errors</div>'
       . '<div class="card-body"><ul>';
    foreach ($errors as $e) {
        echo '<li>' . h($e) . '</li>';
    }
    echo '</ul></div></div>';
    exit;
}

$skills_safe = array_map(function ($s) { return htmlspecialchars(strip_tags($s), ENT_QUOTES, 'UTF-8'); }, $skills);
$skills_display = !empty($skills_safe) ? implode(', ', $skills_safe) : 'None';

// Output a styled card with submitted details
?>
<div class="card success">
  <div class="card-header">Application Submitted</div>
  <div class="card-body">
    <div class="row"><div class="label">Name</div><div class="value"><?php echo h($full_name); ?></div></div>
    <div class="row"><div class="label">Email</div><div class="value"><?php echo h($email); ?></div></div>
    <div class="row"><div class="label">Phone</div><div class="value"><?php echo h($phone); ?></div></div>
    <div class="row"><div class="label">Gender</div><div class="value"><?php echo h(ucfirst($gender)); ?></div></div>
    <div class="row"><div class="label">Date of Birth</div><div class="value"><?php echo h($dob); ?></div></div>
    <div class="row"><div class="label">Address</div><div class="value"><?php echo nl2br(h($address)); ?>, <?php echo h($city); ?>, <?php echo h($state); ?> <?php echo h($zip); ?></div></div>
    <div class="row"><div class="label">Program</div><div class="value"><?php echo h($program); ?></div></div>
    <div class="row"><div class="label">Skills</div><div class="value"><?php echo $skills_display; ?></div></div>
  </div>
</div>
