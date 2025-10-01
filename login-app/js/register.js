$(document).ready(function() {
    // Add a status message container to your HTML just below the username input
    // <p id="username-status" class="form-text text-muted"></p>

    $('#reg-username').on('keyup', function() {
        const username = $(this).val();
        const usernameStatus = $('#username-status');

        if (username.length > 0 && username.length < 3) {
            usernameStatus.text('Username must be at least 3 characters.');
            usernameStatus.css('color', 'red');
        } else {
            usernameStatus.text('');
        }
    });

    $('#register-btn').on('click', function() {
        const username = $('#reg-username').val();
        const password = $('#reg-password').val();

        if (username.length < 3 || password.length < 6) {
            alert('Username must be at least 3 characters and password at least 6 characters.');
            return;
        }

        $.ajax({
            url: '/api/register.php',
            type: 'POST',
            data: { username: username, password: password },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    window.location.href = 'login.html';
                } else {
                    alert('Registration failed: ' + response.message);
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error("AJAX Error:", textStatus, errorThrown);
                alert("An error occurred. Please try again later.");
            }
        });
    });
});
