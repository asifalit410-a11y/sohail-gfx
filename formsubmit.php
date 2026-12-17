<?php
/**
 * Shared FormSubmit Email Delivery Helper - Sohail GFX
 * Used by both Project Inquiry (api/contact.php) and Order/Payment (api/order.php).
 */

/**
 * Prevents FormSubmit's backend regex parser from stripping `$150`/`$350` amounts.
 */
function formsubmit_safe_value($value) {
    return preg_replace('/\$(\s*\d)/', 'USD $1', (string) $value);
}

/**
 * Sends a structured key-value email notification via FormSubmit AJAX endpoint.
 *
 * @param string $recipient_email Destination email address (e.g. msohailgfx@gmail.com)
 * @param array  $fields          Associative array of email fields and FormSubmit controls
 * @param array  $settings        Loaded settings array (may include formsubmit_token/endpoint)
 * @param int    $timeout         Maximum cURL request timeout in seconds
 * @return array                  Result status: email_delivered, needs_activation, http_status, service_message, origin, referer
 */
function send_formsubmit_email($recipient_email, array $fields, array $settings = [], $timeout = 20) {
    $fs_token = !empty($settings['formsubmit_token']) ? trim($settings['formsubmit_token']) : '';
    if ($fs_token !== '') {
        $fs_target = (stripos($fs_token, 'http') === 0)
            ? $fs_token
            : ('https://formsubmit.co/ajax/' . ltrim($fs_token, '/'));
        $endpoint = preg_replace('#^https?://formsubmit\.co/(?!ajax/)#i', 'https://formsubmit.co/ajax/', $fs_target);
    } elseif (!empty($settings['formsubmit_endpoint'])) {
        $endpoint = trim($settings['formsubmit_endpoint']);
    } else {
        $endpoint = 'https://formsubmit.co/ajax/' . urlencode($recipient_email);
    }

    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $origin   = !empty($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : ($protocol . $host);
    $referer  = !empty($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : ($origin . '/uuhp/index.php');

    // Sanitize dollar-digit sequences across all non-control values
    $safe_fields = [];
    foreach ($fields as $key => $val) {
        $safe_fields[$key] = ($key === 'email' || $key === '_replyto')
            ? (string) $val
            : formsubmit_safe_value($val);
    }

    $email_delivered          = false;
    $needs_activation         = false;
    $service_response_message = '';
    $http_status              = 0;

    if (!function_exists('curl_init')) {
        return [
            'email_delivered'  => false,
            'needs_activation' => false,
            'http_status'      => 0,
            'service_message'  => 'PHP cURL extension is not enabled on this server.',
            'origin'           => $origin,
            'referer'          => $referer,
        ];
    }

    $exec_curl = function ($verify_ssl) use ($endpoint, $safe_fields, $origin, $referer, $timeout) {
        $ch = curl_init($endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($safe_fields));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/x-www-form-urlencoded',
            'Accept: application/json',
            'Origin: ' . $origin,
            'Referer: ' . $referer,
            'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) SohailGFX-Portfolio/2.2'
        ]);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, min(8, $timeout));
        curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
        curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, $verify_ssl);

        $raw  = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err  = curl_error($ch);
        curl_close($ch);
        return [$raw, $code, $err];
    };

    try {
        list($raw_res, $http_status, $curl_err) = $exec_curl(true);

        // Fallback if local Windows CA bundle fails SSL verification
        if ($raw_res === false && stripos($curl_err, 'SSL') !== false) {
            list($raw_res, $http_status, $curl_err) = $exec_curl(false);
        }

        if ($raw_res === false) {
            $service_response_message = 'Connection error: ' . ($curl_err ?: 'Unable to reach FormSubmit.');
        } else {
            $parsed_res = json_decode($raw_res, true);
            if (is_array($parsed_res)) {
                $success_val = $parsed_res['success'] ?? false;
                $msg_val     = $parsed_res['message'] ?? '';
                $msg_lower   = strtolower($msg_val);

                if ($success_val === true || $success_val === 'true') {
                    $email_delivered          = true;
                    $service_response_message = $msg_val ?: 'Email delivered via FormSubmit.';
                } elseif (strpos($msg_lower, 'activation') !== false || strpos($msg_lower, 'activate') !== false) {
                    $needs_activation         = true;
                    $service_response_message = $msg_val;
                } else {
                    $service_response_message = $msg_val ?: ('Unexpected response (HTTP ' . $http_status . ').');
                }
            } else {
                $service_response_message = 'Invalid response received from email service (HTTP ' . $http_status . ').';
            }
        }
    } catch (Exception $e) {
        $service_response_message = $e->getMessage();
    }

    return [
        'email_delivered'  => $email_delivered,
        'needs_activation' => $needs_activation,
        'http_status'      => $http_status,
        'service_message'  => $service_response_message,
        'origin'           => $origin,
        'referer'          => $referer,
    ];
}
