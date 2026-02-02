add_action('admin_footer-post.php', 'acf_auto_check_is_available');
add_action('admin_footer-post-new.php', 'acf_auto_check_is_available');
add_action('wp_footer', 'acf_auto_check_is_available');

function acf_auto_check_is_available() {
    ?>
    <script>
    (function($){

        function syncIsAvailable() {
            var propertyChecked = $('[data-name="property_type"] input[type="checkbox"]:checked').length > 0;
            var isAvailable = $('[data-name="is_available"] input[type="checkbox"]');

            if (!isAvailable.length) return;

            if (propertyChecked) {
                isAvailable.prop('checked', true).trigger('change');
            } else {
                isAvailable.prop('checked', false).trigger('change');
            }
        }

        $(document).ready(syncIsAvailable);
        $(document).on('change', '[data-name="property_type"] input[type="checkbox"]', syncIsAvailable);

    })(jQuery);
    </script>
    <?php
}
