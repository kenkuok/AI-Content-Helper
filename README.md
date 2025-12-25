# AI Content Helper

AI-powered content suggestions, rewriting, and SEO optimization WordPress plugin using OpenAI and Claude APIs.

![WordPress Plugin Version](https://img.shields.io/badge/version-1.0.0-blue.svg)
![WordPress Compatibility](https://img.shields.io/badge/wordpress-5.8%2B-green.svg)
![PHP Version](https://img.shields.io/badge/php-7.4%2B-purple.svg)
![License](https://img.shields.io/badge/license-GPL--2.0%2B-orange.svg)

## Description

**AI Content Helper** transforms your WordPress content creation workflow with intelligent AI assistance. Generate ideas, rewrite content, and optimize for SEO using the power of OpenAI's GPT and Anthropic's Claude models.

### Key Features

#### Free Version
- 🤖 **AI Content Suggestions** - Generate content ideas and headlines
- ✍️ **Content Rewriting** - Improve clarity, fix grammar, adjust tone
- 🔑 **Bring Your Own API Key** - Use your own OpenAI or Claude API credentials
- 📊 **Usage Tracking** - Monitor your AI requests (50/month limit)
- 🎨 **Editor Integration** - Works seamlessly with WordPress editor

#### Pro Version ($49-99/year)
- 🚀 **Unlimited Requests** - No monthly limits on AI operations
- 🎯 **Advanced SEO Optimization** - Keyword analysis, meta descriptions, readability scores
- ⚡ **Bulk Operations** - Process multiple posts at once
- 🎨 **Custom Tone & Style** - Professional, casual, technical, and more
- 📚 **Content Templates** - Pre-built templates for various content types
- 💼 **Brand Voice** - Save and reuse your brand's unique voice
- 🏆 **Priority Support** - Get help when you need it

## Installation

### From WordPress.org (Recommended)
1. Go to **Plugins > Add New** in your WordPress admin
2. Search for "AI Content Helper"
3. Click **Install Now** and then **Activate**

### Manual Installation
1. Download the plugin ZIP file
2. Go to **Plugins > Add New > Upload Plugin**
3. Choose the ZIP file and click **Install Now**
4. Click **Activate Plugin**

### From Source
```bash
cd wp-content/plugins
git clone https://github.com/yourusername/ai-content-helper.git
cd ai-content-helper
composer install --no-dev
```

## Setup

### 1. Get API Keys

You need at least one API key from either OpenAI or Anthropic:

**OpenAI (GPT)**
1. Visit [OpenAI Platform](https://platform.openai.com/api-keys)
2. Sign up or log in
3. Create a new API key
4. Copy the key (starts with `sk-...`)

**Anthropic (Claude)**
1. Visit [Anthropic Console](https://console.anthropic.com/settings/keys)
2. Sign up or log in
3. Create a new API key
4. Copy the key (starts with `sk-ant-...`)

### 2. Configure Plugin

1. Go to **AI Content > Settings** in WordPress admin
2. Paste your API key(s)
3. Select your default AI provider
4. Save settings
5. Test your connection (optional but recommended)

### 3. Start Creating

1. Create or edit any post/page
2. Use the AI Content Helper panel in the editor
3. Generate suggestions, rewrite content, or optimize for SEO

## Usage

### Generating Content Suggestions

1. Open the AI Content Helper panel
2. Click **Generate Suggestions**
3. Review AI-generated ideas
4. Click to insert any suggestion into your content

### Rewriting Content

1. Select text or write content
2. Click **Rewrite Content**
3. Choose tone (formal, casual, etc.)
4. Review and accept changes

### SEO Optimization (Pro)

1. Write your content
2. Click **Optimize for SEO**
3. Review keyword analysis and recommendations
4. Apply suggested improvements

## Requirements

- **WordPress:** 5.8 or higher
- **PHP:** 7.4 or higher
- **API Key:** OpenAI or Claude API key (user-provided)
- **PHP Extensions:** cURL, JSON

## Frequently Asked Questions

### Do I need an API key?

Yes, you need either an OpenAI or Claude API key. The free version requires you to provide your own API key. The Pro version can include API costs in the pricing.

### How much do API calls cost?

- **OpenAI:** Approximately $0.002 per request (varies by model)
- **Claude:** Approximately $0.003 per request (varies by model)

With the free version's 50 requests/month limit, your maximum API cost would typically be under $1/month.

### Is my content secure?

Yes. Content is sent directly to OpenAI or Anthropic's servers over HTTPS. Neither we nor the AI providers store your content long-term. Review their privacy policies for details.

### Can I use this with Gutenberg?

Yes! The plugin integrates seamlessly with the Gutenberg block editor.

### Does it work with Classic Editor?

Yes, Classic Editor is also supported.

### What's the difference between Free and Pro?

The Free version provides basic AI features with a 50 requests/month limit. Pro removes limits and adds advanced features like SEO optimization, bulk operations, custom tones, and priority support.

## Development

### Prerequisites

- PHP 7.4+
- Composer
- Node.js & npm (for asset building)
- WordPress development environment

### Setup Development Environment

```bash
# Clone the repository
git clone https://github.com/yourusername/ai-content-helper.git
cd ai-content-helper

# Install PHP dependencies
composer install

# Install JavaScript dependencies (when needed)
npm install

# Build assets (when needed)
npm run build
```

### Running Tests

```bash
# PHP Unit tests
composer test

# PHP Code Standards
composer phpcs

# Fix PHP code style issues
composer phpcbf
```

### Project Structure

```
ai-content-helper/
├── admin/                  # Admin-specific functionality
│   ├── class-admin.php    # Main admin class
│   └── partials/          # Admin page templates
├── assets/                # Static assets
│   ├── css/              # Stylesheets
│   ├── js/               # JavaScript files
│   └── images/           # Images and icons
├── includes/             # Core plugin files
│   ├── api/             # API integrations
│   ├── class-ai-content-helper.php  # Main plugin class
│   ├── class-autoloader.php         # Autoloader
│   ├── class-loader.php             # Hook loader
│   ├── class-activator.php          # Activation hooks
│   └── class-deactivator.php        # Deactivation hooks
├── languages/            # Translation files
├── ai-content-helper.php # Main plugin file
├── composer.json         # PHP dependencies
└── README.md            # This file
```

## Changelog

### Version 1.0.0 - December 25, 2025
- 🎉 Initial release
- ✅ OpenAI GPT integration
- ✅ Anthropic Claude integration
- ✅ Content suggestions
- ✅ Content rewriting
- ✅ Usage tracking
- ✅ Admin settings interface

## Support

### Free Version Support
- Documentation: [https://aicontenthelper.com/docs](https://aicontenthelper.com/docs)
- Community Forum: [WordPress.org Support Forum](https://wordpress.org/support/plugin/ai-content-helper)
- GitHub Issues: [Report a Bug](https://github.com/yourusername/ai-content-helper/issues)

### Pro Version Support
- Priority Email Support: support@aicontenthelper.com
- Expected Response Time: < 24 hours
- Documentation: [https://aicontenthelper.com/docs/pro](https://aicontenthelper.com/docs/pro)

## Contributing

Contributions are welcome! Please read our [Contributing Guidelines](CONTRIBUTING.md) before submitting pull requests.

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This project is licensed under the GPL-2.0+ License - see the [LICENSE](LICENSE) file for details.

## Credits

- **Author:** Your Name
- **Contributors:** [List of contributors](https://github.com/yourusername/ai-content-helper/contributors)
- **AI Providers:** OpenAI, Anthropic

## Roadmap

### Version 1.1 (Q1 2026)
- [ ] Image generation support
- [ ] Content templates library
- [ ] Multi-language support

### Version 1.2 (Q2 2026)
- [ ] A/B headline testing
- [ ] Content calendar integration
- [ ] Analytics dashboard

### Version 2.0 (Q3 2026)
- [ ] Custom AI model training
- [ ] Team collaboration features
- [ ] Advanced workflow automation

---

**Made with ❤️ for content creators, bloggers, and marketers**

[Website](https://aicontenthelper.com) | [Documentation](https://aicontenthelper.com/docs) | [Support](https://aicontenthelper.com/support) | [Upgrade to Pro](https://aicontenthelper.com/pricing)
