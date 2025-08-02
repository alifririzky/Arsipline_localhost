$(document).ready(function () {
    $('#sidebarToggle').click(function () {
        // Memilih gambar dengan ID gambar1 dan gambar2
        var gambar1 = $('#gambar1');
        var gambar2 = $('#gambar2');

        // Toggle tampilan gambar
        gambar1.toggle();
        gambar2.toggle();

        // Mengganti kelas ikon dan membalikkan arah ikon
        var $icon = $(this).find('span.mdi');
        $icon.toggleClass('mdi-arrow-left-drop-circle-outline mdi-arrow-right-drop-circle-outline');
    });
});