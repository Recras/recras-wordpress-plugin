<?php
namespace Recras;

class OnlineBooking
{
    public const SHORTCODE = 'recras-booking';

    /**
     * Add the [recras-booking] shortcode
     */
    public static function renderOnlineBooking(array|string $attributes): string
    {
        if (!Settings::allowOnlinePackageBooking()) {
            error_log('Online booking of packages is integrated on your website, but is disabled in your Recras');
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

        $arrangementID = isset($attributes['id']) ? $attributes['id'] : null;
        if (!$arrangementID && isset($_GET['package'])) {
            $arrangementID = (int) $_GET['package'];
        }

        $useJSLibrary = isset($attributes['use_new_library']) ? (!!$attributes['use_new_library']) : false;

        if (!$useJSLibrary) {
            $enableResize = !isset($attributes['autoresize']) || (!!$attributes['autoresize'] === true);
            return self::generateIframe($instance, $arrangementID, $enableResize);
        }

        if (isset($attributes['prefill_date'])) {
            if (!preg_match('/^\d{4}-([0]\d|1[0-2])-([0-2]\d|3[01])$/', $attributes['prefill_date'])) {
                return __('Error: "prefill_date" is not a valid ISO 8601 string', 'recras');
            }

            $today = date('Y-m-d');
            if ($attributes['prefill_date'] < $today) {
                return __('Error: "prefill_date" is a date in the past', 'recras');
            }
        }
        if (isset($attributes['prefill_time'])) {
            if (!preg_match('/^(2[0-3]|[01]?[0-9]):([0-5]?[0-9])$/', $attributes['prefill_time'])) {
                return __('Error: "prefill_time" is not a valid time string (e.g. 14:30)', 'recras');
            }
        }

        $libraryOptions = [
            'previewTimes' => isset($attributes['show_times']) ? (!!$attributes['show_times']) : false,
            'showDiscount' => isset($attributes['showdiscount']) ? (!!$attributes['showdiscount']) : true,
            'prefillDate' => isset($attributes['prefill_date']) ? $attributes['prefill_date'] : null,
            'prefillTime' => isset($attributes['prefill_time']) ? $attributes['prefill_time'] : null,
        ];

        if (isset($attributes['redirect'])) {
            if (!filter_var($attributes['redirect'], FILTER_VALIDATE_URL)) {
                return __('Error: redirect is set, but is an invalid URL', 'recras');
            }
            $libraryOptions['redirect'] = $attributes['redirect'];
        }

        if ((int) $arrangementID === 0 && isset($attributes['package_list'])) {
            if (is_string($attributes['package_list'])) {
                $packages = json_decode($attributes['package_list']);
                if (!is_array($packages)) {
                    $packages = explode(',', $attributes['package_list']);
                }
                if (is_array($packages) && count($packages) > 0) {
                    $libraryOptions['packageList'] = $packages;
                }
            } else if (is_array($attributes['package_list'])) {
                if (count($attributes['package_list']) > 0) {
                    $libraryOptions['packageList'] = $attributes['package_list'];
                }
            }
        }
        if ((int) $arrangementID !== 0 || (isset($libraryOptions['packageList'])) && count($libraryOptions['packageList']) === 1) {
            if (isset($attributes['product_amounts'])) {
                try {
                    $preFillAmounts = json_decode($attributes['product_amounts'], true, 2, JSON_THROW_ON_ERROR);
                } catch (\Exception $e) {
                    return __('Error: "product_amounts" is invalid', 'recras');
                }
                $libraryOptions['preFillAmounts'] = $preFillAmounts;
            }
        }

        return self::generateBookingForm($instance, $arrangementID, $libraryOptions);
    }


    private static function generateBookingForm(string $instance, ?int $arrangementID = null, array $libraryOptions = []): string
    {
        Plugin::enqueueScripts(Plugin::LIBRARY_SCRIPT_HANDLE);
        Plugin::enqueueTheme();

        $generatedDivID = uniqid('B');
        $extraOptions = [];

        $countryCode = ContactForm::getDefaultCountry();
        if (is_string($countryCode)) {
            $extraOptions[] = "defaultCountry: '" . $countryCode . "'";
        }

        if ($arrangementID) {
            $extraOptions[] = 'package_id: ' . $arrangementID;
        } else if (isset($libraryOptions['packageList'])) {
            $extraOptions[] = 'package_id: [' . join(',', $libraryOptions['packageList']) . ']';
        }

        if (isset($libraryOptions['redirect'])) {
            $extraOptions[] = "redirect_url: '" . $libraryOptions['redirect'] . "'";
        }

        if (isset($libraryOptions['preFillAmounts']) && count($libraryOptions['preFillAmounts']) > 0) {
            $extraOptions[] = 'productAmounts: ' . json_encode($libraryOptions['preFillAmounts']);
        }
        if (isset($libraryOptions['prefillDate'])) {
            $extraOptions[] = 'date: "' . $libraryOptions['prefillDate'] . '"';
        }
        if (isset($libraryOptions['prefillTime'])) {
            $extraOptions[] = 'time: "' . $libraryOptions['prefillTime'] . '"';
        }

        if (Analytics::useAnalytics()) {
            $extraOptions[] .= 'analytics: true';
        }

        $html = "
<div id='" . $generatedDivID . "'></div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const bookingOptions = new RecrasOptions({
        recras_hostname: '" . esc_js($instance) . "',
        element: document.getElementById('" . $generatedDivID . "'),
        locale: '" . Settings::externalLocale() . "',
        autoScroll: false,
        previewTimes: " . ($libraryOptions['previewTimes'] ? 'true' : 'false') . ",
    " . join(",\n", $extraOptions) . "});
    new RecrasBooking(bookingOptions);
});
</script>";
        if (!$libraryOptions['showDiscount']) {
            $html .= '<style>#' . $generatedDivID . ' .recras-discounts { display: none; }</style>';
        }
        return $html;
    }

    private static function generateIframe(string $instance, ?int $arrangementID = null, bool $enableResize = true): string
    {
        $url = 'https://' . $instance . '/onlineboeking';
        if ($arrangementID) {
            $url .= '/step1/arrangement/' . $arrangementID;
        }

        $iframeUID = uniqid('robi'); // Recras Online Boeking Iframe
        $html = '<iframe src="' . $url . '" style="width:100%;height:450px" frameborder=0 scrolling="auto" id="' . $iframeUID . '" sandbox="allow-scripts allow-forms allow-top-navigation"></iframe>';
        if ($enableResize) {
            $html .= <<<SCRIPT
<script>
    window.addEventListener('message', function(e) {
        const origin = e.origin || e.originalEvent.origin;
        if (origin.match(/{$instance}/)) {
            document.getElementById('{$iframeUID}').style.height = e.data.iframeHeight + 'px';
        }
    });
</script>
SCRIPT;
        }
        return $html;
    }

    /**
     * Show the TinyMCE shortcode generator contact form
     */
    public static function showForm(): void
    {
        require_once(__DIR__ . '/../editor/form-booking.php');
    }
}
