<?php
/**
 * Frontend shortcodes
 *
 * Handles shortcode registration and rendering
 */
class NSS_Shortcodes {

    public function __construct() {
        add_shortcode('nss_calculator', [$this, 'calculator_shortcode']);
        add_shortcode('nss_my_sheets', [$this, 'my_sheets_shortcode']);
        add_shortcode('nss_sheet', [$this, 'single_sheet_shortcode']);
        add_shortcode('nss_profile', [$this, 'profile_shortcode']);
    }

    /**
     * Main calculator shortcode
     *
     * @param array $atts
     * @return string
     */
    public function calculator_shortcode($atts) {
        if (!is_user_logged_in() || !current_user_can('create_nss_sheets')) {
            return '<p class="nss-account-required">A complimentary NetSeller account is required. <a href="' . esc_url(wp_login_url(get_permalink())) . '">Sign in</a> or <a href="' . esc_url(wp_registration_url()) . '">create your free account</a> to use the calculator.</p>';
        }
        ob_start();
        include NSS_PLUGIN_DIR . 'includes/frontend/templates/calculator.php';
        return ob_get_clean();
    }

    /**
     * My sheets shortcode
     *
     * @param array $atts
     * @return string
     */
    public function my_sheets_shortcode($atts) {
        if (!is_user_logged_in()) {
            return '<p>Please log in to view your sheets.</p>';
        }

        if (!current_user_can('view_nss_sheets')) {
            return '<p>You do not have permission to access this page.</p>';
        }

        $user_id = get_current_user_id();

        if (!empty($_GET['nss_sheet_id'])) {
            $sheet_id = absint($_GET['nss_sheet_id']);
            if (!$sheet_id) {
                return '<p>Invalid sheet ID.</p>';
            }

            $sheet = new NSS_Sheet($sheet_id);
            if (!$sheet->get_data() || !empty($sheet->get('deleted_at'))) {
                return '<p>Sheet not found.</p>';
            }

            if (!NSS_Security::can_edit_sheet($sheet_id, $user_id)) {
                return '<p>You do not have permission to view this sheet.</p>';
            }

            ob_start();
            include NSS_PLUGIN_DIR . 'includes/frontend/templates/sheet-detail.php';
            return ob_get_clean();
        }

        $sheets = NSS_Sheet::get_user_sheets($user_id);

        ob_start();
        include NSS_PLUGIN_DIR . 'includes/frontend/templates/my-sheets.php';
        return ob_get_clean();
    }

    /**
     * Single sheet shortcode
     *
     * @param array $atts
     * @return string
     */
    public function single_sheet_shortcode($atts) {
        if (!is_user_logged_in()) {
            return '<p>Please log in to view sheets.</p>';
        }

        $sheet_id = absint($atts['id'] ?? 0);
        if (!$sheet_id) {
            return '<p>Invalid sheet ID.</p>';
        }

        $sheet = new NSS_Sheet($sheet_id);
        if (!$sheet->get_data() || !empty($sheet->get('deleted_at'))) {
            return '<p>Sheet not found.</p>';
        }

        $user_id = get_current_user_id();
        if (!NSS_Security::can_edit_sheet($sheet_id, $user_id)) {
            return '<p>You do not have permission to view this sheet.</p>';
        }

        ob_start();
        include NSS_PLUGIN_DIR . 'includes/frontend/templates/sheet-detail.php';
        return ob_get_clean();
    }

    /**
     * User profile shortcode
     *
     * @param array $atts
     * @return string
     */
    public function profile_shortcode($atts) {
        if (!is_user_logged_in()) {
            return '<p>Please log in to view your profile.</p>';
        }

        ob_start();
        include NSS_PLUGIN_DIR . 'includes/frontend/templates/profile.php';
        return ob_get_clean();
    }

    /**
     * Find the permalink of the published page containing a given NSS shortcode.
     *
     * @param string $shortcode Shortcode tag without brackets (e.g. 'nss_calculator')
     * @return string
     */
    public static function get_shortcode_page_url($shortcode) {
        static $cache = [];
        if (isset($cache[$shortcode])) {
            return $cache[$shortcode];
        }

        // Sheet work (create and edit) lives on the separate editor page at /calculator/,
        // not on the /netseller/ marketing page. NSS_Editor_Page serves that URL.
        if ($shortcode === 'nss_calculator') {
            $cache[$shortcode] = home_url('/calculator/');
            return $cache[$shortcode];
        }

        global $wpdb;
        $like = '%' . $wpdb->esc_like('[' . $shortcode) . '%';
        $preferred_slug = ($shortcode === 'nss_calculator') ? 'netseller' : 'my-sheets';

        $page_id = $wpdb->get_var($wpdb->prepare(
            "SELECT ID FROM {$wpdb->posts}
             WHERE post_type = 'page' AND post_status = 'publish' AND post_content LIKE %s
             ORDER BY (post_name = %s) DESC, ID DESC
             LIMIT 1",
            $like,
            $preferred_slug
        ));

        if ($page_id) {
            $cache[$shortcode] = get_permalink((int) $page_id);
        } else {
            $fallback = ($shortcode === 'nss_calculator') ? '/netseller/' : '/my-sheets/';
            $cache[$shortcode] = home_url($fallback);
        }

        return $cache[$shortcode];
    }
}
