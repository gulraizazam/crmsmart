"use strict";

/**
 * Expandable "created / updated / rescheduled by" panel for the consultations and treatments tables.
 * The arrow beside the patient name opens a DataTables child row under that record.
 */
function sneatAuditToggle() {
    return '<button type="button" class="sneat-row-toggle js-row-audit" aria-expanded="false"' +
        ' aria-label="Show created, updated and rescheduled by" title="Show details">' +
        '<svg viewBox="0 0 10 10" width="10" height="10" fill="currentColor" aria-hidden="true"><path d="M2.5 .9v8.2c0 .6.7.9 1.1.5l4.3-4.1a.7.7 0 0 0 0-1L3.6.4c-.4-.4-1.1-.1-1.1.5z"/></svg>' +
        '</button>';
}

(function ($) {
    var FIELDS = [
        { key: 'created_by', label: 'Created By' },
        { key: 'updated_by', label: 'Updated By' },
        { key: 'converted_by', label: 'Rescheduled By' }
    ];

    function panel(row) {
        var $list = $('<dl class="sneat-row-audit"></dl>');
        FIELDS.forEach(function (field) {
            $('<div></div>')
                .append($('<dt></dt>').text(field.label))
                .append($('<dd></dd>').text(row[field.key] || 'N/A'))
                .appendTo($list);
        });
        return $list;
    }

    $(document).on('click', '.js-row-audit', function () {
        var $button = $(this);
        var $tr = $button.closest('tr');
        var row = $button.closest('table').DataTable().row($tr);
        var open = !row.child.isShown();

        if (open) {
            row.child(panel(row.data()), 'sneat-row-audit-cell').show();
        } else {
            row.child.hide();
        }
        $tr.toggleClass('is-expanded', open);
        $button.attr('aria-expanded', String(open));
    });
})(jQuery);
