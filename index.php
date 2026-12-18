<?php
/**
 * Online Application / Registration Form
 * ---------------------------------------
 * Front-end form (HTML5 + CSS3 + jQuery) with server-side validation
 * handled by process.php.
 */

declare(strict_types=1);

ini_set('display_errors', '0');
error_reporting(E_ALL);

session_start();
require __DIR__ . '/includes/functions.php';

// Errors and old input are passed back by process.php through the session
// (Post/Redirect/Get), so a failed submission can be corrected without
// re-sending the form.
$errors = $_SESSION['form_errors'] ?? [];
$old = $_SESSION['form_old'] ?? [];
unset($_SESSION['form_errors'], $_SESSION['form_old']);

$hasErrors = $errors !== [];
$currentYear = (int) date('Y');
$academicSession = $currentYear . '-' . ($currentYear + 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Online application and registration form for college admission.">
    <title>Online Application / Registration Form</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="page-shell">
    <header class="masthead">
        <p class="masthead-kicker">Admission Cell &middot; Academic Session <?= e($academicSession) ?></p>
        <h1>ONLINE APPLICATION / REGISTRATION FORM</h1>
        <p class="masthead-subtitle">Please fill in the required information carefully and submit your application.</p>
        <p class="masthead-note">Fields marked <span class="req">*</span> are mandatory. All information is verified during processing.</p>
    </header>

    <?php if ($hasErrors): ?>
        <div class="alert alert-error" role="alert" aria-live="polite">
            <h2>Please correct the following <?= count($errors) === 1 ? 'error' : 'errors' ?>:</h2>
            <ul>
                <?php foreach ($errors as $message): ?>
                    <li><?= e($message) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form id="application-form" class="application-form" action="process.php" method="post" novalidate>
        <!-- ================= Section A ================= -->
        <section class="card" aria-labelledby="section-a-title">
            <div class="section-head">
                <span class="section-no" aria-hidden="true">A</span>
                <div>
                    <h2 id="section-a-title">Personal Information</h2>
                    <p>Tell us who you are. Use the details printed on your official documents.</p>
                </div>
            </div>

            <div class="grid">
                <div class="<?= field_class($errors, 'full_name') ?>">
                    <label for="full_name">Full Name <span class="req">*</span></label>
                    <input type="text" id="full_name" name="full_name" value="<?= old_value($old, 'full_name') ?>"
                           placeholder="e.g. Ananya Sharma" maxlength="100" autocomplete="name" required
                           aria-describedby="full_name-error">
                    <p class="field-error" id="full_name-error"><?= field_error($errors, 'full_name') ?></p>
                </div>

                <div class="<?= field_class($errors, 'dob') ?>">
                    <label for="dob">Date of Birth <span class="req">*</span></label>
                    <input type="date" id="dob" name="dob" value="<?= old_value($old, 'dob') ?>" required
                           aria-describedby="dob-error">
                    <p class="field-error" id="dob-error"><?= field_error($errors, 'dob') ?></p>
                </div>

                <div class="<?= field_class($errors, 'gender') ?>">
                    <span class="field-label" id="gender-label">Gender <span class="req">*</span></span>
                    <div class="option-group" role="radiogroup" aria-labelledby="gender-label"
                         aria-describedby="gender-error">
                        <?php foreach (GENDER_OPTIONS as $option): ?>
                            <label class="radio">
                                <input type="radio" name="gender" value="<?= e($option) ?>"<?= checked_if($old, 'gender', $option) ?>>
                                <span><?= e($option) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <p class="field-error" id="gender-error"><?= field_error($errors, 'gender') ?></p>
                </div>

                <div class="<?= field_class($errors, 'email') ?>">
                    <label for="email">Email Address <span class="req">*</span></label>
                    <input type="email" id="email" name="email" value="<?= old_value($old, 'email') ?>"
                           placeholder="name@example.com" maxlength="120" autocomplete="email" required
                           aria-describedby="email-error">
                    <p class="field-error" id="email-error"><?= field_error($errors, 'email') ?></p>
                </div>

                <div class="<?= field_class($errors, 'mobile') ?>">
                    <label for="mobile">Mobile Number <span class="req">*</span></label>
                    <input type="tel" id="mobile" name="mobile" value="<?= old_value($old, 'mobile') ?>"
                           placeholder="10-digit mobile number" maxlength="10" inputmode="numeric"
                           autocomplete="tel-national" required aria-describedby="mobile-error">
                    <p class="field-error" id="mobile-error"><?= field_error($errors, 'mobile') ?></p>
                </div>

                <div class="<?= field_class($errors, 'guardian_name') ?>">
                    <label for="guardian_name">Parent / Guardian Name <span class="req">*</span></label>
                    <input type="text" id="guardian_name" name="guardian_name"
                           value="<?= old_value($old, 'guardian_name') ?>" placeholder="e.g. Rakesh Sharma"
                           maxlength="100" autocomplete="name" required aria-describedby="guardian_name-error">
                    <p class="field-error" id="guardian_name-error"><?= field_error($errors, 'guardian_name') ?></p>
                </div>
            </div>
        </section>

        <!-- ================= Section B ================= -->
        <section class="card" aria-labelledby="section-b-title">
            <div class="section-head">
                <span class="section-no" aria-hidden="true">B</span>
                <div>
                    <h2 id="section-b-title">Address Information</h2>
                    <p>Provide your current postal address for official correspondence.</p>
                </div>
            </div>

            <div class="grid">
                <div class="field span-2 <?= isset($errors['street']) ? 'has-error' : '' ?>">
                    <label for="street">Street Address <span class="req">*</span></label>
                    <textarea id="street" name="street" rows="2" maxlength="200"
                              placeholder="House / flat no., street, area" autocomplete="street-address" required
                              aria-describedby="street-error"><?= old_value($old, 'street') ?></textarea>
                    <p class="field-error" id="street-error"><?= field_error($errors, 'street') ?></p>
                </div>

                <div class="<?= field_class($errors, 'city') ?>">
                    <label for="city">City <span class="req">*</span></label>
                    <input type="text" id="city" name="city" value="<?= old_value($old, 'city') ?>"
                           placeholder="e.g. Pune" maxlength="60" autocomplete="address-level2" required
                           aria-describedby="city-error">
                    <p class="field-error" id="city-error"><?= field_error($errors, 'city') ?></p>
                </div>

                <div class="<?= field_class($errors, 'state') ?>">
                    <label for="state">State <span class="req">*</span></label>
                    <input type="text" id="state" name="state" value="<?= old_value($old, 'state') ?>"
                           placeholder="e.g. Maharashtra" maxlength="60" autocomplete="address-level1" required
                           aria-describedby="state-error">
                    <p class="field-error" id="state-error"><?= field_error($errors, 'state') ?></p>
                </div>

                <div class="<?= field_class($errors, 'pincode') ?>">
                    <label for="pincode">PIN Code <span class="req">*</span></label>
                    <input type="text" id="pincode" name="pincode" value="<?= old_value($old, 'pincode') ?>"
                           placeholder="6-digit PIN code" maxlength="6" inputmode="numeric"
                           autocomplete="postal-code" required aria-describedby="pincode-error">
                    <p class="field-error" id="pincode-error"><?= field_error($errors, 'pincode') ?></p>
                </div>
            </div>
        </section>

        <!-- ================= Section C ================= -->
        <section class="card" aria-labelledby="section-c-title">
            <div class="section-head">
                <span class="section-no" aria-hidden="true">C</span>
                <div>
                    <h2 id="section-c-title">Academic Information</h2>
                    <p>Enter the details of your highest completed qualification.</p>
                </div>
            </div>

            <div class="grid">
                <div class="<?= field_class($errors, 'qualification') ?>">
                    <label for="qualification">Highest Qualification <span class="req">*</span></label>
                    <select id="qualification" name="qualification" required aria-describedby="qualification-error">
                        <option value="">-- Select qualification --</option>
                        <?php foreach (QUALIFICATION_OPTIONS as $option): ?>
                            <option value="<?= e($option) ?>"<?= selected_if($old, 'qualification', $option) ?>><?= e($option) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <p class="field-error" id="qualification-error"><?= field_error($errors, 'qualification') ?></p>
                </div>

                <div class="<?= field_class($errors, 'institution') ?>">
                    <label for="institution">Institution / College Name <span class="req">*</span></label>
                    <input type="text" id="institution" name="institution" value="<?= old_value($old, 'institution') ?>"
                           placeholder="Name of your school or college" maxlength="150" required
                           aria-describedby="institution-error">
                    <p class="field-error" id="institution-error"><?= field_error($errors, 'institution') ?></p>
                </div>

                <div class="<?= field_class($errors, 'board') ?>">
                    <label for="board">Board / University <span class="req">*</span></label>
                    <input type="text" id="board" name="board" value="<?= old_value($old, 'board') ?>"
                           placeholder="e.g. CBSE, State Board, University" maxlength="150" required
                           aria-describedby="board-error">
                    <p class="field-error" id="board-error"><?= field_error($errors, 'board') ?></p>
                </div>

                <div class="<?= field_class($errors, 'passing_year') ?>">
                    <label for="passing_year">Year of Passing <span class="req">*</span></label>
                    <input type="number" id="passing_year" name="passing_year"
                           value="<?= old_value($old, 'passing_year') ?>" placeholder="e.g. <?= e((string) $currentYear) ?>"
                           min="<?= MIN_PASSING_YEAR ?>" max="<?= $currentYear ?>" step="1" inputmode="numeric" required
                           aria-describedby="passing_year-error">
                    <p class="field-error" id="passing_year-error"><?= field_error($errors, 'passing_year') ?></p>
                </div>

                <div class="<?= field_class($errors, 'percentage') ?>">
                    <label for="percentage">Percentage / CGPA <span class="req">*</span></label>
                    <input type="number" id="percentage" name="percentage" value="<?= old_value($old, 'percentage') ?>"
                           placeholder="e.g. 87.5" min="0" max="100" step="0.01" inputmode="decimal" required
                           aria-describedby="percentage-error percentage-hint">
                    <p class="hint" id="percentage-hint">Enter a value between 0 and 100 (decimals allowed).</p>
                    <p class="field-error" id="percentage-error"><?= field_error($errors, 'percentage') ?></p>
                </div>
            </div>
        </section>

        <!-- ================= Section D ================= -->
        <section class="card" aria-labelledby="section-d-title">
            <div class="section-head">
                <span class="section-no" aria-hidden="true">D</span>
                <div>
                    <h2 id="section-d-title">Application Details</h2>
                    <p>Choose the programme you wish to apply for.</p>
                </div>
            </div>

            <div class="grid">
                <div class="<?= field_class($errors, 'course') ?>">
                    <label for="course">Course Applying For <span class="req">*</span></label>
                    <select id="course" name="course" required aria-describedby="course-error">
                        <option value="">-- Select course --</option>
                        <?php foreach (COURSE_OPTIONS as $option): ?>
                            <option value="<?= e($option) ?>"<?= selected_if($old, 'course', $option) ?>><?= e($option) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <p class="field-error" id="course-error"><?= field_error($errors, 'course') ?></p>
                </div>

                <div class="<?= field_class($errors, 'category') ?>">
                    <label for="category">Category <span class="req">*</span></label>
                    <select id="category" name="category" required aria-describedby="category-error">
                        <option value="">-- Select category --</option>
                        <?php foreach (CATEGORY_OPTIONS as $option): ?>
                            <option value="<?= e($option) ?>"<?= selected_if($old, 'category', $option) ?>><?= e($option) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <p class="field-error" id="category-error"><?= field_error($errors, 'category') ?></p>
                </div>

                <div class="<?= field_class($errors, 'study_mode') ?>">
                    <span class="field-label" id="study_mode-label">Study Mode <span class="req">*</span></span>
                    <div class="option-group" role="radiogroup" aria-labelledby="study_mode-label"
                         aria-describedby="study_mode-error">
                        <?php foreach (STUDY_MODE_OPTIONS as $option): ?>
                            <label class="radio">
                                <input type="radio" name="study_mode" value="<?= e($option) ?>"<?= checked_if($old, 'study_mode', $option) ?>>
                                <span><?= e($option) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <p class="field-error" id="study_mode-error"><?= field_error($errors, 'study_mode') ?></p>
                </div>

                <div class="field span-2 <?= isset($errors['message']) ? 'has-error' : '' ?>">
                    <label for="message">Additional Message <span class="optional">(optional)</span></label>
                    <textarea id="message" name="message" rows="4" maxlength="<?= MAX_MESSAGE_LENGTH ?>"
                              placeholder="Anything else you would like the admission cell to know"
                              aria-describedby="message-error message-counter"><?= old_value($old, 'message') ?></textarea>
                    <p class="hint" id="message-counter">0 / <?= MAX_MESSAGE_LENGTH ?> characters</p>
                    <p class="field-error" id="message-error"><?= field_error($errors, 'message') ?></p>
                </div>
            </div>
        </section>

        <!-- ================= Section E ================= -->
        <section class="card" aria-labelledby="section-e-title">
            <div class="section-head">
                <span class="section-no" aria-hidden="true">E</span>
                <div>
                    <h2 id="section-e-title">Declaration</h2>
                    <p>Read the declaration carefully before submitting your application.</p>
                </div>
            </div>

            <div class="<?= field_class($errors, 'declaration') ?>">
                <label class="declaration-box" for="declaration">
                    <input type="checkbox" id="declaration" name="declaration" value="1"
                           <?= (($old['declaration'] ?? '') !== '') ? 'checked' : '' ?> required
                           aria-describedby="declaration-error">
                    <span>I hereby declare that the information provided above is true and correct to the best of my knowledge.</span>
                </label>
                <p class="field-error" id="declaration-error"><?= field_error($errors, 'declaration') ?></p>
            </div>
        </section>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Submit Application</button>
            <button type="reset" class="btn btn-ghost">Reset Form</button>
        </div>
    </form>

    <footer class="site-footer">
        <p>Online Application / Registration Form &middot; Academic Session <?= e($academicSession) ?></p>
        <p>Your details are used only for processing this application. No database or login is required.</p>
    </footer>
</div>

<script src="js/jquery-3.7.1.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>
