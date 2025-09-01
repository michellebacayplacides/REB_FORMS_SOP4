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
// Header
$letter_date = safe($_POST['letter_date'] ?? '');

// PI Details
$pi_name = safe($_POST['pi_name'] ?? '');
$pi_institution = safe($_POST['pi_institution'] ?? '');
$pi_address = safe($_POST['pi_address'] ?? '');

// Case Report
$case_title = safe($_POST['case_title'] ?? '');
$email_received_date = safe($_POST['email_received_date'] ?? '');
$review_panel = safe($_POST['review_panel'] ?? '');

// Chair
$chair_name = safe($_POST['chair_name'] ?? '');

/* ---------- HTML Template ---------- */
$html = <<<HTML
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; font-size: 11px; line-height:1.5; }
    h1 { text-align:center; }
    .header { text-align:center; margin-bottom:20px; }
    .footer { font-size:10px; text-align:right; margin-top:30px; }
</style>
</head>
<body>

<h1>UPD REB FORM 4(Q) 2024: LETTER OF EXEMPTION FROM ETHICAL REVIEW FOR CASE REPORTS</h1>

<p style="text-align:right;"><b>Date:</b> $letter_date</p>

<div class="header">
University of the Philippines Diliman<br>
<b>RESEARCH ETHICS BOARD</b><br>
Room 238, Natural Sciences Research Institute, Miranda Hall<br>
Quirino Ave. cor. P. Velasquez St., University of the Philippines Diliman, Quezon City, 1101<br>
Telephone: +63 2 8981-8500 local 3603; Email: reb.upd@up.edu.ph
</div>

<p>
<b>$pi_name</b><br>
$pi_institution<br>
$pi_address
</p>

<p><b>Re:</b> Case Report entitled, <b>$case_title</b></p>

<p>Dear $pi_name,</p>

<p>
We wish to inform you that the UP Diliman Research Ethics Board (UPD REB) has processed your exemption from the ethics review of the case report entitled <b>$case_title</b>, received by email on <b>$email_received_date</b>. 
</p>

<p>
Your request was assigned to UPD REB <b>$review_panel</b>. The resulting Panel action is <b>EXEMPTION FROM ETHICAL REVIEW</b> subject to the following terms:
</p>

<p>
Case reports and case series involve a small number of human participants but are not considered research participants, based on the premise that they do not involve research objectives and a corresponding protocol, for UPD REB consideration. There being no research protocol, case reports are outside the scope of the review conducted by UPD REB. 
</p>

<p>
Nonetheless, such human participants in case reports are entitled to compliance with universal ethical principles of respect for persons, beneficence, and justice, as well as applicable local regulations, including the Data Privacy Act of 2012 (RA 10173). Thus, it is the responsibility of the case report author/s to ensure satisfactory compliance with the aforementioned principles and all applicable regulations, and to obtain informed consent from the human participants involved, if personally identifiable information will be used in any way. 
</p>

<p>
Documentation about the above UPD REB action will be made available for three (3) years from this date. All further queries regarding this request may be forwarded to the undersigned through <i>reb.upd@up.edu.ph</i> or telephone number <i>+63 2 8981 8500 local 3603</i>.
</p>

<p><br><br><b>Sincerely,</b></p>
<p><b>$chair_name</b><br>
Chair, UPD REB $review_panel</p>

<div class="footer">
CaseReport_${pi_name}_Page 1 of 1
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
$dompdf->stream('UPD_REB_FORM_4Q_Exemption.pdf', ['Attachment' => true]);
exit;
