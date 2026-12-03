jQuery(document).ready(function ($) {
    if (typeof GambWPMigrator === 'undefined') {
        GambWPMigrator = {};
        GambWPMigrator.Help = {};
    }

    GambWPMigrator.Help.Data = null;

    GambWPMigrator.Help.isDataLoaded = function() {
        return GambWPMigrator.Help.Data !== null;
    };

    GambWPMigrator.Help.ToggleCategory = function(categoryHeader) {
        $(categoryHeader).find(".fa-angle-right").toggleClass("fa-rotate-90");
        $(categoryHeader).siblings(".gamb-wp-migrator-help-article-list").slideToggle();
        $(categoryHeader).siblings(".gamb-wp-migrator-help-category-list").slideToggle();
    };

    GambWPMigrator.Help.Search = function(search) {
        let results   = $("#gamb-wp-migrator-help-search-results");
        let noResults = $("#gamb-wp-migrator-help-search-results-empty");
        let context   = $("#gamb-wp-migrator-context-articles");
        let articles  = $(".gamb-wp-migrator-help-article");
        let regex     = GambWPMigrator.Help.GetRegex(search);

        if (search.length === 0 && regex === null) {
            context.show();
            results.hide();
            noResults.hide();
            return;
        }

        let found    = false;
        let foundIds = [];

        context.hide();
        results.empty();

        articles.each(function() {
            let article = $(this);
            let id      = article.data("id");
            let title   = article.find("a").text().toLowerCase();

            if (title.search(regex) !== -1 && foundIds.indexOf(id) === -1) {
                found = true;
                results.append(article.clone());
                foundIds.push(id);
            }
        });

        if (found) {
            results.show();
            noResults.hide();
        } else {
            results.hide();
            noResults.show();
        }
    };

    GambWPMigrator.Help.Load = function(url) {
        if (GambWPMigrator.Help.isDataLoaded()) {
            return;
        }

        $.ajax({
            type: 'GET',
            url: url,
            beforeSend: function(xhr) {
                GambWPMigrator.Util.ajaxProgressShow();
            },
            success: function (result) {
                GambWPMigrator.Help.Data = result;
                //because ajax is async we need to open the modal here for first time
                GambWPMigrator.Help.Display();
            },
            error: function (result) {
                DupPro.addAdminMessage(l10nDupDynamicHelp.failedLoad, 'error');
            },
            complete: function () {
                GambWPMigrator.Util.ajaxProgressHide();
            },
        });
    };

    GambWPMigrator.Help.Display = function() {
        if (!GambWPMigrator.Help.isDataLoaded()) {
            throw 'gamb-wp-migrator.Help.Data is null';
        }

        let box = new GambWPMigratorModalBox({
            htmlContent: GambWPMigrator.Help.Data,
        });
        box.open();
    };

    GambWPMigrator.Help.GetRegex = function(search = '') {
        let regexStr = '';
        let regex = null;

        if (search.length < 1) {
            return null;
        }

        $.each(search.split(' '), function(key, value) {
            //escape regex
            value = value.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');

            if (value.length > 1) {
                regexStr += '(?=.*'+value+')';
            }
        });

        regex = new RegExp(regexStr, 'i');
        return regex;
    };


    $("body").on("click", ".gamb-wp-migrator-help-category header", function() {
        GambWPMigrator.Help.ToggleCategory(this);
    });

    $("body").on("keyup", "#gamb-wp-migrator-help-search input", function() {
        GambWPMigrator.Help.Search($(this).val().toLowerCase());
    });
});
