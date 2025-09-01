<?php
require __DIR__ . '/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

function safe($str) { return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8'); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

// Prepare rows (10 sets)
$rows = [];
for ($i = 1; $i <= 10; $i++) {
    $rows[$i] = [
        'submission_type' => safe($_POST["submission_type{$i}"] ?? ''),
        'date_received'   => safe($_POST["date_received{$i}"] ?? ''),
        'reb_code'        => safe($_POST["reb_code{$i}"] ?? ''),
        'protocol_title'  => safe($_POST["protocol_title{$i}"] ?? ''),
        'review_type'     => safe($_POST["review_type{$i}"] ?? ''),
        'pi_name'         => safe($_POST["pi_name{$i}"] ?? ''),
        'description'     => safe($_POST["description{$i}"] ?? ''),
        'review_panel'    => safe($_POST["review_panel{$i}"] ?? ''),
        'meeting_date'    => safe($_POST["meeting_date{$i}"] ?? ''),
        'remarks'         => safe($_POST["remarks{$i}"] ?? ''),
        'decision_date'   => safe($_POST["decision_date{$i}"] ?? ''),
        'issuance_date'   => safe($_POST["issuance_date{$i}"] ?? ''),
    ];
}

// Build table rows HTML
$tableRows = '';
foreach ($rows as $r) {
    $tableRows .= "
        <tr>
            <td>{$r['submission_type']}</td>
            <td>{$r['date_received']}</td>
            <td>{$r['reb_code']}</td>
            <td class='left'>{$r['protocol_title']}</td>
            <td>{$r['review_type']}</td>
            <td>{$r['pi_name']}</td>
            <td class='left'>{$r['description']}</td>
            <td>{$r['review_panel']}</td>
            <td>{$r['meeting_date']}</td>
            <td class='left'>{$r['remarks']}</td>
            <td>{$r['decision_date']}</td>
            <td>{$r['issuance_date']}</td>
        </tr>";
}

/* ------- build PDF file ------*/
$html = <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        table {
            border: 1px solid black;
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }
        td, th {
            border: 1px solid black;
            padding: 5px;
            text-align: center;
        }
        th {
            background-color: #eee;
        }
        .left { text-align: left; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">UPD REB FORM 4(I) 2024: SUBMISSIONS AND ISSUANCES LOG</h2>
    <table>
        <tr>
            <th>Type of Submission</th>
            <th>Date Received</th>
            <th>UPD REB Code</th>
            <th>Protocol Title</th>
            <th>Type of Review</th>
            <th>Name of PI</th>
            <th>Description of Submission</th>
            <th>Review Panel</th>
            <th>Meeting Date</th>
            <th>Remarks</th>
            <th>Date of Decision</th>
            <th>Date of Issuance</th>
        </tr>
        {$tableRows}
    </table>
</body>
</html>
HTML;

/* ---------- Render PDF ---------- */
$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();

if (ob_get_length()) { ob_end_clean(); }
$dompdf->stream('UPD_REB_Form_4I.pdf', ['Attachment' => true]);
exit;
