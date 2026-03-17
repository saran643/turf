$(document).ready(function() {
    
    // Auth Forms Submission (Login / Register)
    $('#authForm').on('submit', function(e) {
        e.preventDefault();
        
        const $form = $(this);
        const $btn = $form.find('button[type="submit"]');
        const $alert = $('#authAlert');
        const originalText = $btn.text();
        
        $btn.text('Please wait...').prop('disabled', true);
        $alert.hide().removeClass('alert-error alert-success');

        $.ajax({
            url: 'api/auth.php',
            type: 'POST',
            data: $form.serialize(),
            dataType: 'json',
            success: function(response) {
                if(response.status === 'success') {
                    $alert.addClass('alert-success').text(response.message).show();
                    if(response.redirect) {
                        setTimeout(() => {
                            window.location.href = response.redirect;
                        }, 1000);
                    } else {
                        // For register without auto-redirect
                        $btn.text(originalText).prop('disabled', false);
                        $form[0].reset();
                    }
                } else {
                    $alert.addClass('alert-error').text(response.message).show();
                    $btn.text(originalText).prop('disabled', false);
                }
            },
            error: function() {
                $alert.addClass('alert-error').text('An error occurred. Please try again.').show();
                $btn.text(originalText).prop('disabled', false);
            }
        });
    });

    // Logout
    $('#logoutBtn').on('click', function(e) {
        e.preventDefault();
        $.post('api/auth.php', { action: 'logout' }, function(response) {
            if(response.status === 'success') {
                window.location.href = response.redirect;
            }
        }, 'json');
    });

    // Modal logic
    $('.close-modal, .modal-overlay').on('click', function(e) {
        if(e.target === this) {
            $('.modal-overlay').removeClass('active');
        }
    });

});

function showModal(modalId) {
    $('#' + modalId).addClass('active');
}

function hideModal(modalId) {
    $('#' + modalId).removeClass('active');
}
