(function ($) {
    "use strict";

    /*
    |--------------------------------------------------------------------------
    | GLOBAL AJAX SETUP
    |--------------------------------------------------------------------------
    */

    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            "Accept": "application/json"
        }
    });


    /*
    |--------------------------------------------------------------------------
    | DOCUMENT READY
    |--------------------------------------------------------------------------
    */

    $(document).ready(function () {

        CRM.init();

    });


    /*
    |--------------------------------------------------------------------------
    | CRM GLOBAL
    |--------------------------------------------------------------------------
    */

    window.CRM = window.CRM || {};


    /*
    |--------------------------------------------------------------------------
    | INITIALIZATION
    |--------------------------------------------------------------------------
    */

    CRM.init = function () {

        CRM.datePicker.init();

        CRM.agreementDocuments.init();

        CRM.images.init();

        CRM.vehicleDocuments.init();

        CRM.language.init();

        CRM.flash.init();

        CRM.tooltips.init();

        CRM.animations.init();

        CRM.ajax.init();

        CRM.confirm.init();

        CRM.forms.init();

        CRM.commonEvents.init();

    };


    /*
    |--------------------------------------------------------------------------
    | FLATPICKR DATE INPUTS
    |--------------------------------------------------------------------------
    */

    CRM.datePicker = {

        init: function () {
            if (typeof window.flatpickr !== "function") {
                return;
            }

            const dateFormat = document.documentElement.dataset.crmDateFormat || "d M Y";
            const configuredTimeFormat = document.documentElement.dataset.crmTimeFormat || "H:i";
            const useTwelveHourTime = configuredTimeFormat === "h:i A";
            const timeFormat = useTwelveHourTime ? "h:i K" : configuredTimeFormat;

            document.querySelectorAll("[data-flatpickr]").forEach(function (input) {
                if (input._flatpickr) {
                    return;
                }

                window.flatpickr(input, {
                    enableTime: input.dataset.enableTime === "true",
                    dateFormat: input.dataset.dateFormat || "Y-m-d",
                    altInput: true,
                    altFormat: input.dataset.enableTime === "true" ? dateFormat + " " + timeFormat : dateFormat,
                    time_24hr: !useTwelveHourTime,
                    altInputClass: input.className,
                    allowInput: true,
                    disableMobile: true,
                    locale: {
                        firstDayOfWeek: 1
                    }
                });
            });
        }

    };


    /*
    |--------------------------------------------------------------------------
    | IMAGE PICKER
    |--------------------------------------------------------------------------
    */

    CRM.images = {

        init: function () {
            document.querySelectorAll('[data-image-picker]').forEach(function (picker) {
                if (picker.dataset.initialized === 'true') {
                    return;
                }

                const input = picker.querySelector('[data-image-input]');
                const browseButton = picker.querySelector('[data-image-browse]');
                const fileName = picker.querySelector('[data-image-name]');
                const preview = picker.parentElement.querySelector('[data-image-preview]');
                const error = picker.parentElement.querySelector('[data-image-error]');
                const previewUrls = [];

                if (!input || !preview || !error || !fileName) {
                    return;
                }

                picker.dataset.initialized = 'true';

                function clearPreview() {
                    previewUrls.forEach(function (previewUrl) {
                        URL.revokeObjectURL(previewUrl);
                    });
                    previewUrls.length = 0;
                    preview.replaceChildren();
                    preview.classList.add('d-none');
                }

                function renderFiles(files) {
                    error.textContent = '';
                    error.classList.add('d-none');
                    clearPreview();

                    if (!files.length) {
                        fileName.textContent = 'Drop images here or browse';
                        return;
                    }

                    const allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
                    const invalidFile = files.find(function (file) {
                        const extension = file.name.split('.').pop().toLowerCase();
                        return !allowedExtensions.includes(extension) || file.size > 1 * 1024 * 1024;
                    });

                    if (files.length > 10 || invalidFile) {
                        const extension = invalidFile?.name.split('.').pop().toLowerCase();
                        error.textContent = files.length > 10
                            ? 'Choose up to 10 images.'
                            : !allowedExtensions.includes(extension)
                                ? 'Choose JPG, PNG, or WebP images only.'
                                : 'Each image must be 1 MB or smaller.';
                        error.classList.remove('d-none');
                        input.value = '';
                        fileName.textContent = 'Drop images here or browse';
                        return;
                    }

                    fileName.textContent = files.length === 1 ? files[0].name : files.length + ' images selected';
                    preview.classList.remove('d-none');

                    files.forEach(function (file) {
                        const previewUrl = URL.createObjectURL(file);
                        previewUrls.push(previewUrl);

                        const item = document.createElement('div');
                        item.className = 'agreement-document-preview-item';

                        const image = document.createElement('img');
                        image.className = 'agreement-document-image';
                        image.src = previewUrl;
                        image.alt = file.name + ' preview';

                        const name = document.createElement('span');
                        name.className = 'agreement-document-preview-name';
                        name.textContent = file.name;

                        item.append(image, name);
                        preview.append(item);
                    });
                }

                input.addEventListener('change', function () {
                    renderFiles(Array.from(input.files));
                });

                picker.addEventListener('click', function (event) {
                    if (event.target === input || event.target.closest('[data-image-browse]')) {
                        return;
                    }
                    input.click();
                });

                picker.addEventListener('keydown', function (event) {
                    if (event.target !== picker || !['Enter', ' '].includes(event.key)) {
                        return;
                    }
                    event.preventDefault();
                    input.click();
                });

                if (browseButton) {
                    browseButton.addEventListener('click', function (event) {
                        event.preventDefault();
                        event.stopPropagation();
                        input.click();
                    });
                }

                picker.addEventListener('dragover', function (event) {
                    event.preventDefault();
                    picker.classList.add('is-dragging');
                });

                picker.addEventListener('dragleave', function () {
                    picker.classList.remove('is-dragging');
                });

                picker.addEventListener('drop', function (event) {
                    event.preventDefault();
                    picker.classList.remove('is-dragging');

                    if (event.dataTransfer.files.length) {
                        input.files = event.dataTransfer.files;
                        renderFiles(Array.from(input.files));
                    }
                });
            });
        }

    };


    /*
    |--------------------------------------------------------------------------
    | VEHICLE DOCUMENT ROWS
    |--------------------------------------------------------------------------
    */

    CRM.vehicleDocuments = {

        init: function () {
            const rows = document.querySelector('[data-vehicle-document-rows]');
            const template = document.querySelector('[data-vehicle-document-template]');
            const addButton = document.querySelector('[data-add-vehicle-document]');

            if (!rows || !template || !addButton || rows.dataset.initialized === 'true') {
                return;
            }

            rows.dataset.initialized = 'true';

            function initializePicker(picker) {
                if (!picker || picker.dataset.initialized === 'true') {
                    return;
                }

                const input = picker.querySelector('[data-vehicle-document-input]');
                const browseButton = picker.querySelector('[data-vehicle-document-browse]');
                const fileName = picker.querySelector('[data-vehicle-document-name]');
                const preview = picker.parentElement.querySelector('[data-vehicle-document-preview]');
                const error = picker.parentElement.querySelector('[data-vehicle-document-error]');
                const previewUrls = [];

                if (!input || !fileName || !preview || !error) {
                    return;
                }

                picker.dataset.initialized = 'true';

                function clearPreview() {
                    previewUrls.forEach(function (previewUrl) {
                        URL.revokeObjectURL(previewUrl);
                    });
                    previewUrls.length = 0;
                    preview.replaceChildren();
                    preview.classList.add('d-none');
                }

                picker.cleanupPreview = clearPreview;

                function renderFile(file) {
                    error.textContent = '';
                    error.classList.add('d-none');
                    clearPreview();

                    if (!file) {
                        fileName.textContent = 'Drop file here or browse';
                        return;
                    }

                    const extension = file.name.split('.').pop().toLowerCase();
                    const isImage = ['jpg', 'jpeg', 'png', 'webp'].includes(extension);
                    const maxBytes = (isImage ? 1 : 5) * 1024 * 1024;
                    if (!['pdf', 'jpg', 'jpeg', 'png', 'webp'].includes(extension) || file.size > maxBytes) {
                        error.textContent = !['pdf', 'jpg', 'jpeg', 'png', 'webp'].includes(extension)
                            ? 'Choose a PDF or image file.'
                            : isImage ? 'Images must be 1 MB or smaller.' : 'Files must be 5 MB or smaller.';
                        error.classList.remove('d-none');
                        input.value = '';
                        fileName.textContent = 'Drop file here or browse';
                        return;
                    }

                    fileName.textContent = file.name;
                    const previewUrl = URL.createObjectURL(file);
                    previewUrls.push(previewUrl);
                    preview.classList.remove('d-none');

                    if (['jpg', 'jpeg', 'png', 'webp'].includes(extension)) {
                        const image = document.createElement('img');
                        image.className = 'vehicle-document-image-preview';
                        image.src = previewUrl;
                        image.alt = file.name + ' preview';
                        preview.append(image);
                    } else {
                        const link = document.createElement('a');
                        link.className = 'vehicle-document-pdf-preview';
                        link.href = previewUrl;
                        link.target = '_blank';
                        link.rel = 'noopener';
                        link.setAttribute('aria-label', 'Preview ' + file.name);

                        const icon = document.createElement('i');
                        icon.className = 'bi bi-file-earmark-pdf';
                        icon.setAttribute('aria-hidden', 'true');
                        link.append(icon, document.createTextNode(' Preview PDF'));
                        preview.append(link);
                    }
                }

                input.addEventListener('change', function () {
                    renderFile(input.files[0]);
                });

                picker.addEventListener('click', function (event) {
                    if (event.target === input || event.target.closest('[data-vehicle-document-browse]')) {
                        return;
                    }
                    input.click();
                });

                picker.addEventListener('keydown', function (event) {
                    if (event.target !== picker || !['Enter', ' '].includes(event.key)) {
                        return;
                    }
                    event.preventDefault();
                    input.click();
                });

                browseButton?.addEventListener('click', function (event) {
                    event.preventDefault();
                    event.stopPropagation();
                    input.click();
                });

                picker.addEventListener('dragover', function (event) {
                    event.preventDefault();
                    picker.classList.add('is-dragging');
                });

                picker.addEventListener('dragleave', function () {
                    picker.classList.remove('is-dragging');
                });

                picker.addEventListener('drop', function (event) {
                    event.preventDefault();
                    picker.classList.remove('is-dragging');

                    if (event.dataTransfer.files.length) {
                        input.files = event.dataTransfer.files;
                        renderFile(input.files[0]);
                    }
                });
            }

            rows.querySelectorAll('[data-vehicle-document-picker]').forEach(initializePicker);

            function updateAddButton() {
                addButton.disabled = rows.querySelectorAll('.vehicle-document-row').length >= 10;
            }

            function syncDocumentTypes(changedSelect) {
                const selects = Array.from(rows.querySelectorAll('[data-vehicle-document-type]'));
                const duplicate = changedSelect && changedSelect.value && selects.some(function (select) {
                    return select !== changedSelect && select.value === changedSelect.value;
                });

                if (duplicate) {
                    changedSelect.value = '';
                    const error = changedSelect.parentElement.querySelector('[data-vehicle-document-type-error]');
                    if (error) {
                        error.textContent = 'This document type is already selected.';
                        error.classList.remove('d-none');
                    }
                } else if (changedSelect) {
                    const error = changedSelect.parentElement.querySelector('[data-vehicle-document-type-error]');
                    if (error) {
                        error.textContent = '';
                        error.classList.add('d-none');
                    }
                }

                selects.forEach(function (select) {
                    Array.from(select.options).forEach(function (option) {
                        if (!option.value) {
                            return;
                        }

                        option.disabled = selects.some(function (otherSelect) {
                            return otherSelect !== select && otherSelect.value === option.value;
                        });
                    });
                });
            }

            rows.addEventListener('change', function (event) {
                if (event.target.matches('[data-vehicle-document-type]')) {
                    syncDocumentTypes(event.target);
                }
            });

            addButton.addEventListener('click', function () {
                if (rows.querySelectorAll('.vehicle-document-row').length >= 10) {
                    return;
                }

                const index = Number(rows.dataset.nextIndex || 0);
                const row = template.content.firstElementChild.cloneNode(true);
                row.querySelectorAll('[name]').forEach(function (input) {
                    input.name = input.name.replace('__INDEX__', index);
                });

                rows.dataset.nextIndex = String(index + 1);
                rows.append(row);
                initializePicker(row.querySelector('[data-vehicle-document-picker]'));
                CRM.datePicker.init();
                syncDocumentTypes();
                updateAddButton();
            });

            rows.addEventListener('click', function (event) {
                const removeButton = event.target.closest('[data-remove-vehicle-document]');
                if (!removeButton) {
                    return;
                }

                const row = removeButton.closest('.vehicle-document-row');
                row?.querySelectorAll('[data-vehicle-document-picker]').forEach(function (picker) {
                    picker.cleanupPreview?.();
                });
                row?.remove();
                syncDocumentTypes();
                updateAddButton();
            });

            syncDocumentTypes();
            updateAddButton();
        }

    };


    /*
    |--------------------------------------------------------------------------
    | AGREEMENT DOCUMENT PICKER
    |--------------------------------------------------------------------------
    */

    CRM.agreementDocuments = {

        init: function () {
            document.querySelectorAll('[data-agreement-document-picker]').forEach(function (picker) {
                if (picker.dataset.initialized === 'true') {
                    return;
                }

                const input = picker.querySelector('[data-agreement-document-input]');
                const browseButton = picker.querySelector('[data-agreement-document-browse]');
                const fileName = picker.querySelector('[data-agreement-document-name]');
                const preview = document.querySelector('[data-agreement-document-preview]');
                const error = document.querySelector('[data-agreement-document-error]');
                const existingDocument = document.querySelector('[data-agreement-existing-document]');
                const previewUrls = [];

                if (!input || !preview || !error || !fileName) {
                    return;
                }

                picker.dataset.initialized = 'true';

                function clearPreview() {
                    previewUrls.forEach(function (previewUrl) {
                        URL.revokeObjectURL(previewUrl);
                    });
                    previewUrls.length = 0;

                    preview.replaceChildren();
                    preview.classList.add('d-none');
                }

                function renderFiles(files) {
                    error.textContent = '';
                    error.classList.add('d-none');
                    clearPreview();

                    if (!files.length) {
                        return;
                    }

                    const allowedExtensions = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];

                    const invalidFile = files.find(function (file) {
                        const extension = file.name.split('.').pop().toLowerCase();
                        const isImage = ['jpg', 'jpeg', 'png'].includes(extension);
                        return !allowedExtensions.includes(extension) || file.size > (isImage ? 1 : 5) * 1024 * 1024;
                    });

                    if (invalidFile) {
                        const extension = invalidFile.name.split('.').pop().toLowerCase();
                        error.textContent = !allowedExtensions.includes(extension)
                            ? 'Choose PDF, DOC, DOCX, JPG, or PNG files only.'
                            : ['jpg', 'jpeg', 'png'].includes(extension)
                                ? 'Images must be 1 MB or smaller.'
                                : 'Files must be 5 MB or smaller.';
                        error.classList.remove('d-none');
                        input.value = '';
                        return;
                    }

                    fileName.textContent = files.length === 1 ? files[0].name : files.length + ' files selected';
                    if (existingDocument) {
                        existingDocument.classList.add('d-none');
                    }

                    preview.classList.remove('d-none');
                    preview.classList.add('agreement-document-preview-grid');

                    files.forEach(function (file) {
                        const extension = file.name.split('.').pop().toLowerCase();
                        const item = document.createElement('div');
                        item.className = 'agreement-document-preview-item';

                        if (extension === 'pdf') {
                            const previewUrl = URL.createObjectURL(file);
                            previewUrls.push(previewUrl);
                            const frame = document.createElement('iframe');
                            frame.className = 'agreement-document-frame';
                            frame.src = previewUrl;
                            frame.title = file.name + ' preview';
                            item.append(frame);
                        } else if (['jpg', 'jpeg', 'png'].includes(extension)) {
                            const previewUrl = URL.createObjectURL(file);
                            previewUrls.push(previewUrl);
                            const image = document.createElement('img');
                            image.className = 'agreement-document-image';
                            image.src = previewUrl;
                            image.alt = file.name + ' preview';
                            item.append(image);
                        } else {
                            const documentPreview = document.createElement('div');
                            documentPreview.className = 'agreement-document-file-preview';
                            const icon = document.createElement('i');
                            icon.className = 'bi bi-file-earmark-text';
                            icon.setAttribute('aria-hidden', 'true');
                            const note = document.createElement('span');
                            note.textContent = 'Preview available after saving.';
                            documentPreview.append(icon, note);
                            item.append(documentPreview);
                        }

                        const name = document.createElement('span');
                        name.className = 'agreement-document-preview-name';
                        name.textContent = file.name;
                        item.append(name);
                        preview.append(item);
                    });
                }

                input.addEventListener('change', function () {
                    renderFiles(Array.from(input.files));
                });

                picker.addEventListener('click', function (event) {
                    if (event.target === input || event.target.closest('[data-agreement-document-browse]')) {
                        return;
                    }
                    input.click();
                });

                picker.addEventListener('keydown', function (event) {
                    if (event.target !== picker || !['Enter', ' '].includes(event.key)) {
                        return;
                    }
                    event.preventDefault();
                    input.click();
                });

                if (browseButton) {
                    browseButton.addEventListener('click', function (event) {
                        event.preventDefault();
                        event.stopPropagation();
                        input.click();
                    });
                }

                picker.addEventListener('dragover', function (event) {
                    event.preventDefault();
                    picker.classList.add('is-dragging');
                });

                picker.addEventListener('dragleave', function () {
                    picker.classList.remove('is-dragging');
                });

                picker.addEventListener('drop', function (event) {
                    event.preventDefault();
                    picker.classList.remove('is-dragging');

                    if (event.dataTransfer.files.length) {
                        input.files = event.dataTransfer.files;
                        renderFiles(Array.from(input.files));
                    }
                });
            });
        }

    };


    /*
    |--------------------------------------------------------------------------
    | HINDI TRANSLATIONS
    |--------------------------------------------------------------------------
    */

    CRM.language = {

        storageKey: "crm-hindi-hidden",

        init: function () {
            let isHidden = false;

            try {
                isHidden = window.localStorage.getItem(this.storageKey) === "true";
            } catch (error) {
                isHidden = false;
            }

            this.setHidden(isHidden);

            $(document).on("click", "[data-crm-language-toggle]", function () {
                CRM.language.setHidden(
                    !document.body.classList.contains("crm-hide-hindi")
                );
            });
        },

        setHidden: function (isHidden) {
            document.body.classList.toggle("crm-hide-hindi", isHidden);

            document.querySelectorAll("[data-crm-language-toggle]").forEach(function (button) {
                const action = isHidden ? "Show" : "Hide";
                const label = action + " Hindi translations";
                const state = button.querySelector("[data-language-state]");

                button.setAttribute("aria-label", label);
                button.setAttribute("aria-pressed", String(!isHidden));
                button.setAttribute("title", label);

                if (state) {
                    state.textContent = isHidden ? "Off" : "On";
                }
            });

            try {
                window.localStorage.setItem(this.storageKey, String(isHidden));
            } catch (error) {
                // The preference still works for the current page if storage is unavailable.
            }
        }

    };


    /*
    |--------------------------------------------------------------------------
    | FLASH MESSAGES
    |--------------------------------------------------------------------------
    */

    CRM.flash = {

        init: function () {

            setTimeout(function () {

                $(".crm-flash-wrapper .alert").each(function () {

                    const alert =
                        bootstrap.Alert.getOrCreateInstance(this);

                    alert.close();

                });

            }, 5000);

        }

    };


    /*
    |--------------------------------------------------------------------------
    | TOOLTIPS
    |--------------------------------------------------------------------------
    */

    CRM.tooltips = {

        init: function () {

            document
                .querySelectorAll('[data-bs-toggle="tooltip"]')
                .forEach(function (element) {

                    bootstrap.Tooltip.getOrCreateInstance(
                        element
                    );

                });

        },

        refresh: function (container) {

            const parent =
                container || document;

            parent
                .querySelectorAll('[data-bs-toggle="tooltip"]')
                .forEach(function (element) {

                    bootstrap.Tooltip.getOrCreateInstance(
                        element
                    );

                });

        }

    };


    /*
    |--------------------------------------------------------------------------
    | PAGE / CARD ANIMATIONS
    |--------------------------------------------------------------------------
    */

    CRM.animations = {

        init: function () {

            $(".crm-animate-on-load").each(function (index) {

                const element = $(this);

                setTimeout(function () {

                    element.addClass(
                        "crm-animation-visible"
                    );

                }, index * 80);

            });

        }

    };


    /*
    |--------------------------------------------------------------------------
    | AJAX
    |--------------------------------------------------------------------------
    */

    CRM.ajax = {

        init: function () {
            // Global AJAX foundation.
        },


        /*
        |--------------------------------------------------------------------------
        | GET
        |--------------------------------------------------------------------------
        */

        get: function (url, data, options) {

            return $.ajax($.extend(true, {

                url: url,

                type: "GET",

                data: data || {}

            }, options || {}));

        },


        /*
        |--------------------------------------------------------------------------
        | POST
        |--------------------------------------------------------------------------
        */

        post: function (url, data, options) {

            return $.ajax($.extend(true, {

                url: url,

                type: "POST",

                data: data || {}

            }, options || {}));

        },


        /*
        |--------------------------------------------------------------------------
        | PUT
        |--------------------------------------------------------------------------
        */

        put: function (url, data, options) {

            return $.ajax($.extend(true, {

                url: url,

                type: "PUT",

                data: data || {}

            }, options || {}));

        },


        /*
        |--------------------------------------------------------------------------
        | PATCH
        |--------------------------------------------------------------------------
        */

        patch: function (url, data, options) {

            return $.ajax($.extend(true, {

                url: url,

                type: "PATCH",

                data: data || {}

            }, options || {}));

        },


        /*
        |--------------------------------------------------------------------------
        | DELETE
        |--------------------------------------------------------------------------
        */

        delete: function (url, data, options) {

            return $.ajax($.extend(true, {

                url: url,

                type: "DELETE",

                data: data || {}

            }, options || {}));

        }

    };


    /*
    |--------------------------------------------------------------------------
    | LOADING
    |--------------------------------------------------------------------------
    */

    CRM.loading = {

        show: function (element) {

            const $element = $(element);

            $element
                .addClass("crm-is-loading")
                .attr("aria-busy", "true");

        },


        hide: function (element) {

            const $element = $(element);

            $element
                .removeClass("crm-is-loading")
                .attr("aria-busy", "false");

        },


        button: function ($button, loadingText) {

            if (!$button || !$button.length || $button.hasClass("crm-is-loading")) {
                return;
            }

            if (!$button.data("original-html")) {

                $button.data(
                    "original-html",
                    $button.html()
                );

            }

            $button
                .addClass("crm-is-loading")
                .prop("disabled", true)
                .attr("aria-busy", "true")
                .html(
                    '<span class="spinner-border spinner-border-sm me-1"></span>' +
                    (loadingText || "Please wait...")
                );

        },


        buttonReset: function ($button) {

            if (!$button || !$button.length) {
                return;
            }

            const originalHtml =
                $button.data("original-html");

            if (originalHtml) {

                $button
                    .removeClass("crm-is-loading")
                    .prop("disabled", false)
                    .attr("aria-busy", "false")
                    .html(originalHtml);

            }

        }

    };


    /*
    |--------------------------------------------------------------------------
    | TOAST
    |--------------------------------------------------------------------------
    */

    CRM.toast = function (
        message,
        type = "success"
    ) {

        let container =
            $("#crmToastContainer");

        if (!container.length) {

            $("body").append(
                '<div class="toast-container position-fixed bottom-0 end-0 p-3 crm-toast-container" id="crmToastContainer"></div>'
            );

            container =
                $("#crmToastContainer");

        }


        const toastId =
            "crmToast_" +
            Date.now() +
            Math.floor(Math.random() * 1000);


        let icon = "bi-check-circle";

        if (type === "danger") {
            icon = "bi-exclamation-circle";
        }

        if (type === "warning") {
            icon = "bi-exclamation-triangle";
        }

        if (type === "info") {
            icon = "bi-info-circle";
        }


        let background =
            "text-bg-success";

        if (type === "danger") {
            background = "text-bg-danger";
        }

        if (type === "warning") {
            background = "text-bg-warning";
        }

        if (type === "info") {
            background = "text-bg-primary";
        }


        const html = `
            <div
                id="${toastId}"
                class="toast ${background} border-0"
                role="alert"
                aria-live="assertive"
                aria-atomic="true"
            >
                <div class="d-flex">

                    <div class="toast-body">
                        <i class="bi ${icon} me-2"></i>
                        ${CRM.escapeHtml(message)}
                    </div>

                    <button
                        type="button"
                        class="btn-close btn-close-white me-2 m-auto"
                        data-bs-dismiss="toast"
                        aria-label="Close"
                    ></button>

                </div>
            </div>
        `;


        container.append(html);


        const element =
            document.getElementById(toastId);


        const toast =
            bootstrap.Toast.getOrCreateInstance(
                element,
                {
                    delay: 3500
                }
            );


        toast.show();


        element.addEventListener(
            "hidden.bs.toast",
            function () {

                $(this).remove();

            }
        );

    };


    /*
    |--------------------------------------------------------------------------
    | CONFIRMATION
    |--------------------------------------------------------------------------
    */

    CRM.confirm = {

        init: function () {

            $(document).on(
                "click",
                "[data-crm-confirm]",
                function (event) {

                    const message =
                        $(this).data("crm-confirm");

                    if (
                        message &&
                        !window.confirm(message)
                    ) {

                        event.preventDefault();

                    }

                }
            );

        },


        ask: function (message) {

            return window.confirm(
                message ||
                "Are you sure you want to continue?"
            );

        }

    };


    /*
    |--------------------------------------------------------------------------
    | FORM HELPERS
    |--------------------------------------------------------------------------
    */

    CRM.forms = {

        init: function () {

            $(document).on(
                "input change",
                ".is-invalid",
                function () {

                    $(this)
                        .removeClass("is-invalid");

                    $(this)
                        .closest(".crm-form-group")
                        .find(".invalid-feedback")
                        .remove();

                }
            );

        },


        clearErrors: function ($form) {

            $form
                .find(".is-invalid")
                .removeClass("is-invalid");

            $form
                .find(".invalid-feedback")
                .remove();

        },


        showErrors: function (
            $form,
            errors
        ) {

            CRM.forms.clearErrors($form);


            if (!errors) {
                return;
            }


            Object.keys(errors).forEach(
                function (field) {

                    const messages =
                        errors[field];

                    const $input =
                        $form.find(
                            '[name="' +
                            field +
                            '"]'
                        );


                    if (!$input.length) {
                        return;
                    }


                    $input.addClass(
                        "is-invalid"
                    );


                    const message =
                        messages[0] ||
                        "Invalid value.";


                    $input.after(
                        '<div class="invalid-feedback">' +
                        CRM.escapeHtml(message) +
                        "</div>"
                    );

                }
            );

        }

    };


    /*
    |--------------------------------------------------------------------------
    | DEBOUNCE
    |--------------------------------------------------------------------------
    */

    CRM.debounce = function (
        callback,
        delay = 400
    ) {

        let timer = null;

        return function () {

            const context = this;

            const args = arguments;


            clearTimeout(timer);


            timer = setTimeout(
                function () {

                    callback.apply(
                        context,
                        args
                    );

                },
                delay
            );

        };

    };


    /*
    |--------------------------------------------------------------------------
    | COMMON AJAX ERROR
    |--------------------------------------------------------------------------
    */

    CRM.handleAjaxError = function (
        xhr
    ) {

        let message =
            "Something went wrong. Please try again.";


        if (
            xhr.responseJSON &&
            xhr.responseJSON.message
        ) {

            message =
                xhr.responseJSON.message;

        }


        if (
            xhr.status === 422 &&
            xhr.responseJSON &&
            xhr.responseJSON.errors
        ) {

            const errors =
                xhr.responseJSON.errors;

            const firstField =
                Object.keys(errors)[0];


            if (
                firstField &&
                errors[firstField] &&
                errors[firstField][0]
            ) {

                message =
                    errors[firstField][0];

            }

        }


        if (xhr.status === 403) {

            message =
                "You are not authorized to perform this action.";

        }


        if (xhr.status === 419) {

            message =
                "Your session has expired. Please refresh the page.";

        }


        CRM.toast(
            message,
            "danger"
        );


        return message;

    };


    /*
    |--------------------------------------------------------------------------
    | HTML ESCAPE
    |--------------------------------------------------------------------------
    */

    CRM.escapeHtml = function (value) {

        return $("<div>")
            .text(value ?? "")
            .html();

    };


    /*
    |--------------------------------------------------------------------------
    | AJAX HTML REPLACE
    |--------------------------------------------------------------------------
    */

    CRM.replaceHtml = function (
        selector,
        html
    ) {

        const $element =
            $(selector);

        if (!$element.length) {
            return;
        }

        $element.html(html);

        CRM.tooltips.refresh(
            $element[0]
        );

    };


    /*
    |--------------------------------------------------------------------------
    | COMMON EVENTS
    |--------------------------------------------------------------------------
    */

    CRM.commonEvents = {

        init: function () {

            /*
            |--------------------------------------------------------------------------
            | Navigation click animation
            |--------------------------------------------------------------------------
            */

            $(document).on(
                "click",
                ".crm-nav-link, .crm-mobile-nav-link",
                function () {

                    $(this)
                        .addClass("crm-clicked");

                }
            );


            /*
            |--------------------------------------------------------------------------
            | Generic AJAX pagination
            |--------------------------------------------------------------------------
            */

            $(document).on(
                "click",
                "[data-crm-ajax-page]",
                function (event) {

                    event.preventDefault();

                    const $link =
                        $(this);

                    const url =
                        $link.attr("href");

                    const target =
                        $link.data(
                            "crm-ajax-page"
                        );

                    if (!url || !target) {
                        return;
                    }


                    CRM.loading.show(
                        target
                    );


                    CRM.ajax
                        .get(url)
                        .done(function (response) {

                            if (
                                response.html !== undefined
                            ) {

                                CRM.replaceHtml(
                                    target,
                                    response.html
                                );

                            }

                        })
                        .fail(function (xhr) {

                            CRM.handleAjaxError(
                                xhr
                            );

                        })
                        .always(function () {

                            CRM.loading.hide(
                                target
                            );

                        });

                }
            );

        }

    };


    /*
    |--------------------------------------------------------------------------
    | OLD COMPATIBILITY HELPERS
    |--------------------------------------------------------------------------
    */

    CRM.showLoading = function (
        container
    ) {

        CRM.loading.show(container);

    };


    CRM.hideLoading = function (
        container
    ) {

        CRM.loading.hide(container);

    };


})(jQuery);
