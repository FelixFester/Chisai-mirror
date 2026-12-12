# Chīsai (小さい)
[简体中文](README.md) | [English](README-EN.md) | 日本語


あえてシンプルに作られた、AIコンパニオン向けのPHP製Web UIです。R*plika AI、[HCMS](https://gitcode.com/felixfester/HCMS)、[Odysseus](https://github.com/odysseus-dev/odysseus)、[ch.at](https://github.com/Deep-ai-inc/ch.at) にインスパイアされています。


![ええ、本当にこれだけシンプルです。](chisaiscreenshot.png)


> 現在は開発の初期段階で、テストは約50%しか行っていません。AIが生成したテキスト/コード*が多く含まれていること、また一部の機能が本来の想定どおりに動作しない_可能性がある_ことをご了承ください。最新情報などは [XMPP/Jabberチャット](https://xmpp.link/#chisai-discussion@conference.0nl1ne.at%3Fjoin)または [bilibili](https://space.bilibili.com/661091175/) でご覧いただけます。bilibiliの投稿の中に、WeChatグループのQRコードが載っていることもあります。


## 機能

- **チャット** - ローカルAIモデル専用です。チャット履歴は自動的に `data/chats/` にファイルとして保存されます。
- **セッション** - 各会話は `localhost/index.php?sid=....` のような固有のURLからアクセスできます。過去のチャット履歴ファイルを探し、そのファイル名に含まれるIDを `?sid=...` の後ろに付けると、開いて会話を続けることもできます。ただし、AIモデルにはあまり効果がないかもしれません。
- **メモリ / RAG** - テキストファイルからコンテキストを取得します。`data/memories/` に手動で、またはUI上で新しいテキストファイルを作成できます。Markdownファイルにも対応しています。`core.txt` を作成すると、重要な内容をAIモデルのシステムプロンプトの近くに追加できます。_一部のAIモデルはRAGにまったく対応していなかったり、おかしな使い方をしたりすることがあります。_
- **軽量でプライベート** - JavaScriptなし、Cookieなし、Composerなし。どのブラウザでも動作するはずの、現代風のWAPインターフェースです。トラッカーなし、収益化なし。
- **PNGTuberアバター対応** - 自分のスプライト画像をアップロードし、特定のキーワードに紐付けて、AIコンパニオンのリアクションを作れます。


## インストール

1. `git clone https://gitcode.com/felixfester/Chisai.git` または `git clone https://github.com/FelixFester/Chisai-mirror.git` のコマンドでソースコードをダウンロードします。`git` がまだない場合は、ディストリビューションのリポジトリからインストールするか、[公式サイト](https://git-scm.com/)で入手方法を確認してください。または、ソースコード一式を .zip アーカイブとしてダウンロードし、好きな場所に手動で展開しても構いません。
2. ターミナルで `curl -LsSf https://llama.app/install.sh | sh` を実行して llama.cpp をインストールします。これは[こちらのサイト](https://llama.app/)で紹介されている方法です。ほかの入手方法は[こちら](https://github.com/ggml-org/llama.cpp#quick-start)にもあります。
3. [公式サイト](https://www.php.net/downloads.php)から PHP をインストールします。Linux の場合は、ディストリビューションのリポジトリから php を入れるだけでも構いません。
4. Chisai のフォルダを開き、そこでターミナルを開いて `php -S 127.0.0.1:8666` を実行します（WiFi対応のモバイル端末からLAN経由でChīsaiを使いたい場合は、`127.0.0.1` をお使いのPCのIPアドレスに置き換えてください。具体的な方法は、お使いのOSを伝えて身近なAIに聞いてみてください）。
5. ターミナルで新しいタブまたはウィンドウを開き、同様に `~/.llama-app/llama serve -m /path/to/model.gguf --port 8080` を実行します（llama のパスは、インストール方法に合わせて置き換えてください。例は、手順2のコマンドでインストールした場合の結果です）。
6. ブラウザで `127.0.0.1:8666/setup.php` を開いて開始します。


docs フォルダに、詳しい情報や追加の手順があります。


## Androidへのインストール

1. llama.cpp のビルド済みバイナリ「Android arm64 (CPU)」を[こちら](https://github.com/ggml-org/llama.cpp/releases)からダウンロードします。「Android arm64 (Snapdragon: CPU, Adreno GPU, Hexagon NPU)」のバイナリはまったくテストしていませんが、[このセットアップガイド](https://github.com/ggml-org/llama.cpp/blob/master/docs/backend/snapdragon/README.md)に従えば、うまく動くかもしれません。
2. X-Plore File Manager、Cx File Explorer、Total Commander などの任意のファイルマネージャーで、.tar.gz を好きな場所に展開します。「llama-b13171-bin-android-arm64」フォルダの中に、「llama-b13171」のようなフォルダがあるはずです。
3. 便宜上、「llama-b13171」フォルダ内のすべてのファイルを「llama-b13171-bin-android-arm64」に移動します。空になった「llama-b13171」フォルダを削除し、「llama-b13171-bin-android-arm64」を「llama-app」など、もっと短い名前に変更します。その後、Android標準のファイルマネージャーでこのフォルダ全体をTermuxのセクションにコピーします（Termuxをインストールすると、Android標準のファイルマネージャーのメニューに表示されるはずです）。何らかの理由でAndroidのファイルマネージャーに通常どおりアクセスできない場合は、[このアプリ](https://f-droid.org/packages/com.documentsui.shortcut)を使ってください。
4. [メインのインストール手順](#インストール)の最初のステップに従って Chīsai を入手します。その後、`cd Chisai` を実行してフォルダに移動します。
5. Chisai フォルダ内で `php -S 127.0.0.1:8666` を実行します。いったんTermuxを閉じ、Termuxアプリ自体のショートカット「New Session」から新しいセッションを開始します（アプリアイコンを長押しするとショートカットが表示されます。多くのAndroidランチャーで使えるはずです）。
6. 新しいセッションで `cd llama-app` を実行し、そのフォルダ内で `llama-server -m /name-of-your-model.gguf --port 8080` を実行します。その前に、GGUF形式のAIモデルをダウンロードし、「model.gguf」のような短い名前を付けておくと便利です。そうすれば、Termuxで毎回長い名前を入力する手間がなくなります。


あるいは、Androidでもそれ以外でも、モバイル端末からLAN経由で使うこともできます。PCでWiFiホットスポットを開き、スマートフォンをそのホットスポットに接続します。PCのIPアドレスで Chīsai を起動し、モバイルブラウザで `PCのIPアドレス:8666/setup.php` を開くと開始できます。具体的な方法は、お使いのOSを伝えて身近なAIに聞いてみてください。


## llama.cpp なしでテストする

1. モックサーバーを起動します：`php -S 127.0.0.1:8081 test/mock_llamacpp_server.php`
2. 初回起動時に setup.php で llama.cpp サーバーのURLを `http://127.0.0.1:8081/v1/chat/completions` に変更するか、`data/config.php` の `llamacpp_endpoint` パラメータを変更します。


## おすすめのモデルは？

1. [Llama-3.1-8B-Instruct](https://huggingface.co/unsloth/Llama-3.1-8B-Instruct-GGUF)（約6GB RAM）🌟
2. [gemma-3-1b-it](https://huggingface.co/ggml-org/gemma-3-1b-it-GGUF)（約4GB RAM）
3. [Llama-3.2-3B-Instruct](https://huggingface.co/unsloth/Llama-3.2-3B-Instruct-GGUF)（約3GB RAM）
4. [Llama-3.2-1B-Instruct](https://huggingface.co/unsloth/Llama-3.2-1B-Instruct-GGUF)（約1.4GB RAM）
5. [gemma-3-270m-it](https://huggingface.co/unsloth/gemma-3-270m-it-GGUF)（約0.8GB RAM）
6. [LFM2.5-230M](https://huggingface.co/LiquidAI/LFM2.5-230M-GGUF)（約0.5GB RAM）

RAMの数値は Q4_K_M 量子化（ローカル利用における標準的な最適点）を前提としています。実際の使用量は、選択した量子化方式、コンテキスト長、システムのオーバーヘッドによって変わります。

これらのAIの大半は主に英語で学習されている点にご注意ください。モデルカードに記載されている対応言語を確認してください。多言語対応のAIでも、あなたの言語では外国人のようにぎこちなく話すことがあります。そのため、問題が起きることは覚悟しておき、せっかく作ったAIコンパニオンにあまり厳しくしすぎないであげてください。


[Hugging Face](https://huggingface.co/models) でさらにモデルを探せます。


## 動作要件

- `curl` 拡張**または** `allow_url_fopen` が有効な PHP。
- 接続可能な llama.cpp の `llama-server`（同じマシンまたはLAN内）。
- PC：最低2GBのRAM。コンパニオンにふさわしい、より高度で賢いモデルを使うには**8GB以上を推奨**します。
- Android：最低4GBのRAM（LFM2.5-230Mでテスト済み）。**推奨：8GBのRAM、できればそれ以上**。

**現在のところ、インストールと簡単なテストは Linux と Android でのみ行っています。** Linux 以外でも Chīsai をインストールすること自体は可能ですが、お使いのOSによっては、見た目や動作が一部異なる可能性があります。


## クレジット
- Claude Sonnet 5（コードとUIのベース）。
- GLM-5.3-Flash（コードの大部分 - テーマ、RAG/メモリシステム、UI、PNGTuberアバター対応など）。
- Claude Sonnet 5.5（テーマ、READMEページの翻訳）。
- ChatGPT、DeepSeek（支援。PWAアイコンは[こちらの作品](https://xn--pssy23gqgbz2d718b.com/en/works/deepseek202610230008.html)が元になっています）。
