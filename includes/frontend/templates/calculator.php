<?php
/**
 * Calculator form template
 */

$is_logged_in = is_user_logged_in();
$user_id = get_current_user_id();
$can_save = $is_logged_in && current_user_can('create_nss_sheets');

// Check if this is a dev environment
$is_dev = (strpos(get_site_url(), '.local') !== false) || (defined('WP_DEBUG') && WP_DEBUG);

// Optional edit mode: ?edit_sheet=<id>
$editing_sheet_id = 0;
$edit_data = [];
$edit_annual_taxes = '';
$edit_commission = '';
$edit_misc = '';
$edit_seller_full_closing = false;
$my_sheets_url = NSS_Shortcodes::get_shortcode_page_url('nss_my_sheets');

if (!empty($_GET['edit_sheet'])) {
    $requested_id = absint($_GET['edit_sheet']);
    $edit_sheet = $requested_id ? new NSS_Sheet($requested_id) : null;
    $loaded = $edit_sheet ? $edit_sheet->get_data() : [];
    if (empty($loaded) || !empty($loaded['deleted_at']) || !NSS_Security::can_edit_sheet($requested_id, $user_id)) {
        echo '<div class="nss-calculator-container"><div class="nss-error"><p>Sheet not found or you do not have permission to edit it.</p></div><p><a href="' . esc_url($my_sheets_url) . '" class="nss-button nss-button-secondary">Back to My Sheets</a></p></div>';
        return;
    }
    $editing_sheet_id = $requested_id;
    $edit_data = $loaded;
    if (!empty($edit_data['tax_info']['annual_taxes'])) {
        $edit_annual_taxes = $edit_data['tax_info']['annual_taxes'];
    }
    if (!empty($edit_data['commission_structure']['agent_commission_percentage'])) {
        $edit_commission = $edit_data['commission_structure']['agent_commission_percentage'];
    }
    if (!empty($edit_data['additional_fees']) && is_array($edit_data['additional_fees'])) {
        foreach ($edit_data['additional_fees'] as $fee) {
            if (is_array($fee) && ($fee['key'] ?? '') === 'miscellaneous' && floatval($fee['amount'] ?? 0) > 0) {
                $edit_misc = $fee['amount'];
            }
        }
    }
    $edit_seller_full_closing = !empty($edit_data['seller_pays_full_closing_fee']);
}

$nss_num_val = function($key) use ($edit_data) {
    if (!isset($edit_data[$key]) || $edit_data[$key] === '' || $edit_data[$key] === null) {
        return '';
    }
    return floatval($edit_data[$key]) > 0 ? $edit_data[$key] : '';
};
?>

<div class="nss-calculator-container">

    <!-- ── FORM VIEW ── -->
    <div id="nss-form-view">
        <div class="nss-calculator-header">
            <h2><?php echo $editing_sheet_id ? 'Edit Net Proceeds Sheet' : 'Net Proceeds Calculator'; ?></h2>
            <p><?php echo $editing_sheet_id ? 'Update your saved sheet details and recalculate' : 'Calculate your net proceeds from a real estate sale'; ?></p>
            <?php if ($editing_sheet_id): ?>
                <p><a href="<?php echo esc_url($my_sheets_url); ?>" class="nss-button nss-button-secondary">&larr; Back to My Sheets</a></p>
            <?php endif; ?>
        </div>

        <form id="nss-calculator-form" class="nss-form">
            <input type="hidden" name="nonce" value="<?php echo wp_create_nonce('nss_frontend_nonce'); ?>">
            <?php if ($editing_sheet_id): ?>
                <input type="hidden" id="nss_sheet_id" name="sheet_id" value="<?php echo esc_attr($editing_sheet_id); ?>">
            <?php endif; ?>

            <div class="nss-form-section">
                <h3>Property Information</h3>

                <div class="nss-form-group">
                    <label for="property_address">Property Address</label>
                    <input type="text" id="property_address" name="property_address" value="<?php echo esc_attr($edit_data['property_address'] ?? ''); ?>" required>
                </div>

                <div class="nss-form-row">
                    <div class="nss-form-group">
                        <label for="property_city">City</label>
                        <input type="text" id="property_city" name="property_city" value="<?php echo esc_attr($edit_data['property_city'] ?? ''); ?>">
                    </div>
                    <div class="nss-form-group">
                        <label for="property_state">State</label>
                        <input type="text" id="property_state" name="property_state" value="<?php echo esc_attr($edit_data['property_state'] ?? ''); ?>">
                    </div>
                    <div class="nss-form-group">
                        <label for="property_county">County</label>
                        <input type="text" id="property_county" name="property_county" value="<?php echo esc_attr($edit_data['property_county'] ?? ''); ?>" required>
                    </div>
                    <div class="nss-form-group">
                        <label for="property_zip">ZIP Code</label>
                        <input type="text" id="property_zip" name="property_zip" value="<?php echo esc_attr($edit_data['property_zip'] ?? ''); ?>">
                    </div>
                </div>
            </div>

            <div class="nss-form-section">
                <h3>Financial Information</h3>

                <div class="nss-form-group">
                    <label for="sales_price">Sales Price</label>
                    <input type="number" id="sales_price" name="sales_price" step="0.01" value="<?php echo esc_attr($nss_num_val('sales_price')); ?>" required>
                </div>

                <div class="nss-form-group">
                    <label>Loan Payoffs</label>
                    <div class="nss-loan-payoffs">
                        <input type="number" name="loan_payoff_1" placeholder="Loan 1" step="0.01" value="<?php echo esc_attr($nss_num_val('loan_payoff_1')); ?>">
                        <input type="number" name="loan_payoff_2" placeholder="Loan 2" step="0.01" value="<?php echo esc_attr($nss_num_val('loan_payoff_2')); ?>">
                        <input type="number" name="loan_payoff_3" placeholder="Loan 3" step="0.01" value="<?php echo esc_attr($nss_num_val('loan_payoff_3')); ?>">
                    </div>
                </div>

                <div class="nss-form-row">
                    <div class="nss-form-group">
                        <label for="annual_taxes">Annual Property Taxes ($)</label>
                        <input type="number" id="annual_taxes" name="annual_taxes" step="0.01" min="0" placeholder="e.g. 8000" value="<?php echo esc_attr($edit_annual_taxes); ?>">
                    </div>
                    <div class="nss-form-group">
                        <label for="hoa_fees">HOA Fees</label>
                        <input type="number" id="hoa_fees" name="hoa_fees" step="0.01" value="<?php echo esc_attr($nss_num_val('hoa_fees')); ?>">
                    </div>
                </div>

                <div class="nss-form-row">
                    <div class="nss-form-group">
                        <label for="agent_commission_percentage">Agent Commission (%)</label>
                        <input type="number" id="agent_commission_percentage" name="agent_commission_percentage"
                               step="0.01" min="0" max="100" placeholder="e.g. 4" value="<?php echo esc_attr($edit_commission); ?>">
                    </div>
                    <div class="nss-form-group">
                        <label for="closing_date">Closing Date</label>
                        <input type="date" id="closing_date" name="closing_date" value="<?php echo esc_attr($edit_data['closing_date'] ?? ''); ?>">
                    </div>
                </div>

                <div class="nss-form-group">
                <label for="miscellaneous_amount">Miscellaneous ($)</label>
                <input type="number" id="miscellaneous_amount" name="miscellaneous_amount" step="0.01" min="0" max="999999999.99" placeholder="0.00" value="<?php echo esc_attr($edit_misc); ?>">
                <p class="description">Optional additional seller expense. This amount is deducted from estimated proceeds.</p>
            </div>

            <div class="nss-form-group nss-checkbox-group">
                    <label class="nss-checkbox-label">
                        <input type="checkbox" id="seller_pays_full_closing_fee" name="seller_pays_full_closing_fee" value="1" <?php checked($edit_seller_full_closing); ?>>
                        Click Here if Seller pays 100% of the Closing Fee
                    </label>
                </div>
            </div>

            <div class="nss-form-actions">
                <?php if ($is_dev): ?>
                    <button type="button" id="nss-fill-test-data" class="nss-button" style="background:#9c27b0;color:#fff;">Fill Test Data</button>
                <?php endif; ?>
                <button type="button" id="nss-calculate-btn" class="nss-button nss-button-primary">Calculate Net Proceeds</button>
                <button type="reset" class="nss-button nss-button-secondary">Clear</button>
            </div>
        </form>

        <?php if ($is_dev): ?>
        <script>
        jQuery(document).ready(function($) {
            $('#nss-fill-test-data').on('click', function() {
                var closingDate = new Date();
                closingDate.setDate(closingDate.getDate() + 30);
                var dateStr = closingDate.toISOString().split('T')[0];

                $('#property_address').val('123 Main Street');
                $('#property_city').val('Columbus');
                $('#property_state').val('OH');
                $('#property_county').val('Franklin');
                $('#property_zip').val('43215');
                $('#sales_price').val('350000');
                $('input[name="loan_payoff_1"]').val('180000');
                $('input[name="loan_payoff_2"]').val('25000');
                $('input[name="loan_payoff_3"]').val('');
                $('#annual_taxes').val('5200');
                $('#hoa_fees').val('250');
                $('#agent_commission_percentage').val('4');
                $('#closing_date').val(dateStr);
            });
        });
        </script>
        <?php endif; ?>

        <div id="nss-loading" class="nss-loading" style="display:none;">
            <p>Calculating&hellip;</p>
        </div>

        <div id="nss-error" class="nss-error" style="display:none;"></div>
    </div><!-- /#nss-form-view -->

    <!-- ── SHEET PREVIEW ── -->
    <div id="nss-sheet-preview" style="display:none;"></div>

</div>
