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
// Header & PI Details
$notice_date = safe($_POST['notice_date'] ?? '');
$pi_name = safe($_POST['pi_name'] ?? '');
$pi_institution = safe($_POST['pi_institution'] ?? '');
$pi_address = safe($_POST['pi_address'] ?? '');

// Study Protocol Info
$review_panel = safe($_POST['review_panel'] ?? '');
$type_submission = safe($_POST['type_submission'] ?? '');
$reb_code = safe($_POST['reb_code'] ?? '');
$submission_date = safe($_POST['submission_date'] ?? '');
$protocol_title = safe($_POST['protocol_title'] ?? '');
$type_review = safe($_POST['type_review'] ?? '');
$meeting_date = safe($_POST['meeting_date'] ?? '');
$panel_action = safe($_POST['panel_action'] ?? '');
$disapproval_reason = safe($_POST['disapproval_reason'] ?? '');

// Recommended Revisions
$protocol_issues = safe($_POST['protocol_issues'] ?? '');
$ethical_issues = safe($_POST['ethical_issues'] ?? '');
$consent_issues = safe($_POST['consent_issues'] ?? '');

// Resubmission Deadlines
$cutoff_major = safe($_POST['cutoff_major'] ?? '');
$cutoff_minor = safe($_POST['cutoff_minor'] ?? '');

// Chair Signature
$chair_name = safe($_POST['chair_name'] ?? '');

/* ---------- HTML Template ---------- */
$html = <<<HTML
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; font-size: 11px; line-height:1.5; }
    h1 { text-align:center; }
    table { width:100%; border-collapse:collapse; margin-bottom:15px; }
    td { border:1px solid black; padding:6px; vertical-align:top; }
    .header { background:black; color:white; text-align:center; font-weight:bold; }
    .section-title { font-weight:bold; margin-top:10px; }
</style>
</head>
<body>

<h1>UPD REB FORM 4(C) 2024: NOTICE OF PANEL ACTION TO STUDY PROTOCOL SUBMISSIONS</h1>
<p style="text-align:right;"><b>Date:</b> $notice_date</p>

<p><b>Principal Investigator:</b> $pi_name<br>
<b>Institution/Affiliation:</b> $pi_institution<br>
<b>Address:</b> $pi_address</p>

<p>
We wish to inform you that the UP Diliman Research Ethics Board (UPD REB) <b>$review_panel</b> has reviewed your study protocol <b>$type_submission</b> and the following action has been taken:
</p>

<!-- Study Protocol Info -->
<table>
<tr><td colspan="2" class="header">STUDY PROTOCOL INFORMATION</td></tr>
<tr><td>Type of Submission</td><td>$type_submission</td></tr>
<tr><td>UPD REB Code</td><td>$reb_code</td></tr>
<tr><td>Submission Date</td><td>$submission_date</td></tr>
<tr><td>Study Protocol Title</td><td>$protocol_title</td></tr>
<tr><td>Type of Review</td><td>$type_review</td></tr>
<tr><td>Date of Regular Meeting</td><td>$meeting_date</td></tr>
<tr><td>Panel Action</td><td><b>$panel_action</b></td></tr>
</table>

<!-- Disapproval Reason -->
HTML;

if (!empty($disapproval_reason)) {
$html .= <<<HTML
<p><b>Justification for Disapproval:</b><br>$disapproval_reason</p>
HTML;
}

$html .= <<<HTML

<!-- Recommended Revisions -->
<p class="section-title">RECOMMENDED REVISIONS AND/OR CLARIFICATIONS:</p>
<ul>
<li><b>Protocol-related issues:</b><br>$protocol_issues</li>
<li><b>Ethical/Data Privacy issues:</b><br>$ethical_issues</li>
<li><b>Informed Consent-related issues:</b><br>$consent_issues</li>
</ul>

<!-- Responsibilities -->
<p class="section-title">RESPONSIBILITIES OF PRINCIPAL INVESTIGATOR:</p>
<ol>
<li>Integrate requested revisions into revised electronic copy of Study Protocol/Package and UPD REB FORM 2(B) 2024.</li>
<li>Integrate requested revisions in FORM 2(F) 2024: REVIEW OF RESUBMITTED PROTOCOL (first column: recommendations, second column: numbered outline of responses).</li>
<li>Summarize revisions in a cover letter to the Chair, indicating page numbers in the revised study protocol.</li>
<li>Ensure modified parts are <u><b>underlined and bold-faced</b></u>.</li>
<li>Include a footer (all pages) with DATE and VERSION NUMBER of the resubmitted protocol.</li>
</ol>

<!-- Deadlines -->
<p><b>Cut-off for Resubmission (Major Modifications):</b> $cutoff_major</p>
<p><b>Cut-off for Resubmission (Minor Modifications):</b> $cutoff_minor</p>
<p>Failure to respond within 90 days from the date of this letter will inactivate the application and the study protocol will be archived.</p>

<!-- Appeal for Disapproved -->
<p><i>[For disapproved protocols: PIs may submit an appeal using FORM 2(L) 2024: Appeals for Reconsideration. If no appeal is submitted within 3 working days, the protocol will be archived and retained for 5 years.]</i></p>

<p>Should you have questions, please contact UPD REB Technical Personnel at (02) 8981-8500 local 3603 or reb.upd@up.edu.ph.</p>

<p>The UPD REB <b>$review_panel</b> looks forward to your immediate response and action.</p>

<br><br>
<p><b>Sincerely,</b></p>
<p><b>$chair_name</b><br>Chair, UPD REB $review_panel</p>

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
$dompdf->stream('UPD_REB_FORM_4C_Notice.pdf', ['Attachment' => true]);
exit;
