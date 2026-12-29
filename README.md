# Chīsai (小さい)
简体中文 | [English](README-EN.md) | [日本語](README-JP.md)

一个受 R*plika AI、[HCMS](https://gitcode.com/felixfester/HCMS)、[Odysseus](https://github.com/odysseus-dev/odysseus) 和 [ch.at](https://github.com/Deep-ai-inc/ch.at) 启发的、刻意保持简单的 PHP Web UI，用于 AI 陪伴。


![Yeah, that's how simple it is.](chisaiscreenshot.png)


> 目前处于早期开发阶段，仅完成了 50% 的测试。请预期会有大量由 AI 生成的文本/代码*，并且某些功能可能无法按最初设想的那样工作。请在 [XMPP/Jabber 聊天室](https://xmpp.link/#chisai-discussion@conference.0nl1ne.at%3Fjoin) 或 [Bilibili](https://space.bilibili.com/661091175/) 上获取更多更新和信息。在 Bilibili 的动态中，你有时可能会找到微信群的二维码。

另请阅读 [DISCLAIMER.md](DISCLAIMER.md)（目前仅提供英文版）。

## 功能
- **聊天** - 仅支持本地 AI 模型。聊天记录会自动以文件形式出现在 `data/chats/` 目录中。
- **会话** - 每个对话都可以通过特定的 URL 访问，例如 `localhost/index.php?sid=....`。你也可以找到之前任何聊天历史的文件，使用其文件名中的 ID 并将其添加在 `?sid=...` 之后即可打开并继续聊天。不过，这对 AI 模型的效果可能并不显著。
- **记忆 / RAG** - 从文本文件中获取上下文。可以在 `data/memories/` 目录中手动创建文本文件，或通过 UI 创建。此外也支持 Markdown 文件。创建 `core.txt` 可以将重要信息添加到 AI 模型的系统提示附近。某些 AI 模型可能完全不支持 RAG，或者以奇怪的方式使用它。
- **轻量且私密** - 无 JavaScript，无 Cookie，无 Composer。现代化的 WAP 界面，应能在任何浏览器中正常工作。无追踪器，无商业化。
- **PNGTuber 头像支持** - 上传你自己的精灵图（sprites），并将它们与特定关键词绑定，以形成 AI 伴侣的反应。

## 安装
1. 使用命令 `git clone https://gitcode.com/felixfester/Chisai.git` 或 `git clone https://github.com/FelixFester/Chisai-mirror.git` 下载源代码。如果你的发行版仓库中没有 `git`，你可能需要安装它，或者前往 [官方网站](https://git-scm.com/) 获取更多获取指南。或者，你也可以直接将整个源代码作为 .zip 压缩包下载并手动解压到任意位置。
2. 按照 [此网站](https://llama.app/) 上的原始描述，在终端中使用命令 `curl -LsSf https://llama.app/install.sh | sh` 安装 llama.cpp。或者，你也可以在 [那里](https://github.com/ggml-org/llama.cpp#quick-start) 找到更多获取它的选项。
3. 从 [官方网站](https://www.php.net/downloads.php) 安装 PHP。在 Linux 上，你也可以直接从发行版的仓库中获取 php（在某些情况下，你可能需要搜索软件包 `php-cli` 而不是 `php`）。
4. 打开 Chisai 文件夹，然后在其中打开终端并运行命令 `php -S 127.0.0.1:8666`（将 `127.0.0.1` 替换为你桌面的 IP 地址，以便通过 LAN 为任何支持 WiFi 的移动设备运行 Chīsai，询问附近的 AI 如何在你使用的操作系统中执行此操作）。
5. 在终端中打开一个新标签页或新窗口，并同样运行 `~/.llama-app/llama serve -m /path/to/model.gguf --port 8080`（根据你安装 llama 的方式替换路径，示例显示的是通过第 2 步中提到的命令安装的结果）。
6. 打开浏览器，然后访问 `127.0.0.1:8666/setup.php` 开始使用。

查看 docs 文件夹以获取更多信息和额外的说明。

## Android 安装
1. 在 [此处](https://github.com/ggml-org/llama.cpp/releases) 下载 llama.cpp 的预构建二进制文件 "Android arm64 (CPU)"。二进制文件 "Android arm64 (Snapdragon: CPU, Adreno GPU, Hexagon NPU)" 尚未经过测试，但你可以尝试遵循 [此设置指南](https://github.com/ggml-org/llama.cpp/blob/master/docs/backend/snapdragon/README.md)，也许它会正常工作。
2. 使用任何文件管理器（如 X-Plore File Manager、Cx File Explorer 或 Total Commander）将 .tar.gz 解压到任意位置。你应该在 "llama-b13171-bin-android-arm64" 文件夹内有类似 "llama-b13171" 的文件夹。
3. 为了方便起见，将 "llama-b13171" 文件夹中的所有文件移动到 "llama-b13171-bin-android-arm64"。删除空的 "llama-b13171" 文件夹，并将 "llama-b13171-bin-android-arm64" 文件夹重命名为更短的名称，例如 "llama-app"。然后使用 Android 自带的默认文件管理器将此整个文件夹复制到 Termux 部分（安装后，这应该出现在 Android 自带文件管理器的菜单中）。如果由于某种原因无法正常访问 Android 的文件管理器，请使用 [此应用](https://f-droid.org/packages/com.documentsui.shortcut)。
4. 按照 [主安装步骤](#installation) 中的第一步获取 Chīsai。然后运行命令 `cd Chisai` 进入文件夹。
5. 在 Chisai 文件夹内运行命令 `php -S 127.0.0.1:8666`。暂时关闭 Termux，通过使用 Termux 应用本身名为 "New Session" 的快捷方式启动新会话（长按应用图标查看快捷方式，这在许多 Android 启动器中都应该有效）。
6. 在新会话中运行命令 `cd llama-app`，然后在该文件夹内运行 `llama-server -m /name-of-your-model.gguf --port 8080`。在执行此操作之前，下载任何 GGUF 格式的 AI 模型，并为其提供一个简短的名称以便于使用，例如 "model.gguf"，这样你就不会在 Termux 中输入时遇到问题。

或者，你可以仅为任何 Android 或非 Android 移动设备运行 LAN。从你的 PC 开启 WiFi 热点，然后从你的手机连接到该 WiFi 热点，在你 PC 的 IP 地址上运行 Chīsai，并使用任何移动浏览器打开 `IP_address_of_your_PC:8666/setup.php` 开始使用。询问附近的 AI 如何在你使用的操作系统中执行此操作。

## 无需 llama.cpp 进行测试
1. 启动模拟服务器：`php -S 127.0.0.1:8081 test/mock_llamacpp_server.php`
2. 在首次启动时，将 setup.php 中的 llama.cpp 服务器 URL 更改为 `http://127.0.0.1:8081/v1/chat/completions`，或更改 `data/config.php` 中的 `llamacpp_endpoint` 参数。

## 尝试哪些模型？
- [Llama-3.1-8B-Instruct](https://huggingface.co/unsloth/Llama-3.1-8B-Instruct-GGUF) (~6GB RAM) 🌟
- [gemma-3-1b-it](https://huggingface.co/ggml-org/gemma-3-1b-it-GGUF) (~4GB RAM)
- [Llama-3.2-3B-Instruct](https://huggingface.co/unsloth/Llama-3.2-3B-Instruct-GGUF) (~3GB RAM)
- [Llama-3.2-1B-Instruct](https://huggingface.co/unsloth/Llama-3.2-1B-Instruct-GGUF) (~1.4GB RAM)
- [gemma-3-270m-it](https://huggingface.co/unsloth/gemma-3-270m-it-GGUF) (~0.8GB RAM)
- [LFM2.5-230M](https://huggingface.co/LiquidAI/LFM2.5-230M-GGUF) (~0.5GB RAM)

RAM 数据假设使用 Q4_K_M 量化（本地使用的标准最佳平衡点）。实际使用情况可能因你选择的特定量化、上下文长度和系统开销而异。

请记住，大多数这些 AI 主要仅针对英语进行训练，并注意模型卡片中提到的语言。即使是多语言 AI，用你的语言说话时也可能像外国人一样，所以请预期会出现问题，不要对你正在制作的 AI 伴侣过于苛刻。

在 [Hugging Face](https://huggingface.co/models) 上搜索更多模型。

## 要求
- PHP 需启用 `curl` 扩展 **或** `allow_url_fopen`。
- 可访问的 llama.cpp `llama-server`（位于同一台机器或局域网内）。
- PC：最低 2GB 内存。**推荐 8GB 及以上内存**，以便运行更先进、更智能且适合陪伴类需求的模型。
- Android：最低 4GB 内存（已通过 LFM2.5-230M 测试）。**推荐 8GB 及以上内存（越高越好）**。

**目前，安装和简单测试仅在 Linux 和 Android 上完成。** 请注意，即使您不使用 Linux，仍然可以安装 Chīsai，但根据您使用的操作系统，某些内容的呈现方式和工作原理可能会有所不同。

## 致谢
- Claude Sonnet 5（初始代码基础、UI）。
- GLM-5.3-Flash（大部分代码 - 主题、RAG/记忆系统、UI、PNGTuber 头像支持等）。
- Claude Sonnet 5.5, DeepSeek（主题）。
- Qwen-3.7-Plus, Gemma 4 31B（README 页面的翻译）。
- ChatGPT, DeepSeek, Qwen-3.7-Plus（全部：协助。ChatGPT：PWA 图标源自 [此艺术作品](https://xn--pssy23gqgbz2d718b.com/en/works/deepseek202610230008.html)）。