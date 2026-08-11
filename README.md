# 📚 API Documentation Builder

<div align="center">

[English](README.md) | [فارسی](README.fa.md) | [العربية](README.ar.md) | [Español](README.es.md)

</div>

---

# 📚 API Documentation Builder

<div align="center">

[![PHP Version](https://img.shields.io/badge/PHP-7.4%2B-blue.svg)](https://php.net)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![Languages](https://img.shields.io/badge/Languages-4-brightgreen.svg)](#-supported-languages)

</div>

## ✨ Features

- 🚀 **Easy Setup** - Just upload and run setup.php
- 🌍 **Multi-language** - English, Persian, Arabic & Spanish
- 🎨 **Dark/Light Theme** - With persistent settings
- 📱 **Fully Responsive** - Mobile, tablet & desktop ready
- 🔒 **Highly Secure** - Bcrypt passwords, random DB filenames
- 💾 **Multiple Databases** - SQLite, MySQL & JSON support
- 📝 **Complete Documentation** - Parameters, samples, notes & warnings
- 💻 **Code Examples** - cURL, Python, PHP & JavaScript
- 🧪 **Live Testing** - Test APIs directly in browser
- 📋 **Markdown Export** - Copy docs as Markdown for AI
- 🔗 **Social Links** - Display social media in footer
- 🖼️ **Custom Favicon** - Upload your own site icon

## 🚀 Quick Install

1. Upload all files to your host
2. Navigate to `setup.php`
3. Follow the installation steps:
   - Site name & icon (optional)
   - Choose database type
   - Set admin credentials
   - Add social links (optional)
4. **Important**: Delete `setup.php` after installation!

## 📁 File Structure
/
├── index.php # Main documentation page
├── admin.php # Admin panel
├── setup.php # Installation wizard
├── config.php # Core settings & functions
├── .htaccess # Security settings (optional)
└── data/ # Database folder (auto-created)
├── uploads/ # Uploaded files
└── *.sqlite/json # Database files


## 🛠️ Requirements

- PHP 7.4 or higher
- PDO Extension
- SQLite3 support (default)
- MySQL 5.7+ (optional)
- Write permission on `data/` folder (755)

## 🌍 Supported Languages

| Language | Code | Status |
|----------|------|--------|
| 🇺🇸 English | en | ✅ Complete |
| 🇮🇷 Persian | fa | ✅ Complete |
| 🇸🇦 Arabic | ar | ✅ Complete |
| 🇪🇸 Spanish | es | ✅ Complete |

## 🎯 Admin Panel Features

- ✏️ **API Management** - Add, edit & delete APIs
- 🔗 **Endpoint Management** - GET, POST, PUT, DELETE
- 📊 **Parameters** - Required & optional parameters
- 📌 **Notes & Warnings** - Color-coded information boxes
- 📤 **Sample Responses** - JSON response examples
- 🎨 **Beautiful UI** - Modern & user-friendly design

## 🎨 Documentation Page Features

- 📱 **Fully Responsive** - Perfect on all devices
- 🌓 **Theme Toggle** - One-click dark/light switch
- 💻 **Code Examples** - cURL, Python, PHP, JavaScript
- 🧪 **Live Testing** - Send requests & view responses
- 📋 **Markdown Copy** - Export docs for AI tools
- 📊 **Parameter Tables** - Clear & organized display
- ⚠️ **Colored Notes** - Info, warning & tip boxes

## 🔒 Security

- ✅ Bcrypt password hashing
- ✅ Random database filenames
- ✅ Direct access prevention to DB files
- ✅ Setup file deletion reminder
- ✅ Session management
- ✅ SQL injection protection

## 📝 Usage

### Adding a New API
1. Login to admin panel (`admin.php`)
2. Click "Add New API"
3. Enter name & description
4. Add endpoints

### Adding an Endpoint
1. Enter URL & method
2. Set parameter count
3. Define parameters
4. Add sample response & notes

## 🤝 Contributing

Contributions are welcome! Please:

1. Fork the project
2. Make your changes
3. Submit a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🌟 Support

If this project helps you, please give it a ⭐!

## 🐛 Bug Reports

Please report bugs via [Issues](https://github.com/yourusername/api-docs-builder/issues)

---

**⭐ If you like this project, don't forget to star it! ⭐**
