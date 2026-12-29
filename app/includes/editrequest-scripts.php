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
    }

    if (requestForm) {
        const initialValues = new Map();
        let allowNavigation = false;

        Array.from(requestForm.elements).forEach(function (element) {
            if (!element.name || element.type === 'button' || element.type === 'submit' || element.type === 'file') {
                return;
            }

            const initialValue = element.type === 'checkbox' || element.type === 'radio'
                ? element.checked
                : element.value;
            initialValues.set(element, initialValue);
        });

        const hasUnsavedChanges = function () {
            return Array.from(initialValues.entries()).some(function (entry) {
                const element = entry[0];
                const initialValue = entry[1];
                const currentValue = element.type === 'checkbox' || element.type === 'radio'
                    ? element.checked
                    : element.value;
                return currentValue !== initialValue;
            });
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

            allowNavigation = submitterValue === 'update_request' || submitterValue === 'add_log';
        });

        const communicationInput = document.getElementById('adminnotes');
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

