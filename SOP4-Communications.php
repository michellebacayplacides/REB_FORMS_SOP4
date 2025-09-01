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
$log_date = safe($_POST['log_date'] ?? '');

// Rows (array of communications entries)
$rows = $_POST['rows'] ?? []; 
// Each row expected as assoc array: [date_received, received_by, source, description, action_taken, date_released, released_by, remarks]

/* ---------- HTML Template ---------- */
$html = <<<HTML
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; font-size: 11px; line-height:1.5; }
    h1 { text-align:center; }
    table { width:100%; border-collapse:collapse; margin-top:15px; }
    th, td { border:1px solid black; padding:6px; vertical-align:top; font-size:10px; }
    th { background:black; color:white; text-align:center; }
</style>
</head>
<body>

<h1>UPD REB FORM 4(S) 2024: COMMUNICATIONS LOG</h1>
<p><b>Date:</b> $log_date</p>

<table>
<thead>
<tr>
    <th>Date Received (Incoming)</th>
    <th>Received By (Incoming)</th>
    <th>Source / Contact Address</th>
    <th>Description / Nature of Communication</th>
    <th>Date & Action Taken</th>
    <th>Date Released (Outgoing)</th>
    <th>Released By (Outgoing)</th>
    <th>Remarks / Status</th>
</tr>
</thead>
<tbody>
HTML;

/* ---------- Table Rows ---------- */
if (!empty($rows) && is_array($rows)) {
    foreach ($rows as $row) {
        $date_received = safe($row['date_received'] ?? '');
        $received_by   = safe($row['received_by'] ?? '');
        $source        = safe($row['source'] ?? '');
        $description   = safe($row['description'] ?? '');
        $action_taken  = safe($row['action_taken'] ?? '');
        $date_released = safe($row['date_released'] ?? '');
        $released_by   = safe($row['released_by'] ?? '');
        $remarks       = safe($row['remarks'] ?? '');

        $html .= "<tr>
            <td>$date_received</td>
            <td>$received_by</td>
            <td>$source</td>
            <td>$description</td>
            <td>$action_taken</td>
            <td>$date_released</td>
            <td>$released_by</td>
            <td>$remarks</td>
        </tr>";
    }
} else {
    // Empty row placeholder
    $html .= "<tr><td colspan='8' style='text-align:center;'>No communications logged</td></tr>";
}

$html .= <<<HTML
</tbody>
</table>

</body>
</html>
HTML;

/* ---------- Render PDF ---------- */
$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape'); // wide table → landscape
$dompdf->render();
if (ob_get_length()) { ob_end_clean(); }
$dompdf->stream('UPD_REB_FORM_4S_CommunicationsLog.pdf', ['Attachment' => true]);
exit;
