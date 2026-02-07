<?php
/*
 * E-commerce Platform - rskworld.in | Footer. Author: Molla Samser (RSK World) | Year: 2026
 */
$footerBase = (strpos($_SERVER['PHP_SELF'] ?? '', '/admin/') !== false) ? '../' : '';
?>
</main>
<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h6><?= e(SITE_NAME) ?></h6>
                <p class="credits mb-0">Product catalog, shopping cart, user authentication, payment integration, and admin dashboard. Built with PHP &amp; MySQL.</p>
            </div>
            <div class="col-md-2">
                <h6>Quick Links</h6>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><a href="<?= e($footerBase) ?>index.php">Home</a></li>
                    <li class="mb-2"><a href="<?= e($footerBase) ?>products.php">Products</a></li>
                    <li class="mb-2"><a href="<?= e($footerBase) ?>cart.php">Cart</a></li>
                    <li class="mb-2"><a href="<?= e($footerBase) ?>contact.php">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6>Account</h6>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><a href="<?= e($footerBase) ?>login.php">Login</a></li>
                    <li class="mb-2"><a href="<?= e($footerBase) ?>register.php">Register</a></li>
                    <li class="mb-2"><a href="<?= e($footerBase) ?>my-orders.php">My Orders</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6>Project by RSK World</h6>
                <p class="credits mb-1"><?= e(RSK_AUTHOR) ?> (Founder)</p>
                <p class="mb-1"><a href="<?= e(RSK_WEBSITE) ?>"><?= e(RSK_WEBSITE) ?></a></p>
                <p class="mb-1"><?= e(RSK_EMAIL) ?></p>
                <p class="mb-0"><?= e(RSK_PHONE) ?> · <?= e(RSK_ADDRESS) ?></p>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; <?= RSK_YEAR ?> RSK World. E-commerce Platform — rskworld.in
        </div>
    </div>
</footer>
<button type="button" class="back-to-top" id="backToTop" aria-label="Back to top"><i class="bi bi-arrow-up"></i></button>
<div class="toast-container" id="toastContainer"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e($footerBase) ?>assets/js/main.js"></script>
</body>
</html>
