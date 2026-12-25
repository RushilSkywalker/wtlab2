<?php
declare(strict_types=1);

header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: private, no-store');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    echo '<p>Submit the <a href="/">workshop form</a> to view your registration slip.</p>';
    exit;
}

function field(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

function escape(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function validText(string $value, int $limit): bool
{
    return mb_strlen($value, 'UTF-8') <= $limit
        && preg_match('/\p{L}/u', $value)
        && !preg_match('/[[:cntrl:]]/u', $value);
}

$name = field('name');
$usn = strtoupper(field('usn'));
$email = field('email');
$phone = field('phone');
$college = field('college');
$year = field('year');
$workshop = field('workshop');
$mode = field('mode');

// Validate the request independently of browser and jQuery checks.
$years = ['1st year', '2nd year', '3rd year', '4th year'];
$workshops = ['Web Development', 'UI/UX Design', 'Python for Data Science', 'Cloud Computing'];
$errors = [];
if (!validText($name, 80)) {
    $errors[] = 'Enter a full name of up to 80 characters.';
}
if (!preg_match('/^[A-Z0-9][A-Z0-9-]{2,23}$/D', $usn)) {
    $errors[] = 'Check your student ID or USN.';
}
if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Enter a valid email address.';
}
if (!preg_match('/^[6-9][0-9]{9}$/D', $phone)) {
    $errors[] = 'Enter a 10-digit Indian mobile number starting with 6, 7, 8 or 9.';
}
if (!validText($college, 120)) {
    $errors[] = 'Enter a college name of up to 120 characters.';
}
if (!in_array($year, $years, true)) {
    $errors[] = 'Select a year of study.';
}
if (!in_array($workshop, $workshops, true)) {
    $errors[] = 'Select a listed workshop.';
}
if (!in_array($mode, ['In person', 'Online'], true)) {
    $errors[] = 'Choose in-person or online attendance.';
}

if ($errors) {
    http_response_code(422);
} else {
    $sections = [
        'Student details' => [
            'Full name' => $name,
            'Student ID / USN' => $usn,
            'Email address' => $email,
            'Mobile number' => '+91 ' . $phone,
            'College' => $college,
            'Year of study' => $year,
        ],
        'Workshop details' => [
            'Workshop' => $workshop,
            'Attendance mode' => $mode,
        ],
    ];
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $errors ? 'Check your details' : 'Registration slip' ?> · CampusLab</title>
  <link rel="icon" href="/assets/logo.svg">
  <link rel="stylesheet" href="/style.css">
  <script defer src="/registration.js"></script>
</head>
<body>
  <header class="masthead">
    <div class="wrap">
      <a class="brand" href="/"><img src="/assets/logo.svg" width="32" height="32" alt="">CampusLab</a>
    </div>
  </header>
  <main class="wrap">
    <article class="slip">
      <?php if ($errors): ?>
        <h1>Check your details</h1>
        <p>We couldn’t process your registration. Please correct the following fields.</p>
        <ul>
          <?php foreach ($errors as $message): ?>
            <li><?= escape($message) ?></li>
          <?php endforeach; ?>
        </ul>
        <a id="back" class="primary" href="/">Return to form</a>
      <?php else: ?>
        <div class="success">
          <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></svg>
          Submitted successfully
        </div>
        <h1>Registration slip</h1>
        <p>Save a copy now. Your details are only displayed on this page.</p>
        <?php foreach ($sections as $heading => $details): ?>
          <h2><?= escape($heading) ?></h2>
          <dl>
            <?php foreach ($details as $label => $value): ?>
              <div><dt><?= escape($label) ?></dt><dd><?= escape($value) ?></dd></div>
            <?php endforeach; ?>
          </dl>
        <?php endforeach; ?>
        <div class="actions">
          <button id="print" type="button" class="primary">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 8V3h10v5M7 17H3v-7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v7h-4M7 14h10v7H7zM17.5 11h.5"/></svg>
            Print / Save PDF
          </button>
          <a class="secondary" href="/">New registration</a>
        </div>
      <?php endif; ?>
    </article>
  </main>
</body>
</html>
