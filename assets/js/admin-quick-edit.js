(function ($) {
    'use strict';

    var fieldNames = window.RFQEQuickEditFields || [];

    function buildSelector() {
        return fieldNames.map(function (fieldName) {
            return '[name="' + $.escapeSelector(fieldName) + '"]';
        }).join(',');
    }

    function findRemovableField($field) {
        var $label = $field.closest('label');

        if ($label.length) {
            return $label;
        }

        var $inlineEditGroup = $field.closest('.inline-edit-group, .inline-edit-col, .inline-edit-col-right, .inline-edit-col-left');

        if ($inlineEditGroup.length) {
            return $inlineEditGroup;
        }

        return $field;
    }

    function removeFields(context) {
        var selector = buildSelector();

        if (!selector) {
            return;
        }

        $(context || document).find(selector).each(function () {
            var $field = $(this);

            $field.prop('disabled', true).removeAttr('name');
            findRemovableField($field).remove();
        });
    }

    function watchInlineEditRows() {
        var listTable = document.getElementById('the-list');

        if (!listTable || typeof window.MutationObserver === 'undefined') {
            return;
        }

        var observer = new MutationObserver(function (mutations) {
            mutations.forEach(function (mutation) {
                $(mutation.addedNodes).each(function () {
                    removeFields(this);
                });
            });
        });

        observer.observe(listTable, {
            childList: true,
            subtree: true
        });
    }

    $(function () {
        removeFields(document);
        watchInlineEditRows();
    });
})(jQuery);
