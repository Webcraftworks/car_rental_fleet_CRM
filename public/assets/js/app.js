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

            if (!$button || !$button.length) {
                return;
            }

            if (!$button.data("original-html")) {

                $button.data(
                    "original-html",
                    $button.html()
                );

            }

            $button
                .prop("disabled", true)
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
                    .prop("disabled", false)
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
