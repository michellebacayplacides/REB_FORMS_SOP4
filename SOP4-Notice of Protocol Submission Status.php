<?php

require __DIR__ . '/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

function safe($str) { return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8'); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

/* Capture POST inputs */
$date_today = safe($_POST['date_today'] ?? '');
$recipient_name = safe($_POST['recipient_name'] ?? '');
$recipient_affiliation = safe($_POST['recipient_affiliation'] ?? '');
$recipient_address = safe($_POST['recipient_address'] ?? '');
$pi_title_lastname = safe($_POST['pi_title_lastname'] ?? '');
$study_title = safe($_POST['study_title'] ?? '');
$expected_date = safe($_POST['expected_date'] ?? '');
$chair_name = safe($_POST['chair_name'] ?? '');
$panel_number = safe($_POST['panel_number'] ?? '');
$reb_code = safe($_POST['reb_code'] ?? '');
$pi_surname = safe($_POST['pi_surname'] ?? '');

/* HTML Template styled as official letter */
$html = <<<HTML
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; line-height: 1.6; margin: 50px; }
        h1 { text-align: center; font-size: 14px; margin-bottom: 2px; }
        .sub-header { text-align: center; font-size: 12px; margin-top: 0; }
        .address { text-align: center; font-size: 11px; margin-bottom: 20px; }
        .date { margin-bottom: 25px; }
        .recipient { margin-bottom: 25px; }
        .body { margin-bottom: 40px; }
        .closing { margin-top: 40px; }
        .footer { position: fixed; bottom: 30px; font-size: 10px; text-align: center; width: 100%; }
    </style>
</head>
<body>
    <h1>University of the Philippines Diliman</h1>
    <h1>RESEARCH ETHICS BOARD</h1>
    <div class="address">
        Room 238, Natural Sciences Research Institute, Miranda Hall<br>
        Quirino Ave. cor. P. Velasquez St., University of the Philippines Diliman, Quezon City, 1101<br>
        Telephone: +63 2 8981-8500 local 3603; Email: reb.upd@up.edu.ph
    </div>

    <div class="date">$date_today</div>

    <div class="recipient">
        $recipient_name <br>
        $recipient_affiliation <br>
        $recipient_address
    </div>

    <h2 style="text-align:center; text-decoration:underline;">NOTICE OF PROTOCOL SUBMISSION STATUS</h2>

    <div class="body">
        Dear $pi_title_lastname,<br><br>
        This is to inform you that your Study Protocol submission entitled <b>“$study_title”</b> is currently undergoing ethical review. 
        We aim to send the UPD REB Panel Action by <b>$expected_date</b>.
    </div>

    <div class="closing">
        <b>$chair_name</b><br>
        Chair, UPD REB $panel_number
    </div>

    <div class="footer">
        $reb_code — Notice of Protocol Submission Status — $pi_surname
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
$dompdf->stream('UPD_REB_Notice_Submission_Status.pdf', ['Attachment' => true]);
exit;
