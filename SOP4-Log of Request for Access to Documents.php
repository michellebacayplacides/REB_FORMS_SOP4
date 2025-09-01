<?php
require __DIR__ . '/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

function safe($str) { return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8'); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

// Helper for access check
function optionCheck($selected, $match) {
    return $selected === $match ? '✅' : '';
}

// Prepare rows (10 sets)
$rows = [];
for ($i = 1; $i <= 10; $i++) {
    $rows[$i] = [
        'title'      => safe($_POST["title_doc{$i}"] ?? ''),
        'date_req'   => safe($_POST["date_requested{$i}"] ?? ''),
        'recipient'  => safe($_POST["recipient{$i}"] ?? ''),
        'reason'     => safe($_POST["reason{$i}"] ?? ''),
        'membership' => safe($_POST["membership{$i}"] ?? ''),
        'initials'   => safe($_POST["initials{$i}"] ?? ''),
        'send_out'   => safe($_POST["send_out{$i}"] ?? ''),
        'expiration' => safe($_POST["expiration{$i}"] ?? ''),
        'access'     => $_POST["access_type{$i}"] ?? '', // radio: view or download
    ];
}

// Build table rows HTML
$tableRows = '';
foreach ($rows as $i => $r) {
    $view = optionCheck($r['access'], 'view');
    $download = optionCheck($r['access'], 'download');

    $tableRows .= "
        <tr>
            <td class='left'>{$r['title']}</td>
            <td>{$r['date_req']}</td>
            <td>{$view} View-Only</td>
            <td>{$download} Downloadable</td>
            <td>{$r['recipient']}</td>
            <td class='left'>{$r['reason']}</td>
            <td>{$r['membership']}</td>
            <td>{$r['initials']}</td>
            <td>{$r['send_out']}</td>
            <td>{$r['expiration']}</td>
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
            font-size: 12px;
        }
        td, th {
            border: 1px solid black;
            padding: 6px;
            text-align: center;
        }
        th {
            background-color: #eee;
        }
        .left { text-align: left; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">UPD REB FORM 4(H) 2024: LOG OF REQUEST FOR ACCESS OF DOCUMENTS</h2>
    <table>
        <tr>
            <th>Title of Document</th>
            <th>Date Requested</th>
            <th colspan="2">Type of Access Granted</th>
            <th>Name of Recipient</th>
            <th>Reason/s for the Request</th>
            <th>Type of Membership</th>
            <th>Initials of Technical Personnel</th>
            <th>Date of Send-out</th>
            <th>Date of Access Expiration (14 days)</th>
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
$dompdf->stream('UPD_REB_Form_4H.pdf', ['Attachment' => true]);
exit;
