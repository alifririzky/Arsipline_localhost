$(document).ready(function () {
    const baseUrlView = document.getElementById('baseUrl').getAttribute('data-baseurl');
    getDataTabelAkun(baseUrlView);
    var idC = '';
    var idD = '';
    var userNameEd = '';
    var roleEd = '';
    var emailEd = '';
    var passwordEd = '';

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

        var user_name = $('#userNameAdd').val();
        var role = $('#roleAdd').val();
        var email = $('#emailAdd').val();
        var password = $('#passwordAdd').val();

        var addData = {
            id: idC,
            user_name: user_name,
            role: role,
            email: email,
            password: password
        };

        if (!user_name || !role || !email || !password) {
            Toast.fire({
                icon: 'warning',
                title: 'Mohon isi semua data',
            }).then(() => {
            });
            return;
        }

        $.ajax({
            url: '/Arsipline/tambah-akun',
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            data: JSON.stringify(addData),
            success: function (response) {
                if (response.success) {
                    Toast.fire({
                        icon: 'success',
                        title: response.message,
                    }).then(() => {
                        $('#add-modal').modal('hide');
                        getDataTabelAkun(baseUrlView);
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
        userNameEd = $(this).data('user_name');
        roleEd = $(this).data('role');
        emailEd = $(this).data('email');
        passwordEd = $(this).data('password');

        $('#userNameEdit').val(userNameEd);
        $('#roleEdit').val(roleEd);
        $('#emailEdit').val(emailEd);
        $('#passwordEdit').val(passwordEd);
    });

    $('#btn-save-edit').on('click', function () {

        $(this).prop('disabled', true);

        var editData = {
            id: idC,
            user_name: $('#userNameEdit').val(),
            role: $('#roleEdit').val(),
            email: $('#emailEdit').val(),
            password: $('#passwordEdit').val()
        };

        $.ajax({
            url: '/Arsipline/edit-akun',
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
                        getDataTabelAkun(baseUrlView);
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
                    url: '/Arsipline/delete-akun',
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
                                getDataTabelAkun(baseUrlView);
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
});

var currentPage;
function getDataTabelAkun(baseUrlView) {
    $.ajax({
        url: '/Arsipline/data-akun',
        method: 'GET',
        dataType: 'json',
        success: function (response) {
            var akunTabel = $('#dataTable').DataTable();
            currentPage = akunTabel.page();
            akunTabel.clear().draw();

            response.data.forEach(function (item, index) {
                var noUrut = index + 1;

                var actionDrop = '<td><div class="btn-group"><button type="button" class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img class="gambar-edit" src="' + baseUrlView + '/real/img/edit.png" alt="Dashboard Image"></button><div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list"><a class="body-masuk dropdown-item edit-button" data-id="' + item.id + '" data-user_name="' + item.user_name + '" data-role="' + item.role + '" data-email="' + item.email + '" data-password="' + item.password + '" data-toggle="modal" data-target="#bd-example-modal-lg" id="edit-btn"><i class="fas fa-edit"></i> Edit</a><a class="body-masuk dropdown-item delete-button" data-id="' + item.id + '"><i class="fas fa-trash-alt"></i> Delete</a></div></div></td>';

                akunTabel.row.add([
                    noUrut,
                    item.user_name,
                    item.role,
                    item.email,
                    item.password,
                    actionDrop
                ]).draw(false);
            });
            akunTabel.page(currentPage).draw(false);
            akunTabel.columns.adjust().draw();
            $('.text-jumlah').text('Jumlah Akun : ' + response.data.length);
        },
        error: function (xhr, status, error) {
            console.error('Error:', error);
        }
    });
}
