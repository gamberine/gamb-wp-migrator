/*! dup admin script */
jQuery(document).ready(function ($) {
    $('.dpro-admin-notice[data-to-dismiss]').each(function () {
        var notice = $(this);
        var notice_to_dismiss = notice.data('to-dismiss');

        notice.find('.notice-dismiss').on('click', function (event) {
            event.preventDefault();
            $.post(ajaxurl, {
                action: 'gamb-wp-migrator_pro_admin_notice_to_dismiss',
                notice: notice_to_dismiss,
                nonce: dup_pro_global_script_data.nonce_admin_notice_to_dismiss
            });
        });
    });

    function dupDashboardUpdate() {
        jQuery.ajax({
            type: "POST",
            url: dup_pro_global_script_data.ajaxurl,
            dataType: "json",
            data: {
                action: 'gamb-wp-migrator_pro_dashboad_widget_info',
                nonce: dup_pro_global_script_data.nonce_dashboard_widged_info
            },
            success: function (result, textStatus, jqXHR) {
                if (result.success) {
                    $('#gamb-wp-migrator_dashboard_widget .dup-last-backup-info').html(result.data.funcData.lastBackupInfo);

                    if (result.data.funcData.isRunning) {
                        $('#gamb-wp-migrator_dashboard_widget #dup-pro-create-new').addClass('disabled');
                    } else {
                        $('#gamb-wp-migrator_dashboard_widget #dup-pro-create-new').removeClass('disabled');
                    }
                }
            },
            complete: function() {
                setTimeout(
                    function(){
                        dupDashboardUpdate();
                    }, 
                    5000
                );
            }
        });
    }
    
    if ($('#gamb-wp-migrator_dashboard_widget').length) {
        dupDashboardUpdate();

        $('#gamb-wp-migrator_dashboard_widget #dup-dash-widget-section-recommended').on('click', function (event) {
            event.stopPropagation();
            
            $(this).closest('.dup-section-recommended').fadeOut();

            jQuery.ajax({
                type: "POST",
                url: dup_pro_global_script_data.ajaxurl,
                dataType: "json",
                data: {
                    action: 'gamb-wp-migrator_pro_dismiss_recommended_plugin',
                    nonce: dup_pro_global_script_data.nonce_dashboard_widged_dismiss_recommended
                },
                success: function (result, textStatus, jqXHR) {
                    // do nothing
                }
            });
        });
    }
});
