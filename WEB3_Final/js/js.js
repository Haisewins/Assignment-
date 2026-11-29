$(document).ready(function(){
    // Toggle password visibility
    $('.togglePassword').on('click', function(){
        const targetId = $(this).data('target');
        const passwordField = $('#' + targetId);
        const eyeIcon = $(this).find('i');

        const type = passwordField.attr('type') === 'password' ? 'text' : 'password';
        passwordField.attr('type', type);

        eyeIcon.toggleClass('fa-eye fa-eye-slash');
    });
});