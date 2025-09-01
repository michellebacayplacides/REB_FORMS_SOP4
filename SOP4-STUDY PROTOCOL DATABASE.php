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
$reb_code = safe($_POST['reb_code'] ?? '');
$date_received = safe($_POST['date_received'] ?? '');
$study_title = safe($_POST['study_title'] ?? '');
$last_name = safe($_POST['last_name'] ?? '');
$first_name = safe($_POST['first_name'] ?? '');
$protocol_type = safe($_POST['protocol_type'] ?? '');
$class_pr = safe($_POST['class_pr'] ?? '');
$type_study = safe($_POST['type_study'] ?? '');
$study_category = safe($_POST['study_category'] ?? '');
$purpose = safe($_POST['purpose'] ?? '');
$vulnerable = safe($_POST['vulnerable'] ?? '');
$institution = safe($_POST['institution'] ?? '');
$study_site = safe($_POST['study_site'] ?? '');
$funding_agency = safe($_POST['funding_agency'] ?? '');
$study_budget = safe($_POST['study_budget'] ?? '');
$tech_review = safe($_POST['tech_review'] ?? '');
$date_tech_review = safe($_POST['date_tech_review'] ?? '');
$date_initial_review = safe($_POST['date_initial_review'] ?? '');
$type_review = safe($_POST['type_review'] ?? '');
$review_panel = safe($_POST['review_panel'] ?? '');
$pr1 = safe($_POST['pr1'] ?? '');
$notice1 = safe($_POST['notice1'] ?? '');
$return1 = safe($_POST['return1'] ?? '');
$pr2 = safe($_POST['pr2'] ?? '');
$notice2 = safe($_POST['notice2'] ?? '');
$return2 = safe($_POST['return2'] ?? '');
$resub1 = safe($_POST['resub1'] ?? '');
$resub2 = safe($_POST['resub2'] ?? '');
$resub3 = safe($_POST['resub3'] ?? '');
$resub4 = safe($_POST['resub4'] ?? '');
$meeting_date = safe($_POST['meeting_date'] ?? '');
$decision_letter = safe($_POST['decision_letter'] ?? '');
$approval_date = safe($_POST['approval_date'] ?? '');
$cr_required = safe($_POST['cr_required'] ?? '');
$cr_validity = safe($_POST['cr_validity'] ?? '');
$cr_actual = safe($_POST['cr_actual'] ?? '');
$status_study = safe($_POST['status_study'] ?? '');
$inactivation_date = safe($_POST['inactivation_date'] ?? '');

/* ---------- HTML Template ---------- */
$html = <<<HTML
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; font-size: 11px; line-height:1.4; }
    h1 { text-align:center; }
    table { width:100%; border-collapse:collapse; margin-bottom:15px; }
    td, th { border:1px solid black; padding:6px; vertical-align:top; }
    .header { background:black; color:white; text-align:center; font-weight:bold; }
</style>
</head>
<body>

<h1>UPD REB FORM 4(N) 2024: STUDY PROTOCOL DATABASE</h1>

<table>
<tr><td colspan="2" class="header">STUDY PROTOCOL INFORMATION</td></tr>
<tr><td>UPD REB Code</td><td>$reb_code</td></tr>
<tr><td>Date Received</td><td>$date_received</td></tr>
<tr><td>Study Title</td><td>$study_title</td></tr>
<tr><td>Last Name</td><td>$last_name</td></tr>
<tr><td>First Name</td><td>$first_name</td></tr>
<tr><td>Protocol Type</td><td>$protocol_type</td></tr>
<tr><td>Classification of PR</td><td>$class_pr</td></tr>
<tr><td>Type of Study</td><td>$type_study</td></tr>
<tr><td>Study Category</td><td>$study_category</td></tr>
<tr><td>Purpose of Study</td><td>$purpose</td></tr>
<tr><td>Use of Vulnerable Groups</td><td>$vulnerable</td></tr>
<tr><td>Institution</td><td>$institution</td></tr>
<tr><td>Study Site</td><td>$study_site</td></tr>
</table>

<table>
<tr><td colspan="2" class="header">FUNDING & BUDGET</td></tr>
<tr><td>Funding Agency</td><td>$funding_agency</td></tr>
<tr><td>Study Budget</td><td>$study_budget</td></tr>
</table>

<table>
<tr><td colspan="2" class="header">TECHNICAL & ETHICAL REVIEW</td></tr>
<tr><td>Technical Review</td><td>$tech_review</td></tr>
<tr><td>Date of Technical Review</td><td>$date_tech_review</td></tr>
<tr><td>Date of Initial Review</td><td>$date_initial_review</td></tr>
<tr><td>Type of Review</td><td>$type_review</td></tr>
<tr><td>Review Panel</td><td>$review_panel</td></tr>
<tr><td>Primary Reviewer 1</td><td>$pr1</td></tr>
<tr><td>Date of Notice 1</td><td>$notice1</td></tr>
<tr><td>Date Returned of Reviews 1</td><td>$return1</td></tr>
<tr><td>Primary Reviewer 2</td><td>$pr2</td></tr>
<tr><td>Date of Notice 2</td><td>$notice2</td></tr>
<tr><td>Date Returned of Reviews 2</td><td>$return2</td></tr>
</table>

<table>
<tr><td colspan="2" class="header">RESUBMISSIONS</td></tr>
<tr><td>Resubmission 1</td><td>$resub1</td></tr>
<tr><td>Resubmission 2</td><td>$resub2</td></tr>
<tr><td>Resubmission 3</td><td>$resub3</td></tr>
<tr><td>Resubmission 4</td><td>$resub4</td></tr>
</table>

<table>
<tr><td colspan="2" class="header">REVIEW OUTCOME</td></tr>
<tr><td>Meeting Date</td><td>$meeting_date</td></tr>
<tr><td>Date of Decision Letter</td><td>$decision_letter</td></tr>
<tr><td>Date of Approval</td><td>$approval_date</td></tr>
<tr><td>Required Date of Continuing Review</td><td>$cr_required</td></tr>
<tr><td>Validity after CR Application</td><td>$cr_validity</td></tr>
<tr><td>Actual Date of Continuing Review</td><td>$cr_actual</td></tr>
<tr><td>Status of Study</td><td>$status_study</td></tr>
<tr><td>Date of Inactivation</td><td>$inactivation_date</td></tr>
</table>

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
$dompdf->stream('UPD_REB_FORM_4N_Database.pdf', ['Attachment' => true]);
exit;
