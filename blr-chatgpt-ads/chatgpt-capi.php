<?php
/**
 * ChatGPT Ads Conversions API helper (Europe Study Centre, Bangalore page).
 *
 * Sends one "lead_created" event to OpenAI from the server. The event id is
 * the same one the pixel uses on thanks.php, so OpenAI counts the lead once.
 *
 * The API key is NOT in this file. It is read from, in order:
 *   1. the OPENAI_CAPI_KEY environment variable, or
 *   2. chatgpt-capi-config.php next to this file:
 *        <?php define('OPENAI_CAPI_KEY', 'sk-svcacct-...');
 *      (a .php file prints nothing if someone opens it in a browser).
 *
 * Failures are written to the PHP error log and never shown to the visitor.
 */

if (!defined('ESC_OAI_PIXEL_ID')) {
    define('ESC_OAI_PIXEL_ID', 'WQTcMM42nwFqLq9todAsCC');
}

function esc_oai_api_key()
{
    $env = getenv('OPENAI_CAPI_KEY');
    if ($env) {
        return $env;
    }
    $cfg = __DIR__ . '/chatgpt-capi-config.php';
    if (is_file($cfg)) {
        include_once $cfg;
    }
    return defined('OPENAI_CAPI_KEY') ? OPENAI_CAPI_KEY : '';
}

/** Value of a first-party cookie set by the OpenAI pixel, or ''. */
function esc_oai_cookie($name)
{
    return isset($_COOKIE[$name]) ? trim((string) $_COOKIE[$name]) : '';
}

/**
 * Send one lead_created event. Returns the HTTP status code (0 if not sent).
 * $validate_only = true checks the request without recording a conversion.
 */
function esc_oai_send_lead($event_id, $validate_only = false)
{
    $key = esc_oai_api_key();
    if ($key === '' || $event_id === '') {
        error_log('ChatGPT CAPI: skipped (no API key or event id)');
        return 0;
    }

    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'www.europestudycentre.com';
    $uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
    $source_url = ($https ? 'https' : 'http') . '://' . $host . $uri;

    $user = array();
    $obref = esc_oai_cookie('__obref');
    if ($obref !== '') {
        $user['obref'] = $obref;
    }
    $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
    if ($ip !== '' && filter_var($ip, FILTER_VALIDATE_IP)) {
        $user['ip_address'] = $ip;
    }
    if (!empty($_SERVER['HTTP_USER_AGENT'])) {
        $user['user_agent'] = (string) $_SERVER['HTTP_USER_AGENT'];
    }

    $event = array(
        'id' => (string) $event_id,
        'type' => 'lead_created',
        'timestamp_ms' => (int) round(microtime(true) * 1000),
        'source_url' => $source_url,
        'action_source' => 'web',
        'data' => array('type' => 'customer_action'),
    );
    $oppref = esc_oai_cookie('__oppref');
    if ($oppref !== '') {
        $event['oppref'] = $oppref;
    }
    if (!empty($user)) {
        $event['user'] = $user;
    }

    $body = json_encode(array('validate_only' => (bool) $validate_only, 'events' => array($event)));
    $url = 'https://bzr.openai.com/v1/events?pid=' . ESC_OAI_PIXEL_ID;
    $headers = array('Authorization: Bearer ' . $key, 'Content-Type: application/json');

    $status = 0;
    $response = '';
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 3);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        $response = (string) curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if ($response === '' && curl_errno($ch)) {
            $response = 'curl error: ' . curl_error($ch);
        }
        curl_close($ch);
    } else {
        $ctx = stream_context_create(array('http' => array(
            'method' => 'POST',
            'header' => implode("\r\n", $headers),
            'content' => $body,
            'timeout' => 5,
            'ignore_errors' => true,
        )));
        $response = (string) @file_get_contents($url, false, $ctx);
        if (isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m)) {
            $status = (int) $m[1];
        }
    }

    if ($status < 200 || $status >= 300) {
        error_log('ChatGPT CAPI: HTTP ' . $status . ' ' . substr($response, 0, 500));
    }
    return $status;
}
