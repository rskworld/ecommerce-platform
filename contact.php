<?php
/*
 * E-commerce Platform - rskworld.in
 * Contact page with RSK World details and optional message form.
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Email: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India, 713147
 * Year: 2026
 */

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($name && $email && $message) {
        $sent = true;
    }
}

$pageTitle = 'Contact';
require_once __DIR__ . '/includes/header.php';
?>

<?= renderBreadcrumb([['label' => 'Home', 'url' => 'index.php'], ['label' => 'Contact', 'url' => '']]) ?>

<h1 class="section-title"><i class="bi bi-envelope"></i> Contact Us</h1>
<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="card rounded-card h-100">
            <div class="card-header bg-transparent border-bottom"><strong>RSK World – Project by</strong></div>
            <div class="card-body">
                <p class="mb-2"><strong>Author:</strong> <?= e(RSK_AUTHOR) ?> (Founder - RSK World)</p>
                <p class="mb-2"><i class="bi bi-globe"></i> <a href="<?= e(RSK_WEBSITE) ?>"><?= e(RSK_WEBSITE) ?></a></p>
                <p class="mb-2"><i class="bi bi-envelope"></i> <?= e(RSK_EMAIL) ?></p>
                <p class="mb-2"><i class="bi bi-telephone"></i> <?= e(RSK_PHONE) ?></p>
                <p class="mb-0"><i class="bi bi-geo-alt"></i> <?= e(RSK_ADDRESS) ?></p>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card rounded-card">
            <div class="card-header bg-transparent border-bottom"><strong>Send a message</strong></div>
            <div class="card-body">
                <?php if ($sent): ?>
                <div class="alert alert-success">Thank you. We will get back to you soon.</div>
                <?php else: ?>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Your Name *</label>
                        <input type="text" name="name" class="form-control" value="<?= e($_POST['name'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" value="<?= e($_POST['email'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <input type="text" name="subject" class="form-control" value="<?= e($_POST['subject'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message *</label>
                        <textarea name="message" class="form-control" rows="4" required><?= e($_POST['message'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
