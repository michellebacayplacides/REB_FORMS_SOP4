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
$documents_received = safe($_POST['documents_received'] ?? '');

// Recipient
$recipient_name = safe($_POST['recipient_name'] ?? '');
$recipient_signature = safe($_POST['recipient_signature'] ?? '');
$recipient_date = safe($_POST['recipient_date'] ?? '');

// Panel Secretary
$secretary_name = safe($_POST['secretary_name'] ?? '');
$secretary_signature = safe($_POST['secretary_signature'] ?? '');
$secretary_date = safe($_POST['secretary_date'] ?? '');

// Chair
$chair_name = safe($_POST['chair_name'] ?? '');
$chair_signature = safe($_POST['chair_signature'] ?? '');
$chair_date = safe($_POST['chair_date'] ?? '');

/* ---------- HTML Template ---------- */
$html = <<<HTML
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; font-size: 12px; line-height:1.5; }
    h1 { text-align:center; }
    table { width:100%; border-collapse:collapse; margin-top:20px; }
    td { border:1px solid black; padding:8px; vertical-align:top; }
    .header { background:black; color:white; text-align:center; font-weight:bold; }
</style>
</head>
<body>

<h1>UPD REB FORM 4(G) 2024: CONFIDENTIALITY AGREEMENT FOR NON-MEMBERS</h1>
<p style="text-align:right;"><b>Date:</b> $form_date</p>

<p>
I, ________________________________________________ as a non-member of the UPD REB, understand that the copy (ies) given to me by the UPD REB are confidential. 
I shall use the information only for the indicated purpose described by the UPD REB. I shall not duplicate, give, or distribute these documents to any person(s) without permission from the UPD REB. 
Upon signing this form, I agree to take reasonable measures and take full responsibility for keeping the information confidential. I understand that I only have fourteen (14) days of access to these documents and will be removed from access after the given period. 
Should I request continued access, I will sign a new Confidentiality Agreement Form, subject to the approval of the UPD REB Chair.
</p>

<p><b>I have received copies of the following UPD REB documents:</b></p>
<p><pre>$documents_received</pre></p>

<!-- Signatures -->
<table>
<tr><td colspan="2" class="header">SIGNATURES</td></tr>
<tr>
  <td>
    <b>RECIPIENT</b><br><br>
    <b>Name:</b> $recipient_name <br>
    <b>Signature:</b><br><img src="$recipient_signature" style="width:150px;height:40px;"><br>
    <b>Date:</b> $recipient_date
  </td>
  <td>
    <b>PANEL SECRETARY</b><br><br>
    <b>Name:</b> $secretary_name <br>
    <b>Signature:</b><br><img src="$secretary_signature" style="width:150px;height:40px;"><br>
    <b>Date:</b> $secretary_date
  </td>
</tr>
<tr>
  <td colspan="2">
    <b>CHAIR</b><br><br>
    <b>Name:</b> $chair_name <br>
    <b>Signature:</b><br><img src="$chair_signature" style="width:150px;height:40px;"><br>
    <b>Date:</b> $chair_date
  </td>
</tr>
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
$dompdf->stream('UPD_REB_FORM_4G_Confidentiality.pdf', ['Attachment' => true]);
exit;
