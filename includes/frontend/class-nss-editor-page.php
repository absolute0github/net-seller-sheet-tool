<?php
/**
 * NetSeller editor page.
 *
 * Serves the sheet editor (create and edit) at /calculator/ for logged-in users
 * who can create sheets, in the new NetSeller design, separate from the
 * /netseller/ marketing page.
 *
 * - Works whether or not a WordPress page with the slug "calculator" exists
 *   (the local copy has an old one; production has none, so the URL is a 404
 *   once the routing redirect lets logged-in users through).
 * - The response is rendered as the My Sheets page, so it gets the same
 *   Theme Builder header and footer as the other NetSeller account pages.
 * - Logged-out visitors are not handled here; the site routing sends
 *   /calculator/ to /netseller/.
 */
class NSS_Editor_Page {

    const SLUG = 'calculator';

    /** @var bool */
    private $active = false;

    /** @var WP_Post|null Page borrowed for header, footer and layout. */
    private $shell_page = null;

    public function __construct() {
        add_action('parse_request', [$this, 'maybe_serve_shell'], 1);
        add_action('wp', [$this, 'setup_shell']);
    }

    /** Request path relative to the site home, without leading/trailing slashes. */
    private function request_path() {
        $path = (string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
        $home = (string) wp_parse_url(home_url('/'), PHP_URL_PATH);
        if ($home !== '' && $home !== '/' && strpos($path, $home) === 0) {
            $path = substr($path, strlen($home));
        }
        return trim($path, '/');
    }

    private function is_editor_request() {
        if (is_admin() || wp_doing_ajax() || (defined('REST_REQUEST') && REST_REQUEST)) {
            return false;
        }
        if (isset($_GET['et_fb']) || isset($_GET['et_bfb'])) {
            return false;
        }
        return $this->request_path() === self::SLUG;
    }

    private function user_can_use_editor() {
        return is_user_logged_in() && current_user_can('create_nss_sheets');
    }

    /** Point the main query at the My Sheets page so the request renders as that page. */
    public function maybe_serve_shell($wp) {
        if (!$this->is_editor_request() || !$this->user_can_use_editor()) {
            return;
        }

        // Borrow the NetSeller page: it uses the new design on local and production,
        // so its generated section styles do not paint the old banner image.
        $shell = get_page_by_path('netseller');
        if (!$shell) {
            return;
        }

        $this->active = true;
        $this->shell_page = $shell;

        $wp->query_vars = [
            'page_id' => (int) $shell->ID,
            'pagename' => $shell->post_name,
        ];
    }

    public function setup_shell() {
        if (!$this->active) {
            return;
        }

        global $wp_query;
        $wp_query->is_404 = false;
        status_header(200);

        add_filter('redirect_canonical', '__return_false');
        add_filter('the_content', [$this, 'replace_content'], 999);
        add_filter('body_class', [$this, 'body_class']);
        add_filter('pre_get_document_title', [$this, 'document_title'], 999);
        add_filter('wpseo_title', [$this, 'document_title'], 999);
        add_filter('wp_robots', [$this, 'robots']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_design'], 120);
        add_action('wp_head', [$this, 'noindex_header'], 1);
    }

    public function replace_content($content) {
        if (!in_the_loop() || !is_main_query()) {
            return $content;
        }

        $editing = !empty($_GET['edit_sheet']);
        $netseller_url = home_url('/netseller/');
        $my_sheets_url = NSS_Shortcodes::get_shortcode_page_url('nss_my_sheets');
        $profile = get_page_by_path('ns-profile');
        $profile_url = $profile ? get_permalink($profile) : home_url('/ns-profile/');

        if ($editing) {
            $eyebrow = 'NETSELLER · EDIT SHEET';
            $heading = 'Update your sheet.<br><em>Keep the numbers current.</em>';
            $lead = 'Adjust the saved details and recalculate the estimated net proceeds.';
        } else {
            $eyebrow = 'NETSELLER · NEW SHEET';
            $heading = 'Your next seller conversation.<br><em>Start with the numbers.</em>';
            $lead = 'Create an estimate, save your sheet and download a PDF from your complimentary account.';
        }

        $html  = '<div class="nss-editor-content">';
        $html .= '<div class="et_pb_section et_pb_section_0 atg-new-section atg-preview-section atg-preview-hero nss-editor-hero et_section_regular">';
        $html .= '<div class="et_pb_row et_pb_row_0 atg-preview-row"><div class="et_pb_column et_pb_column_4_4 et_pb_column_0 et_pb_css_mix_blend_mode_passthrough et-last-child">';
        $html .= '<div class="et_pb_module et_pb_text et_pb_text_0 et_pb_text_align_left et_pb_bg_layout_light"><div class="et_pb_text_inner">';
        $html .= '<p class="atg-preview-eyebrow">' . esc_html($eyebrow) . '</p>';
        $html .= '<h1>' . wp_kses($heading, ['br' => [], 'em' => []]) . '</h1>';
        $html .= '<p class="atg-preview-lead">' . esc_html($lead) . '</p>';
        $html .= '</div></div></div></div></div>';

        $html .= '<div class="et_pb_section et_pb_section_1 atg-new-section atg-preview-section atg-preview-tool-section et_section_regular">';
        $html .= '<div class="et_pb_row et_pb_row_1 atg-preview-row"><div class="et_pb_column et_pb_column_4_4 et_pb_column_1 et_pb_css_mix_blend_mode_passthrough et-last-child">';
        $html .= '<div class="et_pb_module et_pb_text et_pb_text_1 et_pb_text_align_left et_pb_bg_layout_light"><div class="et_pb_text_inner">';
        $html .= '<nav class="atg-preview-tool-nav" aria-label="NetSeller tools">';
        $html .= '<a href="' . esc_url($netseller_url) . '">NetSeller Sheet</a>';
        $html .= '<a href="' . esc_url($my_sheets_url) . '">My Sheets</a>';
        $html .= '<a href="' . esc_url($profile_url) . '">My Profile</a>';
        $html .= '</nav></div></div>';
        $html .= '<div class="et_pb_module et_pb_text et_pb_text_2 atg-preview-tool et_pb_text_align_left et_pb_bg_layout_light"><div class="et_pb_text_inner">';
        $html .= do_shortcode('[nss_calculator]');
        $html .= '</div></div>';
        $html .= '<div class="et_pb_module et_pb_text et_pb_text_3 et_pb_text_align_left et_pb_bg_layout_light"><div class="et_pb_text_inner">';
        $html .= '<p class="atg-preview-disclaimer">Estimates are approximate. Final figures are provided at closing.</p>';
        $html .= '</div></div>';
        $html .= '</div></div></div>';
        $html .= '</div>';

        return $html;
    }

    public function body_class($classes) {
        $classes[] = 'nss-editor-page';
        $classes = array_diff($classes, ['et_right_sidebar', 'et_left_sidebar']);
        if (!in_array('et_full_width_page', $classes, true)) {
            $classes[] = 'et_full_width_page';
        }
        return array_values($classes);
    }

    public function document_title($title) {
        return !empty($_GET['edit_sheet']) ? 'Edit Net Sheet | ATG NetSeller' : 'New Net Sheet | ATG NetSeller';
    }

    public function robots($robots) {
        $robots['noindex'] = true;
        $robots['nofollow'] = true;
        return $robots;
    }

    public function noindex_header() {
        header('X-Robots-Tag: noindex, nofollow', true);
    }

    public function enqueue_design() {
        wp_enqueue_style(
            'nss-netseller-design',
            NSS_PLUGIN_URL . 'assets/css/netseller-design.css',
            [],
            NSS_PLUGIN_VERSION
        );
        // The SEO mu-plugin drops NetSeller assets on pages it does not recognise as calculator pages.
        foreach (['nss-frontend'] as $handle) {
            if (wp_style_is($handle, 'registered')) {
                wp_enqueue_style($handle);
            }
        }
        foreach (['decimal-js', 'nss-calculator', 'nss-address-autocomplete'] as $handle) {
            if (wp_script_is($handle, 'registered')) {
                wp_enqueue_script($handle);
            }
        }
    }
}
