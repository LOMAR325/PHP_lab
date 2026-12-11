
$('.add-to-cart').on('click', function () {
    var button = $(this);              
    var plantId = button.data('id');    

    $.ajax({
        type: 'POST',
        url: 'cart_add.php',
        data: { 'id': plantId },
        dataType: 'json',
        success: function (data) {
            if (data.result == 'success') {
                $('#cart-count').text(data.count);   
                button.text('Добавлено ✓');
                setTimeout(function () {
                    button.text('В корзину');
                }, 1500);
            } else {
                alert(data.text_error);
            }
        },
        error: function () {
            alert('Не удалось добавить в корзину. Попробуйте ещё раз.');
        }
    });
});
