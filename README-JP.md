# Chīsai (小さい)
[简体中文](README.md) | [English](README-EN.md) | 日本語

R*plika AI、[HCMS](https://gitcode.com/felixfester/HCMS)、[Odysseus](https://github.com/odysseus-dev/odysseus)、および [ch.at](https://github.com/Deep-ai-inc/ch.at) にインスパイアされた、意図的にシンプルに設計された AI コンパニオン用の PHP Web UI です。


![Yeah, that's how simple it is.](chisaiscreenshot.png)


> 現在、開発の初期段階にあり、テストは 50% しか完了していません。AI によって生成されたテキスト/コード* が多数含まれていることを想定し、一部の機能が当初の想定通りに動作しない可能性があることにご注意ください。最新のアップデートや情報は、[XMPP/Jabber チャット](https://xmpp.link/#chisai-discussion@conference.0nl1ne.at%3Fjoin) または [Bilibili](https://space.bilibili.com/661091175/) でご確認ください。Bilibili の投稿の中には、WeChat グループの QR コードが含まれている場合があります。

また、[DISCLAIMER.md](DISCLAIMER.md) もお読みください（現在は英語版のみ利用可能です）。

## 機能
- **チャット** - ローカル AI モデルのみ対応。チャット履歴は `data/chats/` にファイルとして自動的に保存されます。
- **セッション** - 各会話は `localhost/index.php?sid=....` のような特定の URL からアクセスできます。以前のチャット履歴のファイルを見つけ、そのファイル名の ID を使用して `?sid=...` の後に追加することで、開いてチャットを続けることができます。ただし、これは AI モデルに対してそれほど大きな効果をもたらさないかもしれません。
- **メモリ / RAG** - テキストファイルからコンテキストを取得します。`data/memories/` に手動でテキストファイルを作成するか、UI 内で作成します。Markdown ファイルもサポートされています。`core.txt` を作成すると、AI モデルのシステムプロンプト近くに重要な情報を追加できます。一部の AI モデルは RAG を全くサポートしていないか、奇妙な方法で使用する可能性があります。
- **軽量かつプライベート** - JavaScript なし、Cookie なし、Composer なし。あらゆるブラウザで動作すべき近代化された WAP インターフェース。トラッカーなし。マネタイズなし。
- **PNGTuber アバターサポート** - 独自のスプライトをアップロードし、特定のキーワードに関連付けて AI コンパニオンの反応を形成します。

## インストール
1. コマンド `git clone https://gitcode.com/felixfester/Chisai.git` または `git clone https://github.com/FelixFester/Chisai-mirror.git` を使用してソースコードをダウンロードします。ディストロのリポジトリに `git` がない場合はインストールが必要かもしれません。そうでない場合は [公式サイト](https://git-scm.com/) で入手方法の詳細をご確認ください。または、ソースコード全体を .zip アーカイブとしてダウンロードし、任意の場所に手動で解凍することもできます。
2. ターミナルからコマンド `curl -LsSf https://llama.app/install.sh | sh` を使用して llama.cpp をインストールします。これは [このウェブサイト](https://llama.app/) で元々説明されている通りです。あるいは、[こちら](https://github.com/ggml-org/llama.cpp#quick-start) で入手するための他のオプションを見つけることもできます。
3. [公式サイト](https://www.php.net/downloads.php) から PHP をインストールします。Linux では、ディストロのリポジトリから php を取得することもできます（場合によっては、`php` ではなくパッケージ `php-cli` を検索する必要があるかもしれません）。
4. Chisai フォルダを開き、その中でターミナルを開いてコマンド `php -S 127.0.0.1:8666` を実行します（`127.0.0.1` をデスクトップの IP アドレスに置き換えると、WiFi をサポートするモバイルデバイス向けに LAN 経由で Chīsai を実行できます。使用中の OS でこれを行う方法については、近くの AI に尋ねてください）。
5. ターミナルで新しいタブまたは新しいウィンドウを開き、同様に `~/.llama-app/llama serve -m /path/to/model.gguf --port 8080` を実行します（llama のインストール方法に応じてパスを置き換えてください。例は、手順 2 で言及されたコマンドを通じてインストールした結果を示しています）。
6. ブラウザを開き、`127.0.0.1:8666/setup.php` にアクセスして開始します。

詳細情報と追加の指示については、docs フォルダをご確認ください。

## Android 用インストール
1. llama.cpp のプリビルドバイナリ "Android arm64 (CPU)" を [こちら](https://github.com/ggml-org/llama.cpp/releases) からダウンロードします。バイナリ "Android arm64 (Snapdragon: CPU, Adreno GPU, Hexagon NPU)" は全くテストされていませんが、[このセットアップガイド](https://github.com/ggml-org/llama.cpp/blob/master/docs/backend/snapdragon/README.md) に従ってみると、うまく動作するかもしれません。
2. X-Plore File Manager、Cx File Explorer、Total Commander などのファイルマネージャーを使用して、.tar.gz を任意の場所に解凍します。"llama-b13171-bin-android-arm64" フォルダ内に "llama-b13171" のようなフォルダがあるはずです。
3. 利便性のため、"llama-b13171" フォルダ内のすべてのファイルを "llama-b13171-bin-android-arm64" に移動します。空のフォルダ "llama-b13171" を削除し、フォルダ "llama-b13171-bin-android-arm64" をより短い名前（例："llama-app"）に改名します。その後、Android 標準のファイルマネージャーを使用して、このフォルダ全体を Termux セクションにコピーします（インストール後、Android 標準のファイルマネージャーのメニューに表示されるはずです）。何らかの理由で Android のファイルマネージャーに正常にアクセスできない場合は、[このアプリ](https://f-droid.org/packages/com.documentsui.shortcut) を使用してください。
4. [メインインストール](#installation) の最初のステップに従って Chīsai を取得します。その後、コマンド `cd Chisai` を実行してフォルダに入ります。
5. Chisai フォルダ内でコマンド `php -S 127.0.0.1:8666` を実行します。Termux を一度閉じ、Termux アプリ自体の "New Session" というショートカットを使用して新しいセッションを開始します（アプリアイコンを長押ししてショートカットを表示します。これは多くの Android ランチャーで動作するはずです）。
6. 新しいセッションでコマンド `cd llama-app` を実行し、そのフォルダ内で `llama-server -m /name-of-your-model.gguf --port 8080` を実行します。これを行う前に、任意の AI モデルを GGUF 形式でダウンロードし、利便性のために "model.gguf" のような短い名前を付けて、Termux で入力する際に問題が発生しないようにします。

あるいは、Android または非 Android のモバイルデバイス向けに LAN を実行することもできます。PC から WiFi ホットスポットを有効にし、携帯電話からその WiFi ホットスポットに接続します。PC の IP アドレスで Chīsai を実行し、任意のモバイルブラウザを使用して `IP_address_of_your_PC:8666/setup.php` を開いて開始します。使用中の OS でこれを行う方法については、近くの AI に尋ねてください。

## llama.cpp なしでのテスト
1. モックサーバーを起動します：`php -S 127.0.0.1:8081 test/mock_llamacpp_server.php`
2. 初回起動時に setup.php の llama.cpp サーバー URL を `http://127.0.0.1:8081/v1/chat/completions` に変更するか、`data/config.php` の `llamacpp_endpoint` パラメータを変更します。

## どのモデルを試すべきか？
- [Llama-3.1-8B-Instruct](https://huggingface.co/unsloth/Llama-3.1-8B-Instruct-GGUF) (~6GB RAM) 🌟
- [gemma-3-1b-it](https://huggingface.co/ggml-org/gemma-3-1b-it-GGUF) (~4GB RAM)
- [Llama-3.2-3B-Instruct](https://huggingface.co/unsloth/Llama-3.2-3B-Instruct-GGUF) (~3GB RAM)
- [Llama-3.2-1B-Instruct](https://huggingface.co/unsloth/Llama-3.2-1B-Instruct-GGUF) (~1.4GB RAM)
- [gemma-3-270m-it](https://huggingface.co/unsloth/gemma-3-270m-it-GGUF) (~0.8GB RAM)
- [LFM2.5-230M](https://huggingface.co/LiquidAI/LFM2.5-230M-GGUF) (~0.5GB RAM)

RAM の数値は Q4_K_M 量子化（ローカル使用の標準的なスイートスポット）を想定しています。実際の使用量は、選択した特定の量子化、コンテキスト長さ、およびシステムのオーバーヘッドによって異なる場合があります。

これらの AI の大半は英語のみでトレーニングされていることが多く、モデルのカードに記載されている言語に注意してください。多言語 AI でさえ、あなたの言語で話す際には外国人のように話せる可能性があるため、問題が発生することを想定し、作成中の AI コンパニオンに対してあまり厳しくならないでください。

[Hugging Face](https://huggingface.co/models) でさらに多くのモデルを検索してください。

## 要件
- PHP で `curl` 拡張 **または** `allow_url_fopen` が有効であること。
- アクセス可能な llama.cpp の `llama-server`（同一マシンまたは LAN 内）。
- PC：最低 RAM 2GB。コンパニオン向けの高機能でスマートなモデルを利用する場合は、**RAM 8GB 以上を推奨**します。
- Android：最低 RAM 4GB（LFM2.5-230M で動作確認済み）。**RAM 8GB 以上を推奨（さらに多い方が望ましい）**。

**現在、インストールおよび簡易テストは Linux と Android でのみ実施されています。** Linux を使用していない場合でも Chīsai をインストールすることは可能ですが、使用する OS によっては、一部の動作や見た目が異なる可能性があることにご注意ください。

## クレジット
- Claude Sonnet 5（初期のコードベース、UI）。
- GLM-5.3-Flash（コードの大部分 - テーマ、RAG/メモリシステム、UI、PNGTuber アバターサポートなど）。
- Claude Sonnet 5.5, DeepSeek（テーマ）。
- Qwen-3.7-Plus, Gemma 4 31B（README ページの翻訳）。
- ChatGPT, DeepSeek, Qwen-3.7-Plus（すべて：支援。ChatGPT：PWA アイコンは [このアートワーク](https://xn--pssy23gqgbz2d718b.com/en/works/deepseek202610230008.html) に由来します）。