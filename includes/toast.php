<?php
$serverToasts = [];

if (isset($_SESSION['toast'])) {
    $toastData = $_SESSION['toast'];
    unset($_SESSION['toast']);
    if (is_array($toastData) && !empty($toastData['message'])) {
        $serverToasts[] = [
            'message' => (string)$toastData['message'],
            'type' => (string)($toastData['type'] ?? 'success'),
        ];
    } elseif (is_string($toastData) && $toastData !== '') {
        $serverToasts[] = [
            'message' => $toastData,
            'type' => 'success',
        ];
    }
}

if (!empty($_SESSION['flash']) && is_string($_SESSION['flash'])) {
    $serverToasts[] = [
        'message' => $_SESSION['flash'],
        'type' => 'success',
    ];
    unset($_SESSION['flash']);
}
?>
<div class="toast-container" id="toast-container" aria-live="polite" aria-atomic="false"></div>
<script>
(function () {
    const ICONS = {
        success: '✓',
        error: '!',
        warning: '!',
        info: 'i'
    };

    function getContainer() {
        return document.getElementById('toast-container');
    }

    window.showToast = function (message, type, duration) {
        if (!message) return;
        const container = getContainer();
        if (!container) return;

        const kind = ICONS[type] ? type : 'success';
        const timeoutMs = typeof duration === 'number' ? duration : 4500;

        const toast = document.createElement('div');
        toast.className = 'toast toast--' + kind;
        toast.setAttribute('role', kind === 'error' ? 'alert' : 'status');

        const icon = document.createElement('span');
        icon.className = 'toast__icon';
        icon.setAttribute('aria-hidden', 'true');
        icon.textContent = ICONS[kind];

        const text = document.createElement('span');
        text.className = 'toast__message';
        text.textContent = message;

        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'toast__close';
        closeBtn.setAttribute('aria-label', 'Fermer la notification');
        closeBtn.textContent = '×';

        toast.appendChild(icon);
        toast.appendChild(text);
        toast.appendChild(closeBtn);

        let timerId = null;
        let remaining = timeoutMs;
        let startedAt = Date.now();

        function dismiss() {
            if (timerId) {
                clearTimeout(timerId);
                timerId = null;
            }
            if (toast.classList.contains('is-leaving')) return;
            toast.classList.add('is-leaving');
            setTimeout(function () {
                toast.remove();
            }, 220);
        }

        closeBtn.addEventListener('click', dismiss);

        if (timeoutMs > 0) {
            const progress = document.createElement('span');
            progress.className = 'toast__progress';
            progress.style.animationDuration = timeoutMs + 'ms';
            toast.appendChild(progress);

            const startTimer = function () {
                startedAt = Date.now();
                timerId = setTimeout(dismiss, remaining);
            };

            toast.addEventListener('mouseenter', function () {
                if (timerId) {
                    clearTimeout(timerId);
                    timerId = null;
                    remaining = Math.max(0, remaining - (Date.now() - startedAt));
                }
            });

            toast.addEventListener('mouseleave', function () {
                if (!toast.classList.contains('is-leaving')) {
                    startTimer();
                }
            });

            startTimer();
        }

        container.appendChild(toast);
    };

    document.addEventListener('DOMContentLoaded', function () {
        const queued = <?= json_encode($serverToasts, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        const seen = new Set();

        queued.forEach(function (item) {
            if (item && item.message && !seen.has(item.message)) {
                seen.add(item.message);
                window.showToast(item.message, item.type);
            }
        });

        document.querySelectorAll('.notice--success, .notice--error').forEach(function (el) {
            const msg = (el.textContent || '').trim();
            if (!msg || seen.has(msg)) return;
            seen.add(msg);
            const type = el.classList.contains('notice--error') ? 'error' : 'success';
            window.showToast(msg, type);
        });
    });
})();
</script>
