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
$reb_code = safe($_POST['reb_code'] ?? '');
$pi_name = safe($_POST['pi_name'] ?? '');
$review_panel = safe($_POST['review_panel'] ?? '');

// Submissions prior to approval
$review_checklist = safe($_POST['review_checklist'] ?? '');
$app_initial = safe($_POST['app_initial'] ?? '');
$study_protocol = safe($_POST['study_protocol'] ?? '');
$icf = safe($_POST['icf'] ?? '');
$brochure = safe($_POST['brochure'] ?? '');
$ack_letter = safe($_POST['ack_letter'] ?? '');
$notif_pi1 = safe($_POST['notif_pi1'] ?? '');
$notif_pi2 = safe($_POST['notif_pi2'] ?? '');
$approval_cert = safe($_POST['approval_cert'] ?? '');

// Resubmissions 1–4
for ($i = 1; $i <= 4; $i++) {
    ${"resub{$i}_letter"} = safe($_POST["resub{$i}_letter"] ?? '');
    ${"resub{$i}_form"}   = safe($_POST["resub{$i}_form"] ?? '');
    ${"resub{$i}_docs"}   = safe($_POST["resub{$i}_docs"] ?? '');
    ${"resub{$i}_pi1"}    = safe($_POST["resub{$i}_pi1"] ?? '');
    ${"resub{$i}_pi2"}    = safe($_POST["resub{$i}_pi2"] ?? '');
}

// Post-approval (example: 3 packages, can extend)
for ($i = 1; $i <= 3; $i++) {
    ${"post_package{$i}"} = safe($_POST["post_package{$i}"] ?? '');
    ${"post_pi1_{$i}"}    = safe($_POST["post_pi1_{$i}"] ?? '');
    ${"post_pi2_{$i}"}    = safe($_POST["post_pi2_{$i}"] ?? '');
    ${"post_forms{$i}"}   = safe($_POST["post_forms{$i}"] ?? '');
    ${"post_notice{$i}"}  = safe($_POST["post_notice{$i}"] ?? '');
}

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

<h1>UPD REB FORM 4(L) 2024: INDEX OF PROTOCOL FOLDER CONTENTS</h1>
<p style="text-align:right;"><b>Date:</b> $form_date</p>

<!-- Study Protocol Index -->
<table>
<tr><td colspan="2" class="header">STUDY PROTOCOL INDEX</td></tr>
<tr><td>UPD REB Code</td><td>$reb_code</td></tr>
<tr><td>Principal Investigator</td><td>$pi_name</td></tr>
<tr><td>Review Panel #</td><td>$review_panel</td></tr>
</table>

<!-- Submissions prior to approval -->
<table>
<tr><th colspan="2" class="header">SUBMISSIONS PRIOR TO UPD REB APPROVAL</th></tr>
<tr><td>Review Checklist</td><td>$review_checklist</td></tr>
<tr><td>Registration & Application Form (Initial)</td><td>$app_initial</td></tr>
<tr><td>Study Protocol</td><td>$study_protocol</td></tr>
<tr><td>Informed Consent Forms</td><td>$icf</td></tr>
<tr><td>Researcher’s Brochure</td><td>$brochure</td></tr>
<tr><td>Acknowledgment Letter to PI</td><td>$ack_letter</td></tr>
<tr><td>Notification to Primary Investigators</td><td>PI 1: $notif_pi1<br>PI 2: $notif_pi2</td></tr>
<tr><td>Certificate of Approval</td><td>$approval_cert</td></tr>
</table>
HTML;

/* ---------- Resubmission Blocks ---------- */
for ($i = 1; $i <= 4; $i++) {
    $html .= <<<HTML
    <table>
    <tr><th colspan="2" class="header">RESUBMISSION #$i</th></tr>
    <tr><td>Response Letter of Resubmission</td><td>${"resub{$i}_letter"}</td></tr>
    <tr><td>Registration & Application Form</td><td>${"resub{$i}_form"}</td></tr>
    <tr><td>Resubmitted Documents</td><td>${"resub{$i}_docs"}</td></tr>
    <tr><td>Notification to Primary Investigators</td>
        <td>PI 1: ${"resub{$i}_pi1"}<br>PI 2: ${"resub{$i}_pi2"}</td></tr>
    </table>
HTML;
}

/* ---------- Post-Approval Blocks ---------- */
for ($i = 1; $i <= 3; $i++) {
    $html .= <<<HTML
    <table>
    <tr><th colspan="2" class="header">SUBMISSIONS AFTER APPROVAL – PACKAGE #$i</th></tr>
    <tr><td>Package</td><td>${"post_package{$i}"}</td></tr>
    <tr><td>Notification to Primary Investigators</td>
        <td>PI 1: ${"post_pi1_{$i}"}<br>PI 2: ${"post_pi2_{$i}"}</td></tr>
    <tr><td>Forms</td><td>${"post_forms{$i}"}</td></tr>
    <tr><td>Notice of Panel Action</td><td>${"post_notice{$i}"}</td></tr>
    </table>
HTML;
}

$html .= "</body></html>";

/* ---------- Render PDF ---------- */
$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
if (ob_get_length()) { ob_end_clean(); }
$dompdf->stream('UPD_REB_FORM_4L_Index.pdf', ['Attachment' => true]);
exit;
