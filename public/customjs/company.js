$(document).ready(function() {
    bsCustomFileInput.init();
    $('#company_contact_number').on('input', function() {
        var maxLength = 10;
        if ($(this).val().length > maxLength) {
            $(this).val($(this).val().slice(0, maxLength));
        }
    });
    function confirmDelete(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                // If confirmed, redirect to the delete route
                window.location.href = '/deletecompany/' + id;
            }
        })
    }
    $('.delete-company').on('click', function() {
        var deleteUrl = $(this).data('url');
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $(".loader-div").show();
                $.ajax({
                    url: deleteUrl,
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        $(".loader-div").hide();
                        Swal.fire(
                            'Deleted!',
                            response.message,
                            'success'
                        ).then(function() {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        $(".loader-div").hide();
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'An error occurred while deleting the company.';
                        Swal.fire(
                            'Error!',
                            errorMessage,
                            'error'
                        );
                    }
                    
                });
            }
        });
    });
    
    $('#company_form').submit(function(event) {
        event.preventDefault();
        $(".loader-div").show();
        var timezoneOffset = new Date().getTimezoneOffset();
        var formData = new FormData($(this)[0]);
        formData.append('timezone_offset', timezoneOffset);
        var url = $(this).data('url');
        var companyId = $('#company_id').val();
        if (companyId) {
            url = BASE_URL + '/admin/company_add/' + companyId;
            formData.append('_method', 'PUT');
        }
        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                $(".loader-div").hide();
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message,
                    showConfirmButton: true,
                }).then(function() {
                    window.location=response.redirecturl;
                });
            },
            error: function(xhr, status, error) {
                $(".loader-div").hide();
                console.error('Error:', error);
                $('.text-red-500').remove();
                var errors = xhr.responseJSON.errors;
                $.each(errors, function(field, messages) {
                    if (field == 'company_logo') {
                        $('#company_logo').closest('.form-group').append('<span class="text-red-500 text-danger">' + messages[0] + '</span>');
                    } else {
                        $.each(messages, function(index, message) {
                            $('#' + field).closest('.form-group').append('<span class="text-red-500 text-danger">' + message + '</span>');
                        });
                    }
                });
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});
