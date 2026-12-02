<?php
/**
 * stream_fetch_legacy.php
 *
 * Loaded ONLY on PHP 7.x - 8.3 (lib/api.php gates it), never on
 * PHP 8.4+. Why the split exists: PHP's HTTP stream wrapper injects
 * the response headers into the predefined $http_response_header
 * variable of the frame that performed the request -- but only when
 * that frame's compiled code mentions the name. From PHP 8.4 on,
 * http_get_last_response_headers() replaces the variable, and since
 * PHP 8.5 the variable is deprecated so loudly that compiling ANY
 * file containing the name prints a deprecation notice on every
 * request. So the only place the name survives is THIS file, which
 * older PHPs load and newer PHPs never even read.
 *
 * Same no-framework style as the rest of lib/.
 */

/**
 * Fetch an HTTP URL through PHP's stream wrappers and return the
 * body plus the response headers.
 *
 * @param string   $url
 * @param resource $ctx  Stream context from stream_context_create()
 * @return array [string|false $body, array|null $headers]
 */
function stream_fetch_legacy($url, $ctx) {
    $body = @file_get_contents($url, false, $ctx);
    $hdrs = null;
    if (isset($http_response_header)) {
        $hdrs = $http_response_header;
    }
    return array($body, $hdrs);
}
