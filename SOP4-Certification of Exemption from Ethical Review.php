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
$review_panel = safe($_POST['review_panel'] ?? '');
$reb_code = safe($_POST['reb_code'] ?? '');
$submission_date = safe($_POST['submission_date'] ?? '');
$protocol_title = safe($_POST['protocol_title'] ?? '');
$pi_name = safe($_POST['pi_name'] ?? '');
$funding_agency = safe($_POST['funding_agency'] ?? '');
$action_date = safe($_POST['action_date'] ?? '');
$justification = safe($_POST['justification'] ?? '');
$documents_included = safe($_POST['documents_included'] ?? '');
$team_pi = safe($_POST['team_pi'] ?? '');
$team_members = safe($_POST['team_members'] ?? '');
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
    td, th { border:1px solid black; padding:6px; vertical-align:top; }
    .header { text-align:center; font-weight:bold; }
    .subheader { background:black; color:white; font-weight:bold; padding:4px; }
</style>
</head>
<body>

<h1>UPD REB FORM 4(M) 2024: CERTIFICATION OF EXEMPTION FROM ETHICAL REVIEW</h1>
<p style="text-align:right;"><b>Date:</b> $form_date</p>

<p style="text-align:center;">
University of the Philippines Diliman <br>
<b>RESEARCH ETHICS BOARD</b><br>
Room 238, Natural Sciences Research Institute, Miranda Hall<br>
Quirino Ave. cor. P. Velasquez St., University of the Philippines - Diliman, 1101 Quezon City<br>
Telephone: +63 2 8981-8500 loc 3603; Email: reb.upd@up.edu.ph
</p>

<p><b>CERTIFICATION OF EXEMPTION FROM ETHICAL REVIEW</b></p>

<p>
The University of the Philippines Diliman Research Ethics Board (UPD REB) <b>$review_panel</b> has processed your EXEMPTION FROM ETHICAL REVIEW for the following Study Protocol and related documents. These documents have been reviewed with the resulting panel conditions and considerations:
</p>

<!-- Study Protocol Info -->
<table>
<tr><td colspan="2" class="subheader">STUDY PROTOCOL INFORMATION</td></tr>
<tr><td>UPD REB Code</td><td>$reb_code</td></tr>
<tr><td>Submission Date</td><td>$submission_date</td></tr>
<tr><td>Study Protocol Title</td><td>$protocol_title</td></tr>
<tr><td>Principal Investigator</td><td>$pi_name</td></tr>
<tr><td>Funding Agency</td><td>$funding_agency</td></tr>
<tr><td>Date of Action</td><td>$action_date</td></tr>
</table>

<!-- Justification -->
<p><b>JUSTIFICATION FOR THIS CERTIFICATION:</b></p>
<p>$justification</p>

<!-- Documents -->
<p><b>Document/s included in the review on which this certification was based:</b></p>
<p><pre>$documents_included</pre></p>

<!-- Research Team -->
<p><b>Composition of Research Team on Record:</b><br>
Principal Investigator: $team_pi <br>
Team Members: $team_members
</p>

<!-- Responsibilities -->
<p><b>RESPONSIBILITIES OF PRINCIPAL INVESTIGATOR WHILE STUDY IS IN PROGRESS:</b></p>
<ul>
<li>Continuing compliance with the exemption criteria of the NEGRIHP 2022 for the duration of the study;</li>
<li>No substantial changes in research design, methodology, and subject population from the protocol submitted for exemption. Modifications that significantly affect previous risk-benefit assessments or qualification for exemption may be submitted as a new protocol for initial review;</li>
<li>Notice of termination of the study using UPD REB FORM 3(E) 2024: Final Report.</li>
</ul>

<p>
All further queries regarding this request may be forwarded to the undersigned through the Technical Personnel at (02) 8981-8500 local 3603 or reb.upd@up.edu.ph.
</p>

<br><br>
<p><b>$chair_name</b><br>
Chair, UPD REB $review_panel</p>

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
$dompdf->stream('UPD_REB_FORM_4M_Exemption.pdf', ['Attachment' => true]);
exit;
