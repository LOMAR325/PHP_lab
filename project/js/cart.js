// AJAX: добавление в корзину без перезагрузки страницы (как в лекции 14)

$('.add-to-cart').on('click', function () {
    var button = $(this);               // кнопка, которую нажали
    var plantId = button.data('id');    // id растения из атрибута data-id

    $.ajax({
        // метод отправки
        type: 'POST',
        // путь до скрипта-обработчика
        url: 'cart_add.php',
        // какие данные будут переданы
        data: { 'id': plantId },
        // тип ответа от сервера
        dataType: 'json',
        // действие при ответе сервера
        success: function (data) {
            if (data.result == 'success') {
                $('#cart-count').text(data.count);   // новое число в шапке
                button.text('Добавлено ✓');
                setTimeout(function () {
                    button.text('В корзину');
                }, 1500);
            } else {
                alert(data.text_error);
            }
        },
        // сервер не ответил или ответил не JSON
        error: function () {
            alert('Не удалось добавить в корзину. Попробуйте ещё раз.');
        }
    });
});
