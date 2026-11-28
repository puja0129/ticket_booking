(function (window, document) {
    'use strict';

    var TOAST_DURATION = 4800;
    var ICONS = {
        success: 'fa-solid fa-circle-check',
        error: 'fa-solid fa-circle-xmark',
        warning: 'fa-solid fa-triangle-exclamation',
        info: 'fa-solid fa-circle-info'
    };
    var TITLES = {
        success: 'Success',
        error: 'Action Failed',
        warning: 'Attention',
        info: 'Information'
    };

    function getToastContainer() {
        var existing = document.getElementById('gsrtc-toast-container');
        if (existing) {
            return existing;
        }
        var container = document.createElement('div');
        container.id = 'gsrtc-toast-container';
        container.className = 'gsrtc-toast-container';
        container.setAttribute('aria-live', 'polite');
        container.setAttribute('aria-atomic', 'false');
        document.body.appendChild(container);
        return container;
    }

    function showToast(message, type, title) {
        if (!message) {
            return;
        }
        var safeType = (type && ICONS[type]) ? type : 'info';
        var container = getToastContainer();

        var toast = document.createElement('div');
        toast.className = 'gsrtc-toast gsrtc-toast-' + safeType;
        toast.setAttribute('role', 'status');

        var iconWrap = document.createElement('div');
        iconWrap.className = 'gsrtc-toast-icon';
        var icon = document.createElement('i');
        icon.className = ICONS[safeType];
        iconWrap.appendChild(icon);

        var body = document.createElement('div');
        body.className = 'gsrtc-toast-body';

        var heading = document.createElement('div');
        heading.className = 'gsrtc-toast-title';
        heading.textContent = title || TITLES[safeType];

        var text = document.createElement('div');
        text.className = 'gsrtc-toast-msg';
        text.textContent = String(message);

        body.appendChild(heading);
        body.appendChild(text);

        var closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'gsrtc-toast-close';
        closeBtn.setAttribute('aria-label', 'Close notification');
        closeBtn.innerHTML = '&times;';

        toast.appendChild(iconWrap);
        toast.appendChild(body);
        toast.appendChild(closeBtn);
        container.appendChild(toast);

        window.requestAnimationFrame(function () {
            toast.classList.add('is-visible');
        });

        var timer = null;
        function dismiss() {
            if (timer) {
                window.clearTimeout(timer);
                timer = null;
            }
            toast.classList.remove('is-visible');
            window.setTimeout(function () {
                if (toast.parentNode) {
                    toast.parentNode.removeChild(toast);
                }
            }, 260);
        }

        closeBtn.addEventListener('click', dismiss);
        toast.addEventListener('mouseenter', function () {
            if (timer) {
                window.clearTimeout(timer);
                timer = null;
            }
        });
        toast.addEventListener('mouseleave', function () {
            timer = window.setTimeout(dismiss, 2200);
        });
        timer = window.setTimeout(dismiss, TOAST_DURATION);
    }

    function initServerToasts() {
        var dataEl = document.getElementById('gsrtc-toast-data');
        if (!dataEl) {
            return;
        }
        var raw = dataEl.getAttribute('data-toasts');
        if (!raw) {
            return;
        }
        try {
            var items = JSON.parse(raw);
            if (Array.isArray(items)) {
                items.forEach(function (item, idx) {
                    if (item && item.message) {
                        window.setTimeout(function () {
                            showToast(item.message, item.type || 'info', item.title || '');
                        }, idx * 140);
                    }
                });
            }
        } catch (err) {
            // Ignore malformed payload gracefully
        }
    }

    // Custom Confirmation Modal (replaces browser confirm())
    var modalState = {
        overlay: null,
        onConfirm: null,
        lastFocus: null
    };

    function ensureConfirmModal() {
        if (modalState.overlay) {
            return modalState.overlay;
        }

        var overlay = document.createElement('div');
        overlay.id = 'gsrtc-confirm-modal';
        overlay.className = 'gsrtc-modal-overlay';
        overlay.setAttribute('role', 'dialog');
        overlay.setAttribute('aria-modal', 'true');
        overlay.setAttribute('aria-labelledby', 'gsrtc-confirm-title');
        overlay.innerHTML =
            '<div class="gsrtc-modal-dialog">' +
                '<div class="gsrtc-modal-header">' +
                    '<div class="gsrtc-modal-icon" id="gsrtc-confirm-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>' +
                    '<div>' +
                        '<h4 class="gsrtc-modal-title" id="gsrtc-confirm-title">Confirm Action</h4>' +
                        '<p class="gsrtc-modal-subtitle" id="gsrtc-confirm-subtitle">Please review before continuing</p>' +
                    '</div>' +
                    '<button type="button" class="gsrtc-modal-x" id="gsrtc-confirm-x" aria-label="Close modal">&times;</button>' +
                '</div>' +
                '<div class="gsrtc-modal-body" id="gsrtc-confirm-message">Are you sure?</div>' +
                '<div class="gsrtc-modal-footer">' +
                    '<button type="button" class="gsrtc-modal-btn-cancel" id="gsrtc-confirm-cancel">Cancel</button>' +
                    '<button type="button" class="gsrtc-modal-btn-ok" id="gsrtc-confirm-ok">Confirm</button>' +
                '</div>' +
            '</div>';

        document.body.appendChild(overlay);

        function closeModal() {
            overlay.classList.remove('is-open');
            modalState.onConfirm = null;
            if (modalState.lastFocus && typeof modalState.lastFocus.focus === 'function') {
                modalState.lastFocus.focus();
            }
            modalState.lastFocus = null;
        }

        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) {
                closeModal();
            }
        });
        overlay.querySelector('#gsrtc-confirm-x').addEventListener('click', closeModal);
        overlay.querySelector('#gsrtc-confirm-cancel').addEventListener('click', closeModal);
        overlay.querySelector('#gsrtc-confirm-ok').addEventListener('click', function () {
            var fn = modalState.onConfirm;
            closeModal();
            if (typeof fn === 'function') {
                fn();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && overlay.classList.contains('is-open')) {
                closeModal();
            }
        });

        modalState.overlay = overlay;
        return overlay;
    }

    function openConfirmModal(options, callback) {
        var overlay = ensureConfirmModal();
        modalState.lastFocus = document.activeElement;
        modalState.onConfirm = callback;

        var titleEl = overlay.querySelector('#gsrtc-confirm-title');
        var subtitleEl = overlay.querySelector('#gsrtc-confirm-subtitle');
        var msgEl = overlay.querySelector('#gsrtc-confirm-message');
        var okBtn = overlay.querySelector('#gsrtc-confirm-ok');
        var iconBox = overlay.querySelector('#gsrtc-confirm-icon');

        titleEl.textContent = options.title || 'Confirm Deletion';
        subtitleEl.textContent = options.subtitle || 'This action cannot be undone cleanly';
        msgEl.textContent = options.message || 'Are you sure you want to proceed?';
        okBtn.textContent = options.confirmText || 'Delete Record';

        if (options.variant === 'navy') {
            okBtn.className = 'gsrtc-modal-btn-ok is-navy';
            iconBox.className = 'gsrtc-modal-icon is-navy';
            iconBox.innerHTML = '<i class="fa-solid fa-circle-question"></i>';
        } else {
            okBtn.className = 'gsrtc-modal-btn-ok is-danger';
            iconBox.className = 'gsrtc-modal-icon is-danger';
            iconBox.innerHTML = '<i class="fa-solid fa-trash-can"></i>';
        }

        overlay.classList.add('is-open');
        window.setTimeout(function () {
            overlay.querySelector('#gsrtc-confirm-cancel').focus();
        }, 40);
    }

    function initConfirmHandlers() {
        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (!form || !form.matches || !form.matches('form[data-confirm]')) {
                return;
            }
            if (form.getAttribute('data-confirmed') === '1') {
                return;
            }
            e.preventDefault();
            openConfirmModal({
                title: form.getAttribute('data-confirm-title') || 'Confirm Deletion',
                subtitle: form.getAttribute('data-confirm-subtitle') || 'Permanent database record update',
                message: form.getAttribute('data-confirm') || 'Are you sure you want to delete this record?',
                confirmText: form.getAttribute('data-confirm-btn') || 'Yes, Delete',
                variant: form.getAttribute('data-confirm-variant') || 'danger'
            }, function () {
                form.setAttribute('data-confirmed', '1');
                form.submit();
            });
        });

        document.addEventListener('click', function (e) {
            var trigger = e.target && e.target.closest ? e.target.closest('[data-confirm]:not(form)') : null;
            if (!trigger) {
                return;
            }
            if (trigger.tagName === 'BUTTON' && trigger.form && trigger.form.hasAttribute('data-confirm')) {
                return;
            }
            e.preventDefault();
            var href = trigger.getAttribute('href');
            openConfirmModal({
                title: trigger.getAttribute('data-confirm-title') || 'Confirm Action',
                subtitle: trigger.getAttribute('data-confirm-subtitle') || 'Please confirm to continue',
                message: trigger.getAttribute('data-confirm'),
                confirmText: trigger.getAttribute('data-confirm-btn') || 'Confirm',
                variant: trigger.getAttribute('data-confirm-variant') || 'danger'
            }, function () {
                if (trigger.form) {
                    trigger.form.setAttribute('data-confirmed', '1');
                    trigger.form.submit();
                } else if (href) {
                    window.location.href = href;
                }
            });
        });
    }

    function initFormValidation() {
        var forms = document.querySelectorAll('form.gsrtc-validate, form.admin-validate');
        forms.forEach(function (form) {
            form.setAttribute('novalidate', 'novalidate');
            form.addEventListener('submit', function (e) {
                var fields = form.querySelectorAll('input, select, textarea');
                var firstInvalid = null;

                fields.forEach(function (field) {
                    if (field.disabled || field.type === 'hidden' || field.type === 'submit' || field.type === 'button') {
                        return;
                    }
                    if (field.type !== 'password' && typeof field.value === 'string' && field.tagName !== 'SELECT') {
                        field.value = field.value.trim();
                    }

                    var errorMsg = '';
                    if (!field.checkValidity()) {
                        if (field.validity.valueMissing) {
                            errorMsg = 'This field is required.';
                        } else if (field.validity.typeMismatch && field.type === 'email') {
                            errorMsg = 'Please enter a valid email address.';
                        } else if (field.validity.patternMismatch) {
                            errorMsg = field.getAttribute('data-error') || field.getAttribute('title') || 'Please match the requested format.';
                        } else if (field.validity.tooShort) {
                            errorMsg = 'Must be at least ' + field.getAttribute('minlength') + ' characters.';
                        } else if (field.validity.rangeUnderflow) {
                            errorMsg = 'Value must be at least ' + field.getAttribute('min') + '.';
                        } else {
                            errorMsg = field.validationMessage || 'Invalid value.';
                        }
                    } else if (field.tagName === 'SELECT' && field.hasAttribute('required') && (field.value === '' || field.value === '0')) {
                        errorMsg = 'Please select an option.';
                    }

                    var group = field.closest('.form-group, .admin-field, .mb-3, .mb-4') || field.parentNode;
                    var errEl = group ? group.querySelector('.gsrtc-field-error') : null;

                    if (errorMsg) {
                        field.classList.add('is-invalid');
                        if (!errEl && group) {
                            errEl = document.createElement('div');
                            errEl.className = 'gsrtc-field-error';
                            group.appendChild(errEl);
                        }
                        if (errEl) {
                            errEl.textContent = errorMsg;
                            errEl.style.display = 'block';
                        }
                        if (!firstInvalid) {
                            firstInvalid = field;
                        }
                    } else {
                        field.classList.remove('is-invalid');
                        if (errEl) {
                            errEl.style.display = 'none';
                        }
                    }
                });

                if (firstInvalid) {
                    e.preventDefault();
                    firstInvalid.focus();
                    showToast('Please fix the highlighted form fields before continuing.', 'warning', 'Validation Required');
                }
            });
        });
    }

    function initPasswordToggles() {
        document.addEventListener('click', function (e) {
            var btn = e.target && e.target.closest ? e.target.closest('[data-password-toggle]') : null;
            if (!btn) {
                return;
            }
            var targetId = btn.getAttribute('data-password-toggle');
            var input = targetId ? document.getElementById(targetId) : null;
            if (!input) {
                return;
            }
            var icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                if (icon) {
                    icon.className = 'fa-regular fa-eye-slash';
                }
            } else {
                input.type = 'password';
                if (icon) {
                    icon.className = 'fa-regular fa-eye';
                }
            }
        });
    }

    function initSiteHeader() {
        var header = document.getElementById('gsrtcSiteHeader');
        if (!header) {
            return;
        }
        var menuBtn = document.getElementById('siteMenuToggle');
        var panel = document.getElementById('siteNavPanel');
        var backdrop = document.getElementById('siteNavBackdrop');
        var ddTriggers = header.querySelectorAll('.site-dd-trigger');

        function closeDropdowns() {
            header.querySelectorAll('.site-dd.is-open').forEach(function (dd) {
                dd.classList.remove('is-open');
                var btn = dd.querySelector('.site-dd-trigger');
                if (btn) {
                    btn.setAttribute('aria-expanded', 'false');
                }
            });
        }

        function setMobileMenu(open) {
            if (!menuBtn || !panel) {
                return;
            }
            panel.classList.toggle('is-open', open);
            if (backdrop) {
                backdrop.classList.toggle('is-open', open);
            }
            menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (!open) {
                closeDropdowns();
            }
        }

        if (menuBtn && panel) {
            menuBtn.addEventListener('click', function () {
                setMobileMenu(!panel.classList.contains('is-open'));
            });
        }

        if (backdrop) {
            backdrop.addEventListener('click', function () {
                setMobileMenu(false);
            });
        }

        ddTriggers.forEach(function (trigger) {
            trigger.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                var parent = trigger.closest('.site-dd');
                if (!parent) {
                    return;
                }
                var wasOpen = parent.classList.contains('is-open');
                closeDropdowns();
                if (!wasOpen) {
                    parent.classList.add('is-open');
                    trigger.setAttribute('aria-expanded', 'true');
                }
            });
        });

        document.addEventListener('click', function (e) {
            if (!header.contains(e.target)) {
                closeDropdowns();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeDropdowns();
                setMobileMenu(false);
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth >= 992 && panel && panel.classList.contains('is-open')) {
                setMobileMenu(false);
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initSiteHeader();
        initServerToasts();
        initConfirmHandlers();
        initFormValidation();
        initPasswordToggles();
    });

    window.gsrtcToast = showToast;
    window.gsrtcConfirm = openConfirmModal;
})(window, document);
