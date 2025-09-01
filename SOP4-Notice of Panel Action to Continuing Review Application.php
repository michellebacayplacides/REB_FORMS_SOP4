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
$notice_date = safe($_POST['notice_date'] ?? '');
$pi_name = safe($_POST['pi_name'] ?? '');
$pi_institution = safe($_POST['pi_institution'] ?? '');
$pi_address = safe($_POST['pi_address'] ?? '');
$pi_surname = safe($_POST['pi_surname'] ?? '');

$review_panel = safe($_POST['review_panel'] ?? '');
$type_submission = safe($_POST['type_submission'] ?? '');
$reb_code = safe($_POST['reb_code'] ?? '');
$submission_date = safe($_POST['submission_date'] ?? '');
$protocol_title = safe($_POST['protocol_title'] ?? '');
$type_review = safe($_POST['type_review'] ?? '');
$meeting_date = safe($_POST['meeting_date'] ?? '');

$panel_action = safe($_POST['panel_action'] ?? '');
$recommendations = safe($_POST['recommendations'] ?? '');
$cutoff_date = safe($_POST['cutoff_date'] ?? '');
$final_note = safe($_POST['final_note'] ?? ''); // Option: request action OR no further action

$chair_name = safe($_POST['chair_name'] ?? '');

$page_number = safe($_POST['page_number'] ?? '1');
$total_pages = safe($_POST['total_pages'] ?? '1');

/* ---------- HTML Template ---------- */
$html = <<<HTML
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; font-size: 11px; line-height:1.5; }
    h1 { text-align:center; }
    .letterhead { text-align:center; margin-bottom:20px; font-size:12px; }
    table { width:100%; border-collapse:collapse; margin-bottom:15px; }
    td { border:1px solid black; padding:6px; vertical-align:top; }
    .header { background:black; color:white; text-align:center; font-weight:bold; }
    .signature { margin-top:40px; }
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

<p><b>Date:</b> $notice_date</p>

<p><b>Principal Investigator:</b> $pi_name<br>
<b>Institution/Affiliation:</b> $pi_institution<br>
<b>Address:</b> $pi_address</p>

<p>
We wish to inform you that the UP Diliman Research Ethics Board (UPD REB) <b>$review_panel</b> has reviewed your study protocol submission and decided on the following action:
</p>

<!-- Study Protocol Info -->
<table>
<tr><td colspan="2" class="header">STUDY PROTOCOL INFORMATION</td></tr>
<tr><td>Type of Submission</td><td>$type_submission</td></tr>
<tr><td>UPD REB Code</td><td>$reb_code</td></tr>
<tr><td>Submission Date</td><td>$submission_date</td></tr>
<tr><td>Study Protocol Title</td><td>$protocol_title</td></tr>
<tr><td>Type of Review</td><td>$type_review</td></tr>
<tr><td>Date of Regular Meeting (if Full Board)</td><td>$meeting_date</td></tr>
</table>

<!-- Panel Action -->
<table>
<tr><td colspan="2" class="header">PANEL ACTION</td></tr>
<tr><td colspan="2">$panel_action</td></tr>
</table>

<!-- Recommendations -->
<p><b>Recommended Revisions and/or Clarifications:</b></p>
<p>$recommendations</p>

<p><b>CUT-OFF DATE FOR FULL BOARD REVIEW:</b> $cutoff_date</p>
<p>Please note that only protocols submitted seventeen days before the panel meeting, or within the set cut-off date, will be included in the agenda.</p>

<!-- Responsibilities -->
<p><b>RESPONSIBILITIES OF PRINCIPAL INVESTIGATOR:</b></p>
<ul>
<li>Integrate in a cover letter addressed to the Chair a response to the recommendations/clarifications;</li>
<li>If revisions are required, indicate in the cover letter on which page of the revised documents the change may be found, and attach the revised documents;</li>
<li>Ensure the modified parts in the protocol are <u><b>underlined and bold-faced</b></u>;</li>
<li>Submit the electronic copy to reb.upd@up.edu.ph.</li>
</ul>

<!-- Final Note -->
<p>$final_note</p>

<div class="signature">
    <p>Sincerely,</p>
    <p><b>$chair_name</b><br>Chair, UPD REB $review_panel</p>
</div>

<div class="footer">
    Page $page_number of $total_pages<br>
    $reb_code $type_submission $pi_surname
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
$dompdf->stream('UPD_REB_FORM_4E_NoticeOfPanelAction.pdf', ['Attachment' => true]);
exit;
