<?php
require __DIR__ . '/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

function safe($str) { return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8'); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

/* ---------- Collect Inputs ---------- */
$form_date = safe($_POST['form_date'] ?? '');
$meeting_no = safe($_POST['meeting_no'] ?? '');
$meeting_date = safe($_POST['meeting_date'] ?? '');
$meeting_time = safe($_POST['meeting_time'] ?? '');
$meeting_venue = safe($_POST['meeting_venue'] ?? '');
$call_to_order = safe($_POST['call_to_order'] ?? '');
$call_time = safe($_POST['call_time'] ?? '');
$agenda_approval = safe($_POST['agenda_approval'] ?? '');
$matters_discussed = safe($_POST['matters_discussed'] ?? '');
$adjourn_time = safe($_POST['adjourn_time'] ?? '');

// Attendance arrays
$present = $_POST['present'] ?? [];
$absent = $_POST['absent'] ?? [];
$others = $_POST['others'] ?? [];
$personnel = $_POST['personnel'] ?? [];

// Signatories
$prepared_name = safe($_POST['prepared_name'] ?? '');
$prepared_title = safe($_POST['prepared_title'] ?? '');
$prepared_signature = safe($_POST['prepared_signature'] ?? ''); // base64
$prepared_date = safe($_POST['prepared_date'] ?? '');

$approved_name = safe($_POST['approved_name'] ?? '');
$approved_title = safe($_POST['approved_title'] ?? '');
$approved_signature = safe($_POST['approved_signature'] ?? ''); // base64
$approved_date = safe($_POST['approved_date'] ?? '');

/* ---------- Attendance Lists ---------- */
function buildList($items) {
    $out = '';
    foreach ($items as $i) {
        $i = htmlspecialchars($i, ENT_QUOTES, 'UTF-8');
        $out .= "<li>$i</li>";
    }
    return $out;
}

$present_list = buildList($present);
$absent_list = buildList($absent);
$others_list = buildList($others);
$personnel_list = buildList($personnel);

/* ---------- HTML Template ---------- */
$html = <<<HTML
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; font-size: 12px; line-height:1.5; }
    h1, h2 { text-align:center; }
    .section { margin-bottom:15px; }
</style>
</head>
<body>

<h1>UPD REB FORM 4(P) 2024: ADMINISTRATIVE MEETING MINUTES TEMPLATE</h1>
<p style="text-align:right;"><b>Date of issuance:</b> $form_date</p>

<h2>Minutes of the Administrative Meeting</h2>
<p><b>$meeting_no MEETING</b><br>
Date: $meeting_date<br>
Venue: $meeting_venue<br>
Time: $meeting_time</p>

<div class="section">
<b>ATTENDANCE</b><br>
<u>Present:</u>
<ol>$present_list</ol>
<u>Absent:</u>
<ol>$absent_list</ol>
<u>Others:</u>
<ol>$others_list</ol>
<u>Personnel:</u>
<ol>$personnel_list</ol>
</div>

<div class="section">
<b>CALL TO ORDER</b><br>
$call_to_order, Chair, called this meeting to order at $call_time.
</div>

<div class="section">
<b>APPROVAL OF THE AGENDA</b><br>
$agenda_approval
</div>

<div class="section">
<b>MATTERS TO BE DISCUSSED</b><br>
$matters_discussed
</div>

<div class="section">
<b>ADJOURNMENT</b><br>
The meeting was adjourned at $adjourn_time.
</div>

<br><br>
<p><b>Prepared by:</b><br>
$prepared_title $prepared_name<br>
<img src="$prepared_signature" style="width:150px;height:40px;"/><br>
Date: $prepared_date
</p>

<p><b>Approved by:</b><br>
$approved_title $approved_name<br>
<img src="$approved_signature" style="width:150px;height:40px;"/><br>
Date: $approved_date
</p>

</body>
</html>
HTML;

/* ---------- Render PDF ---------- */
$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
if (ob_get_length()) { ob_end_clean(); }
$dompdf->stream('UPD_REB_FORM_4P_Minutes.pdf', ['Attachment' => true]);
exit;
