<?php
namespace Recras;

class Vouchers
{
    public const SHORTCODE_SALES = 'recras-vouchers';
    public const SHORTCODE_INFO = 'recras-voucher-info';
    private const SHOW_DEFAULT = 'name';

    /**
     * Add the [voucher-info] shortcode
     */
    public static function renderVoucherInfo(array|string $attributes): string
    {
        if (is_string($attributes)) {
            $attributes = [];
        }

        if (empty($attributes['id'])) {
            return __('Error: no ID set', 'recras');
        }
        if (isset($attributes['id']) && !is_int($attributes['id']) && !ctype_digit($attributes['id'])) {
            return __('Error: ID is not a number', 'recras');
        }

        $instance = Settings::getInstance($attributes);
        if (!$instance) {
            return Plugin::noInstanceError();
        }

        $model = new Vouchers();
        try {
            $templates = $model->getTemplates($instance);
        } catch (Exception\RecrasException $e) {
            return $e->getMessage();
        }

        if (!isset($templates[$attributes['id']])) {
            return __('Error: template does not exist', 'recras');
        }

        $showProperty = self::SHOW_DEFAULT;
        if (isset($attributes['show']) && in_array($attributes['show'], self::getValidOptions())) {
            $showProperty = $attributes['show'];
        }

        $template = $templates[$attributes['id']];
        switch ($showProperty) {
            case 'name':
                return '<span class="recras-title">' . $template->name . '</span>';
            case 'price':
                return Price::format($template->price);
            case 'validity':
                if ($template->expiration_date) {
                    return wp_date(get_option('date_format'), strtotime($template->expiration_date));
                }
                return $template->expire_days;
            default:
                return __('Error: unknown option', 'recras');
        }
    }

    /**
     * Add the [recras-vouchers] shortcode
     */
    public static function renderVoucherSales(array|string $attributes): string
    {
        if (!Settings::allowOldVoucherSales()) {
            error_log('The old method of selling vouchers is integrated on your website, but is disabled in your Recras');
            return '';
        }

        if (is_string($attributes)) {
            $attributes = [];
        }

        if (isset($attributes['id']) && !is_int($attributes['id']) && !ctype_digit($attributes['id'])) {
            return __('Error: ID is not a number', 'recras');
        }

        $instance = Settings::getInstance($attributes);
        if (!$instance) {
            return Plugin::noInstanceError();
        }

        $extraOptions = [];
        if (isset($attributes['id'])) {
            $extraOptions[] = 'voucher_template_id: ' . $attributes['id'];
        }

        if (isset($attributes['redirect'])) {
            if (!filter_var($attributes['redirect'], FILTER_VALIDATE_URL)) {
                return __('Error: redirect is set, but is an invalid URL', 'recras');
            }
            $extraOptions[] = "redirect_url: '" . $attributes['redirect'] . "'";
        }

        if (Analytics::useAnalytics()) {
            $extraOptions[] = 'analytics: true';
        }

        Plugin::enqueueScripts(Plugin::LIBRARY_SCRIPT_HANDLE);
        Plugin::enqueueTheme();

        $generatedDivID = uniqid('V');

        $html = "
<div id='" . $generatedDivID . "'></div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const voucherOptions = new RecrasOptions({
            recras_hostname: '" . esc_js($instance) . "',
            element: document.getElementById('" . $generatedDivID . "'),
            locale: '" . Settings::externalLocale() . "',
        " . join(",\n", $extraOptions) . "});
        new RecrasVoucher(voucherOptions);
    });
</script>";
        $showQuantity = (is_array($attributes) && isset($attributes['showquantity'])) ? (!!$attributes['showquantity']) : true;
        if (!$showQuantity) {
            $html .= '<style>#' . $generatedDivID . ' .recras-contactform > div:first-child { display: none; }</style>';
        }
        return $html;
    }


    /**
     * Clear voucher template cache (transients)
     */
    public static function clearCache(): int
    {
        $instance = Settings::getInstance();
        $errors = 0;
        if (Transient::get($instance . '_voucher_templates')) {
            $errors = Transient::delete($instance . '_voucher_templates');
        }

        return $errors;
    }


    /**
     * @throws Exception\RecrasException
     */
    public function getTemplates(string $instance): array
    {
        $json = Transient::get($instance . '_voucher_templates');
        if ($json === false || is_string($json)) {
            // A string can only be an error message cached by an older plugin version; treat it as a cache miss
            $json = Http::get($instance, 'voucher_templates');
            Transient::set($instance . '_voucher_templates', $json);
        }

        $templates = [];
        foreach ($json as $template) {
            if ($template->contactform_id) {
                $templates[$template->id] = $template;
            }
        }
        return $templates;
    }


    /**
     * Get all valid options for the "show" argument
     */
    public static function getValidOptions(): array
    {
        return ['name', 'price', 'validity']; //TODO: decide on product_amount, products
    }


    /**
     * Show the TinyMCE shortcode generator forms
     */
    public static function showInfoForm(): void
    {
        require_once(__DIR__ . '/../editor/form-voucher-info.php');
    }
    public static function showSalesForm(): void
    {
        require_once(__DIR__ . '/../editor/form-voucher-sales.php');
    }
}
