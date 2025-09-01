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
// Header & PI Info
$letter_date = safe($_POST['letter_date'] ?? '');
$pi_title = safe($_POST['pi_title'] ?? '');
$pi_name = safe($_POST['pi_name'] ?? '');
$pi_surname = safe($_POST['pi_surname'] ?? '');
$pi_institution = safe($_POST['pi_institution'] ?? '');
$pi_address = safe($_POST['pi_address'] ?? '');

// Study Protocol
$reb_code = safe($_POST['reb_code'] ?? '');
$protocol_title = safe($_POST['protocol_title'] ?? '');
$submission_type = safe($_POST['submission_type'] ?? '');

// Meeting Info
$review_panel = safe($_POST['review_panel'] ?? '');
$meeting_date = safe($_POST['meeting_date'] ?? '');
$next_meeting_date = safe($_POST['next_meeting_date'] ?? '');
$meeting_time = safe($_POST['meeting_time'] ?? '');
$venue = safe($_POST['venue'] ?? '');

// Chair
$chair_name = safe($_POST['chair_name'] ?? '');

// Footer
$page_number = safe($_POST['page_number'] ?? '1');
$total_pages = safe($_POST['total_pages'] ?? '1');

$html = <<<HTML
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; font-size: 11px; line-height:1.5; }
    h1 { text-align:center; }
    .letterhead { text-align:center; margin-bottom:20px; font-size:12px; }
    .signature { margin-top:50px; }
    .footer { position:fixed; bottom:0; left:0; right:0; font-size:10px; text-align:right; }
</style>
</head>
<body>

<div class="letterhead">
    <b>University of the Philippines Diliman<br>
    RESEARCH ETHICS BOARD</b><br>
    Room 238, Natural Sciences Research Institute, Miranda Hall<br>
    Quirino Ave. cor. P. Velasquez St., UP Diliman, Quezon City, 1101<br>
    Telephone: +63 2 8981-8500 local 3603; Email: reb.upd@up.edu.ph
</div>

<p><b>Date:</b> $letter_date</p>

<p>
$pi_title $pi_name $pi_surname<br>
Principal Investigator<br>
$pi_institution<br>
$pi_address
</p>

<p><b>Re:</b> $reb_code<br>$protocol_title</p>

<p>Dear $pi_title $pi_surname,</p>

<p>
We wish to inform you that the UP Diliman Research Ethics Board (UPD REB) <b>$review_panel</b> reviewed your <b>$submission_type</b> during its regular meeting on <b>$meeting_date</b>. 
Upon review, the Panel found issues requiring clarification.
</p>

<p>
In this regard, the Panel requests your presence for the conduct of a <b>clarificatory interview</b> during the next Panel meeting on 
<b>$next_meeting_date</b> from <b>$meeting_time</b> at the <b>$venue</b>. Alternatively, we could arrange an online meeting within the UPD REB <b>$review_panel</b> regular meeting time if you cannot appear in person. 
Kindly provide a UP-issued email where we can send you the meeting credentials.
</p>

<p>
Should you have any questions or clarifications regarding the abovementioned recommendations, please contact the undersigned through the Technical Personnel at (02) 8981-8500 local 3603 or reb.upd@up.edu.ph.
</p>

<p>
The UPD REB <b>$review_panel</b> looks forward to your immediate response and action.
</p>

<div class="signature">
    <p>Sincerely,</p>
    <p><b>$chair_name</b><br>Chair, UPD REB $review_panel</p>
</div>

<div class="footer">
    Page $page_number of $total_pages<br>
    $reb_code ClarificatoryInterview $pi_surname
</div>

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
$dompdf->stream('UPD_REB_FORM_4D_ClarificatoryInterview.pdf', ['Attachment' => true]);
exit;
