<?php
require __DIR__ . '/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

function safe($str) { return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8'); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

// Collect form data
$date_today      = safe($_POST['date_today'] ?? date('d/m/Y'));
$title           = safe($_POST['title'] ?? '');
$pi_name         = safe($_POST['pi_name'] ?? '');
$pi_surname      = safe($_POST['pi_surname'] ?? '');
$institution     = safe($_POST['institution'] ?? '');
$address         = safe($_POST['address'] ?? '');
$reb_code        = safe($_POST['reb_code'] ?? '');
$protocol_title  = safe($_POST['protocol_title'] ?? '');
$report_type     = safe($_POST['report_type'] ?? 'progress/final'); // choose progress/final
$review_panel    = safe($_POST['review_panel'] ?? '');
$reminder_no     = safe($_POST['reminder_no'] ?? '1'); // e.g., Reminder #1

// Build PDF content
$html = <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 12pt; line-height: 1.5; }
        .header { text-align: center; font-weight: bold; }
        .address { margin-top: 20px; }
        .content { margin-top: 20px; text-align: justify; }
    </style>
</head>
<body>
    <p style="text-align:right;">{$date_today}</p>

    <div class="header">
        University of the Philippines Diliman <br>
        RESEARCH ETHICS BOARD <br>
        Room 238, Natural Sciences Research Institute, Miranda Hall <br>
        Quirino Ave. cor. P. Velasquez St., University of the Philippines Diliman, Quezon City, 1101 <br>
        Telephone: +63 2 8981-8500 local 3603; Email: reb.upd@up.edu.ph
    </div>

    <div class="address">
        {$title} {$pi_name} {$pi_surname} <br>
        Principal Investigator <br>
        {$institution} <br>
        {$address}
    </div>

    <p><b>Re: {$reb_code}</b><br>{$protocol_title}</p>

    <p>Dear {$title} {$pi_surname},</p>

    <div class="content">
        We wish to remind you that the <b>{$report_type} report</b> for the study protocol <b>{$protocol_title} ({$reb_code})</b> 
        is due on/had been due <i>every six months from the date of approval</i>. Based on the records of the UP Diliman Research Ethics Board (UPD REB) 
        <b>Review Panel {$review_panel}</b>, there has been no communication regarding the progress of this study, which is still in our active file and has an active ethical clearance. 

        If the study has been concluded or terminated, kindly fill out a Final Report Form [UPD REB FORM 3(E) 2024]; 
        or if still ongoing, a Continuing Review Form [UPD REB FORM 3(A) 2024]. 
        Study protocol noncompliance (deviation/violation) should also be reported, whether minor or major, at the soonest possible time, up to six (6) months after the event, 
        using the applicable form [UPD REB FORM 3(D) 2024 Noncompliance (Deviation/Violation) Report]. 
        Forms may be downloaded from the UPD REB website: <a href="https://bit.ly/updreb">https://bit.ly/updreb</a>.
    </div>

    <div class="content">
        Kindly submit the relevant report/form within thirty (30) days prior to the expiration of the ethical clearance 
        to cover the period from the date of approval to 30 days before expiration. 
        If no submission is received within the indicated grace period, the board will be constrained to implement standard procedures 
        for noncompliance with reportorial requirements. This may result in a recommendation for withdrawal of ethical clearance, 
        and the study file subsequently inactivated and archived.
    </div>

    <div class="content">
        Should you have any questions or clarifications regarding the abovementioned recommendations, 
        please contact us at (02) 8981 8500 local 3603 or reb.upd@up.edu.ph.
    </div>

    <div class="content">
        The UPD REB <b>Review Panel {$review_panel}</b> looks forward to your immediate response and action. <br><br>
        This is a UPD REB personnel-generated notification and does not need a signatory.
    </div>

    <p>Thank you.</p>

    <p style="text-align:right;">
        {$reb_code} Reminder {$reminder_no} {$pi_surname}
    </p>
</body>
</html>
HTML;

// Render PDF
$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

if (ob_get_length()) { ob_end_clean(); }
$dompdf->stream("UPD_REB_Form_4J_Reminder.pdf", ["Attachment" => true]);
exit;
