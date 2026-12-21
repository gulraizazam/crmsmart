(function () {
    if (!document.getElementById('attention-banner-wrap')) {
        return;
    }

    var ENDPOINT = '/api/dashboard/attention-needed';
    var MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    var latest = { count: 0, items: [] };

    function escapeHtml(s) {
        if (s === null || s === undefined) return '';
        return String(s)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function formatDate(ymd) {
        if (!ymd) return '';
        var p = String(ymd).substring(0, 10).split('-');
        if (p.length !== 3) return ymd;
        return parseInt(p[2], 10) + ' ' + MONTHS[parseInt(p[1], 10) - 1] + ' ' + p[0];
    }

    function formatTime(hms) {
        if (!hms) return '';
        var p = String(hms).split(':');
        var h = parseInt(p[0], 10);
        var suffix = h >= 12 ? 'PM' : 'AM';
        return ((h % 12) || 12) + ':' + p[1] + ' ' + suffix;
    }

    function patientUrl(id) {
        var tpl = $('#attention-modal-table').data('patient-url');
        return tpl ? String(tpl).replace('__ID__', encodeURIComponent(id)) : '#';
    }

    function renderModal() {
        var $body = $('#attention-modal-body');
        var $more = $('#attention-modal-more');
        $body.empty();
        $more.hide();

        if (!latest.items.length) {
            $('#attention-modal-empty').show();
            return;
        }
        $('#attention-modal-empty').hide();

        latest.items.forEach(function (item) {
            var session = formatDate(item.last_session_date);
            if (item.last_session_time) {
                session += ', ' + formatTime(item.last_session_time);
            }
            var due = formatDate(item.due_date) +
                ' <span class="text-muted">(' + item.followup_after_days + '-day follow-up)</span>';
            if (item.overdue_days > 0) {
                due += '<br><span style="color:#b35200;">' + item.overdue_days + ' day(s) overdue</span>';
            }

            $body.append(
                '<tr>' +
                    '<td><a href="' + escapeHtml(patientUrl(item.patient_id)) + '" target="_blank">' + escapeHtml(item.patient_name) + '</a>' +
                        (item.patient_phone ? '<br><span class="text-muted" style="white-space:nowrap;">' + escapeHtml(item.patient_phone) + '</span>' : '') +
                    '</td>' +
                    '<td>' + escapeHtml(item.service_name) + '</td>' +
                    '<td>' + escapeHtml(session) + '</td>' +
                    '<td>' + due + '</td>' +
                    '<td>' + escapeHtml(item.centre_name || '') + '</td>' +
                '</tr>'
            );
        });

        if (latest.count > latest.items.length) {
            $more.text('Showing ' + latest.items.length + ' of ' + latest.count + ' patients (oldest due first).').show();
        }
    }

    function applyData(data) {
        latest = {
            count: (data && data.count) ? parseInt(data.count, 10) : 0,
            items: (data && data.items) ? data.items : []
        };
        if (latest.count > 0) {
            $('#attention-banner-count').text(latest.count);
            $('#attention-banner-wrap').show();
        } else {
            $('#attention-banner-wrap').hide();
        }
    }

    function fetchAttention() {
        return $.ajax({ url: ENDPOINT, method: 'GET', dataType: 'json', cache: false })
            .done(function (resp) {
                if (resp && resp.success && resp.data) {
                    applyData(resp.data);
                }
            });
    }

    $(document).on('click keydown', '#attention-banner', function (e) {
        if (e.type === 'keydown' && e.key !== 'Enter' && e.key !== ' ') return;
        e.preventDefault();
        $('#attention-modal-body').empty();
        $('#attention-modal-empty, #attention-modal-more').hide();
        $('#attention-modal-loader').show();
        $('#attention_modal').modal('show');
        fetchAttention().always(function () {
            $('#attention-modal-loader').hide();
            renderModal();
        });
    });

    $(fetchAttention);
})();
