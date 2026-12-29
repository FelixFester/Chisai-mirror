# Chīsai (小さい)
[简体中文](README.md) | English | [日本語](README-JP.md)


A deliberately simple PHP web UI for AI companionship inspired by R*plika AI, [HCMS](https://gitcode.com/felixfester/HCMS), [Odysseus](https://github.com/odysseus-dev/odysseus) and [ch.at](https://github.com/Deep-ai-inc/ch.at).


![Yeah, that's how simple it is.](chisaiscreenshot.png)


> Currently in early stage of development and tested only at 50%. Expect a lot of AI generated text/code* and that some features _might_ not work as they originally supposed to. Find more updates and things in [XMPP/Jabber chat](https://xmpp.link/#chisai-discussion@conference.0nl1ne.at%3Fjoin) or on the [bilibili](https://space.bilibili.com/661091175/). Sometimes among bilibili posts you may find QR codes of the WeChat group.

Read also [DISCLAIMER.md](DISCLAIMER.md) (currently available only in English).


## Features

- **Chat** - Local AI models only. Chat history automatically appears as files located in `data/chats/`.
- **Sessions** - Each conversation can be accessible from certain URL like `localhost/index.php?sid=....`. You can also find any file of your previous chat history, use ID from it's file name and add it after `?sid=...` to open it and continue chatting. However, it might not give much effect to an AI model.
- **Memories / RAG** - Gain context from text files. Create new text files manually in `data/memories/` or in UI. Additionally Markdown files also supported. Create `core.txt` to add important things nearby system prompt for an AI model. _Certain AI models might not support RAG at all or use it in a weird way._
- **Lightweight and Private** - No JavaScript, No Cookies, No Composer. Modernized WAP interface that should work in any browsers. No trackers. No monetization.
- **PNGTuber avatar support** - Upload your own sprites and tie them to specific keywords to form reactions from AI companions.


## Installation

1. Download source code with commands `git clone https://gitcode.com/felixfester/Chisai.git` or `git clone https://github.com/FelixFester/Chisai-mirror.git`. You might need to install `git` from repository of your distro (if you don't have it already) or go to [official website](https://git-scm.com/) for more instructions on how to get it. Or just download entire source code as .zip archive and unpack it manually wherever you want.
2. Install llama.cpp with command `curl -LsSf https://llama.app/install.sh | sh` from the terminal, as originally described [on this website](https://llama.app/). Alternatively, you can also find more options how to get it [there](https://github.com/ggml-org/llama.cpp#quick-start).
3. Install PHP from [official website](https://www.php.net/downloads.php). On Linux you can also just get php from repository of your distro (in some cases you probably would need to search for package `php-cli` instead of `php`).
4. Open folder with Chisai, then open terminal in it and run command `php -S 127.0.0.1:8666` (replace `127.0.0.1` to IP address of your desktop to run Chīsai over LAN for any mobile device that support WiFi, ask any nearby AI how to do it in OS that you use).
5. Open new tab or new window in terminal and run as well `~/.llama-app/llama serve -m /path/to/model.gguf --port 8080` (replace path to llama according to how you installed it, example shows result of installation through command mentioned in 2nd step).
6. Open your browser, then open `127.0.0.1:8666/setup.php` to start.


Check out docs folder to find more info and more additional instructions.


## Installation for Android

1. Download pre-built binaries "Android arm64 (CPU)" of llama.cpp [here](https://github.com/ggml-org/llama.cpp/releases). Binaries "Android arm64 (Snapdragon: CPU, Adreno GPU, Hexagon NPU)" is absolutely not tested, but you may try to follow [this setup guide](https://github.com/ggml-org/llama.cpp/blob/master/docs/backend/snapdragon/README.md) and maybe it will work well.
2. Unpack .tar.gz anywhere with any file manager like X-Plore File Manager, Cx File Explorer or Total Commander. You should have folders like "llama-b13171" inside folder "llama-b13171-bin-android-arm64".
3. For convenience, move all files from folder "llama-b13171" to "llama-b13171-bin-android-arm64". Delete empty folder "llama-b13171" and rename folder "llama-b13171-bin-android-arm64" to any shorter name, for example "llama-app". Then use default Android's own file manager to copy this entire folder to Termux section (that should be in the menu of Android's own file manager after installation). If for some reason you cannot access normally Android's file manager, use [this app](https://f-droid.org/packages/com.documentsui.shortcut).
4. Get Chīsai by following first step [from main installation](#installation). Then run command `cd Chisai` to get into folder.
5. Run command `php -S 127.0.0.1:8666` inside folder Chisai. Close Termux for a bit, start new session by using shortcut from Termux app itself called "New Session" (hold app icon to see shortcuts, it should work in a lot of Android launchers).
6. In the new session run command `cd llama-app`, then inside that folder `llama-server -m /name-of-your-model.gguf --port 8080`. Before doing this, download any AI model in GGUF format and give it a short name for convenience like "model.gguf", so you won't have issues with typing it in Termux all the time.


Alternatively you can just run LAN for any Android or non-android mobile devices. Open WiFi hotspot from your PC, then connect from your phone to that WiFi hotspot, run Chīsai on IP address of your PC and use any mobile browser to open `IP_address_of_your_PC:8666/setup.php` to begin. Ask any nearby AI how to do this in OS that you use.


## Testing without llama.cpp

1. Start the mock server: `php -S 127.0.0.1:8081 test/mock_llamacpp_server.php`
2. Change llama.cpp server URL in setup.php on first launch to `http://127.0.0.1:8081/v1/chat/completions` or change `llamacpp_endpoint` parameter in `data/config.php`.


## Which models to try?

1. [Llama-3.1-8B-Instruct](https://huggingface.co/unsloth/Llama-3.1-8B-Instruct-GGUF) (~6GB RAM) 🌟
2. [gemma-3-1b-it](https://huggingface.co/ggml-org/gemma-3-1b-it-GGUF) (~4GB RAM)
3. [Llama-3.2-3B-Instruct](https://huggingface.co/unsloth/Llama-3.2-3B-Instruct-GGUF) (~3GB RAM)
4. [Llama-3.2-1B-Instruct](https://huggingface.co/unsloth/Llama-3.2-1B-Instruct-GGUF) (~1.4GB RAM)
5. [gemma-3-270m-it](https://huggingface.co/unsloth/gemma-3-270m-it-GGUF) (~0.8GB RAM)
6.  [LFM2.5-230M](https://huggingface.co/LiquidAI/LFM2.5-230M-GGUF) (~0.5GB RAM)

The RAM figures assume Q4_K_M quantization (standard sweet spot for local use). Actual usage can vary depending on your specific quantization choice, context length, and system overhead. 

Keep in mind that majority of these AIs are trained more on English language only and pay attention to mentioned languages in the cards of the models. Even multilingual AI can speak in your language like a foreigner, so expect problems and don't be so harsh to your AI companion that you're making.


Search more models on [Hugging Face](https://huggingface.co/models).


## Requirements

- PHP with **either** the `curl` extension **or** `allow_url_fopen` enabled.
- A llama.cpp `llama-server` you can reach (same machine or LAN).
- PC: 2GB RAM minimum. **Recommended: 8GB RAM and higher** for more advanced and smart models suitable for companionship. 
- Android: 4GB RAM minimum (tested with LFM2.5-230M). **Recommended: 8GB RAM and _preferably_ higher**.

**Currently, installation and simple tests has been done only in Linux and Android.** Keep in mind that you still can install Chīsai even if you don't use Linux at all, but certain things probably would look and work differently for you, depending on which OS you use.


## Credits

- Claude Sonnet 5 (initial base of the code, UI).
- GLM-5.3-Flash (majority of the code - themes, RAG/memory system, UI, PNGTuber avatar support, etc.).
- Claude Sonnet 5.5, DeepSeek (themes).
- Qwen-3.7-Plus, Gemma 4 31B (translation of README pages).
- ChatGPT, DeepSeek, Qwen-3.7-Plus (all of them: assistance. ChatGPT: PWA icon originated from [this art](https://xn--pssy23gqgbz2d718b.com/en/works/deepseek202610230008.html)).