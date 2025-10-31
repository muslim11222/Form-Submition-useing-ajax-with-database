jQuery(document).ready(function($) {
    $('#asfs-form').on('submit', function(e){
        e.preventDefault();
        console.log('Form submit triggered'); // ✅ check

        const formData = {
            action: 'asfs_ajax',
            nonce: asfs_ajax.nonce,
            name: $('input[name="name"]').val(),
            email: $('input[name="email"]').val(),
        };

        console.log(formData); // ✅ check form data

        $.post(asfs_ajax.ajax_url, formData, function(response) {
            console.log(response); // ✅ check server response
            if(response.success) {
    $('#asfs-message').html('<p class="asfs-success">' + response.data.message + '</p>');
} else {
    $('#asfs-message').html('<p class="asfs-error">' + response.data.message + '</p>');
}

        });
    });
});
