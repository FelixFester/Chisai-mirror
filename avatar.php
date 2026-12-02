<?php
/**
 * avatar.php
 *
 * The image endpoint for the PNGTuber sprites: every avatar <img> on
 * the chat and settings pages points here (?f=<sprite name>), and
 * this script is the only door from the browser to data/avatars/.
 *
 * Why a PHP gate instead of linking the files directly:
 *   - data/ is the app's private folder (it contains config.php, chat
 *     histories, memory notes) and may or may not be web-visible
 *     depending on the host; serving the sprites through PHP works
 *     identically on both.
 *   - The requested name must match a manifest-listed sprite EXACTLY
 *     (see avatar_resolve()), so a crafted ?f= cannot traverse paths
 *     or read arbitrary files -- it can only ever return an image the
 *     settings page itself uploaded.
 *
 * Not a page: it always outputs image bytes (or a 404), never HTML
 * chrome. Same no-framework style as the rest of the app.
 */

require __DIR__ . '/lib/storage.php';
require __DIR__ . '/lib/api.php';
require __DIR__ . '/lib/ui.php';

// Buffered like the other entry points, but with a harder rule: the
// first bytes of the response must be IMAGE bytes. Anything that
// slipped into the buffer on the way here (a stray notice from an
// exotic PHP build) is dropped right before the sprite goes out, so
// the Content-Length stays honest and the bytes are never corrupted.
ob_start();

$name = avatar_resolve((string) ($_GET['f'] ?? ''));
if ($name === '') {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo "No such avatar sprite.\n";
    exit;
}

$path = AVATARS_DIR . '/' . $name;
header('Content-Type: ' . avatar_mime_for($name));
header('Content-Length: ' . (string) filesize($path));
// Sprites change only through settings.php (delete + re-upload gets a
// NEW generated file name), so a short cache is safe and keeps the
// chat page light on repeat loads.
header('Cache-Control: private, max-age=300');
ob_end_clean(); // drop any stray buffered output -- image bytes only follow
readfile($path);
