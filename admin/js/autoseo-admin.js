(function ($) {
    'use strict';

    $('#autoseo_start_bulk').on('click', function (e) {
        e.preventDefault();

        var topic = $('#autoseo_topic').val();
        var count = parseInt($('#autoseo_count').val(), 10) || 1;

        if (!topic || count < 1) {
            alert('Please provide a topic and a minimum number of articles.');
            return;
        }

        $('#autoseo_progress').show();
        $('#autoseo_progress_text').text('Initializing...');

        $.post(AutoSEOPro.ajax_url, {
            action: 'autoseo_start_bulk',
            nonce: AutoSEOPro.nonce,
            topic: topic,
            count: count,
        }, function (response) {
            if (!response.success) {
                $('#autoseo_progress_text').text('Error starting bulk generation.');
                return;
            }

            var total = response.data.total;
            var processed = 0;

            function processNext() {
                $.post(AutoSEOPro.ajax_url, {
                    action: 'autoseo_process_job',
                    nonce: AutoSEOPro.nonce,
                }, function (res) {
                    if (!res.success) {
                        $('#autoseo_progress_text').text('Error processing job.');
                        return;
                    }

                    if (res.data.done) {
                        $('#autoseo_progress_bar').css('width', '100%');
                        $('#autoseo_progress_text').text('All jobs completed.');
                        return;
                    }

                    processed += 1;
                    var percent = Math.min(100, Math.round((processed / total) * 100));
                    $('#autoseo_progress_bar').css('width', percent + '%');
                    $('#autoseo_progress_text').text('Processed ' + processed + ' of ' + total + ' jobs...');

                    if (processed < total) {
                        setTimeout(processNext, 500);
                    } else {
                        $('#autoseo_progress_text').text('All jobs completed.');
                    }
                });
            }

            processNext();
        });
    });
})(jQuery);
