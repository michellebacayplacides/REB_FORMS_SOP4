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
// Header Info
$approval_date = safe($_POST['approval_date'] ?? '');
$review_panel = safe($_POST['review_panel'] ?? '');

// Study Protocol Information
$type_submission = safe($_POST['type_submission'] ?? '');
$reb_code = safe($_POST['reb_code'] ?? '');
$submission_date = safe($_POST['submission_date'] ?? '');
$protocol_title = safe($_POST['protocol_title'] ?? '');
$pi_name = safe($_POST['pi_name'] ?? '');
$type_review = safe($_POST['type_review'] ?? '');
$funding_agency = safe($_POST['funding_agency'] ?? '');

// Approval Details
$approval_date_doc = safe($_POST['approval_date_doc'] ?? '');
$expiry_clearance = safe($_POST['expiry_clearance'] ?? '');
$renewal_due = safe($_POST['renewal_due'] ?? '');
$frequency_review = safe($_POST['frequency_review'] ?? '');

// Panel Meeting Info
$approved_sites = safe($_POST['approved_sites'] ?? '');
$meeting_date = safe($_POST['meeting_date'] ?? '');
$quorum = safe($_POST['quorum'] ?? '');
$conflict_interest = safe($_POST['conflict_interest'] ?? '');
$members_attendance = safe($_POST['members_attendance'] ?? '');

// Action Taken
$action_taken = safe($_POST['action_taken'] ?? '');
$documents_approved = safe($_POST['documents_approved'] ?? '');
$technical_docs = safe($_POST['technical_docs'] ?? '');
$additional_docs = safe($_POST['additional_docs'] ?? '');

// Chair Signature
$chair_name = safe($_POST['chair_name'] ?? '');

/* ---------- HTML Template ---------- */
$html = <<<HTML
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; font-size: 11px; line-height:1.4; }
    h1 { text-align:center; }
    table { width:100%; border-collapse:collapse; margin-bottom:15px; }
    td { border:1px solid black; padding:6px; vertical-align:top; }
    .header { background:black; color:white; text-align:center; font-weight:bold; }
    .noborder td { border:none; }
</style>
</head>
<body>

<h1>UPD REB FORM 4(B) 2024: CERTIFICATION OF APPROVAL</h1>
<p style="text-align:right;"><b>Date:</b> $approval_date</p>

<h3 style="text-align:center;">CERTIFICATION OF APPROVAL</h3>
<p>
This certifies that the University of the Philippines Diliman Research Ethics Board (UPD REB) <b>$review_panel</b>, constituted and established in accordance with the requirements of the University, PHREB, CIOMS, WHO standards, the World Medical Association Declarations of Helsinki and Taipei, and the 2022 NEGRIHP, has approved the following study protocol and related documents:
</p>

<!-- Study Protocol Info -->
<table>
<tr><td colspan="2" class="header">STUDY PROTOCOL INFORMATION</td></tr>
<tr><td>Type of Submission</td><td>$type_submission</td></tr>
<tr><td>UPD REB Code</td><td>$reb_code</td></tr>
<tr><td>Submission Date</td><td>$submission_date</td></tr>
<tr><td>Study Protocol Title</td><td>$protocol_title</td></tr>
<tr><td>Principal Investigator</td><td>$pi_name</td></tr>
<tr><td>Type of Review</td><td>$type_review</td></tr>
<tr><td>Sponsor/Funding Agency</td><td>$funding_agency</td></tr>
</table>

<!-- Approval Details -->
<table>
<tr><td colspan="2" class="header">APPROVAL DETAILS</td></tr>
<tr><td>Approval Date</td><td>$approval_date_doc</td></tr>
<tr><td>Expiry of Ethical Clearance</td><td>$expiry_clearance</td></tr>
<tr><td>Due Date of Renewal (30 days before expiry)</td><td>$renewal_due</td></tr>
<tr><td>Frequency of Continuing Review</td><td>$frequency_review</td></tr>
</table>

<!-- Panel Meeting Info -->
<table>
<tr><td colspan="2" class="header">PANEL MEETING INFORMATION</td></tr>
<tr><td>Approved Site/s</td><td>$approved_sites</td></tr>
<tr><td>Date of Panel Meeting</td><td>$meeting_date</td></tr>
<tr><td>Quorum</td><td>$quorum</td></tr>
<tr><td>Conflict of Interest</td><td>$conflict_interest</td></tr>
<tr><td>Members in Attendance</td><td><pre>$members_attendance</pre></td></tr>
</table>

<!-- Action Taken -->
<table>
<tr><td colspan="2" class="header">ACTION TAKEN DURING PANEL MEETING</td></tr>
<tr><td colspan="2">$action_taken</td></tr>
</table>

<!-- Approved Documents -->
<table>
<tr><td colspan="2" class="header">DOCUMENTS APPROVED</td></tr>
<tr><td>Documents Approved by UPD REB</td><td><pre>$documents_approved</pre></td></tr>
<tr><td>Technical Documents Included in Review</td><td><pre>$technical_docs</pre></td></tr>
<tr><td>Additional Documents Approved by Other ERCs</td><td><pre>$additional_docs</pre></td></tr>
</table>

<!-- Responsibilities -->
<p><b>Responsibilities of Principal Investigator while study is in progress:</b></p>
<ul>
<li>Submit progress reports using UPD REB FORM 3(A) 2024: Continuing Review Application</li>
<li>Include protocol summary, participants accrued, withdrawals, complaints, interim findings, literature updates, amendments, and relevant reports</li>
<li>Report amendments using FORM 3(B) 2024</li>
<li>Report non-compliance using FORM 3(C) 2024</li>
<li>Report Reportable Negative Events using FORM 3(F) 2024</li>
<li>Notify queries and complaints using FORMS 3(G) and 3(H)</li>
<li>Submit Early Termination using FORM 3(D) 2024 or Final Report using FORM 3(E) 2024</li>
<li>Report any event with ethical significance</li>
</ul>

<br><br>
<p style="text-align:left;"><b>$chair_name</b><br>Chair, UPD REB $review_panel</p>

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
$dompdf->stream('UPD_REB_FORM_4B_Certification.pdf', ['Attachment' => true]);
exit;
