<?php
$toastMessage = '';
$toastType = 'success';

if (!empty($_SESSION['toast'])) {
    if (is_array($_SESSION['toast'])) {
        $toastMessage = $_SESSION['toast']['message'] ?? '';
        $toastType = $_SESSION['toast']['type'] ?? 'success';
    } else {
        $toastMessage = (string)$_SESSION['toast'];
    }
    unset($_SESSION['toast']);
} elseif (!empty($_SESSION['flash'])) {
    $toastMessage = (string)$_SESSION['flash'];
    unset($_SESSION['flash']);
}
?>
<div class="toast-container" id="toast-container"></div>
<script>
function showToast(message, type = 'success') {
    if (!message) return;
    const container = document.getElementById('toast-container');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = 'toast toast--' + type;
    toast.innerHTML =
        '<span class="toast__icon">' + (type === 'error' ? '!' : '✓') + '</span>' +
        '<span class="toast__message"></span>' +
        '<button type="button" class="toast__close" aria-label="Fermer">×</button>';

    toast.querySelector('.toast__message').textContent = message;

    toast.querySelector('.toast__close').onclick = function () {
        toast.remove();
    };

    container.appendChild(toast);

    setTimeout(function () {
        toast.remove();
    }, 4000);
}

<?php if ($toastMessage !== ''): ?>
    showToast(<?= json_encode($toastMessage) ?>, <?= json_encode($toastType) ?>);
<?php endif; ?>

document.querySelectorAll('.notice--success, .notice--error').forEach(function (el) {
    const msg = el.textContent.trim();
    if (msg) {
        showToast(msg, el.classList.contains('notice--error') ? 'error' : 'success');
    }
});
</script>
