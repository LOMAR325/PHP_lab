$('#comment-form').on('submit', function (event) {
    event.preventDefault();

    var plantId = $(this).data('id');
    var text = $('#comment-text').val();

    $.ajax({
        type: 'POST',
        url: 'comment_add.php',
        data: { 'id_plant': plantId, 'text': text },
        dataType: 'json',
        success: function (data) {
            if (data.result == 'success') {
                var html = '<div class="comment">'
                    + '<b>' + data.login + '</b> '
                    + '<span class="muted small">' + data.date + '</span>'
                    + '<p>' + data.text + '</p>'
                    + '</div>';

                $('#no-comments').remove();
                $('#comments').append(html);
                $('#comment-text').val('');
                $('#comment-error').text('');
            } else {
                $('#comment-error').text(data.text_error);
            }
        },
        error: function () {
            $('#comment-error').text('Не удалось отправить комментарий. Попробуйте ещё раз.');
        }
    });
});
