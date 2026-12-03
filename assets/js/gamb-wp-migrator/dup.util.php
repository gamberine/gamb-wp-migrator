<?php
/*! ============================================================================
*  UTIL NAMESPACE: All methods at the top of the gamb-wp-migrator Namespace
*  =========================================================================== */
defined("ABSPATH") or die("");
?>

<script>
GambWPMigrator.Util.ajaxProgress = null;

GambWPMigrator.Util.ajaxProgressShow = function () {
    if (GambWPMigrator.Util.ajaxProgress === null) {
        GambWPMigrator.Util.ajaxProgress = jQuery('#dup-ajax-loader')
    }
    GambWPMigrator.Util.ajaxProgress
        .stop(true, true)
        .css('display', 'block')
        .delay(1000)
        .animate({
            opacity: 1
        }, 500);
}

GambWPMigrator.Util.ajaxProgressHide = function () {
    if (GambWPMigrator.Util.ajaxProgress === null) {
        return;
    }
    GambWPMigrator.Util.ajaxProgress
        .stop(true, true)
        .delay(500)
        .animate({
            opacity: 0
        }, 300, function () {
            jQuery(this).css({
                'display': 'none'
            });
        });
}

GambWPMigrator.Util.ajaxWrapper = function (ajaxData, callbackSuccess, callbackFail, options = {}) {
    let opts  = jQuery.extend({
        showProgress: true,
        timeout: 30000
    }, options);

    jQuery.ajax({
        type: "POST",
        url: ajaxurl,
        timeout: opts.timeout,
        dataType: "json",
        data: ajaxData,
        beforeSend: function( xhr ) {
            if (opts.showProgress) {
                GambWPMigrator.Util.ajaxProgressShow();
            }
        },
        success: function (result, textStatus, jqXHR) {
            var message = '';
            if (result.success) {
                if (typeof callbackSuccess === "function") {
                    try {
                        message = callbackSuccess(result, result.data, result.data.funcData, textStatus, jqXHR);
                    } catch (error) {
                        console.error(error);
                        DupPro.addAdminMessage(error.message, 'error');
                        message = '';
                    }
                } else {
                    message = '<?php echo esc_js(__('RESPONSE SUCCESS', 'GambWPMigrator')); ?>';
                }
                if (message != null && String(message).length) {
                    DupPro.addAdminMessage(message, 'notice');
                }
            } else {
                if (typeof callbackFail === "function") {
                    try {
                        message = callbackFail(result, result.data, result.data.funcData, textStatus, jqXHR);
                    } catch (error) {
                        console.error(error);
                        message = error.message;
                    }
                } else {
                    message = '<?php echo esc_js(__('RESPONSE ERROR!', 'GambWPMigrator')); ?>' + '<br><br>' + result.data.message;
                }
                if (message != null && String(message).length) {
                    DupPro.addAdminMessage(message, 'error');
                }
            }
        },
        error: function (result) {
            DupPro.addAdminMessage(
                <?php echo wp_json_encode(__('AJAX ERROR! <br> Ajax request error', 'gamb-wp-migrator')); ?>,
                'error'
            );
        },
        complete: function () {
            GambWPMigrator.Util.ajaxProgressHide();
        }
    });
};

/**
 * Get human size from bytes number.
 * Is size is -1 return unknown
 *
 * @param {size} int bytes size
 */
GambWPMigrator.Util.humanFileSize = function(size) {
    if (size < 0) {
        return "unknown";
    }
    else if (size == 0) {
        return "0";
    } else {
        var i = Math.floor(Math.log(size) / Math.log(1024));
        return (size / Math.pow(1024, i)).toFixed(2) * 1 + ' ' + ['B', 'kB', 'MB', 'GB', 'TB'][i];
    }
};

GambWPMigrator.Util.isEmpty = function (val) {
    return (val === undefined || val == null || val.length <= 0) ? true : false;
};

GambWPMigrator.Util.toggleShow = function (selector, show = 'auto') {
    var element = jQuery(selector);
    if (show === 'auto') {
        show = !element.is(":visible");
    }

    if (show) {
        element.hide().removeClass('no-display');
        element.fadeIn();
    } else {
        element.fadeOut();
    }
};


GambWPMigrator.Util.dynamicFormSubmit = function (url, method, params) {
    var form = jQuery('<form>', {
        method: method,
        action: url
    });

    jQuery.each(params, function (key, value) {
        form.append(jQuery('<input>', {
            'type': 'hidden',
            'name': key,
            'value': value
        }));
    });

    jQuery("body").append(form);
    form.submit();
};
</script>
