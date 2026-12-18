<?php
/**
 * Server-side processing for the Online Application / Registration Form.
 *
 * Receives the POST request from index.php, validates every field again on
 * the server, escapes all output and renders the application acknowledgement.
 */

declare(strict_types=1);

ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

session_start();
require __DIR__ . '/includes/functions.php';

header('Content-Type: text/html; charset=UTF-8');
header('X-Content-Type-Options: nosniff');

// Only accept a real POST request; direct visits go back to the form.
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: index.php');
    exit;
}

$data = collect_application();
$errors = validate_application($data);

// Validation failed: store the messages and entered values, then redirect
// back to the form so the applicant can correct the mistakes.
if ($errors !== []) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_old'] = $data;
    header('Location: index.php#application-form');
    exit;
}

// Validation passed: prepare the acknowledgement data.
$submittedAt = new DateTimeImmutable('now');
$submittedDisplay = $submittedAt->format('d F Y, h:i A');
$reference = application_reference($submittedAt);
$fullAddress = format_full_address($data);
$message = trim($data['message']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Application Submitted - Online Application / Registration Form</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="ack-page">
<div class="page-shell">
    <header class="ack-banner">
        <span class="ack-status">Application Received</span>
        <h1>APPLICATION SUBMITTED SUCCESSFULLY</h1>
        <p class="ack-text">
            Thank you, <?= e($data['full_name']) ?>. Your application has been processed successfully.
            Please keep the reference number below for future correspondence.
        </p>
        <div class="ack-meta">
            <span>Reference No.: <strong><?= e($reference) ?></strong></span>
            <span>Submitted On: <strong><?= e($submittedDisplay) ?></strong></span>
        </div>
    </header>

    <article class="sheet" id="application-sheet" aria-labelledby="sheet-title">
        <header class="sheet-head">
            <div>
                <p class="doc-kicker">Online Admission Cell</p>
                <h2 class="doc-title" id="sheet-title">APPLICATION ACKNOWLEDGEMENT</h2>
                <p class="doc-sub">Online Application / Registration Form &middot; Academic Session <?= e(date('Y') . '-' . ((int) date('Y') + 1)) ?></p>
            </div>
            <div class="doc-stamp" aria-hidden="true">SUBMITTED</div>
        </header>

        <div class="sheet-body">
            <?php foreach (application_sections() as $section): ?>
                <section class="summary-section">
                    <h2><?= e($section['title']) ?></h2>

                    <?php if ($section['title'] === 'Section B - Address Information'): ?>
                        <div class="summary-row">
                            <span class="summary-label">Complete Address</span>
                            <span class="summary-value"><?= e($fullAddress) ?></span>
                        </div>
                    <?php endif; ?>

                    <?php foreach ($section['fields'] as $key => $label): ?>
                        <?php
                        $value = $data[$key] ?? '';
                        if ($key === 'dob') {
                            $value = format_date($value);
                        }
                        ?>
                        <div class="summary-row">
                            <span class="summary-label"><?= e($label) ?></span>
                            <span class="summary-value"><?= e($value) ?></span>
                        </div>
                    <?php endforeach; ?>

                    <?php if ($section['title'] === 'Section D - Application Details'): ?>
                        <div class="summary-row">
                            <span class="summary-label">Additional Message</span>
                            <span class="summary-value multiline">
                                <?= $message === '' ? 'Not provided.' : nl2br(e($message)) ?>
                            </span>
                        </div>
                    <?php endif; ?>
                </section>
            <?php endforeach; ?>

            <section class="summary-section">
                <h2>Section E - Declaration</h2>
                <div class="summary-row">
                    <span class="summary-label">Declaration</span>
                    <span class="summary-value">
                        <span class="status-ok">Accepted</span> &mdash; the applicant confirmed that the information
                        provided is true and correct to the best of their knowledge.
                    </span>
                </div>
            </section>
        </div>
    </article>

    <div class="ack-actions no-print">
        <button type="button" class="btn btn-primary" onclick="window.print()">PRINT APPLICATION</button>
        <a href="index.php" class="btn btn-ghost">BACK TO FORM</a>
    </div>

    <footer class="site-footer no-print">
        <p>This acknowledgement is generated from the information submitted through the online form.</p>
        <p>No data is stored on a server database. Please print or save this page for your records.</p>
    </footer>
</div>
</body>
</html>
