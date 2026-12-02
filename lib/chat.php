<?php
/**
 * chat.php
 *
 * Conversation controller: everything a chat turn needs EXCEPT the
 * HTTP plumbing (lib/api.php) and the page chrome (lib/ui.php).
 *
 *   chat_local_sid()      -- local-mode session id from the URL
 *   chat_system_prompt()  -- names + optional persona, one place
 *   chat_handle_post()    -- save user turn, call backend, redirect
 *   chat_render()         -- error flash + history + message form
 *
 * Memory retrieval (lib/memory.php) also hooks in here: each turn the
 * system prompt is extended with the always-on core memory plus the
 * memory chunks related to the user's message, so the model gets the
 * same "memories" treatment regardless of which page started the
 * request.
 *
 * The optional PNGTuber avatar (lib/avatar.php) hooks into the render
 * side: when enabled, the conversation is laid out as a two-column
 * table -- chat on the left, current-mood sprite on the right. The
 * sprite is chosen server side from the LAST assistant reply (keyword
 * match), which costs nothing because every chat turn IS a page load
 * in this app. A small inline media query hides the avatar column on
 * phone-width screens and pins it to the right on desktops/tablets --
 * the only CSS the feature needs, so it works with every theme and
 * even with "no theme".
 *
 * Long conversations are PAGED: at most 'chat_page_size' messages
 * (user + companion counted together; default 8) are shown per page
 * load. Page 1 is the beginning of the history, the highest page is
 * the newest, and a missing/out-of-range ?page= lands on that newest
 * page so opening the chat always shows the latest exchange. Paging
 * is plain links ("1 | 2 | 3", "Show previous/newer messages") -- the
 * same no-JS navigation contract as everything else here -- and a
 * conversation that fits on one page renders byte-identical markup to
 * the pre-paging app.
 *
 * Kept as plain functions on purpose: same no-framework style as the
 * rest of the app, so every page stays a plain HTML form round trip.
 */

/**
 * Local-mode session id. It is carried in the page address rather
 * than a cookie (some very old browsers mishandle cookies), so a sid
 * that came from the URL is real and worth carrying through nav
 * links -- one that was just generated is not a conversation anyone
 * can return to yet.
 *
 * @return array ["sid" => string, "from_url" => bool]
 */
function chat_local_sid() {
    $sid = $_GET['sid'] ?? $_POST['sid'] ?? '';
    $from_url = ($sid !== '');
    if (!$from_url) {
        $sid = substr(bin2hex(random_bytes(6)), 0, 12);
    }
    return array('sid' => $sid, 'from_url' => $from_url);
}

/**
 * The system prompt is how the model learns who is talking to whom:
 * it is sent as the first message of every request to llama-server.
 * The optional persona line comes from settings.php.
 */
function chat_system_prompt($config) {
    $prompt = sprintf(
        'You are %s, a warm and supportive AI companion talking with %s. Keep replies short and conversational.',
        $config['companion_name'],
        $config['user_name']
    );
    $persona = trim((string) ($config['persona'] ?? ''));
    if ($persona !== '') {
        $prompt .= "\n" . $persona;
    }
    return $prompt;
}

/**
 * Content of the most recent assistant reply, or '' when the
 * companion has not spoken yet. This is the text the avatar mood
 * match (avatar_pick) runs against: "the sprite changes if the LAST
 * response from the companion contains e.g. *giggles*".
 */
function chat_last_assistant_text($history) {
    for ($i = count($history) - 1; $i >= 0; $i--) {
        if (($history[$i]['role'] ?? '') === 'assistant') {
            return (string) ($history[$i]['content'] ?? '');
        }
    }
    return '';
}

/**
 * URL for one page of the chat. '&' is written as &amp; so the HTML
 * stays valid even in browsers that never heard of XML rules.
 */
function chat_page_url($session_id, $page) {
    return 'index.php?sid=' . urlencode($session_id) . '&amp;page=' . (int) $page;
}

/**
 * Work out which slice of the conversation is visible.
 *
 * @param int    $total     Messages in the whole conversation
 * @param int    $size      Messages per page ('chat_page_size'; 0 or
 *                          negative disables paging entirely)
 * @param string $requested Raw ?page= value from the URL, if any
 * @return array ["pages" => int, "page" => int, "offset" => int,
 *               "length" => int] -- "page" is 1-based, page 1 is the
 *               BEGINNING of the history, the highest page is the
 *               newest.
 */
function chat_page_window($total, $size, $requested) {
    if ($size < 1 || $total <= $size) {
        // Paging switched off, or the whole conversation fits on one
        // page: render everything and no pager at all -- the markup
        // stays exactly what it was before paging existed.
        return array('pages' => 1, 'page' => 1, 'offset' => 0, 'length' => $total);
    }
    $pages = (int) ceil($total / $size);
    $page  = (int) $requested;
    if ($page < 1 || $page > $pages) {
        // No ?page=, a mangled one, or one past the end: land on the
        // NEWEST page. Opening the chat must always show the latest
        // exchange (and the avatar that matches it).
        $page = $pages;
    }
    return array('pages' => $pages, 'page' => $page,
        'offset' => ($page - 1) * $size, 'length' => $size);
}

/**
 * The numbered pager bar under the visible page: "Page 2 of 3:
 * 1 | 2 | 3" -- the current page in bold (not a link), every other
 * page a plain link, plus "Show newer messages" when a newer page
 * exists. Its counterpart, "Show previous messages", is rendered
 * ABOVE the history (in chat_render), where WAP-era guestbooks and
 * forums used to put it. Plain HTML: no CSS needed to understand it.
 *
 * @param string $session_id Chat session id carried through the links
 * @param array  $win        chat_page_window() result
 */
function chat_render_pager($session_id, $win) {
    echo '<p class="pager">Page ', $win['page'], ' of ', $win['pages'], ': ';
    for ($p = 1; $p <= $win['pages']; $p++) {
        if ($p > 1) {
            echo ' | ';
        }
        if ($p === $win['page']) {
            echo '<b>', $p, '</b>';
        } else {
            echo '<a href="', chat_page_url($session_id, $p), '">', $p, '</a>';
        }
    }
    if ($win['page'] < $win['pages']) {
        echo ' | <a href="', chat_page_url($session_id, $win['page'] + 1),
            '">Show newer messages</a>';
    }
    echo "</p>\n";
}

/**
 * The inline stylesheet for the avatar layout. Kept deliberately tiny
 * and emitted ONLY when an avatar is actually shown, so a plain chat
 * page stays free of any inline CSS. Contents are wrapped in an HTML
 * comment, the era-correct way to stop browsers without <style>
 * support from printing the rules as text.
 *
 * Layout contract:
 *   - desktop/tablet (viewport 700 px and wider): two columns, the
 *     sprite in a fixed-width right-hand column, top-aligned;
 *   - phones (narrower than 700 px): the avatar column is display:
 *     none -- the chat simply takes the full width.
 * Browsers that understand neither media queries nor tables with
 * classes just show the image after the text; nothing breaks.
 */
function chat_avatar_style() {
    return '<style type="text/css">' . "\n"
        . "<!--\n"
        . ".chatlayout { width: 100%; border: 0; }\n"
        . ".chatlayout td.chatcol { vertical-align: top; }\n"
        . ".chatlayout td.avatarcol { width: 200px; text-align: right;"
        . " vertical-align: top; padding: 0 0 0 14px; }\n"
        . ".chatlayout td.avatarcol img { max-width: 100%; height: auto; }\n"
        . "@media (max-width: 700px) {\n"
        . "  .chatlayout td.avatarcol { display: none; }\n"
        . "}\n"
        . "-->\n"
        . "</style>\n";
}

/**
 * Handle a chat POST: store the user's message, ask the configured
 * backend for a reply, store that too (or the error), then redirect
 * so reloading the page doesn't resend the message. Always exits.
 *
 * The user message is saved BEFORE the API call: if the backend fails
 * (server down, timeout, ...), what the user typed is still in the
 * history and the error goes through the one-shot flash store, so it
 * survives the redirect and is displayed once on the next page load.
 * Two user turns in a row are fine for OpenAI-style APIs and for
 * llama-server, so a failed turn never breaks the next one.
 *
 * @param array  $config      Config (names/persona feed the prompt)
 * @param string $session_id  Chat session id (chat file key)
 */
function chat_handle_post($config, $session_id) {
    $user_message = trim((string) ($_POST['message'] ?? ''));

    if ($user_message !== '') {
        $history = load_chat($session_id);
        $history[] = array('role' => 'user', 'content' => $user_message);

        // The system prompt carries identity (names + persona) plus the
        // memories selected for THIS message: core.txt always, then up
        // to 3 keyword-matched chunks from data/memories/. With no
        // memory files present this is byte-identical to the old prompt.
        $system_prompt = chat_system_prompt($config);
        $memory_block = memory_block_for($user_message);
        if ($memory_block !== '') {
            $system_prompt .= "\n\n" . $memory_block;
        }

        // Keep the payload small: system prompt + last N turns only.
        // Old carriers / free-tier limits both benefit from this.
        $max_turns = 12;
        $recent = array_slice($history, -1 * $max_turns);

        $api_messages = array_merge(
            array(array('role' => 'system', 'content' => $system_prompt)),
            $recent
        );

        $result = ai_chat($api_messages, $config);

        if ($result['ok']) {
            $history[] = array('role' => 'assistant', 'content' => $result['reply']);
        } else {
            save_error($session_id, $result['error']);
        }

        save_chat($session_id, $history);
    }

    header('Location: index.php?sid=' . urlencode($session_id));
    exit;
}

/**
 * Render the chat body for a GET: the one-shot API error (if any),
 * the message history, and the send form. Plain HTML, no JavaScript.
 *
 * When the PNGTuber avatar is enabled and at least one sprite exists,
 * the whole body is wrapped in a two-column table with the current
 * mood sprite in the right column (hidden on phone widths by the
 * inline media query from chat_avatar_style()). With avatars off or
 * sprite-less, the markup stays exactly as it was before the feature.
 *
 * @param array  $config      Config (names used when rendering turns)
 * @param string $session_id  Chat session id
 */
function chat_render($config, $session_id) {
    $history = load_chat($session_id);
    $total = count($history);

    // Paging window for this load: 'chat_page_size' messages per page
    // (user + companion counted together), page 1 = beginning of the
    // history, default = newest page. The size is a config default so
    // it can be hand-tuned in data/config.php like llamacpp_timeout;
    // 0 disables paging.
    $size = (int) ($config['chat_page_size'] ?? 8);
    $requested_page = $_GET['page'] ?? '';
    if (!is_string($requested_page)) {
        $requested_page = ''; // a crafted ?page[]=x must not warn
    }
    $win = chat_page_window($total, $size, $requested_page);

    // Decide the avatar ONCE, from the last assistant reply OF THE
    // WHOLE conversation (never of just the visible page): enabled in
    // settings + at least one sprite uploaded. Everything else (which
    // sprite) is avatar_pick's job. Paging only changes which slice
    // of history you READ -- the companion's current mood is a
    // property of the conversation, not of the page you are on.
    $avatar = avatar_enabled($config)
        ? avatar_pick($config, chat_last_assistant_text($history))
        : null;

    if (is_array($avatar)) {
        echo chat_avatar_style();
        ob_start();
    }

    // Show (and clear) an API error from the previous POST, if any.
    $error = pop_error($session_id);
    if ($error !== '') {
        echo '<p class="error">Error: ', htmlspecialchars($error, ENT_QUOTES), "</p>\n";
        // Every error stored by chat_handle_post happens AFTER the user
        // message was saved, so this is always true when shown -- and it
        // turns "did my message get lost?" into "just press Send again".
        echo '<p><small>Your message was kept in the conversation -- '
            . 'press Send again to try for a reply.</small></p>', "\n";
    }

    if ($total === 0) {
        echo '<p>(No messages yet. Say hello to ',
            htmlspecialchars($config['companion_name'], ENT_QUOTES), '.)</p>', "\n";
        chat_render_form($session_id);
    } else {
        // Older messages exist beyond this page: the classic WAP
        // guestbook link sits ABOVE the history, exactly like the
        // user asked ("Show previous messages").
        if ($win['page'] > 1) {
            echo '<p class="pager pager-top"><a href="',
                chat_page_url($session_id, $win['page'] - 1),
                '">Show previous messages</a></p>', "\n";
        }

        foreach (array_slice($history, $win['offset'], $win['length']) as $turn) {
            $is_user = ($turn['role'] ?? '') === 'user';
            $who = $is_user ? $config['user_name'] : $config['companion_name'];
            $class = $is_user ? 'msg msg-user' : 'msg msg-companion';
            echo '<div class="', $class, '"><b>',
                htmlspecialchars($who, ENT_QUOTES), ':</b> ',
                nl2br(htmlspecialchars((string) ($turn['content'] ?? ''))),
                "</div>\n";
        }

        // Numbered "1 | 2 | 3" bar under the history, before the form.
        if ($win['pages'] > 1) {
            chat_render_pager($session_id, $win);
        }

        chat_render_form($session_id);
    }

    if (is_array($avatar)) {
        $body = ob_get_clean();
        echo '<table class="chatlayout"><tr>', "\n",
            '<td class="chatcol">', "\n", $body, "</td>\n",
            '<td class="avatarcol">',
            '<img class="avatar-img" src="', avatar_url($avatar['file']),
            '" alt="', htmlspecialchars($config['companion_name'], ENT_QUOTES),
            ' avatar"', ($avatar['default'] ? '' : ' title="Mood sprite matched the last reply"'),
            ' width="180">', "</td>\n",
            "</tr></table>\n";
    }
}

/**
 * The message form. Kept tiny and plain so even WAP-era browsers can
 * render and submit it.
 */
function chat_render_form($session_id) {
    ?>
<hr>
<form method="post" action="index.php">
<input type="hidden" name="sid" value="<?php echo htmlspecialchars($session_id, ENT_QUOTES); ?>">
<p><input type="text" name="message" size="25" maxlength="4000"></p>
<p><input type="submit" value="Send"></p>
</form>
    <?php
}
