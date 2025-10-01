$(document).ready(function() {
    const sessionId = localStorage.getItem('session_id');

    if (!sessionId) {
        alert('You must be logged in to view this page.');
        window.location.href = 'login.html';
        return;
    }

    function fetchProfileData() {
        $.ajax({
            url: '/api/profile.php',
            type: 'GET',
            dataType: 'json',
            headers: { 'X-Session-ID': sessionId },
            success: function(response) {
                if (response.success) {
                    const user = response.data;
                    $('#profile-username').text(user.username);
                    $('#profile-age').val(user.age);
                    $('#profile-dob').val(user.dob);
                    $('#profile-contact').val(user.contact);
                } else {
                    alert(response.message);
                    localStorage.removeItem('session_id');
                    window.location.href = 'login.html';
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error("AJAX Error:", textStatus, errorThrown);
                alert("Failed to fetch profile data. Please try again.");
            }
        });
    }

    fetchProfileData();

    $('#update-btn').on('click', function() {
        const age = $('#profile-age').val();
        const dob = $('#profile-dob').val();
        const contact = $('#profile-contact').val();

        $.ajax({
            url: '/api/profile.php',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ age: age, dob: dob, contact: contact }),
            headers: { 'X-Session-ID': sessionId },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                } else {
                    alert(response.message);
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error("AJAX Error:", textStatus, errorThrown);
                alert("Failed to update profile. Please try again.");
            }
        });
    });

    $('#logout-btn').on('click', function() {
        localStorage.removeItem('session_id');
        alert('You have been logged out.');
        window.location.href = 'login.html';
    });
});
