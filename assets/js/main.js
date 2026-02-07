/*
 * E-commerce Platform - rskworld.in | Front-end. Author: Molla Samser (RSK World) | Year: 2026
 */

function showToast(message, type) {
    type = type || 'success';
    var container = document.getElementById('toastContainer');
    if (!container) return;
    var el = document.createElement('div');
    el.className = 'toast-msg';
    el.setAttribute('role', 'alert');
    el.innerHTML = '<i class="bi bi-check-circle-fill"></i><span>' + (message || 'Added to cart') + '</span>';
    container.appendChild(el);
    setTimeout(function() {
        el.style.opacity = '0';
        el.style.transform = 'translateX(100%)';
        setTimeout(function() { el.remove(); }, 300);
    }, 2500);
}

document.addEventListener('DOMContentLoaded', function() {
    // Add to cart form: show toast and optionally redirect
    document.querySelectorAll('.add-to-cart-form').forEach(function(form) {
        form.addEventListener('submit', function() {
            var action = form.querySelector('input[name="action"]');
            if (action && action.value === 'add') {
                var href = form.getAttribute('action') || 'cart.php';
                if (href.indexOf('cart.php') !== -1) {
                    showToast('Added to cart');
                }
            }
        });
    });

    // Back to top
    var backBtn = document.getElementById('backToTop');
    if (backBtn) {
        window.addEventListener('scroll', function() {
            backBtn.classList.toggle('visible', window.pageYOffset > 300);
        });
        backBtn.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // Confirm remove from cart (cart page has its own onsubmit confirm)
    document.querySelectorAll('form[action*="cart.php"]').forEach(function(form) {
        var actionInput = form.querySelector('input[name="action"]');
        if (actionInput && actionInput.value === 'remove') {
            form.addEventListener('submit', function(e) {
                if (!confirm('Remove this item from cart?')) e.preventDefault();
            });
        }
    });
});
