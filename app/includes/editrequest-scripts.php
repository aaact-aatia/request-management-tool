<script src="<?= htmlspecialchars(app_path('')) ?>/public/js/file-manager.js?v=<?= (int) @filemtime(__DIR__ . '/../public/js/file-manager.js') ?>"></script>
<script src="<?= htmlspecialchars(app_path('')) ?>/public/js/ajax-dropdowns.js"></script>
<script>
// Sprint date validation (editrequest-specific)
document.addEventListener('DOMContentLoaded', function () {
    const requestForm = document.querySelector('form[action*="editrequest.php"]');
    const focusTarget = '<?php echo htmlspecialchars((string) ($focusTarget ?? ''), ENT_QUOTES, 'UTF-8'); ?>';
    const focusMap = {
        update: 'update-status-message',
        upload: 'upload-status-message',
        log: 'log-status-message'
    };

    const targetId = focusMap[focusTarget] || '';
    if (targetId) {
        const target = document.getElementById(targetId);
        if (target) {
            target.focus();
        }

        const cleanUrl = new URL(window.location.href);
        cleanUrl.searchParams.delete('status');
        cleanUrl.searchParams.delete('focus');
        window.history.replaceState(window.history.state, '', cleanUrl);
    }

    if (requestForm) {
        let allowNavigation = false;
        const requestId = <?= json_encode((int) ($requestuid ?? 0)) ?>;
        const status = <?= json_encode((string) ($status ?? '')) ?>;
        const savedStateKey = 'rmt-edit-saved-' + requestId;

        const currentValues = function () {
            const values = new Map();
            Array.from(requestForm.elements).forEach(function (element) {
                if (
                    !element.name
                    || element.disabled
                    || element.type === 'button'
                    || element.type === 'submit'
                    || element.type === 'file'
                ) {
                    return;
                }
                if ((element.type === 'checkbox' || element.type === 'radio') && !element.checked) {
                    return;
                }
                if (!values.has(element.name)) {
                    values.set(element.name, []);
                }
                values.get(element.name).push(element.value);
            });
            return JSON.stringify(Array.from(values.entries()));
        };
        let initialValues = currentValues();
        if (['success', 'uploadsuccess', 'logsuccess', 'resolvedemailsent'].includes(status)) {
            sessionStorage.setItem(savedStateKey, String(Date.now()));
        } else if (status !== '') {
            sessionStorage.removeItem(savedStateKey);
        }

        const hasUnsavedChanges = function () {
            return currentValues() !== initialValues;
        };

        requestForm.addEventListener('submit', function (event) {
            const submitterValue = event.submitter ? event.submitter.value : '';
            if (submitterValue === 'add_log') {
                const communicationInput = document.getElementById('adminnotes');
                if (communicationInput && communicationInput.value.trim() === '') {
                    communicationInput.setCustomValidity('<?php echo addslashes(htmlspecialchars($t['log_required_message'], ENT_QUOTES, 'UTF-8')); ?>');
                    communicationInput.reportValidity();
                    event.preventDefault();
                    return;
                }
            }

            allowNavigation = ['update_request', 'upload_files', 'add_log'].includes(submitterValue);
        });

        const communicationInput = document.getElementById('adminnotes');
        const nonLogSubmitButtons = requestForm.querySelectorAll('button[type="submit"], input[type="submit"]');
        if (communicationInput) {
            nonLogSubmitButtons.forEach(function (button) {
                if (button.value !== 'add_log') {
                    button.addEventListener('click', function () {
                        communicationInput.setCustomValidity('');
                    });
                }
            });
        }
        if (communicationInput) {
            communicationInput.addEventListener('input', function () {
                this.setCustomValidity('');
            });
        }

        window.addEventListener('beforeunload', function (event) {
            if (allowNavigation || !hasUnsavedChanges()) {
                return;
            }

            event.preventDefault();
            event.returnValue = '<?php echo addslashes(htmlspecialchars($t['unsaved_changes_warning'], ENT_QUOTES, 'UTF-8')); ?>';
        });

        window.addEventListener('pageshow', function (event) {
            if (!event.persisted) {
                return;
            }

            const savedAt = Number(sessionStorage.getItem(savedStateKey) || 0);
            if (savedAt > 0 && Date.now() - savedAt < 300000) {
                initialValues = currentValues();
                sessionStorage.removeItem(savedStateKey);
            }

            document.querySelectorAll(
                '#update-status-message, #upload-status-message, #log-status-message'
            ).forEach(function (statusMessage) {
                statusMessage.hidden = true;
            });
            allowNavigation = false;
        });
    }

    const startDateInput = document.getElementById('firstsprintstartdate');
    const endDateInput = document.getElementById('firstsprintenddate');
    if (startDateInput && endDateInput) {
        startDateInput.addEventListener('change', function () {
            endDateInput.min = this.value;
        });
    }

    const departmentInput = document.getElementById('departmentagency');
    const departmentOptions = document.getElementById('departmentagency-options');
    const departmentReview = document.getElementById('departmentagency-review');
    if (departmentInput && departmentOptions && departmentReview && !departmentInput.readOnly) {
        const recognizedDepartments = new Set();
        Array.from(departmentOptions.options).forEach(function (option) {
            [option.value, option.dataset.name, option.dataset.abbreviation].forEach(function (value) {
                if (value && value.trim() !== '') {
                    recognizedDepartments.add(value.trim().toLocaleLowerCase());
                }
            });
        });

        const updateDepartmentReview = function () {
            const value = departmentInput.value.trim().toLocaleLowerCase();
            const needsReview = value !== '' && !recognizedDepartments.has(value);
            departmentReview.hidden = !needsReview;

            const describedBy = new Set((departmentInput.getAttribute('aria-describedby') || '').split(/\s+/).filter(Boolean));
            if (needsReview) {
                describedBy.add('departmentagency-review');
            } else {
                describedBy.delete('departmentagency-review');
            }
            departmentInput.setAttribute('aria-describedby', Array.from(describedBy).join(' '));
        };

        departmentInput.addEventListener('input', updateDepartmentReview);
        departmentInput.addEventListener('change', updateDepartmentReview);
    }
});
</script>

