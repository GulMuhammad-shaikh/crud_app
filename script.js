// assets/js/script.js
 $(document).ready(function() {
    // Delete confirmation
    $('.delete-btn').click(function() {
        const itemId = $(this).data('id');
        $('#deleteItemId').val(itemId);
        $('#deleteModal').modal('show');
    });
    
    // Search functionality
    $('#searchInput').on('keyup', function() {
        const value = $(this).val().toLowerCase();
        $('.card').filter(function() {
            $(this).toggle($(this).find('.card-title').text().toLowerCase().indexOf(value) > -1);
        });
    });
    
    // Sort functionality
    $('.sort-option').click(function(e) {
        e.preventDefault();
        const sortBy = $(this).data('sort');
        const currentUrl = new URL(window.location.href);
        currentUrl.searchParams.set('sort', sortBy);
        window.location.href = currentUrl.toString();
    });
});