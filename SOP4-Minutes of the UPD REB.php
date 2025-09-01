<?php
require __DIR__ . '/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

/* ---------- Helpers ---------- */
function safe($str) { return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8'); }
function imgTag($src) {
    $src = trim($src ?? '');
    if ($src === '') return '';
    return "<img src=\"{$src}\" style=\"height:40px;\">";
}
function post($key) { return safe($_POST[$key] ?? ''); }

/* ---------- Enforce POST ---------- */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

/* ---------- Header / Meeting meta ---------- */
$doc_date           = post('doc_date');               // 31/07/2024 (top small date if you want)
$review_panel       = post('review_panel');           // UPD REB <Review Panel #>
$ordinal_meeting    = post('ordinal_meeting');        // e.g., "2nd"
$meeting_type       = post('meeting_type') ?: 'REGULAR MEETING';
$meeting_datetime   = post('meeting_datetime');       // "<dd month yyyy>, Venue, Time"

/* ---------- Attendance ---------- */
$att_present        = post('att_present');            // multi-line names/roles
$att_absent         = post('att_absent');
$att_others         = post('att_others');             // technical personnel

/* ---------- Call to order / Quorum ---------- */
$chair_fullname     = post('chair_fullname');         // Title, First Name, Surname
$call_to_order_time = post('call_to_order_time');
$quorum_total       = post('quorum_total');
$quorum_noninst     = post('quorum_noninst');
$quorum_nonsci      = post('quorum_nonsci');
$panel_secretary    = post('panel_secretary');        // Title, Name, Surname

/* ---------- Agenda, COI, Minutes, Business Arising ---------- */
$agenda_notes       = post('agenda_notes');
$coi_disclosures    = post('coi_disclosures');        // list who inhibited and why
$last_minutes_notes = post('last_minutes_notes');     // reading & approval notes
$biz_corrections    = post('biz_corrections');        // Corrections in the Minutes
$biz_reb_action     = post('biz_reb_action');         // Matters requiring UPD REB Panel Action

/* ========== STUDY PROTOCOL REVIEW — FULL REVIEW ========== */
/* ----- Initial Review ----- */
$fr_init_count                  = post('fr_init_count') ?: 'NONE OR #';
$fr_init_code                   = post('fr_init_code');
$fr_init_title                  = post('fr_init_title');
$fr_init_pi                     = post('fr_init_pi');
$fr_init_submission_date        = post('fr_init_submission_date');  // dd/mm/yyyy
$fr_init_type_of_submission     = post('fr_init_type_of_submission');
$fr_init_classification         = post('fr_init_classification');
$fr_init_expertise_presence     = post('fr_init_expertise_presence'); // e.g., "Economist - Y; Biologist - N"
$fr_init_primary_reviewers      = post('fr_init_primary_reviewers');
$fr_init_funding_agency         = post('fr_init_funding_agency');
$fr_init_technical_review       = post('fr_init_technical_review');
$fr_init_study_site             = post('fr_init_study_site');
$fr_init_quorum_status          = post('fr_init_quorum_status');
$fr_init_conflict_of_interest   = post('fr_init_conflict_of_interest');

/* Assessments (Scientific, Ethical, ICF) */
$fr_init_scientific_assess      = post('fr_init_scientific_assess'); // Social value, objectives, lit review, design, sampling, criteria, data/specimen, stats, PI quals, site, instrument validation, duration
$fr_init_ethical_assess         = post('fr_init_ethical_assess');    // COI & transparency, privacy/confidentiality & DPP, vulnerability, risks/safety, benefits, compensation, community, dissemination/data sharing, collaboration/TOR
$fr_init_icf_assess             = post('fr_init_icf_assess');        // process, recruitment, ICF (including translations)

$fr_init_conclusion_reco        = post('fr_init_conclusion_reco');
$fr_init_action_taken           = post('fr_init_action_taken');
$fr_init_decision               = post('fr_init_decision');           // Approve (date of continuing review), Major/Minor Modification, Disapprove, Deferred
$fr_init_approval_expiry        = post('fr_init_approval_expiry');
$fr_init_freq_cont_review       = post('fr_init_freq_cont_review');
$fr_init_reasons                = post('fr_init_reasons');

/* ----- Resubmissions / Modifications ----- */
$fr_re_count                    = post('fr_re_count') ?: 'NONE OR #';
$fr_re_code                     = post('fr_re_code');
$fr_re_title                    = post('fr_re_title');
$fr_re_pi                       = post('fr_re_pi');
$fr_re_submission_date          = post('fr_re_submission_date');
$fr_re_type_of_submission       = post('fr_re_type_of_submission');
$fr_re_classification           = post('fr_re_classification');
$fr_re_expertise_presence       = post('fr_re_expertise_presence');
$fr_re_primary_reviewers        = post('fr_re_primary_reviewers');
$fr_re_funding_agency           = post('fr_re_funding_agency');
$fr_re_technical_review         = post('fr_re_technical_review');
$fr_re_study_site               = post('fr_re_study_site');
$fr_re_quorum_status            = post('fr_re_quorum_status');
$fr_re_conflict_of_interest     = post('fr_re_conflict_of_interest');
$fr_re_assessment_pi_response   = post('fr_re_assessment_pi_response');
$fr_re_conclusion_reco          = post('fr_re_conclusion_reco');
$fr_re_action_taken             = post('fr_re_action_taken');
$fr_re_decision                 = post('fr_re_decision');
$fr_re_approval_expiry          = post('fr_re_approval_expiry');
$fr_re_freq_cont_review         = post('fr_re_freq_cont_review');
$fr_re_reasons                  = post('fr_re_reasons');

/* ========== CONTINUING REVIEW APPLICATIONS ========== */
$cra_count                      = post('cra_count') ?: 'NONE OR #';
$cra_code                       = post('cra_code');
$cra_title                      = post('cra_title');
$cra_pi                         = post('cra_pi');
$cra_initial_approval           = post('cra_initial_approval');
$cra_last_cr_date               = post('cra_last_cr_date');
$cra_latest_protocol            = post('cra_latest_protocol');      // "Version # dd/mm/yyyy"
$cra_latest_icf                 = post('cra_latest_icf');           // "Version # dd/mm/yyyy"
$cra_amendment_submission       = post('cra_amendment_submission');
$cra_type_of_submission         = post('cra_type_of_submission');
$cra_submission_date            = post('cra_submission_date');
$cra_classification             = post('cra_classification');
$cra_expertise_presence         = post('cra_expertise_presence');
$cra_primary_reviewers          = post('cra_primary_reviewers');
$cra_funding_agency             = post('cra_funding_agency');
$cra_technical_review           = post('cra_technical_review');
$cra_quorum_status              = post('cra_quorum_status');
$cra_conflict_of_interest       = post('cra_conflict_of_interest');

$cra_assess_progress            = post('cra_assess_progress');      // protocol conduct, changes in population/ICF, new info, investigational additions, personnel/sites changes, others
$cra_assess_protection          = post('cra_assess_protection');    // privacy/confidentiality updates, unexpected events, withdrawals, COI changes, biobank, site visits
$cra_assess_risk_benefit        = post('cra_assess_risk_benefit');

$cra_conclusion_reco            = post('cra_conclusion_reco');
$cra_action_taken               = post('cra_action_taken');
$cra_decision                   = post('cra_decision');             // Approve / Request info / Recommend further action / Deferred
$cra_reasons                    = post('cra_reasons');

/* ========== STUDY PROTOCOL AMENDMENT APPLICATIONS ========== */
$spa_count                      = post('spa_count') ?: 'NONE OR #';
$spa_code                       = post('spa_code');
$spa_title                      = post('spa_title');
$spa_pi                         = post('spa_pi');
$spa_initial_approval           = post('spa_initial_approval');
$spa_last_cr_date               = post('spa_last_cr_date');
$spa_latest_protocol            = post('spa_latest_protocol');
$spa_latest_icf                 = post('spa_latest_icf');
$spa_amendment_submission       = post('spa_amendment_submission');
$spa_classification             = post('spa_classification');
$spa_expertise_presence         = post('spa_expertise_presence');
$spa_primary_reviewers          = post('spa_primary_reviewers');
$spa_funding_agency             = post('spa_funding_agency');
$spa_technical_review           = post('spa_technical_review');
$spa_quorum_status              = post('spa_quorum_status');
$spa_conflict_of_interest       = post('spa_conflict_of_interest');
$spa_assess_effects             = post('spa_assess_effects');       // feasibility, safety/well-being, overall risk-benefit
$spa_conclusion_reco            = post('spa_conclusion_reco');
$spa_action_taken               = post('spa_action_taken');
$spa_decision                   = post('spa_decision');             // Approve / Minor / Major modification / Disapprove / Deferred
$spa_reasons                    = post('spa_reasons');

/* ========== NONCOMPLIANCE (Deviation/Violation) REPORTS ========== */
$nc_count                       = post('nc_count') ?: 'NONE OR #';
$nc_code                        = post('nc_code');
$nc_title                       = post('nc_title');
$nc_pi                          = post('nc_pi');
$nc_initial_approval            = post('nc_initial_approval');
$nc_last_cr_date                = post('nc_last_cr_date');
$nc_latest_protocol             = post('nc_latest_protocol');
$nc_latest_icf                  = post('nc_latest_icf');
$nc_type_of_submission          = post('nc_type_of_submission');
$nc_submission_date             = post('nc_submission_date');
$nc_classification              = post('nc_classification');
$nc_expertise_presence          = post('nc_expertise_presence');
$nc_primary_reviewers           = post('nc_primary_reviewers');
$nc_funding_agency              = post('nc_funding_agency');
$nc_technical_review            = post('nc_technical_review');

/* up to three reports (you can add more by cloning pattern) */
$nc_report1                     = post('nc_report1');
$nc_corrective1                 = post('nc_corrective1');
$nc_report2                     = post('nc_report2');
$nc_corrective2                 = post('nc_corrective2');
$nc_report3                     = post('nc_report3');
$nc_corrective3                 = post('nc_corrective3');

$nc_quorum_status               = post('nc_quorum_status');
$nc_conflict_of_interest        = post('nc_conflict_of_interest');

$nc_assessment                  = post('nc_assessment');            // description, nature, preventive/corrective action, sponsor corrective, overall assessment
$nc_conclusion_reco             = post('nc_conclusion_reco');
$nc_action_taken                = post('nc_action_taken');
$nc_decision                    = post('nc_decision');              // No further action / Request info / Recommend further action / Deferred
$nc_reasons                     = post('nc_reasons');

/* ========== EARLY STUDY TERMINATION REPORTS ========== */
$est_count                      = post('est_count') ?: 'NONE OR #';
$est_code                       = post('est_code');
$est_title                      = post('est_title');
$est_pi                         = post('est_pi');
$est_initial_approval           = post('est_initial_approval');
$est_last_cr_date               = post('est_last_cr_date');
$est_latest_protocol            = post('est_latest_protocol');
$est_latest_icf                 = post('est_latest_icf');
$est_type_of_submission         = post('est_type_of_submission');
$est_submission_date            = post('est_submission_date');
$est_classification             = post('est_classification');
$est_expertise_presence         = post('est_expertise_presence');
$est_primary_reviewers          = post('est_primary_reviewers');
$est_funding_agency             = post('est_funding_agency');
$est_technical_review           = post('est_technical_review');
$est_quorum_status              = post('est_quorum_status');
$est_conflict_of_interest       = post('est_conflict_of_interest');

$est_assessment                 = post('est_assessment');           // current participants affected, summary results, reason for termination, comprehensive evaluation
$est_conclusion_reco            = post('est_conclusion_reco');
$est_action_taken               = post('est_action_taken');
$est_decision                   = post('est_decision');             // Approve / Request info / Recommend further action / Deferred
$est_reasons                    = post('est_reasons');

/* ========== APPEALS FOR RECONSIDERATION ========== */
$app_count                      = post('app_count') ?: 'NONE OR #';
$app_code                       = post('app_code');
$app_title                      = post('app_title');
$app_pi                         = post('app_pi');
$app_initial_approval           = post('app_initial_approval');
$app_last_cr_date               = post('app_last_cr_date');
$app_latest_protocol            = post('app_latest_protocol');
$app_latest_icf                 = post('app_latest_icf');
$app_type_of_submission         = post('app_type_of_submission');
$app_submission_date            = post('app_submission_date');
$app_classification             = post('app_classification');
$app_expertise_presence         = post('app_expertise_presence');
$app_primary_reviewers          = post('app_primary_reviewers');
$app_funding_agency             = post('app_funding_agency');
$app_technical_review           = post('app_technical_review');
$app_quorum_status              = post('app_quorum_status');
$app_conflict_of_interest       = post('app_conflict_of_interest');

$app_assessment                 = post('app_assessment');           // participants affected, summary to date, reasons, overall assessment
$app_conclusion_reco            = post('app_conclusion_reco');
$app_action_taken               = post('app_action_taken');
$app_decision                   = post('app_decision');             // Approve / Request info / Recommend further action / Deferred
$app_reasons                    = post('app_reasons');

/* ========== COMPLAINTS (within Minutes) ========== */
$comp_count                     = post('comp_count') ?: 'NONE OR #';
$comp_code                      = post('comp_code');
$comp_title                     = post('comp_title');
$comp_pi                        = post('comp_pi');
$comp_initial_approval          = post('comp_initial_approval');
$comp_last_cr_date              = post('comp_last_cr_date');
$comp_latest_protocol           = post('comp_latest_protocol');
$comp_latest_icf                = post('comp_latest_icf');
$comp_type_of_submission        = post('comp_type_of_submission');
$comp_submission_date           = post('comp_submission_date');
$comp_classification            = post('comp_classification');
$comp_expertise_presence        = post('comp_expertise_presence');
$comp_primary_reviewers         = post('comp_primary_reviewers');
$comp_funding_agency            = post('comp_funding_agency');
$comp_technical_review          = post('comp_technical_review');
$comp_quorum_status             = post('comp_quorum_status');

/* Query / Notification / Complaint assessments */
$comp_assess_query              = post('comp_assess_query');
$comp_action_query              = post('comp_action_query');
$comp_decision_query            = post('comp_decision_query');
$comp_reasons_query             = post('comp_reasons_query');

$comp_assess_notification       = post('comp_assess_notification');
$comp_action_notification       = post('comp_action_notification');
$comp_decision_notification     = post('comp_decision_notification');
$comp_reasons_notification      = post('comp_reasons_notification');

$comp_assess_complaint          = post('comp_assess_complaint');
$comp_action_complaint          = post('comp_action_complaint');
$comp_decision_complaint        = post('comp_decision_complaint');
$comp_reasons_complaint         = post('comp_reasons_complaint');

/* ========== REPORT: EXEMPTED FROM ETHICAL REVIEW ========== */
/* Protocols Exempted */
$exempt_count                   = post('exempt_count') ?: 'NONE OR #';
$exempt_code                    = post('exempt_code');
$exempt_submission_date         = post('exempt_submission_date');
$exempt_title                   = post('exempt_title');
$exempt_pi                      = post('exempt_pi');
$exempt_type_of_submission      = post('exempt_type_of_submission');
$exempt_primary_reviewers       = post('exempt_primary_reviewers');
$exempt_technical_review        = post('exempt_technical_review');
$exempt_funding_agency          = post('exempt_funding_agency');
$exempt_date_of_action          = post('exempt_date_of_action');

/* Changes/Revisions in Exempted */
$exempt_change_count            = post('exempt_change_count') ?: 'NONE OR #';
$exempt_change_code             = post('exempt_change_code');
$exempt_change_submission_date  = post('exempt_change_submission_date');
$exempt_change_title            = post('exempt_change_title');
$exempt_change_pi               = post('exempt_change_pi');
$exempt_change_type             = post('exempt_change_type');
$exempt_change_primary          = post('exempt_change_primary');
$exempt_change_tech             = post('exempt_change_tech');
$exempt_change_funding          = post('exempt_change_funding');
$exempt_change_action_date      = post('exempt_change_action_date');

/* ========== REPORT: EXPEDITED REVIEW & FULL BOARD MODS EXPEDITED BY CHAIR ========== */
/* Initial Review */
$exp_init_count                 = post('exp_init_count') ?: 'NONE OR #';
$exp_init_code                  = post('exp_init_code');
$exp_init_submission_date       = post('exp_init_submission_date');
$exp_init_title                 = post('exp_init_title');
$exp_init_pi                    = post('exp_init_pi');
$exp_init_type_of_review        = post('exp_init_type_of_review');
$exp_init_primary_reviewers     = post('exp_init_primary_reviewers');
$exp_init_technical_review      = post('exp_init_technical_review');
$exp_init_funding_agency        = post('exp_init_funding_agency');
$exp_init_decision              = post('exp_init_decision');
$exp_init_action_date           = post('exp_init_action_date');

/* Resubmissions / Modifications */
$exp_re_count                   = post('exp_re_count') ?: 'NONE OR #';
$exp_re_code                    = post('exp_re_code');
$exp_re_resub_date              = post('exp_re_resub_date');
$exp_re_initial_date            = post('exp_re_initial_date');
$exp_re_title                   = post('exp_re_title');
$exp_re_pi                      = post('exp_re_pi');
$exp_re_type_of_review          = post('exp_re_type_of_review');
$exp_re_primary_reviewers       = post('exp_re_primary_reviewers');
$exp_re_technical_review        = post('exp_re_technical_review');
$exp_re_funding_agency          = post('exp_re_funding_agency');
$exp_re_decision                = post('exp_re_decision');
$exp_re_action_date             = post('exp_re_action_date');

/* Continuing Review */
$exp_cr_count                   = post('exp_cr_count') ?: 'NONE OR #';
$exp_cr_code                    = post('exp_cr_code');
$exp_cr_initial_approval        = post('exp_cr_initial_approval');
$exp_cr_last_cr_date            = post('exp_cr_last_cr_date');
$exp_cr_latest_protocol         = post('exp_cr_latest_protocol');
$exp_cr_latest_icf              = post('exp_cr_latest_icf');
$exp_cr_report_date             = post('exp_cr_report_date');
$exp_cr_title                   = post('exp_cr_title');
$exp_cr_pi                      = post('exp_cr_pi');
$exp_cr_type_of_review          = post('exp_cr_type_of_review');
$exp_cr_primary_reviewers       = post('exp_cr_primary_reviewers');
$exp_cr_technical_review        = post('exp_cr_technical_review');
$exp_cr_funding_agency          = post('exp_cr_funding_agency');
$exp_cr_remarks                 = post('exp_cr_remarks');
$exp_cr_decision                = post('exp_cr_decision');
$exp_cr_action_date             = post('exp_cr_action_date');

/* Study Protocol Amendments */
$exp_spa_count                  = post('exp_spa_count') ?: 'NONE OR #';
$exp_spa_code                   = post('exp_spa_code');
$exp_spa_initial_approval       = post('exp_spa_initial_approval');
$exp_spa_last_cr_date           = post('exp_spa_last_cr_date');
$exp_spa_latest_protocol        = post('exp_spa_latest_protocol');
$exp_spa_latest_icf             = post('exp_spa_latest_icf');
$exp_spa_report_date            = post('exp_spa_report_date');
$exp_spa_title                  = post('exp_spa_title');
$exp_spa_pi                     = post('exp_spa_pi');
$exp_spa_type_of_review         = post('exp_spa_type_of_review');
$exp_spa_primary_reviewers      = post('exp_spa_primary_reviewers');
$exp_spa_technical_review       = post('exp_spa_technical_review');
$exp_spa_funding_agency         = post('exp_spa_funding_agency');
$exp_spa_remarks                = post('exp_spa_remarks');
$exp_spa_decision               = post('exp_spa_decision'); // Approval / Minor / Major / Disapprove / Deferred
$exp_spa_action_date            = post('exp_spa_action_date');

/* Early Study Termination */
$exp_est_count                  = post('exp_est_count') ?: 'NONE OR #';
$exp_est_code                   = post('exp_est_code');
$exp_est_initial_approval       = post('exp_est_initial_approval');
$exp_est_last_cr_date           = post('exp_est_last_cr_date');
$exp_est_latest_protocol        = post('exp_est_latest_protocol');
$exp_est_latest_icf             = post('exp_est_latest_icf');
$exp_est_report_date            = post('exp_est_report_date');
$exp_est_title                  = post('exp_est_title');
$exp_est_pi                     = post('exp_est_pi');
$exp_est_type_of_review         = post('exp_est_type_of_review');
$exp_est_primary_reviewers      = post('exp_est_primary_reviewers');
$exp_est_technical_review       = post('exp_est_technical_review');
$exp_est_funding_agency         = post('exp_est_funding_agency');
$exp_est_remarks                = post('exp_est_remarks');
$exp_est_decision               = post('exp_est_decision');
$exp_est_action_date            = post('exp_est_action_date');

/* Final Reports */
$exp_final_count                = post('exp_final_count') ?: 'NONE OR #';
$exp_final_code                 = post('exp_final_code');
$exp_final_initial_approval     = post('exp_final_initial_approval');
$exp_final_last_cr_date         = post('exp_final_last_cr_date');
$exp_final_latest_protocol      = post('exp_final_latest_protocol');
$exp_final_latest_icf           = post('exp_final_latest_icf');
$exp_final_report_date          = post('exp_final_report_date');
$exp_final_title                = post('exp_final_title');
$exp_final_pi                   = post('exp_final_pi');
$exp_final_type_of_review       = post('exp_final_type_of_review');
$exp_final_primary_reviewers    = post('exp_final_primary_reviewers');
$exp_final_technical_review     = post('exp_final_technical_review');
$exp_final_funding_agency       = post('exp_final_funding_agency');
$exp_final_remarks              = post('exp_final_remarks');
$exp_final_decision             = post('exp_final_decision');
$exp_final_action_date          = post('exp_final_action_date');

/* Reportable Negative Events (RNE) */
$exp_rne_count                  = post('exp_rne_count') ?: 'NONE OR #';
$exp_rne_code                   = post('exp_rne_code');
$exp_rne_initial_approval       = post('exp_rne_initial_approval');
$exp_rne_last_cr_date           = post('exp_rne_last_cr_date');
$exp_rne_latest_protocol        = post('exp_rne_latest_protocol');
$exp_rne_latest_icf             = post('exp_rne_latest_icf');
$exp_rne_report_date            = post('exp_rne_report_date');
$exp_rne_title                  = post('exp_rne_title');
$exp_rne_pi                     = post('exp_rne_pi');
$exp_rne_type_of_review         = post('exp_rne_type_of_review');
$exp_rne_primary_reviewers      = post('exp_rne_primary_reviewers');
$exp_rne_technical_review       = post('exp_rne_technical_review');
$exp_rne_funding_agency         = post('exp_rne_funding_agency');
$exp_rne_remarks                = post('exp_rne_remarks');
$exp_rne_decision               = post('exp_rne_decision');
$exp_rne_action_date            = post('exp_rne_action_date');

/* Queries & Notifications */
$exp_qn_code                    = post('exp_qn_code');
$exp_qn_initial_approval        = post('exp_qn_initial_approval');
$exp_qn_last_cr_date            = post('exp_qn_last_cr_date');
$exp_qn_latest_protocol         = post('exp_qn_latest_protocol');
$exp_qn_latest_icf              = post('exp_qn_latest_icf');
$exp_qn_report_date             = post('exp_qn_report_date');
$exp_qn_title                   = post('exp_qn_title');
$exp_qn_pi                      = post('exp_qn_pi');
$exp_qn_type_of_review          = post('exp_qn_type_of_review');
$exp_qn_primary_reviewers       = post('exp_qn_primary_reviewers');
$exp_qn_technical_review        = post('exp_qn_technical_review');
$exp_qn_funding_agency          = post('exp_qn_funding_agency');
$exp_qn_remarks                 = post('exp_qn_remarks');
$exp_qn_decision                = post('exp_qn_decision');
$exp_qn_action_date             = post('exp_qn_action_date');

/* Complaints (expedited report section) */
$exp_comp_code                  = post('exp_comp_code');
$exp_comp_initial_approval      = post('exp_comp_initial_approval');
$exp_comp_last_cr_date          = post('exp_comp_last_cr_date');
$exp_comp_latest_protocol       = post('exp_comp_latest_protocol');
$exp_comp_latest_icf            = post('exp_comp_latest_icf');
$exp_comp_report_date           = post('exp_comp_report_date');
$exp_comp_title                 = post('exp_comp_title');
$exp_comp_pi                    = post('exp_comp_pi');
$exp_comp_type_of_review        = post('exp_comp_type_of_review');
$exp_comp_primary_reviewers     = post('exp_comp_primary_reviewers');
$exp_comp_technical_review      = post('exp_comp_technical_review');
$exp_comp_funding_agency        = post('exp_comp_funding_agency');
$exp_comp_remarks               = post('exp_comp_remarks');
$exp_comp_decision              = post('exp_comp_decision');
$exp_comp_action_date           = post('exp_comp_action_date');

/* ========== Closing / Signatures ========== */
$inactive_protocols             = post('inactive_protocols');
$other_matters                  = post('other_matters');
$adjourn_time                   = post('adjourn_time');

$prepared_by_name               = post('prepared_by_name');     // Title, Name, Surname
$prepared_by_sign               = imgTag($_POST['prepared_by_sign'] ?? '');
$prepared_by_date               = post('prepared_by_date');

$checked_by_name                = post('checked_by_name');
$checked_by_sign                = imgTag($_POST['checked_by_sign'] ?? '');
$checked_by_date                = post('checked_by_date');

$approved_by_name               = post('approved_by_name');
$approved_by_sign               = imgTag($_POST['approved_by_sign'] ?? '');
$approved_by_date               = post('approved_by_date');

/* ---------- HTML Template ---------- */
$html = <<<HTML
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    @page { margin: 36px; }
    body { font-family: Arial, Helvetica, sans-serif; font-size: 11px; }
    h1 { text-align:center; margin: 0 0 6px 0; font-size:16px; }
    .topdate { text-align:right; font-size:10px; margin-bottom:6px; }
    table { width:100%; border-collapse:collapse; margin-bottom:14px; table-layout: fixed; }
    td { border:1px solid #000; padding:6px; vertical-align: top; word-wrap: break-word; }
    .header { background:#000; color:#fff; text-align:center; font-weight:bold; padding:6px; }
    .sub { font-weight:bold; background:#f2f2f2; }
    .noborder td { border:0 !important; }
    .sign-line { height:48px; }
    .center { text-align:center; }
    .r { text-align:right; }
    .small { font-size:10px; }
    /* Page number footer */
    .pagenum:before { content: counter(page); }
    footer { position: fixed; bottom: -10px; left: 0; right: 0; height: 20px; text-align: right; font-size:10px; }
</style>
</head>
<body>

<div class="topdate">{$doc_date}</div>
<h1>UPD REB FORM 4(A) 2024: FORMAT OF THE MINUTES OF THE MEETING</h1>
<p class="center"><b>Minutes of the UPD REB {$review_panel}</b></p>
<p class="center"><b>{$ordinal_meeting} {$meeting_type}</b></p>
<p class="center">{$meeting_datetime}</p>

<table>
    <tr><td colspan="2" class="header">ATTENDANCE</td></tr>
    <tr><td style="width:25%;">PRESENT</td><td>{$att_present}</td></tr>
    <tr><td>ABSENT</td><td>{$att_absent}</td></tr>
    <tr><td>Others: Technical Personnel</td><td>{$att_others}</td></tr>
</table>

<table>
    <tr><td class="header">CALL TO ORDER</td></tr>
    <tr><td>{$chair_fullname}, Chair, called this regular meeting to order at {$call_to_order_time}.</td></tr>
</table>

<table>
    <tr><td class="header">DETERMINATION OF QUORUM</td></tr>
    <tr><td>A quorum was declared with the presence of {$quorum_total} members, inclusive of the presence of {$quorum_noninst} non-institutional and {$quorum_nonsci} non-scientific members, and as confirmed by the Panel Secretary, {$panel_secretary}.</td></tr>
</table>

<table>
    <tr><td class="header">APPROVAL OF THE AGENDA OF THE MEETING</td></tr>
    <tr><td>{$agenda_notes}</td></tr>
</table>

<table>
    <tr><td class="header">DISCLOSURE OF CONFLICT OF INTEREST</td></tr>
    <tr><td>{$coi_disclosures}</td></tr>
</table>

<table>
    <tr><td class="header">READING AND APPROVAL OF THE MINUTES OF THE LAST MEETING</td></tr>
    <tr><td>{$last_minutes_notes}</td></tr>
</table>

<table>
    <tr><td class="header">BUSINESS ARISING FROM THE MINUTES OF THE LAST MEETING</td></tr>
    <tr><td class="sub">Corrections in the Minutes</td></tr>
    <tr><td>{$biz_corrections}</td></tr>
    <tr><td class="sub">Matters requiring UPD REB Panel Action</td></tr>
    <tr><td>{$biz_reb_action}</td></tr>
</table>

<!-- STUDY PROTOCOL REVIEW - FULL REVIEW -->
<table>
    <tr><td class="header">STUDY PROTOCOL REVIEW — FULL REVIEW</td></tr>
</table>

<!-- Initial Review -->
<table>
    <tr><td colspan="2" class="sub">Study Protocols for Initial Review ({$fr_init_count})</td></tr>
    <tr><td style="width:28%;">UPD REB Code</td><td>{$fr_init_code}</td></tr>
    <tr><td>Study Protocol Title</td><td>{$fr_init_title}</td></tr>
    <tr><td>Principal Investigator (PI)</td><td>{$fr_init_pi}</td></tr>
    <tr><td>Study Protocol Submission Date (dd/mm/yyyy)</td><td>{$fr_init_submission_date}</td></tr>
    <tr><td>Type of Submission</td><td>{$fr_init_type_of_submission}</td></tr>
    <tr><td>Classification of Review</td><td>{$fr_init_classification}</td></tr>
    <tr><td>Presence of Required Expertise</td><td>{$fr_init_expertise_presence}</td></tr>
    <tr><td>Primary Reviewers</td><td>{$fr_init_primary_reviewers}</td></tr>
    <tr><td>Funding Agency</td><td>{$fr_init_funding_agency}</td></tr>
    <tr><td>Technical Review</td><td>{$fr_init_technical_review}</td></tr>
    <tr><td>Study Site</td><td>{$fr_init_study_site}</td></tr>
    <tr><td>Quorum Status</td><td>{$fr_init_quorum_status}</td></tr>
    <tr><td>Conflict of Interest</td><td>{$fr_init_conflict_of_interest}</td></tr>
    <tr><td class="sub">Assessment of Scientific Soundness</td><td>{$fr_init_scientific_assess}</td></tr>
    <tr><td class="sub">Assessment of Ethical Issues</td><td>{$fr_init_ethical_assess}</td></tr>
    <tr><td class="sub">Assessment of Informed Consent Issues</td><td>{$fr_init_icf_assess}</td></tr>
    <tr><td class="sub">Conclusion and Recommendations</td><td>{$fr_init_conclusion_reco}</td></tr>
    <tr><td class="sub">Action Taken</td><td>{$fr_init_action_taken}</td></tr>
    <tr><td>Decision</td><td>{$fr_init_decision}</td></tr>
    <tr><td>Approval Expiration Date (if applicable)</td><td>{$fr_init_approval_expiry}</td></tr>
    <tr><td>Frequency of Continuing Review (if Approved)</td><td>{$fr_init_freq_cont_review}</td></tr>
    <tr><td>Reasons</td><td>{$fr_init_reasons}</td></tr>
</table>

<!-- Resubmissions / Modifications -->
<table>
    <tr><td colspan="2" class="sub">Resubmissions or Study Protocols for Modification ({$fr_re_count})</td></tr>
    <tr><td>UPD REB Code</td><td>{$fr_re_code}</td></tr>
    <tr><td>Study Protocol Title</td><td>{$fr_re_title}</td></tr>
    <tr><td>Principal Investigator (PI)</td><td>{$fr_re_pi}</td></tr>
    <tr><td>Study Protocol Submission Date (dd/mm/yyyy)</td><td>{$fr_re_submission_date}</td></tr>
    <tr><td>Type of Submission</td><td>{$fr_re_type_of_submission}</td></tr>
    <tr><td>Classification of Review</td><td>{$fr_re_classification}</td></tr>
    <tr><td>Presence of Required Expertise</td><td>{$fr_re_expertise_presence}</td></tr>
    <tr><td>Primary Reviewers</td><td>{$fr_re_primary_reviewers}</td></tr>
    <tr><td>Funding Agency</td><td>{$fr_re_funding_agency}</td></tr>
    <tr><td>Technical Review</td><td>{$fr_re_technical_review}</td></tr>
    <tr><td>Study Site</td><td>{$fr_re_study_site}</td></tr>
    <tr><td>Quorum Status</td><td>{$fr_re_quorum_status}</td></tr>
    <tr><td>Conflict of Interest</td><td>{$fr_re_conflict_of_interest}</td></tr>
    <tr><td class="sub">Assessment of PI Response to Initial Review</td><td>{$fr_re_assessment_pi_response}</td></tr>
    <tr><td class="sub">Conclusion and Recommendations</td><td>{$fr_re_conclusion_reco}</td></tr>
    <tr><td class="sub">Action Taken</td><td>{$fr_re_action_taken}</td></tr>
    <tr><td>Decision</td><td>{$fr_re_decision}</td></tr>
    <tr><td>Approval Expiration Date (if applicable)</td><td>{$fr_re_approval_expiry}</td></tr>
    <tr><td>Frequency of Continuing Review (if Approved)</td><td>{$fr_re_freq_cont_review}</td></tr>
    <tr><td>Reasons</td><td>{$fr_re_reasons}</td></tr>
</table>

<!-- CONTINUING REVIEW APPLICATIONS -->
<table>
    <tr><td class="header">CONTINUING REVIEW APPLICATIONS ({$cra_count})</td></tr>
</table>
<table>
    <tr><td style="width:28%;">UPD REB Code</td><td>{$cra_code}</td></tr>
    <tr><td>Study Protocol Title</td><td>{$cra_title}</td></tr>
    <tr><td>Principal Investigator (PI)</td><td>{$cra_pi}</td></tr>
    <tr><td>Initial Approval Date (dd/mm/yyyy)</td><td>{$cra_initial_approval}</td></tr>
    <tr><td>Date of Last Continuing Review Approval (dd/mm/yyyy)</td><td>{$cra_last_cr_date}</td></tr>
    <tr><td>Version and Date of Latest Approved Protocol</td><td>{$cra_latest_protocol}</td></tr>
    <tr><td>Version and Date of Latest Approved ICF</td><td>{$cra_latest_icf}</td></tr>
    <tr><td>Amendment Submission Date</td><td>{$cra_amendment_submission}</td></tr>
    <tr><td>Type of Submission</td><td>{$cra_type_of_submission}</td></tr>
    <tr><td>Continuing Review Submission Date</td><td>{$cra_submission_date}</td></tr>
    <tr><td>Classification of Review</td><td>{$cra_classification}</td></tr>
    <tr><td>Presence of Required Expertise</td><td>{$cra_expertise_presence}</td></tr>
    <tr><td>Primary Reviewers</td><td>{$cra_primary_reviewers}</td></tr>
    <tr><td>Funding Agency</td><td>{$cra_funding_agency}</td></tr>
    <tr><td>Technical Review</td><td>{$cra_technical_review}</td></tr>
    <tr><td>Quorum Status</td><td>{$cra_quorum_status}</td></tr>
    <tr><td>Conflict of Interest</td><td>{$cra_conflict_of_interest}</td></tr>
    <tr><td class="sub">Assessment of Progress Reported</td><td>{$cra_assess_progress}</td></tr>
    <tr><td class="sub">Protection of human participants</td><td>{$cra_assess_protection}</td></tr>
    <tr><td class="sub">Assessment of progress status on the overall risk-benefit ratio</td><td>{$cra_assess_risk_benefit}</td></tr>
    <tr><td class="sub">Conclusion and Recommendations</td><td>{$cra_conclusion_reco}</td></tr>
    <tr><td class="sub">Action Taken</td><td>{$cra_action_taken}</td></tr>
    <tr><td>Decision</td><td>{$cra_decision}</td></tr>
    <tr><td>Reasons</td><td>{$cra_reasons}</td></tr>
</table>

<!-- STUDY PROTOCOL AMENDMENTS -->
<table>
    <tr><td class="header">STUDY PROTOCOL AMENDMENT APPLICATIONS ({$spa_count})</td></tr>
</table>
<table>
    <tr><td style="width:28%;">UPD REB Code</td><td>{$spa_code}</td></tr>
    <tr><td>Study Protocol Title</td><td>{$spa_title}</td></tr>
    <tr><td>Principal Investigator (PI)</td><td>{$spa_pi}</td></tr>
    <tr><td>Initial Approval Date (dd/mm/yyyy)</td><td>{$spa_initial_approval}</td></tr>
    <tr><td>Date of Last Continuing Review Approval (dd/mm/yyyy)</td><td>{$spa_last_cr_date}</td></tr>
    <tr><td>Version and Date of Latest Approved Protocol</td><td>{$spa_latest_protocol}</td></tr>
    <tr><td>Version and Date of Latest Approved ICF</td><td>{$spa_latest_icf}</td></tr>
    <tr><td>Amendment Submission Date</td><td>{$spa_amendment_submission}</td></tr>
    <tr><td>Classification of Review</td><td>{$spa_classification}</td></tr>
    <tr><td>Presence of Required Expertise</td><td>{$spa_expertise_presence}</td></tr>
    <tr><td>Primary Reviewers</td><td>{$spa_primary_reviewers}</td></tr>
    <tr><td>Funding Agency</td><td>{$spa_funding_agency}</td></tr>
    <tr><td>Technical Review</td><td>{$spa_technical_review}</td></tr>
    <tr><td>Quorum Status</td><td>{$spa_quorum_status}</td></tr>
    <tr><td>Conflict of Interest</td><td>{$spa_conflict_of_interest}</td></tr>
    <tr><td class="sub">Assessment of Amendment Requested</td><td>{$spa_assess_effects}</td></tr>
    <tr><td class="sub">Conclusion and Recommendations</td><td>{$spa_conclusion_reco}</td></tr>
    <tr><td class="sub">Action Taken</td><td>{$spa_action_taken}</td></tr>
    <tr><td>Decision</td><td>{$spa_decision}</td></tr>
    <tr><td>Reasons</td><td>{$spa_reasons}</td></tr>
</table>

<!-- NONCOMPLIANCE -->
<table>
    <tr><td class="header">NONCOMPLIANCE (Deviation or Violation) REPORTS ({$nc_count})</td></tr>
</table>
<table>
    <tr><td style="width:28%;">UPD REB Code</td><td>{$nc_code}</td></tr>
    <tr><td>Study Protocol Title</td><td>{$nc_title}</td></tr>
    <tr><td>Principal Investigator (PI)</td><td>{$nc_pi}</td></tr>
    <tr><td>Initial Approval Date (dd/mm/yyyy)</td><td>{$nc_initial_approval}</td></tr>
    <tr><td>Date of Last Continuing Review Approval</td><td>{$nc_last_cr_date}</td></tr>
    <tr><td>Version and Date of Latest Approved Protocol</td><td>{$nc_latest_protocol}</td></tr>
    <tr><td>Version and Date of Latest Approved ICF</td><td>{$nc_latest_icf}</td></tr>
    <tr><td>Type of Submission</td><td>{$nc_type_of_submission}</td></tr>
    <tr><td>Noncompliance Report Submission Date</td><td>{$nc_submission_date}</td></tr>
    <tr><td>Classification of Review</td><td>{$nc_classification}</td></tr>
    <tr><td>Presence of Required Expertise</td><td>{$nc_expertise_presence}</td></tr>
    <tr><td>Primary Reviewers</td><td>{$nc_primary_reviewers}</td></tr>
    <tr><td>Funding Agency</td><td>{$nc_funding_agency}</td></tr>
    <tr><td>Technical Review</td><td>{$nc_technical_review}</td></tr>
    <tr><td class="sub">Noncompliance Report 1</td><td>{$nc_report1}</td></tr>
    <tr><td class="sub">Corrective Action Taken (1)</td><td>{$nc_corrective1}</td></tr>
    <tr><td class="sub">Noncompliance Report 2</td><td>{$nc_report2}</td></tr>
    <tr><td class="sub">Corrective Action Taken (2)</td><td>{$nc_corrective2}</td></tr>
    <tr><td class="sub">Noncompliance Report 3</td><td>{$nc_report3}</td></tr>
    <tr><td class="sub">Corrective Action Taken (3)</td><td>{$nc_corrective3}</td></tr>
    <tr><td>Quorum Status</td><td>{$nc_quorum_status}</td></tr>
    <tr><td>Conflict of Interest</td><td>{$nc_conflict_of_interest}</td></tr>
    <tr><td class="sub">Assessment of Noncompliance Report</td><td>{$nc_assessment}</td></tr>
    <tr><td class="sub">Conclusion and Recommendations</td><td>{$nc_conclusion_reco}</td></tr>
    <tr><td class="sub">Action Taken</td><td>{$nc_action_taken}</td></tr>
    <tr><td>Decision</td><td>{$nc_decision}</td></tr>
    <tr><td>Reasons</td><td>{$nc_reasons}</td></tr>
</table>

<!-- EARLY STUDY TERMINATION -->
<table>
    <tr><td class="header">EARLY STUDY TERMINATION REPORTS ({$est_count})</td></tr>
</table>
<table>
    <tr><td style="width:28%;">UPD REB Code</td><td>{$est_code}</td></tr>
    <tr><td>Study Protocol Title</td><td>{$est_title}</td></tr>
    <tr><td>Principal Investigator (PI)</td><td>{$est_pi}</td></tr>
    <tr><td>Initial Approval Date</td><td>{$est_initial_approval}</td></tr>
    <tr><td>Date of Last Continuing Review Approval</td><td>{$est_last_cr_date}</td></tr>
    <tr><td>Version and Date of Latest Approved Protocol</td><td>{$est_latest_protocol}</td></tr>
    <tr><td>Version and Date of Latest Approved ICF</td><td>{$est_latest_icf}</td></tr>
    <tr><td>Type of Submission</td><td>{$est_type_of_submission}</td></tr>
    <tr><td>Study Termination Submission Date</td><td>{$est_submission_date}</td></tr>
    <tr><td>Classification of Review</td><td>{$est_classification}</td></tr>
    <tr><td>Presence of Required Expertise</td><td>{$est_expertise_presence}</td></tr>
    <tr><td>Primary Reviewers</td><td>{$est_primary_reviewers}</td></tr>
    <tr><td>Funding Agency</td><td>{$est_funding_agency}</td></tr>
    <tr><td>Technical Review</td><td>{$est_technical_review}</td></tr>
    <tr><td>Quorum Status</td><td>{$est_quorum_status}</td></tr>
    <tr><td>Conflict of Interest</td><td>{$est_conflict_of_interest}</td></tr>
    <tr><td class="sub">Assessment of Risks from Early Termination</td><td>{$est_assessment}</td></tr>
    <tr><td class="sub">Conclusion and Recommendations</td><td>{$est_conclusion_reco}</td></tr>
    <tr><td class="sub">Action Taken</td><td>{$est_action_taken}</td></tr>
    <tr><td>Decision</td><td>{$est_decision}</td></tr>
    <tr><td>Reasons</td><td>{$est_reasons}</td></tr>
</table>

<!-- APPEALS FOR RECONSIDERATION -->
<table>
    <tr><td class="header">APPEALS FOR RECONSIDERATION ({$app_count})</td></tr>
</table>
<table>
    <tr><td style="width:28%;">UPD REB Code</td><td>{$app_code}</td></tr>
    <tr><td>Study Protocol Title</td><td>{$app_title}</td></tr>
    <tr><td>Principal Investigator (PI)</td><td>{$app_pi}</td></tr>
    <tr><td>Initial Approval Date</td><td>{$app_initial_approval}</td></tr>
    <tr><td>Date of Last Continuing Review Approval</td><td>{$app_last_cr_date}</td></tr>
    <tr><td>Version and Date of Latest Approved Protocol</td><td>{$app_latest_protocol}</td></tr>
    <tr><td>Version and Date of Latest Approved ICF</td><td>{$app_latest_icf}</td></tr>
    <tr><td>Type of Submission</td><td>{$app_type_of_submission}</td></tr>
    <tr><td>Appeals Submission Date</td><td>{$app_submission_date}</td></tr>
    <tr><td>Classification of Review</td><td>{$app_classification}</td></tr>
    <tr><td>Presence of Required Expertise</td><td>{$app_expertise_presence}</td></tr>
    <tr><td>Primary Reviewers</td><td>{$app_primary_reviewers}</td></tr>
    <tr><td>Funding Agency</td><td>{$app_funding_agency}</td></tr>
    <tr><td>Technical Review</td><td>{$app_technical_review}</td></tr>
    <tr><td>Quorum Status</td><td>{$app_quorum_status}</td></tr>
    <tr><td>Conflict of Interest</td><td>{$app_conflict_of_interest}</td></tr>
    <tr><td class="sub">Assessment of Risks from Reconsideration</td><td>{$app_assessment}</td></tr>
    <tr><td class="sub">Conclusion and Recommendations</td><td>{$app_conclusion_reco}</td></tr>
    <tr><td class="sub">Action Taken</td><td>{$app_action_taken}</td></tr>
    <tr><td>Decision</td><td>{$app_decision}</td></tr>
    <tr><td>Reasons</td><td>{$app_reasons}</td></tr>
</table>

<!-- COMPLAINTS (Minutes main section) -->
<table>
    <tr><td class="header">COMPLAINTS ({$comp_count})</td></tr>
</table>
<table>
    <tr><td style="width:28%;">UPD REB Code</td><td>{$comp_code}</td></tr>
    <tr><td>Study Protocol Title</td><td>{$comp_title}</td></tr>
    <tr><td>Principal Investigator (PI)</td><td>{$comp_pi}</td></tr>
    <tr><td>Initial Approval Date</td><td>{$comp_initial_approval}</td></tr>
    <tr><td>Date of Last Continuing Review Approval</td><td>{$comp_last_cr_date}</td></tr>
    <tr><td>Version and Date of Latest Approved Protocol</td><td>{$comp_latest_protocol}</td></tr>
    <tr><td>Version and Date of Latest Approved ICF</td><td>{$comp_latest_icf}</td></tr>
    <tr><td>Type of Submission</td><td>{$comp_type_of_submission}</td></tr>
    <tr><td>Submission Date</td><td>{$comp_submission_date}</td></tr>
    <tr><td>Classification of Review</td><td>{$comp_classification}</td></tr>
    <tr><td>Presence of Required Expertise</td><td>{$comp_expertise_presence}</td></tr>
    <tr><td>Primary Reviewers</td><td>{$comp_primary_reviewers}</td></tr>
    <tr><td>Funding Agency</td><td>{$comp_funding_agency}</td></tr>
    <tr><td>Technical Review</td><td>{$comp_technical_review}</td></tr>
    <tr><td>Quorum Status</td><td>{$comp_quorum_status}</td></tr>

    <tr><td class="sub">Assessment of Query</td><td>{$comp_assess_query}</td></tr>
    <tr><td class="sub">Action Taken (Query)</td><td>{$comp_action_query}</td></tr>
    <tr><td>Decision (Query)</td><td>{$comp_decision_query}</td></tr>
    <tr><td>Reasons (Query)</td><td>{$comp_reasons_query}</td></tr>

    <tr><td class="sub">Assessment of Notification</td><td>{$comp_assess_notification}</td></tr>
    <tr><td class="sub">Action Taken (Notification)</td><td>{$comp_action_notification}</td></tr>
    <tr><td>Decision (Notification)</td><td>{$comp_decision_notification}</td></tr>
    <tr><td>Reasons (Notification)</td><td>{$comp_reasons_notification}</td></tr>

    <tr><td class="sub">Assessment of Complaint</td><td>{$comp_assess_complaint}</td></tr>
    <tr><td class="sub">Action Taken (Complaint)</td><td>{$comp_action_complaint}</td></tr>
    <tr><td>Decision (Complaint)</td><td>{$comp_decision_complaint}</td></tr>
    <tr><td>Reasons (Complaint)</td><td>{$comp_reasons_complaint}</td></tr>
</table>

<!-- REPORT OF PROTOCOLS EXEMPTED FROM ETHICAL REVIEW -->
<table>
    <tr><td class="header">REPORT OF PROTOCOL SUBMISSIONS CLASSIFIED AS EXEMPTED FROM ETHICAL REVIEW</td></tr>
</table>

<table>
    <tr><td colspan="2" class="sub">Protocols Exempted from Ethical Review ({$exempt_count})</td></tr>
    <tr><td style="width:28%;">UPD REB Code</td><td>{$exempt_code}</td></tr>
    <tr><td>Study Protocol Submission Date (dd/mm/yyyy)</td><td>{$exempt_submission_date}</td></tr>
    <tr><td>Study Protocol Title</td><td>{$exempt_title}</td></tr>
    <tr><td>Principal Investigator (PI)</td><td>{$exempt_pi}</td></tr>
    <tr><td>Type of Submission</td><td>{$exempt_type_of_submission}</td></tr>
    <tr><td>Primary Reviewers</td><td>{$exempt_primary_reviewers}</td></tr>
    <tr><td>Technical Review</td><td>{$exempt_technical_review}</td></tr>
    <tr><td>Funding Agency</td><td>{$exempt_funding_agency}</td></tr>
    <tr><td>Date of Action</td><td>{$exempt_date_of_action}</td></tr>
</table>

<table>
    <tr><td colspan="2" class="sub">Changes or Revisions in Protocols Classified as Exempted ({$exempt_change_count})</td></tr>
    <tr><td style="width:28%;">UPD REB Code</td><td>{$exempt_change_code}</td></tr>
    <tr><td>Study Protocol Submission Date</td><td>{$exempt_change_submission_date}</td></tr>
    <tr><td>Study Protocol Title</td><td>{$exempt_change_title}</td></tr>
    <tr><td>Principal Investigator (PI)</td><td>{$exempt_change_pi}</td></tr>
    <tr><td>Type of Submission</td><td>{$exempt_change_type}</td></tr>
    <tr><td>Primary Reviewers</td><td>{$exempt_change_primary}</td></tr>
    <tr><td>Technical Review</td><td>{$exempt_change_tech}</td></tr>
    <tr><td>Funding Agency</td><td>{$exempt_change_funding}</td></tr>
    <tr><td>Date of Action</td><td>{$exempt_change_action_date}</td></tr>
</table>

<!-- REPORT: EXPEDITED REVIEW & FB MODS EXPEDITED -->
<table>
    <tr><td class="header">REPORT OF PROTOCOL SUBMISSIONS FOR EXPEDITED REVIEW AND FULL BOARD PROTOCOLS WITH MODIFICATION EXPEDITED AT THE LEVEL OF THE CHAIR</td></tr>
</table>

<table>
    <tr><td colspan="2" class="sub">Study Protocols for Initial Review ({$exp_init_count})</td></tr>
    <tr><td style="width:28%;">UPD REB Code</td><td>{$exp_init_code}</td></tr>
    <tr><td>Study Protocol Submission Date</td><td>{$exp_init_submission_date}</td></tr>
    <tr><td>Study Protocol Title</td><td>{$exp_init_title}</td></tr>
    <tr><td>Principal Investigator (PI)</td><td>{$exp_init_pi}</td></tr>
    <tr><td>Type of Review</td><td>{$exp_init_type_of_review}</td></tr>
    <tr><td>Primary Reviewers</td><td>{$exp_init_primary_reviewers}</td></tr>
    <tr><td>Technical Review</td><td>{$exp_init_technical_review}</td></tr>
    <tr><td>Funding Agency</td><td>{$exp_init_funding_agency}</td></tr>
    <tr><td class="sub">ACTION TAKEN</td><td>{$exp_init_decision}</td></tr>
    <tr><td>Date of Action</td><td>{$exp_init_action_date}</td></tr>
</table>

<table>
    <tr><td colspan="2" class="sub">Resubmissions or Study Protocols for Modification ({$exp_re_count})</td></tr>
    <tr><td style="width:28%;">UPD REB Code</td><td>{$exp_re_code}</td></tr>
    <tr><td>Study Protocol Resubmission Date</td><td>{$exp_re_resub_date}</td></tr>
    <tr><td>Study Protocol Initial Submission Date</td><td>{$exp_re_initial_date}</td></tr>
    <tr><td>Study Protocol Title</td><td>{$exp_re_title}</td></tr>
    <tr><td>Principal Investigator (PI)</td><td>{$exp_re_pi}</td></tr>
    <tr><td>Type of Review</td><td>{$exp_re_type_of_review}</td></tr>
    <tr><td>Primary Reviewers</td><td>{$exp_re_primary_reviewers}</td></tr>
    <tr><td>Technical Review</td><td>{$exp_re_technical_review}</td></tr>
    <tr><td>Funding Agency</td><td>{$exp_re_funding_agency}</td></tr>
    <tr><td class="sub">ACTION TAKEN</td><td>{$exp_re_decision}</td></tr>
    <tr><td>Date of Action</td><td>{$exp_re_action_date}</td></tr>
</table>

<table>
    <tr><td colspan="2" class="sub">Continuing Review Applications ({$exp_cr_count})</td></tr>
    <tr><td style="width:28%;">UPD REB Code</td><td>{$exp_cr_code}</td></tr>
    <tr><td>Initial Approval Date</td><td>{$exp_cr_initial_approval}</td></tr>
    <tr><td>Date of Last Continuing Review Approval</td><td>{$exp_cr_last_cr_date}</td></tr>
    <tr><td>Version & Date of Latest Approved Protocol</td><td>{$exp_cr_latest_protocol}</td></tr>
    <tr><td>Version & Date of Latest Approved ICF</td><td>{$exp_cr_latest_icf}</td></tr>
    <tr><td>Report Date</td><td>{$exp_cr_report_date}</td></tr>
    <tr><td>Study Protocol Title</td><td>{$exp_cr_title}</td></tr>
    <tr><td>Principal Investigator (PI)</td><td>{$exp_cr_pi}</td></tr>
    <tr><td>Type of Review</td><td>{$exp_cr_type_of_review}</td></tr>
    <tr><td>Primary Reviewers</td><td>{$exp_cr_primary_reviewers}</td></tr>
    <tr><td>Technical Review</td><td>{$exp_cr_technical_review}</td></tr>
    <tr><td>Funding Agency</td><td>{$exp_cr_funding_agency}</td></tr>
    <tr><td>Remarks/Description</td><td>{$exp_cr_remarks}</td></tr>
    <tr><td class="sub">ACTION TAKEN</td><td>{$exp_cr_decision}</td></tr>
    <tr><td>Date of Action</td><td>{$exp_cr_action_date}</td></tr>
</table>

<table>
    <tr><td colspan="2" class="sub">Study Protocol Amendments ({$exp_spa_count})</td></tr>
    <tr><td style="width:28%;">UPD REB Code</td><td>{$exp_spa_code}</td></tr>
    <tr><td>Initial Approval Date</td><td>{$exp_spa_initial_approval}</td></tr>
    <tr><td>Date of Last Continuing Review Approval</td><td>{$exp_spa_last_cr_date}</td></tr>
    <tr><td>Version & Date of Latest Approved Protocol</td><td>{$exp_spa_latest_protocol}</td></tr>
    <tr><td>Version & Date of Latest Approved ICF</td><td>{$exp_spa_latest_icf}</td></tr>
    <tr><td>Report Date</td><td>{$exp_spa_report_date}</td></tr>
    <tr><td>Study Protocol Title</td><td>{$exp_spa_title}</td></tr>
    <tr><td>Principal Investigator (PI)</td><td>{$exp_spa_pi}</td></tr>
    <tr><td>Type of Review</td><td>{$exp_spa_type_of_review}</td></tr>
    <tr><td>Primary Reviewers</td><td>{$exp_spa_primary_reviewers}</td></tr>
    <tr><td>Technical Review</td><td>{$exp_spa_technical_review}</td></tr>
    <tr><td>Funding Agency</td><td>{$exp_spa_funding_agency}</td></tr>
    <tr><td>Remarks/Description</td><td>{$exp_spa_remarks}</td></tr>
    <tr><td class="sub">ACTION TAKEN</td><td>{$exp_spa_decision}</td></tr>
    <tr><td>Date of Action</td><td>{$exp_spa_action_date}</td></tr>
</table>

<table>
    <tr><td colspan="2" class="sub">Early Study Termination Reports ({$exp_est_count})</td></tr>
    <tr><td style="width:28%;">UPD REB Code</td><td>{$exp_est_code}</td></tr>
    <tr><td>Initial Approval Date</td><td>{$exp_est_initial_approval}</td></tr>
    <tr><td>Date of Last Continuing Review Approval</td><td>{$exp_est_last_cr_date}</td></tr>
    <tr><td>Version & Date of Latest Approved Protocol</td><td>{$exp_est_latest_protocol}</td></tr>
    <tr><td>Version & Date of Latest Approved ICF</td><td>{$exp_est_latest_icf}</td></tr>
    <tr><td>Report Date</td><td>{$exp_est_report_date}</td></tr>
    <tr><td>Study Protocol Title</td><td>{$exp_est_title}</td></tr>
    <tr><td>Principal Investigator (PI)</td><td>{$exp_est_pi}</td></tr>
    <tr><td>Type of Review</td><td>{$exp_est_type_of_review}</td></tr>
    <tr><td>Primary Reviewers</td><td>{$exp_est_primary_reviewers}</td></tr>
    <tr><td>Technical Review</td><td>{$exp_est_technical_review}</td></tr>
    <tr><td>Funding Agency</td><td>{$exp_est_funding_agency}</td></tr>
    <tr><td>Remarks/Description</td><td>{$exp_est_remarks}</td></tr>
    <tr><td class="sub">ACTION TAKEN</td><td>{$exp_est_decision}</td></tr>
    <tr><td>Date of Action</td><td>{$exp_est_action_date}</td></tr>
</table>

<table>
    <tr><td colspan="2" class="sub">Final Reports ({$exp_final_count})</td></tr>
    <tr><td style="width:28%;">UPD REB Code</td><td>{$exp_final_code}</td></tr>
    <tr><td>Initial Approval Date</td><td>{$exp_final_initial_approval}</td></tr>
    <tr><td>Date of Last Continuing Review Approval</td><td>{$exp_final_last_cr_date}</td></tr>
    <tr><td>Version & Date of Latest Approved Protocol</td><td>{$exp_final_latest_protocol}</td></tr>
    <tr><td>Version & Date of Latest Approved ICF</td><td>{$exp_final_latest_icf}</td></tr>
    <tr><td>Report Date</td><td>{$exp_final_report_date}</td></tr>
    <tr><td>Study Protocol Title</td><td>{$exp_final_title}</td></tr>
    <tr><td>Principal Investigator (PI)</td><td>{$exp_final_pi}</td></tr>
    <tr><td>Type of Review</td><td>{$exp_final_type_of_review}</td></tr>
    <tr><td>Primary Reviewers</td><td>{$exp_final_primary_reviewers}</td></tr>
    <tr><td>Technical Review</td><td>{$exp_final_technical_review}</td></tr>
    <tr><td>Funding Agency</td><td>{$exp_final_funding_agency}</td></tr>
    <tr><td>Remarks/Description</td><td>{$exp_final_remarks}</td></tr>
    <tr><td class="sub">Decision Points</td><td>{$exp_final_decision}</td></tr>
    <tr><td>Date of Action</td><td>{$exp_final_action_date}</td></tr>
</table>

<table>
    <tr><td colspan="2" class="sub">Reportable Negative Events (RNE) ({$exp_rne_count})</td></tr>
    <tr><td style="width:28%;">UPD REB Code</td><td>{$exp_rne_code}</td></tr>
    <tr><td>Initial Approval Date</td><td>{$exp_rne_initial_approval}</td></tr>
    <tr><td>Date of Last Continuing Review Approval</td><td>{$exp_rne_last_cr_date}</td></tr>
    <tr><td>Version & Date of Latest Approved Protocol</td><td>{$exp_rne_latest_protocol}</td></tr>
    <tr><td>Version & Date of Latest Approved ICF</td><td>{$exp_rne_latest_icf}</td></tr>
    <tr><td>Report Date</td><td>{$exp_rne_report_date}</td></tr>
    <tr><td>Study Protocol Title</td><td>{$exp_rne_title}</td></tr>
    <tr><td>Principal Investigator (PI)</td><td>{$exp_rne_pi}</td></tr>
    <tr><td>Type of Review</td><td>{$exp_rne_type_of_review}</td></tr>
    <tr><td>Primary Reviewers</td><td>{$exp_rne_primary_reviewers}</td></tr>
    <tr><td>Technical Review</td><td>{$exp_rne_technical_review}</td></tr>
    <tr><td>Funding Agency</td><td>{$exp_rne_funding_agency}</td></tr>
    <tr><td>Remarks/Description</td><td>{$exp_rne_remarks}</td></tr>
    <tr><td class="sub">ACTION TAKEN</td><td>{$exp_rne_decision}</td></tr>
    <tr><td>Date of Action</td><td>{$exp_rne_action_date}</td></tr>
</table>

<table>
    <tr><td colspan="2" class="sub">Queries and Notifications</td></tr>
    <tr><td style="width:28%;">UPD REB Code</td><td>{$exp_qn_code}</td></tr>
    <tr><td>Initial Approval Date</td><td>{$exp_qn_initial_approval}</td></tr>
    <tr><td>Date of Last Continuing Review Approval</td><td>{$exp_qn_last_cr_date}</td></tr>
    <tr><td>Version & Date of Latest Approved Protocol</td><td>{$exp_qn_latest_protocol}</td></tr>
    <tr><td>Version & Date of Latest Approved ICF</td><td>{$exp_qn_latest_icf}</td></tr>
    <tr><td>Report Date</td><td>{$exp_qn_report_date}</td></tr>
    <tr><td>Study Protocol Title</td><td>{$exp_qn_title}</td></tr>
    <tr><td>Principal Investigator (PI)</td><td>{$exp_qn_pi}</td></tr>
    <tr><td>Type of Review</td><td>{$exp_qn_type_of_review}</td></tr>
    <tr><td>Primary Reviewers</td><td>{$exp_qn_primary_reviewers}</td></tr>
    <tr><td>Technical Review</td><td>{$exp_qn_technical_review}</td></tr>
    <tr><td>Funding Agency</td><td>{$exp_qn_funding_agency}</td></tr>
    <tr><td>Remarks/Description</td><td>{$exp_qn_remarks}</td></tr>
    <tr><td class="sub">ACTION TAKEN</td><td>{$exp_qn_decision}</td></tr>
    <tr><td>Date of Action</td><td>{$exp_qn_action_date}</td></tr>
</table>

<table>
    <tr><td colspan="2" class="sub">Complaints</td></tr>
    <tr><td style="width:28%;">UPD REB Code</td><td>{$exp_comp_code}</td></tr>
    <tr><td>Initial Approval Date</td><td>{$exp_comp_initial_approval}</td></tr>
    <tr><td>Date of Last Continuing Review Approval</td><td>{$exp_comp_last_cr_date}</td></tr>
    <tr><td>Version & Date of Latest Approved Protocol</td><td>{$exp_comp_latest_protocol}</td></tr>
    <tr><td>Version & Date of Latest Approved ICF</td><td>{$exp_comp_latest_icf}</td></tr>
    <tr><td>Report Date</td><td>{$exp_comp_report_date}</td></tr>
    <tr><td>Study Protocol Title</td><td>{$exp_comp_title}</td></tr>
    <tr><td>Principal Investigator (PI)</td><td>{$exp_comp_pi}</td></tr>
    <tr><td>Type of Review</td><td>{$exp_comp_type_of_review}</td></tr>
    <tr><td>Primary Reviewers</td><td>{$exp_comp_primary_reviewers}</td></tr>
    <tr><td>Technical Review</td><td>{$exp_comp_technical_review}</td></tr>
    <tr><td>Funding Agency</td><td>{$exp_comp_funding_agency}</td></tr>
    <tr><td>Remarks/Description</td><td>{$exp_comp_remarks}</td></tr>
    <tr><td class="sub">ACTION TAKEN</td><td>{$exp_comp_decision}</td></tr>
    <tr><td>Date of Action</td><td>{$exp_comp_action_date}</td></tr>
</table>

<table>
    <tr><td class="header">INACTIVE PROTOCOLS</td></tr>
    <tr><td>{$inactive_protocols}</td></tr>
</table>

<table>
    <tr><td class="header">OTHER MATTERS</td></tr>
    <tr><td>{$other_matters}</td></tr>
</table>

<table>
    <tr><td class="header">ADJOURNMENT</td></tr>
    <tr><td>The meeting was adjourned at {$adjourn_time}.</td></tr>
</table>

<!-- Signatures -->
<table>
    <tr><td class="sub center">Prepared by:</td></tr>
    <tr><td class="center sign-line">{$prepared_by_sign}</td></tr>
    <tr><td class="center small">Signature over {$prepared_by_name}</td></tr>
</table>
<table>
    <tr><td style="width:28%;">DATE (dd/mm/yyyy)</td><td>{$prepared_by_date}</td></tr>
    <tr><td colspan="2" class="center small">TECHNICAL PERSONNEL</td></tr>
</table>

<table>
    <tr><td class="sub center">Checked by:</td></tr>
    <tr><td class="center sign-line">{$checked_by_sign}</td></tr>
    <tr><td class="center small">Signature over {$checked_by_name}</td></tr>
</table>
<table>
    <tr><td style="width:28%;">DATE (dd/mm/yyyy)</td><td>{$checked_by_date}</td></tr>
    <tr><td colspan="2" class="center small">PANEL SECRETARY</td></tr>
</table>

<table>
    <tr><td class="sub center">Approved by:</td></tr>
    <tr><td class="center sign-line">{$approved_by_sign}</td></tr>
    <tr><td class="center small">Signature over {$approved_by_name}</td></tr>
</table>
<table>
    <tr><td style="width:28%;">DATE (dd/mm/yyyy)</td><td>{$approved_by_date}</td></tr>
    <tr><td colspan="2" class="center small">CHAIR</td></tr>
</table>

<footer>Page <span class="pagenum"></span></footer>
</body>
</html>
HTML;

/* ---------- Render PDF ---------- */
$options = new Options();
$options->set('isRemoteEnabled', true);
$options->set('isHtml5ParserEnabled', true);
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

/* Prevent stray output and stream */
if (ob_get_length()) { ob_end_clean(); }
$dompdf->stream('UPD_REB_FORM_4A_Minutes.pdf', ['Attachment' => true]);
exit;
