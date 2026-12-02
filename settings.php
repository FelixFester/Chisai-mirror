<?php
/**
 * settings.php
 *
 * Personal settings page. Changes the "human" side of the config --
 * companion name, user name, optional persona note and the UI theme --
 * and writes them straight into data/config.php, so hand-editing the
 * file is no longer needed for everyday tweaks.
 *
 * Deliberately NOT here: model name, llama.cpp endpoint and reply
 * timeout. Those are server settings; they are still changed by
 * hand-editing data/config.php (or by re-running setup.php on a fresh
 * install).
 *
 * This page also hosts the PNGTuber avatar manager: the on/off
 * checkbox in the main form, plus an upload/list/edit/delete section
 * for the sprites in data/avatars/ (see lib/avatar.php). First sprite
 * uploaded becomes the keywordless default look; every later sprite
 * can carry comma-separated keywords and is shown when the LAST
 * companion reply matches them. Plain HTML forms only -- including
 * the file upload, which is a standard multipart POST.
 *
 * Plain HTML form, POST -> redirect -> GET, no JavaScript. The theme
 * dropdown is built by scanning themes/*.css (see lib/ui.php), so new
 * themes show up just by dropping a file into the folder.
 */

// Whole page buffered (see index.php): stray notices must not break
// the many POST redirects this page does.
ob_start();

require __DIR__ . '/lib/storage.php';
require __DIR__ . '/lib/api.php';
require __DIR__ . '/lib/ui.php';
storage_init();

$config = get_config();
if ($config === null) {
    // Nothing configured yet -- setup must run first, same as index.php.
    header('Location: setup.php');
    exit;
}

// Carry the chat session through the round trip so returning to the
// chat does not silently start a fresh conversation.
$session_id = $_GET['sid'] ?? $_POST['sid'] ?? '';

$themes = available_themes();
$errors = array();

/** Truncate to $len chars, preferring mbstring when available. */
function settings_truncate($str, $len) {
    $str = (string) $str;
    return function_exists('mb_substr') ? mb_substr($str, 0, $len) : substr($str, 0, $len);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ---- avatar sprite operations (each its own little form) ----
    // Dispatched on the hidden 'action' field, which the main settings
    // form never sends, so a plain settings save falls through.
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'avatar_upload') {
        $res = avatar_store_upload(
            (string) ($_FILES['sprite']['tmp_name'] ?? ''),
            (int) ($_FILES['sprite']['error'] ?? UPLOAD_ERR_NO_FILE),
            (int) ($_FILES['sprite']['size'] ?? 0)
        );
        if ($res['ok']) {
            $list = avatar_manifest();
            // Empty list before this append = this upload becomes entry
            // 0, the keywordless default look.
            $first = count($list) === 0;
            $list[] = array(
                'file' => $res['file'],
                // First sprite = the usual look: it never gets keywords.
                'keywords' => $first ? '' : avatar_parse_keywords((string) ($_POST['keywords'] ?? '')),
            );
            if (avatar_save_manifest($list)) {
                header('Location: settings.php?sid=' . urlencode($session_id) . '&avsaved=1');
                exit;
            }
            @unlink(AVATARS_DIR . '/' . $res['file']);
            header('Location: settings.php?sid=' . urlencode($session_id) . '&err=avmove');
            exit;
        }
        header('Location: settings.php?sid=' . urlencode($session_id) . '&err=av' . $res['error']);
        exit;
    }

    if ($action === 'avatar_keywords') {
        $name = (string) ($_POST['name'] ?? '');
        if (basename($name) !== $name || $name === '') {
            header('Location: settings.php?sid=' . urlencode($session_id) . '&err=avnofile');
            exit;
        }
        $err = avatar_set_keywords($name, (string) ($_POST['keywords'] ?? ''));
        $flag = ($err === '') ? 'avsaved=1' : 'err=av' . $err;
        header('Location: settings.php?sid=' . urlencode($session_id) . '&' . $flag);
        exit;
    }

    if ($action === 'avatar_delete') {
        $name = (string) ($_POST['name'] ?? '');
        if (basename($name) !== $name || $name === '') {
            header('Location: settings.php?sid=' . urlencode($session_id) . '&err=avnofile');
            exit;
        }
        $res = avatar_delete($name);
        if (!$res['ok']) {
            header('Location: settings.php?sid=' . urlencode($session_id) . '&err=avnofile');
            exit;
        }
        // Deleting the default promotes the next sprite; tell the user,
        // because the promoted sprite loses its keywords (the default
        // never carries any).
        $flag = ($res['promoted'] !== '')
            ? 'avpromoted=' . urlencode($res['promoted'])
            : 'avsaved=1';
        header('Location: settings.php?sid=' . urlencode($session_id) . '&' . $flag);
        exit;
    }

    // ---- main settings form (no 'action' field) ----
    $companion_name = trim((string) ($_POST['companion_name'] ?? ''));
    $user_name      = trim((string) ($_POST['user_name'] ?? ''));
    $persona        = trim((string) ($_POST['persona'] ?? ''));
    $theme          = sanitize_theme_key((string) ($_POST['theme'] ?? ''));
    $avatar_enabled = isset($_POST['avatar_enabled']);

    // Blank names fall back to whatever is already configured, so a
    // half-filled form can never wipe the names the model is using.
    if ($companion_name === '') {
        $companion_name = (string) $config['companion_name'];
    }
    if ($user_name === '') {
        $user_name = (string) $config['user_name'];
    }
    $companion_name = settings_truncate($companion_name, 40);
    $user_name      = settings_truncate($user_name, 40);
    $persona        = settings_truncate($persona, 500);

    // Whitelist check: only a theme that exists on disk can be saved.
    if ($theme !== '' && !isset($themes[$theme])) {
        $errors[] = 'Unknown theme selected.';
        $theme = sanitize_theme_key($config['theme'] ?? '');
    }

    if (empty($errors)) {
        // Merge into the FULL current config -- save_config() also
        // merges defaults, so passing the whole array here keeps the
        // endpoint, model, timeout etc. exactly as they are.
        $config['companion_name'] = $companion_name;
        $config['user_name']      = $user_name;
        $config['persona']        = $persona;
        $config['theme']          = $theme;
        $config['avatar_enabled'] = $avatar_enabled;

        if (save_config($config)) {
            header('Location: settings.php?sid=' . urlencode($session_id) . '&saved=1');
            exit;
        }
        $errors[] = 'Could not write config file. Check that data/ is writable.';
    }
} else {
    $saved = isset($_GET['saved']);
    // One-shot outcome flags for the avatar manager (fixed codes only,
    // same pattern as the memories page).
    $av_saved = isset($_GET['avsaved']);
    $av_promoted = (string) ($_GET['avpromoted'] ?? '');
}

/**
 * Value to prefill a field with: the posted value while redisplaying
 * after a failed POST, otherwise the value from the (reloaded) config.
 */
function settings_value($config, $key, $default = '') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && array_key_exists($key, $_POST)) {
        return (string) $_POST[$key];
    }
    return (string) ($config[$key] ?? $default);
}

// After a redirect the config on disk is already the new one; reload it
// so the form shows what was actually saved.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $fresh = get_config();
    if (is_array($fresh)) {
        $config = $fresh;
    }
}

$err_texts = array(
    // avatar manager flags (settings.php?...&err=av...)
    'avbad'     => 'That file is not a supported image. Use PNG, JPG, GIF or WebP.',
    'avbig'     => 'That file is too large (2 MB max) or the upload failed -- try again.',
    'avmany'    => 'Sprite limit reached (8). Delete one first.',
    'avmove'    => 'Could not store the sprite. Check that data/ is writable by PHP.',
    'avnofile'  => 'No such sprite.',
    'avdefault' => 'The default sprite never has keywords -- it is always shown. Save those keywords for a mood sprite instead.',
);

$theme_current = sanitize_theme_key(settings_value($config, 'theme', ''));

// Everything from <!DOCTYPE html> through the <h1> + nav bar comes
// from page_header() so this page matches index.php exactly.
page_header('Settings', $config, $session_id);
?>

<?php if (!empty($saved)): ?>
<p><b>Settings saved.</b></p>
<?php endif; ?>

<?php if (!empty($errors)): ?>
<p class="error">
<?php foreach ($errors as $e): ?>
* <?php echo htmlspecialchars($e, ENT_QUOTES); ?><br>
<?php endforeach; ?>
</p>
<?php endif; ?>

<?php $err_code = (string) ($_GET['err'] ?? ''); ?>
<?php if ($err_code !== '' && isset($err_texts[$err_code])): ?>
<p class="error"><?php echo htmlspecialchars($err_texts[$err_code], ENT_QUOTES); ?></p>
<?php endif; ?>

<form method="post" action="settings.php">
<input type="hidden" name="sid" value="<?php echo htmlspecialchars($session_id, ENT_QUOTES); ?>">

<p>Companion name:<br>
<input type="text" name="companion_name" size="20" maxlength="40" value="<?php echo htmlspecialchars(settings_value($config, 'companion_name', 'Companion'), ENT_QUOTES); ?>"></p>

<p>Your name:<br>
<input type="text" name="user_name" size="20" maxlength="40" value="<?php echo htmlspecialchars(settings_value($config, 'user_name', 'Friend'), ENT_QUOTES); ?>"></p>

<p>Persona (optional note for the companion, added to the system prompt):<br>
<textarea name="persona" rows="4" cols="30" maxlength="500"><?php echo htmlspecialchars(settings_value($config, 'persona', ''), ENT_QUOTES); ?></textarea></p>

<p>Theme:<br>
<select name="theme">
<option value="" <?php echo ($theme_current === '') ? 'selected' : ''; ?>>Browser default (no CSS)</option>
<?php foreach ($themes as $key => $label): ?>
<option value="<?php echo htmlspecialchars($key, ENT_QUOTES); ?>" <?php echo ($theme_current === $key) ? 'selected' : ''; ?>><?php echo htmlspecialchars($label, ENT_QUOTES); ?></option>
<?php endforeach; ?>
</select><br>
<small>Themes are the .css files in the themes/ folder. Some themes
(such as Neon Green) switch to dark mode automatically on systems set
to dark.</small></p>

<p>PNGTuber avatar:<br>
<input type="checkbox" name="avatar_enabled" value="1" <?php echo !empty($config['avatar_enabled']) ? 'checked' : ''; ?>>
Show an avatar beside the chat on desktops and tablets (hidden on
phones). The sprite follows the mood of the companion's latest reply
-- manage the sprites in the section below.</p>

<p><input type="submit" value="Save"></p>
</form>

<?php if (!empty($av_saved)): ?>
<p><b>Avatar change saved.</b></p>
<?php endif; ?>
<?php if ($av_promoted !== ''): ?>
<p><b>Sprites updated.</b> <?php echo htmlspecialchars($av_promoted, ENT_QUOTES); ?> is now the default sprite -- as the usual look it carries no keywords anymore; give its old keywords to another sprite if you still want them.</p>
<?php endif; ?>

<hr>
<h2>PNGTuber avatar sprites</h2>
<p>The <b>first</b> sprite in the list is the usual look and is always
shown. Every later sprite is a mood sprite: it replaces the default
for that page load when the companion's <b>latest reply</b> contains
one of its keywords (whole words, case doesn't matter -- so a sprite
bound to <tt>giggles</tt> appears on a reply like
&quot;<tt>*giggles*</tt>&quot;). Upload PNG, JPG, GIF or WebP, up to
<?php echo (string) AVATAR_MAX_SPRITES; ?> sprites of
<?php echo (string) round(AVATAR_MAX_BYTES / 1048576, 1); ?> MB each.
Enable the avatar with the checkbox above.</p>

<form method="post" action="settings.php" enctype="multipart/form-data">
<input type="hidden" name="sid" value="<?php echo htmlspecialchars($session_id, ENT_QUOTES); ?>">
<input type="hidden" name="action" value="avatar_upload">
<input type="hidden" name="MAX_FILE_SIZE" value="<?php echo (string) AVATAR_MAX_BYTES; ?>">
<p>Image file:<br>
<input type="file" name="sprite" accept=".png,.jpg,.jpeg,.gif,.webp,image/png,image/jpeg,image/gif,image/webp"></p>
<p>Keywords (ignored for the very first sprite -- it becomes the
default look):<br>
<input type="text" name="keywords" size="30" maxlength="200"
placeholder="giggles, happy, laugh"></p>
<p><input type="submit" value="Upload sprite"></p>
</form>

<?php $sprites = avatar_manifest(); ?>
<?php if (empty($sprites)): ?>
<p>(No sprites uploaded yet. The first one you upload becomes the
usual look of the companion.)</p>
<?php else: ?>
<?php foreach ($sprites as $i => $sprite): ?>
<p><?php if ($i === 0): ?><b><?php endif; ?>
<img src="<?php echo htmlspecialchars(avatar_url($sprite['file']), ENT_QUOTES); ?>"
 alt="<?php echo htmlspecialchars($sprite['file'], ENT_QUOTES); ?>" width="96"><br>
<?php echo htmlspecialchars($sprite['file'], ENT_QUOTES); ?><?php
if ($i === 0): ?></b> -- default, always shown<?php else:
 ?> -- shown on: <?php echo ($sprite['keywords'] !== '')
    ? htmlspecialchars($sprite['keywords'], ENT_QUOTES)
    : '<i>(no keywords yet -- never auto-shown)</i>'; endif; ?></p>
<?php // The forms live OUTSIDE the paragraph: browsers close <p> at a
      // <form> anyway, and keeping them out stops stray markup on the
      // strict old browsers this app targets. ?>
<?php if ($i !== 0): ?>
<form method="post" action="settings.php">
<input type="hidden" name="sid" value="<?php echo htmlspecialchars($session_id, ENT_QUOTES); ?>">
<input type="hidden" name="action" value="avatar_keywords">
<input type="hidden" name="name" value="<?php echo htmlspecialchars($sprite['file'], ENT_QUOTES); ?>">
Keywords: <input type="text" name="keywords" size="30" maxlength="200"
 value="<?php echo htmlspecialchars($sprite['keywords'], ENT_QUOTES); ?>">
<input type="submit" value="Save keywords">
</form>
<?php endif; ?>
<form method="post" action="settings.php">
<input type="hidden" name="sid" value="<?php echo htmlspecialchars($session_id, ENT_QUOTES); ?>">
<input type="hidden" name="action" value="avatar_delete">
<input type="hidden" name="name" value="<?php echo htmlspecialchars($sprite['file'], ENT_QUOTES); ?>">
<input type="submit" value="Delete">
</form>
<?php if ($i < count($sprites) - 1): ?><hr><?php endif; ?>
<?php endforeach; ?>
<?php endif; ?>

<hr>
<p><small>Model name, llama.cpp server URL and reply timeout are
still changed by hand-editing <tt>data/config.php</tt> on the
server.</small></p>

<?php page_footer(); ?>
