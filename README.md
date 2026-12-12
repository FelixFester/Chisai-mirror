# Chīsai (小さい)
简体中文 | [English](README-EN.md) | [日本語](README-JP.md)


一个刻意保持极简的 PHP 网页版 AI 陪伴界面，灵感来自 R*plika AI、[HCMS](https://gitcode.com/felixfester/HCMS)、[Odysseus](https://github.com/odysseus-dev/odysseus) 和 [ch.at](https://github.com/Deep-ai-inc/ch.at)。


![没错，就是这么简单。](chisaiscreenshot.png)


> 目前处于早期开发阶段，仅测试了约 50%。请注意，其中包含大量 AI 生成的文本/代码*，部分功能可能无法按预期工作。更多更新和内容请见 [XMPP/Jabber 聊天室](https://xmpp.link/#chisai-discussion@conference.0nl1ne.at%3Fjoin)或 [bilibili](https://space.bilibili.com/661091175/)。有时在 bilibili 的帖子中，你可能会看到微信群的二维码。


## 功能

- **聊天** - 仅支持本地 AI 模型。聊天记录会自动以文件形式保存在 `data/chats/` 中。
- **会话** - 每个对话都可以通过特定的 URL 访问，例如 `localhost/index.php?sid=....`。你也可以找到任意一份以往的聊天记录文件，取其文件名中的 ID，加在 `?sid=...` 之后即可打开并继续聊天。不过，这对 AI 模型可能不会有太大效果。
- **记忆 / RAG** - 从文本文件中获取上下文。可以在 `data/memories/` 中手动创建新的文本文件，也可以在界面中创建。同时也支持 Markdown 文件。创建 `core.txt` 可以把重要内容放在 AI 模型的系统提示词附近。_某些 AI 模型可能完全不支持 RAG，或者以奇怪的方式使用它。_
- **轻量且私密** - 无 JavaScript，无 Cookie，无 Composer。现代化的 WAP 界面，应可在任何浏览器中运行。无追踪器，无变现。
- **PNGTuber 头像支持** - 上传你自己的立绘，并将其与特定关键词绑定，让 AI 伙伴做出相应的反应。


## 安装

1. 使用命令 `git clone https://gitcode.com/felixfester/Chisai.git` 或 `git clone https://github.com/FelixFester/Chisai-mirror.git` 下载源代码。如果你还没有 `git`，可能需要从发行版的软件源安装，或前往[官方网站](https://git-scm.com/)查看获取方法。或者直接把整个源代码下载为 .zip 压缩包，然后手动解压到任意位置。
2. 在终端中运行命令 `curl -LsSf https://llama.app/install.sh | sh` 安装 llama.cpp，该方法最初在[此网站](https://llama.app/)上介绍。你也可以在[这里](https://github.com/ggml-org/llama.cpp#quick-start)找到更多获取方式。
3. 从[官方网站](https://www.php.net/downloads.php)安装 PHP。在 Linux 上，你也可以直接从发行版的软件源安装 php。
4. 打开 Chisai 所在的文件夹，在其中打开终端并运行命令 `php -S 127.0.0.1:8666`（如果想通过局域网让任何支持 WiFi 的移动设备使用 Chīsai，请把 `127.0.0.1` 替换为你电脑的 IP 地址；具体操作方法可以向身边任何一个 AI 询问，告诉它你使用的操作系统即可）。
5. 在终端中新开一个标签页或窗口，同样运行 `~/.llama-app/llama serve -m /path/to/model.gguf --port 8080`（请根据你安装 llama 的方式替换其路径，示例展示的是通过第 2 步中的命令安装后的结果）。
6. 打开浏览器，访问 `127.0.0.1:8666/setup.php` 开始使用。


请查看 docs 文件夹以获取更多信息和补充说明。


## Android 安装

1. 在[这里](https://github.com/ggml-org/llama.cpp/releases)下载 llama.cpp 的预编译二进制文件“Android arm64 (CPU)”。“Android arm64 (Snapdragon: CPU, Adreno GPU, Hexagon NPU)”版本完全没有测试过，但你可以尝试按照[这份设置指南](https://github.com/ggml-org/llama.cpp/blob/master/docs/backend/snapdragon/README.md)操作，也许能正常工作。
2. 使用任意文件管理器（如 X-Plore File Manager、Cx 文件管理器或 Total Commander）将 .tar.gz 压缩包解压到任意位置。你应该会在文件夹“llama-b13171-bin-android-arm64”中看到类似“llama-b13171”的文件夹。
3. 为方便起见，把文件夹“llama-b13171”中的所有文件移动到“llama-b13171-bin-android-arm64”中。删除空的“llama-b13171”文件夹，并把“llama-b13171-bin-android-arm64”重命名为更短的名字，例如“llama-app”。然后使用 Android 自带的文件管理器，将整个文件夹复制到 Termux 区域（安装 Termux 后，它应该会出现在 Android 自带文件管理器的菜单中）。如果由于某些原因无法正常访问 Android 的文件管理器，请使用[这个应用](https://f-droid.org/packages/com.documentsui.shortcut)。
4. 按照[主要安装步骤](#安装)中的第一步获取 Chīsai。然后运行命令 `cd Chisai` 进入该文件夹。
5. 在 Chisai 文件夹内运行命令 `php -S 127.0.0.1:8666`。暂时关闭 Termux，然后使用 Termux 应用自带的“New Session”快捷方式开启一个新会话（长按应用图标即可看到快捷方式，在许多 Android 启动器中都可以使用）。
6. 在新会话中运行命令 `cd llama-app`，然后在该文件夹内运行 `llama-server -m /name-of-your-model.gguf --port 8080`。在此之前，请先下载任意 GGUF 格式的 AI 模型，并为它起一个方便的短名称，比如“model.gguf”，这样就不用总是在 Termux 里输入很长的名字了。


或者，你也可以直接通过局域网让任何 Android 或非 Android 的移动设备使用。在电脑上开启 WiFi 热点，然后用手机连接该热点，在电脑的 IP 地址上运行 Chīsai，并在任意手机浏览器中打开 `你电脑的IP地址:8666/setup.php` 即可开始。具体操作方法可以向身边任何一个 AI 询问，告诉它你使用的操作系统即可。


## 不使用 llama.cpp 进行测试

1. 启动模拟服务器：`php -S 127.0.0.1:8081 test/mock_llamacpp_server.php`
2. 首次启动时在 setup.php 中将 llama.cpp 服务器 URL 改为 `http://127.0.0.1:8081/v1/chat/completions`，或者修改 `data/config.php` 中的 `llamacpp_endpoint` 参数。


## 可以试试哪些模型？

1. [Llama-3.1-8B-Instruct](https://huggingface.co/unsloth/Llama-3.1-8B-Instruct-GGUF)（约 6GB 内存）🌟
2. [gemma-3-1b-it](https://huggingface.co/ggml-org/gemma-3-1b-it-GGUF)（约 4GB 内存）
3. [Llama-3.2-3B-Instruct](https://huggingface.co/unsloth/Llama-3.2-3B-Instruct-GGUF)（约 3GB 内存）
4. [Llama-3.2-1B-Instruct](https://huggingface.co/unsloth/Llama-3.2-1B-Instruct-GGUF)（约 1.4GB 内存）
5. [gemma-3-270m-it](https://huggingface.co/unsloth/gemma-3-270m-it-GGUF)（约 0.8GB 内存）
6. [LFM2.5-230M](https://huggingface.co/LiquidAI/LFM2.5-230M-GGUF)（约 0.5GB 内存）

上述内存数值基于 Q4_K_M 量化（本地使用的标准最佳平衡点）。实际占用可能因所选量化方式、上下文长度和系统开销而异。

请注意，这些 AI 大多主要以英语训练，请留意模型介绍页中列出的支持语言。即使是多语言 AI，用你的语言交流时也可能像外国人一样生硬，所以要有心理准备，也不要对你亲手打造的 AI 伙伴太苛刻。


可在 [Hugging Face](https://huggingface.co/models) 上搜索更多模型。


## 系统要求

- 启用了 `curl` 扩展**或** `allow_url_fopen` 的 PHP。
- 可访问的 llama.cpp `llama-server`（同一台机器或局域网内均可）。
- 电脑：最低 2GB 内存。**建议 8GB 及以上**，以运行更先进、更智能、适合陪伴场景的模型。
- Android：最低 4GB 内存（已使用 LFM2.5-230M 测试）。**建议 8GB 内存，最好更高**。

**目前，安装和简单测试仅在 Linux 和 Android 上完成。** 请注意，即使你完全不使用 Linux，仍然可以安装 Chīsai，但根据你所使用的操作系统，某些部分的外观和行为可能有所不同。


## 致谢
- Claude Sonnet 5（代码和界面的基础）。
- GLM-5.3-Flash（大部分代码——主题、RAG/记忆系统、界面、PNGTuber 头像支持等）。
- Claude Sonnet 5.5（主题、README 页面的翻译）。
- ChatGPT、DeepSeek（协助；PWA 图标源自[这幅作品](https://xn--pssy23gqgbz2d718b.com/en/works/deepseek202610230008.html)）。
