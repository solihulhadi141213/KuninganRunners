// Memuat daftar sesuai nomor halaman yang dipilih.
function FilterTestimoni(page) {
    if (Number.isInteger(page) && page > 0) {
        $('#put_page').val(page);
    }

    var selectedPage = parseInt($('#put_page').val(), 10) || 1;
    $('#MenampilkanListTestimoni').attr('aria-busy', 'true');
    $.ajax({
        type: 'POST',
        url: '_Page/Testimoni/TabelTestimoni.php',
        data: { page: selectedPage },
        success: function(data) {
            $('#MenampilkanListTestimoni').html(data);
            $('#MenampilkanListTestimoni').attr('aria-busy', 'false');
        },
        error: function() {
            $('#MenampilkanListTestimoni')
                .html('<p class="home-empty-state text-danger" role="alert">Testimoni tidak dapat dimuat. Silakan coba lagi.</p>')
                .attr('aria-busy', 'false');
        }
    });
}

$(document).ready(function() {
    $('#MenampilkanListTestimoni')
        .off('click.testimoniPagination', 'button.page[data-page]')
        .on('click.testimoniPagination', 'button.page[data-page]', function() {
            if (this.disabled) {
                return;
            }

            var requestedPage = parseInt(this.getAttribute('data-page'), 10);
            if (Number.isInteger(requestedPage) && requestedPage > 0) {
                FilterTestimoni(requestedPage);
            }
        });

    FilterTestimoni(1);
});
