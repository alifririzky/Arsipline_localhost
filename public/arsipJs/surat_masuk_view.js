$(document).ready(function () {
    const baseUrlView = document.getElementById('baseUrl').getAttribute('data-baseurl');
    getDataTabelSuratMasuk(baseUrlView);
    var idC = '';
    var idD = '';
    var noSuratEd = '';
    var perihalEd = '';
    var subBagianEd = '';
    var asalSuratEd = '';
    var dateSuratEd = '';

    const Toast = Swal.mixin({
        toast: true,
        position: "top-end",
        iconColor: 'white',
        showConfirmButton: false,
        customClass: {
            popup: 'colored-toast',
        },
        timer: 1500,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;
        }
    });

    $('#btn-batal-add').on('click', function () {
        $('#addItemForm')[0].reset();
    });

    $('#btn-save-tambah').on('click', function () {

        $(this).prop('disabled', true);

        var no_surat = $('#noSuratAdd').val();
        var perihal = $('#perihalAdd').val();
        var sub_bagian = $('#subBagianAdd').val();
        var asal_surat = $('#asalSuratAdd').val();
        var date_surat = $('#dateSuratAdd').val();
        var fileInput = $('input[name="arsipFile"]')[0].files[0];

        var formData = new FormData();
        formData.append('no_surat', no_surat);
        formData.append('perihal', perihal);
        formData.append('sub_bagian', sub_bagian);
        formData.append('asal_surat', asal_surat);
        formData.append('date_surat', date_surat);
        formData.append('arsipFile', fileInput);

        if (!no_surat || !perihal || !sub_bagian || !asal_surat || !date_surat) {
            Toast.fire({
                icon: 'warning',
                title: 'Mohon isi semua data',
            }).then(() => {
            });
            return;
        }

        $.ajax({
            url: '/Arsipline/tambah-surat-masuk',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                if (response.success) {
                    Toast.fire({
                        icon: 'success',
                        title: response.message,
                    }).then(() => {
                        $('#add-modal').modal('hide');
                        getDataTabelSuratMasuk(baseUrlView);
                        $('#btn-save-tambah').prop('disabled', false);
                        $('#addItemForm')[0].reset();
                    });
                } else {
                    Toast.fire({
                        icon: 'error',
                        title: response.message,
                    }).then(() => {
                        $('#btn-save-tambah').prop('disabled', false);
                    });
                }
            },
            error: function (xhr, status, error) {
                var errorMessage = (xhr.responseJSON && xhr.responseJSON.error) ? xhr.responseJSON.error : 'Terjadi kesalahan pada server.';
                Toast.fire({
                    icon: 'error',
                    title: errorMessage,
                }).then(() => {
                    $('#btn-save-tambah').prop('disabled', false);
                });
            }
        });
    });

    $('#dataTable').on('click', '.edit-button', function () {
        idC = $(this).data('id');
        noSuratEd = $(this).data('no_surat');
        perihalEd = $(this).data('perihal');
        subBagianEd = $(this).data('sub_bagian');
        asalSuratEd = $(this).data('asal_surat');
        dateSuratEd = $(this).data('date_surat');

        $('#noSuratEdit').val(noSuratEd);
        $('#perihalEdit').val(perihalEd);
        $('#subBagianEdit').val(subBagianEd);
        $('#asalSuratEdit').val(asalSuratEd);
        $('#dateSuratEdit').val(dateSuratEd);
    });

    $('#btn-save-edit').on('click', function () {

        $(this).prop('disabled', true);

        var editData = {
            id: idC,
            no_surat: $('#noSuratEdit').val(),
            perihal: $('#perihalEdit').val(),
            sub_bagian: $('#subBagianEdit').val(),
            asal_surat: $('#asalSuratEdit').val(),
            date_surat: $('#dateSuratEdit').val()
        };

        $.ajax({
            url: '/Arsipline/edit-surat-masuk',
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            data: JSON.stringify(editData),
            success: function (response) {
                if (response.success) {
                    Toast.fire({
                        icon: 'success',
                        title: response.message
                    }).then(() => {
                        $('#bd-example-modal-lg').modal('hide');
                        getDataTabelSuratMasuk(baseUrlView);
                        $('#btn-save-edit').prop('disabled', false);
                    });
                } else {
                    Toast.fire({
                        icon: 'error',
                        title: response.message
                    }).then(() => {
                        $('#btn-save-edit').prop('disabled', false);
                    });
                }
            },
            error: function (response) {
                Toast.fire({
                    icon: 'error',
                    title: "Terjadi kesalahan saat mengirim data."
                }).then(() => {
                    $('#btn-save-edit').prop('disabled', false);
                });
            }
        });
    });

    // Delete item
    $('#dataTable').on('click', '.delete-button', function () {
        const iHapus = $(this).data('id');

        Swal.fire({
            title: "Apakah Anda yakin ingin menghapus item ini?",
            showCancelButton: true,
            confirmButtonText: "Hapus"
        }).then((result) => {
            if (result.isConfirmed) {

                const deletedData = {
                    id: iHapus,
                };

                $.ajax({
                    url: '/Arsipline/delete-surat-masuk',
                    type: 'POST',
                    dataType: 'json',
                    contentType: 'application/json',
                    data: JSON.stringify(deletedData),
                    success: function (response) {
                        if (response.success) {
                            Toast.fire({
                                icon: 'success',
                                title: response.message
                            }).then(() => {
                                getDataTabelSuratMasuk(baseUrlView);
                            });
                        } else {
                            Toast.fire({
                                icon: 'error',
                                title: response.message
                            });
                        }
                    },
                    error: function () {
                        Toast.fire({
                            icon: 'error',
                            title: "Terjadi kesalahan saat mengirim data."
                        });
                    }
                });
            }
        });
    });

    $('#dataTable').on('click', '.unduh-btn', function (e) {
        e.preventDefault();

        var idBro = $(this).data('id');
        window.location.href = '/Arsipline/Arsip/unduhSuratMasuk/' + idBro;
    });
});

var currentPage;
function getDataTabelSuratMasuk(baseUrlView) {
    $.ajax({
        url: '/Arsipline/data-surat-masuk',
        method: 'GET',
        dataType: 'json',
        success: function (response) {
            var suratMasukTabel = $('#dataTable').DataTable();
            currentPage = suratMasukTabel.page();
            suratMasukTabel.clear().draw();

            response.data.forEach(function (item, index) {
                var noUrut = index + 1;

                if (item.role == 'master' || item.role == 'admin') {
                    var actionDrop = '<td><div class="btn-group"><button type="button" class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img class="gambar-edit" src="' + baseUrlView + '/real/img/edit.png" alt="Dashboard Image"></button><div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list"><a class="body-masuk dropdown-item edit-button" data-id="' + item.id + '" data-no_surat="' + item.no_surat + '" data-perihal="' + item.perihal + '" data-sub_bagian="' + item.sub_bagian + '" data-asal_surat="' + item.asal_surat + '" data-date_surat="' + item.date_surat + '" data-toggle="modal" data-target="#bd-example-modal-lg" id="edit-btn"><i class="fas fa-edit"></i> Edit</a><a class="body-masuk dropdown-item delete-button" data-id="' + item.id + '"><i class="fas fa-trash-alt"></i> Delete</a><a class="body-masuk dropdown-item unduh-btn" data-id="' + item.id + '"><i class="fas fa-solid fa-download"></i> Download</a></div></div></td>';
                } else {
                    var actionDrop = '<td><div class="btn-group"><button type="button" class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img class="gambar-edit" src="' + baseUrlView + '/real/img/edit.png" alt="Dashboard Image"></button><div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list"><a class="body-masuk dropdown-item unduh-btn" data-id="' + item.id + '"><i class="fas fa-solid fa-download"></i> Download</a></div></div></td>';
                }


                suratMasukTabel.row.add([
                    noUrut,
                    item.nama_file,
                    item.no_surat,
                    item.perihal,
                    item.sub_bagian,
                    item.asal_surat,
                    item.date_surat,
                    actionDrop
                ]).draw(false);
            });
            suratMasukTabel.page(currentPage).draw(false);
            suratMasukTabel.columns.adjust().draw();
            $('.text-jumlah').text('Jumlah Surat Masuk : ' + response.data.length);
        },
        error: function (xhr, status, error) {
            console.error('Error:', error);
        }
    });
}
