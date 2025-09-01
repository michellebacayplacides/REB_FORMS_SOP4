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
// Header & Date
$letter_date = safe($_POST['letter_date'] ?? '');

// PI Details
$pi_title = safe($_POST['pi_title'] ?? '');
$pi_name = safe($_POST['pi_name'] ?? '');
$pi_institution = safe($_POST['pi_institution'] ?? '');
$pi_address = safe($_POST['pi_address'] ?? '');

// Protocol Info
$reb_code = safe($_POST['reb_code'] ?? '');
$protocol_title = safe($_POST['protocol_title'] ?? '');

// Change Request
$change_desc = safe($_POST['change_desc'] ?? '');
$change_date = safe($_POST['change_date'] ?? '');
$exemption_date = safe($_POST['exemption_date'] ?? '');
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

<h1>UPD REB FORM 4(R) 2024: PANEL ACTION FOR EXEMPTION</h1>

<p style="text-align:right;"><b>Date:</b> $letter_date</p>

<div class="header">
University of the Philippines Diliman<br>
<b>RESEARCH ETHICS BOARD</b><br>
Room 238, Natural Sciences Research Institute, Miranda Hall<br>
Quirino Ave. cor. P. Velasquez St., University of the Philippines Diliman, Quezon City, 1101<br>
Telephone: +63 2 8981-8500 local 3603; Email: reb.upd@up.edu.ph
</div>

<p>
<b>$pi_title $pi_name</b><br>
$pi_institution<br>
$pi_address
</p>

<p><b>Re:</b> $reb_code<br>
<b>Protocol Title:</b> $protocol_title</p>

<p>Dear $pi_title $pi_name,</p>

<p>
Please be informed that the UP Diliman Research Ethics Board (UPD REB) <b>$review_panel</b> received your request for a change in <b>$change_desc</b> dated <b>$change_date</b>.  
We certify that your protocol entitled, “<b>$protocol_title</b>” ($reb_code) is the same as the one registered in UPD REB with code <b>$reb_code</b> and was granted exemption by UPD REB last <b>$exemption_date</b>. 
</p>

<p>
We have reviewed the protocol, and we found that, as you have stated, the change in <b>$change_desc</b>. You may then subsequently apply the changes using the same UPD REB reference code.
</p>

<br><br>
<p><b>Sincerely,</b></p>
<p><b>$chair_name</b><br>
Chair, UPD REB $review_panel</p>

<div class="footer">
${reb_code} - Exemption - ${pi_name}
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
$dompdf->stream('UPD_REB_FORM_4R_PanelActionExemption.pdf', ['Attachment' => true]);
exit;
