$(document).ready(function () { // DONEEE
    const baseUrlView = document.getElementById('baseUrl').getAttribute('data-baseurl');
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
    
    document.getElementById('btn-sign-up').addEventListener('click', function () {
        
        event.preventDefault();
        var userName = $("#InputUserName").val();
        var email = $("#InputEmail").val();
        var password = $("#InputPassword").val();

        if(!userName || !email || !password){
            Toast.fire({
                icon: 'warning',
                title: 'Mohon isi semua data',
            });
            return;
        }

        $.ajax({
            url: '/Arsipline/signup-user',
            type: 'POST',
            dataType: 'json',
            data: JSON.stringify({ user_name: userName, email: email, password: password }),
            contentType: 'application/json',
            success: function (response) {
                if (response.success) {
                    Toast.fire({
                        icon: 'success',
                        title: "Registered successfully"
                    }).then(() => {
                        window.location.href = response.redirect;
                    });
                } else {
                    Toast.fire({
                        icon: 'error',
                        title: response.message,
                    });
                }
            },
            error: function (xhr, textStatus, errorThrown) {
                Toast.fire({
                    icon: 'error',
                    title: 'An error occurred while sending the request.'
                });
            }
        });
    });
});