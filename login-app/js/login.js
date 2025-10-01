$(document).ready(function() {
    $('#login-btn').on('click', function() {
        const username = $('#login-username').val();
        const password = $('#login-password').val();

        $.ajax({
            url: '/api/login.php',
            type: 'POST',
            data: { username: username, password: password },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    localStorage.setItem('session_id', response.session_id);
                    alert(response.message);
                    window.location.href = 'profile.html';
                } else {
                    alert('Login failed: ' + response.message);
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error("AJAX Error:", textStatus, errorThrown);
                alert("An error occurred. Please try again later.");
            }
        });
    });
});
