<?php
require_once 'config.php';

// بررسی نصب بودن
if (!$is_installed) {
    header('Location: setup.php');
    exit;
}

// اتصال به دیتابیس
$database = new Database();
$db = $database->getDb();
$settings = new Settings($db);

// سیستم چند زبانه
$available_languages = [
    'fa' => ['name' => 'فارسی', 'dir' => 'rtl', 'flag' => '🇮🇷'],
    'en' => ['name' => 'English', 'dir' => 'ltr', 'flag' => '🇺🇸'],
    'ar' => ['name' => 'العربية', 'dir' => 'rtl', 'flag' => '🇸🇦'],
    'es' => ['name' => 'Español', 'dir' => 'ltr', 'flag' => '🇪🇸']
];

// تشخیص زبان
$lang = $_GET['lang'] ?? $_COOKIE['lang'] ?? 'fa';
if (!isset($available_languages[$lang])) {
    $lang = 'fa';
}
setcookie('lang', $lang, time() + 31536000, '/');
$dir = $available_languages[$lang]['dir'];

// ترجمه‌ها
$translations = [
    'fa' => [
        'site_title' => 'مستندات API',
        'site_subtitle' => 'مستندات کامل و حرفه‌ای سرویس‌های ما',
        'back_to_list' => 'بازگشت به لیست API ها',
        'copy_markdown' => 'کپی Markdown',
        'view_docs' => 'مشاهده مستندات',
        'copy' => 'کپی',
        'copied' => 'کپی شد',
        'copy_error' => 'خطا در کپی کردن',
        'parameters' => 'پارامترها',
        'param_name' => 'نام پارامتر',
        'description' => 'توضیحات',
        'example' => 'نمونه',
        'required' => 'اجباری',
        'yes' => 'بله',
        'no' => 'خیر',
        'warning' => 'هشدار',
        'info' => 'اطلاعات',
        'tip' => 'نکته',
        'sample_response' => 'نمونه خروجی',
        'code_sample' => 'نمونه کد',
        'live_test' => 'تست زنده',
        'test_url' => 'آدرس تست',
        'send_request' => 'ارسال درخواست',
        'response' => 'پاسخ',
        'sending' => 'در حال ارسال درخواست...',
        'connection_error' => 'خطا در ارتباط',
        'no_api' => 'هنوز هیچ API ثبت نشده است.',
        'login_admin' => 'ورود به پنل مدیریت',
        'language' => 'زبان',
        'theme_dark' => 'تیره',
        'theme_light' => 'روشن',
        'enter_url' => 'آدرس API را وارد کنید',
    ],
    'en' => [
        'site_title' => 'API Documentation',
        'site_subtitle' => 'Complete and Professional API Documentation',
        'back_to_list' => 'Back to API List',
        'copy_markdown' => 'Copy Markdown',
        'view_docs' => 'View Documentation',
        'copy' => 'Copy',
        'copied' => 'Copied!',
        'copy_error' => 'Copy failed',
        'parameters' => 'Parameters',
        'param_name' => 'Parameter Name',
        'description' => 'Description',
        'example' => 'Example',
        'required' => 'Required',
        'yes' => 'Yes',
        'no' => 'No',
        'warning' => 'Warning',
        'info' => 'Information',
        'tip' => 'Tip',
        'sample_response' => 'Sample Response',
        'code_sample' => 'Code Sample',
        'live_test' => 'Live Test',
        'test_url' => 'Test URL',
        'send_request' => 'Send Request',
        'response' => 'Response',
        'sending' => 'Sending request...',
        'connection_error' => 'Connection error',
        'no_api' => 'No APIs registered yet.',
        'login_admin' => 'Login to Admin Panel',
        'language' => 'Language',
        'theme_dark' => 'Dark',
        'theme_light' => 'Light',
        'enter_url' => 'Enter API URL',
    ],
    'ar' => [
        'site_title' => 'توثيق API',
        'site_subtitle' => 'توثيق كامل واحترافي للخدمات',
        'back_to_list' => 'العودة إلى قائمة API',
        'copy_markdown' => 'نسخ Markdown',
        'view_docs' => 'عرض التوثيق',
        'copy' => 'نسخ',
        'copied' => 'تم النسخ!',
        'copy_error' => 'فشل النسخ',
        'parameters' => 'المعلمات',
        'param_name' => 'اسم المعلمة',
        'description' => 'الوصف',
        'example' => 'مثال',
        'required' => 'مطلوب',
        'yes' => 'نعم',
        'no' => 'لا',
        'warning' => 'تحذير',
        'info' => 'معلومات',
        'tip' => 'ملاحظة',
        'sample_response' => 'نموذج الاستجابة',
        'code_sample' => 'نموذج الكود',
        'live_test' => 'اختبار مباشر',
        'test_url' => 'رابط الاختبار',
        'send_request' => 'إرسال الطلب',
        'response' => 'الاستجابة',
        'sending' => 'جاري إرسال الطلب...',
        'connection_error' => 'خطأ في الاتصال',
        'no_api' => 'لا توجد APIs مسجلة بعد.',
        'login_admin' => 'تسجيل الدخول إلى لوحة الإدارة',
        'language' => 'اللغة',
        'theme_dark' => 'داكن',
        'theme_light' => 'فاتح',
        'enter_url' => 'أدخل رابط API',
    ],
    'es' => [
        'site_title' => 'Documentación API',
        'site_subtitle' => 'Documentación Completa y Profesional de API',
        'back_to_list' => 'Volver a la Lista de API',
        'copy_markdown' => 'Copiar Markdown',
        'view_docs' => 'Ver Documentación',
        'copy' => 'Copiar',
        'copied' => '¡Copiado!',
        'copy_error' => 'Error al copiar',
        'parameters' => 'Parámetros',
        'param_name' => 'Nombre del Parámetro',
        'description' => 'Descripción',
        'example' => 'Ejemplo',
        'required' => 'Requerido',
        'yes' => 'Sí',
        'no' => 'No',
        'warning' => 'Advertencia',
        'info' => 'Información',
        'tip' => 'Consejo',
        'sample_response' => 'Respuesta de Ejemplo',
        'code_sample' => 'Ejemplo de Código',
        'live_test' => 'Prueba en Vivo',
        'test_url' => 'URL de Prueba',
        'send_request' => 'Enviar Solicitud',
        'response' => 'Respuesta',
        'sending' => 'Enviando solicitud...',
        'connection_error' => 'Error de conexión',
        'no_api' => 'No hay APIs registradas todavía.',
        'login_admin' => 'Iniciar Sesión en el Panel',
        'language' => 'Idioma',
        'theme_dark' => 'Oscuro',
        'theme_light' => 'Claro',
        'enter_url' => 'Ingrese la URL de la API',
    ]
];

$t = $translations[$lang];

// دریافت تنظیمات
$site_name = $settings->get('site_name', $t['site_title']);

// دریافت API ها
$apis = $db->query("SELECT * FROM apis ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

// دریافت لینک‌های اجتماعی
$social_links = $db->query("SELECT * FROM social_links ORDER BY sort_order")->fetchAll(PDO::FETCH_ASSOC);

// API مشخص
$api_slug = $_GET['api'] ?? '';
$current_api = null;
$endpoints = [];

if ($api_slug) {
    $stmt = $db->prepare("SELECT * FROM apis WHERE slug = ?");
    $stmt->execute([$api_slug]);
    $current_api = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($current_api) {
        $stmt = $db->prepare("SELECT * FROM endpoints WHERE api_id = ? ORDER BY sort_order, created_at");
        $stmt->execute([$current_api['id']]);
        $endpoints = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($site_name); ?></title>
    <?php if ($settings->get('site_icon')): ?>
        <link rel="icon" href="<?php echo htmlspecialchars($settings->get('site_icon')); ?>">
    <?php endif; ?>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;700;900&family=JetBrains+Mono:wght@400;500;700&family=Inter:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Dark Theme - Based on Turquoise #99E1D9 */
            --bg-primary: #0d1e1c;
            --bg-secondary: #132826;
            --surface: #1a3633;
            --surface-hover: #1f3e3b;
            --text-primary: #FEFAEF;
            --text-secondary: #b8c4c2;
            --accent: #99E1D9;
            --accent-hover: #7dd4c9;
            --accent-dark: #5a9e95;
            --accent-glow: rgba(153, 225, 217, 0.25);
            --accent-soft: rgba(153, 225, 217, 0.08);
            --accent-soft-hover: rgba(153, 225, 217, 0.14);
            --border: rgba(254, 250, 239, 0.06);
            --border-light: rgba(254, 250, 239, 0.1);
            --code-bg: #101f1d;
            --input-bg: #101f1d;
            --success: #86dbb8;
            --warning: #e8c56d;
            --danger: #e8887a;
            --info: #AFD2FA;
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.3);
            --shadow-md: 0 4px 12px rgba(0,0,0,0.4);
            --shadow-lg: 0 8px 30px rgba(0,0,0,0.5);
            --shadow-xl: 0 20px 60px rgba(0,0,0,0.6);
            --radius-sm: 8px;
            --radius-md: 14px;
            --radius-lg: 20px;
            --radius-xl: 28px;
            --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        [data-theme="light"] {
            --bg-primary: #f5faf9;
            --bg-secondary: #ffffff;
            --surface: #ffffff;
            --surface-hover: #f0f7f6;
            --text-primary: #182350;
            --text-secondary: #5a6b68;
            --accent: #5a9e95;
            --accent-hover: #4a8a82;
            --accent-dark: #3d726b;
            --accent-glow: rgba(90, 158, 149, 0.15);
            --accent-soft: rgba(90, 158, 149, 0.06);
            --accent-soft-hover: rgba(90, 158, 149, 0.1);
            --border: rgba(24, 35, 80, 0.08);
            --border-light: rgba(24, 35, 80, 0.12);
            --code-bg: #f0f5f4;
            --input-bg: #f8faf9;
            --success: #5a9e7c;
            --warning: #c49b3f;
            --danger: #d4685a;
            --info: #6b9fd4;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.06);
            --shadow-md: 0 4px 12px rgba(0,0,0,0.08);
            --shadow-lg: 0 8px 30px rgba(0,0,0,0.1);
            --shadow-xl: 0 20px 60px rgba(0,0,0,0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: <?php echo ($lang == 'fa' || $lang == 'ar') ? "'Vazirmatn', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif" : "'Inter', -apple-system, BlinkMacSystemFont, sans-serif"; ?>;
            background: var(--bg-primary);
            color: var(--text-primary);
            line-height: 1.7;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: var(--transition);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Top Bar */
        .top-bar {
            background: var(--bg-secondary);
            border-bottom: 1px solid var(--border);
            padding: 10px 24px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .lang-switcher, .theme-toggle-top {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 50px;
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--text-secondary);
            cursor: pointer;
            font-size: 13px;
            font-family: inherit;
            transition: var(--transition);
            text-decoration: none;
            white-space: nowrap;
        }

        .lang-switcher:hover, .theme-toggle-top:hover {
            border-color: var(--accent);
            color: var(--accent);
            background: var(--accent-soft);
        }

        .lang-switcher.active {
            background: var(--accent);
            color: var(--bg-primary);
            border-color: var(--accent);
            font-weight: 600;
        }

        .lang-switcher svg, .theme-toggle-top svg {
            width: 16px;
            height: 16px;
        }

        /* Header */
        header {
            background: var(--bg-secondary);
            border-bottom: 1px solid var(--border);
            padding: 40px 24px 35px;
            text-align: center;
            position: relative;
        }

        header::after {
            content: '';
            position: absolute;
            bottom: 0;
            <?php echo ($dir == 'rtl') ? 'right' : 'left'; ?>: 50%;
            transform: translateX(<?php echo ($dir == 'rtl') ? '50%' : '-50%'; ?>);
            width: 60px;
            height: 3px;
            background: var(--accent);
            border-radius: 3px;
        }

        header h1 {
            font-size: 38px;
            font-weight: 900;
            color: var(--text-primary);
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        header h1 span {
            color: var(--accent);
        }

        header p {
            color: var(--text-secondary);
            font-size: 16px;
            font-weight: 400;
        }

        /* Container */
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 32px 24px;
            flex: 1;
            width: 100%;
        }

        /* API Grid */
        .api-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 24px;
            margin-top: 36px;
        }

        .api-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-xl);
            padding: 40px 32px;
            text-align: center;
            transition: var(--transition);
            cursor: pointer;
            text-decoration: none;
            color: var(--text-primary);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
            position: relative;
            overflow: hidden;
        }

        .api-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, var(--accent-soft) 0%, transparent 60%);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .api-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-xl);
            border-color: var(--accent);
            background: var(--surface-hover);
        }

        .api-card:hover::before {
            opacity: 1;
        }

        .api-card .card-icon {
            width: 56px;
            height: 56px;
            background: var(--accent-soft);
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 1;
            color: var(--accent);
            transition: var(--transition);
        }

        .api-card:hover .card-icon {
            background: var(--accent);
            color: var(--bg-primary);
            transform: scale(1.05);
        }

        .api-card .card-icon svg {
            width: 28px;
            height: 28px;
        }

        .api-card h3 {
            font-size: 22px;
            font-weight: 700;
            position: relative;
            z-index: 1;
        }

        .api-card .api-desc {
            color: var(--text-secondary);
            font-size: 14px;
            line-height: 1.8;
            position: relative;
            z-index: 1;
        }

        .api-card .card-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 8px;
            padding: 10px 24px;
            background: var(--accent);
            color: var(--bg-primary);
            border-radius: 50px;
            font-weight: 600;
            font-size: 14px;
            transition: var(--transition);
            position: relative;
            z-index: 1;
            text-decoration: none;
        }

        .api-card .card-link:hover {
            background: var(--accent-hover);
            box-shadow: 0 8px 25px var(--accent-glow);
        }

        .api-card .card-link svg {
            width: 16px;
            height: 16px;
        }

        /* Endpoint Cards */
        .endpoint-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-xl);
            padding: 36px;
            margin-bottom: 28px;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }

        .endpoint-card:hover {
            box-shadow: var(--shadow-lg);
            border-color: var(--border-light);
        }

        .endpoint-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .method-badge {
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: var(--transition);
            border: 1px solid transparent;
        }

        .method-GET { 
            background: rgba(153, 225, 217, 0.12); 
            color: var(--accent); 
            border-color: rgba(153, 225, 217, 0.3); 
        }
        .method-POST { 
            background: rgba(175, 210, 250, 0.12); 
            color: var(--info); 
            border-color: rgba(175, 210, 250, 0.3); 
        }
        .method-PUT { 
            background: rgba(232, 197, 109, 0.12); 
            color: var(--warning); 
            border-color: rgba(232, 197, 109, 0.3); 
        }
        .method-DELETE { 
            background: rgba(232, 136, 122, 0.12); 
            color: var(--danger); 
            border-color: rgba(232, 136, 122, 0.3); 
        }

        .url-display {
            background: var(--code-bg);
            padding: 18px 20px;
            border-radius: var(--radius-md);
            font-family: 'JetBrains Mono', 'Courier New', monospace;
            word-break: break-all;
            margin: 16px 0;
            border: 1px solid var(--border);
            position: relative;
            font-size: 14px;
            direction: ltr;
            text-align: left;
            color: var(--text-primary);
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 50px;
            font-weight: 500;
            font-family: inherit;
            font-size: 14px;
            cursor: pointer;
            transition: var(--transition);
            border: 1px solid transparent;
            text-decoration: none;
            white-space: nowrap;
            position: relative;
            overflow: hidden;
        }

        .btn svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .btn-primary {
            background: var(--accent);
            color: var(--bg-primary);
            font-weight: 600;
            box-shadow: 0 4px 15px var(--accent-glow);
        }

        .btn-primary:hover {
            background: var(--accent-hover);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px var(--accent-glow);
        }

        .btn-secondary {
            background: transparent;
            color: var(--text-primary);
            border-color: var(--border);
        }

        .btn-secondary:hover {
            background: var(--surface-hover);
            border-color: var(--accent);
            transform: translateY(-2px);
        }

        .btn-sm {
            padding: 8px 16px;
            font-size: 13px;
        }

        /* Copy Button */
        .copy-btn {
            position: absolute;
            top: 10px;
            <?php echo ($dir == 'rtl') ? 'left' : 'right'; ?>: 10px;
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--text-secondary);
            padding: 7px 14px;
            border-radius: 50px;
            cursor: pointer;
            font-size: 12px;
            font-family: inherit;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            z-index: 2;
        }

        .copy-btn:hover {
            background: var(--accent);
            color: var(--bg-primary);
            border-color: var(--accent);
            box-shadow: 0 4px 15px var(--accent-glow);
        }

        .copy-btn svg {
            width: 14px;
            height: 14px;
        }

        /* Back Button */
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 500;
            font-size: 15px;
            padding: 10px 20px;
            border-radius: 50px;
            background: transparent;
            border: 1px solid var(--border);
            transition: var(--transition);
        }

        .back-btn svg {
            width: 18px;
            height: 18px;
        }

        .back-btn:hover {
            color: var(--accent);
            border-color: var(--accent);
            background: var(--accent-soft);
        }

        /* Tab Buttons */
        .tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }

        .tab-btn {
            padding: 10px 20px;
            border: 1px solid var(--border);
            background: transparent;
            color: var(--text-secondary);
            border-radius: 50px;
            cursor: pointer;
            font-size: 13px;
            font-family: inherit;
            transition: var(--transition);
            font-weight: 500;
        }

        .tab-btn.active {
            background: var(--accent);
            color: var(--bg-primary);
            border-color: var(--accent);
            font-weight: 600;
            box-shadow: 0 4px 15px var(--accent-glow);
        }

        .tab-btn:hover:not(.active) {
            border-color: var(--accent);
            color: var(--accent);
            background: var(--accent-soft);
        }

        /* Tables */
        .params-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 20px 0;
            border-radius: var(--radius-lg);
            overflow: hidden;
            border: 1px solid var(--border);
        }

        .params-table th {
            background: var(--bg-secondary);
            color: var(--accent);
            padding: 14px 16px;
            text-align: <?php echo ($dir == 'rtl') ? 'right' : 'left'; ?>;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid var(--border);
        }

        .params-table td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
        }

        .params-table tr:last-child td {
            border-bottom: none;
        }

        .params-table tr:hover td {
            background: var(--accent-soft);
        }

        .params-table code {
            background: var(--code-bg);
            padding: 3px 8px;
            border-radius: 6px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 13px;
            color: var(--accent);
        }

        /* Notes */
        .note-box {
            padding: 18px 20px;
            border-radius: var(--radius-md);
            margin: 20px 0;
            border: 1px solid;
            font-weight: 400;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .note-box svg {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .note-info { 
            background: rgba(175, 210, 250, 0.08); 
            border-color: var(--info); 
            color: var(--info); 
        }
        .note-warning { 
            background: rgba(232, 136, 122, 0.08); 
            border-color: var(--danger); 
            color: var(--danger); 
        }
        .note-tip { 
            background: rgba(153, 225, 217, 0.08); 
            border-color: var(--accent); 
            color: var(--accent); 
        }

        /* Code Blocks */
        .code-block {
            background: var(--code-bg);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 20px;
            margin: 16px 0;
            position: relative;
            overflow-x: auto;
        }

        .code-block pre {
            margin: 0;
            font-family: 'JetBrains Mono', 'Courier New', monospace;
            direction: ltr;
            text-align: left;
            font-size: 13px;
            line-height: 1.7;
            color: var(--text-primary);
        }

        /* Test Section */
        .test-section {
            margin-top: 24px;
            padding: 24px;
            background: var(--accent-soft);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border);
        }

        .test-section input {
            width: 100%;
            padding: 14px 18px;
            margin: 10px 0 16px;
            border: 1px solid var(--border);
            border-radius: 50px;
            background: var(--input-bg);
            color: var(--text-primary);
            font-family: 'JetBrains Mono', monospace;
            font-size: 14px;
            transition: var(--transition);
            direction: ltr;
            text-align: left;
        }

        .test-section input:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-glow);
        }

        .test-result {
            background: var(--code-bg);
            padding: 18px;
            border-radius: var(--radius-md);
            margin-top: 16px;
            max-height: 300px;
            overflow-y: auto;
            font-family: 'JetBrains Mono', monospace;
            direction: ltr;
            text-align: left;
            font-size: 13px;
            border: 1px solid var(--border);
        }

        /* Footer */
        footer {
            background: var(--bg-secondary);
            border-top: 1px solid var(--border);
            padding: 28px 24px;
            text-align: center;
            margin-top: auto;
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .social-link {
            color: var(--text-secondary);
            text-decoration: none;
            padding: 10px 20px;
            border: 1px solid var(--border);
            border-radius: 50px;
            transition: var(--transition);
            font-weight: 500;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .social-link:hover {
            color: var(--accent);
            border-color: var(--accent);
            background: var(--accent-soft);
            transform: translateY(-2px);
        }

        .social-link svg {
            width: 16px;
            height: 16px;
        }

        /* Toast */
        .toast {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--surface);
            border: 1px solid var(--accent);
            color: var(--text-primary);
            padding: 14px 28px;
            border-radius: 50px;
            font-family: inherit;
            font-weight: 500;
            font-size: 14px;
            z-index: 9999;
            box-shadow: var(--shadow-xl);
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideUp 0.3s ease;
        }

        .toast svg {
            width: 18px;
            height: 18px;
            color: var(--accent);
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateX(-50%) translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }
        }

        /* Page Title */
        .page-title {
            font-size: 32px;
            font-weight: 900;
            color: var(--text-primary);
            margin: 8px 0 24px;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            grid-column: 1 / -1;
            padding: 60px 24px;
        }

        .empty-state .empty-icon {
            width: 72px;
            height: 72px;
            color: var(--text-secondary);
            opacity: 0.5;
            margin-bottom: 20px;
        }

        /* Animations */
        .api-card:nth-child(1) { animation: fadeInUp 0.5s ease 0.05s both; }
        .api-card:nth-child(2) { animation: fadeInUp 0.5s ease 0.1s both; }
        .api-card:nth-child(3) { animation: fadeInUp 0.5s ease 0.15s both; }
        .api-card:nth-child(4) { animation: fadeInUp 0.5s ease 0.2s both; }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* RTL/LTR Adjustments */
        <?php if ($dir == 'rtl'): ?>
        .back-btn svg { transform: scaleX(-1); }
        .card-link svg { transform: scaleX(-1); }
        <?php endif; ?>

        /* Responsive */
        @media (max-width: 768px) {
            header { padding: 30px 16px 25px; }
            header h1 { font-size: 26px; }
            .container { padding: 20px 16px; }
            .api-grid { grid-template-columns: 1fr; gap: 16px; }
            .api-card { padding: 28px 20px; }
            .endpoint-card { padding: 24px 18px; }
            .endpoint-header { flex-direction: column; align-items: flex-start; }
            .params-table { font-size: 12px; }
            .params-table th, .params-table td { padding: 10px 8px; }
            .btn { padding: 10px 18px; font-size: 13px; }
            .page-title { font-size: 24px; }
            .top-bar { justify-content: center; padding: 8px 12px; }
            .lang-switcher, .theme-toggle-top { font-size: 11px; padding: 6px 10px; }
        }
    </style>
</head>
<body>
    <!-- Top Bar: Language & Theme -->
    <div class="top-bar">
        <?php foreach ($available_languages as $code => $lang_info): ?>
            <a href="?<?php echo http_build_query(array_merge($_GET, ['lang' => $code])); ?>" 
               class="lang-switcher <?php echo $lang == $code ? 'active' : ''; ?>"
               title="<?php echo $lang_info['name']; ?>">
                <?php echo $lang_info['flag']; ?> <?php echo $lang_info['name']; ?>
            </a>
        <?php endforeach; ?>
        <button class="theme-toggle-top" onclick="toggleTheme()" aria-label="Toggle theme">
            <svg id="sun-icon-top" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="5"/>
                <line x1="12" y1="1" x2="12" y2="3"/>
                <line x1="12" y1="21" x2="12" y2="23"/>
                <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/>
                <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
                <line x1="1" y1="12" x2="3" y2="12"/>
                <line x1="21" y1="12" x2="23" y2="12"/>
                <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/>
                <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
            </svg>
            <svg id="moon-icon-top" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;">
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
            </svg>
            <span><?php echo $t['theme_dark']; ?></span>
        </button>
    </div>

    <header>
        <h1><?php echo htmlspecialchars($site_name); ?> <span>API</span></h1>
        <p><?php echo $t['site_subtitle']; ?></p>
    </header>
    
    <div class="container">
        <?php if ($current_api): ?>
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 28px;">
                <a href="index.php?lang=<?php echo $lang; ?>" class="back-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 12H5M12 19l-7-7 7-7"/>
                    </svg>
                    <?php echo $t['back_to_list']; ?>
                </a>
                <button class="btn btn-secondary btn-sm" onclick="copyAsMarkdown()">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"/>
                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                    </svg>
                    <?php echo $t['copy_markdown']; ?>
                </button>
            </div>
            
            <h2 class="page-title">
                <?php echo htmlspecialchars($current_api['name']); ?>
            </h2>
            
            <?php if (!empty($current_api['description'])): ?>
                <p style="color: var(--text-secondary); margin-bottom: 36px; font-size: 16px; line-height: 2;">
                    <?php echo nl2br(htmlspecialchars($current_api['description'])); ?>
                </p>
            <?php endif; ?>
            
            <?php foreach ($endpoints as $index => $endpoint): ?>
                <div class="endpoint-card" id="endpoint-<?php echo $index; ?>">
                    <div class="endpoint-header">
                        <span class="method-badge method-<?php echo $endpoint['method']; ?>">
                            <?php echo $endpoint['method']; ?>
                        </span>
                        <?php if ($endpoint['description']): ?>
                            <span style="color: var(--text-secondary); font-size: 15px; font-weight: 500;">
                                <?php echo htmlspecialchars($endpoint['description']); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="url-display">
                        <code><?php echo htmlspecialchars($endpoint['url']); ?></code>
                        <button class="copy-btn" onclick="copyToClipboard('<?php echo htmlspecialchars(addslashes($endpoint['url'])); ?>')">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="9" y="9" width="13" height="13" rx="2" ry="2"/>
                                <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                            </svg>
                            <?php echo $t['copy']; ?>
                        </button>
                    </div>
                    
                    <?php
                    $params = $db->prepare("SELECT * FROM parameters WHERE endpoint_id = ? ORDER BY sort_order");
                    $params->execute([$endpoint['id']]);
                    $params = $params->fetchAll(PDO::FETCH_ASSOC);
                    ?>
                    
                    <?php if (count($params) > 0): ?>
                        <h3 style="margin: 24px 0 14px 0; font-size: 18px; font-weight: 700;"><?php echo $t['parameters']; ?></h3>
                        <div style="overflow-x: auto;">
                            <table class="params-table">
                                <thead>
                                    <tr>
                                        <th><?php echo $t['param_name']; ?></th>
                                        <th><?php echo $t['description']; ?></th>
                                        <th><?php echo $t['example']; ?></th>
                                        <th><?php echo $t['required']; ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($params as $param): ?>
                                        <tr>
                                            <td><code><?php echo htmlspecialchars($param['param_name']); ?></code></td>
                                            <td><?php echo htmlspecialchars($param['description']); ?></td>
                                            <td><code><?php echo htmlspecialchars($param['example']); ?></code></td>
                                            <td><?php echo $param['required'] ? $t['yes'] : $t['no']; ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                    
                    <?php
                    $notes = $db->prepare("SELECT * FROM notes WHERE endpoint_id = ? ORDER BY sort_order");
                    $notes->execute([$endpoint['id']]);
                    $notes = $notes->fetchAll(PDO::FETCH_ASSOC);
                    ?>
                    
                    <?php foreach ($notes as $note): ?>
                        <div class="note-box note-<?php echo $note['note_type']; ?>">
                            <?php if ($note['note_type'] == 'warning'): ?>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                                    <line x1="12" y1="9" x2="12" y2="13"/>
                                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                                </svg>
                            <?php elseif ($note['note_type'] == 'info'): ?>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/>
                                    <line x1="12" y1="16" x2="12" y2="12"/>
                                    <line x1="12" y1="8" x2="12.01" y2="8"/>
                                </svg>
                            <?php else: ?>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 1 1 7.072 0l-.548.547A3.374 3.374 0 0 0 14 18.469V19a2 2 0 1 1-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                </svg>
                            <?php endif; ?>
                            <div>
                                <strong style="display: block; margin-bottom: 4px;">
                                    <?php 
                                    if ($note['note_type'] == 'warning') echo $t['warning'];
                                    elseif ($note['note_type'] == 'info') echo $t['info'];
                                    else echo $t['tip'];
                                    ?>
                                </strong>
                                <p><?php echo nl2br(htmlspecialchars($note['content'])); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <?php if (!empty($endpoint['sample_response'])): ?>
                        <h3 style="margin: 24px 0 14px 0; font-size: 18px; font-weight: 700;"><?php echo $t['sample_response']; ?></h3>
                        <div class="code-block">
                            <button class="copy-btn" onclick="copyToClipboard('<?php echo htmlspecialchars(addslashes($endpoint['sample_response'])); ?>')">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="9" y="9" width="13" height="13" rx="2" ry="2"/>
                                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                                </svg>
                                <?php echo $t['copy']; ?>
                            </button>
                            <pre><code><?php echo htmlspecialchars($endpoint['sample_response']); ?></code></pre>
                        </div>
                    <?php endif; ?>
                    
                    <h3 style="margin: 24px 0 14px 0; font-size: 18px; font-weight: 700;"><?php echo $t['code_sample']; ?></h3>
                    <div class="tabs">
                        <button class="tab-btn active" onclick="showTab('curl-<?php echo $index; ?>', this)">cURL</button>
                        <button class="tab-btn" onclick="showTab('python-<?php echo $index; ?>', this)">Python</button>
                        <button class="tab-btn" onclick="showTab('php-<?php echo $index; ?>', this)">PHP</button>
                        <button class="tab-btn" onclick="showTab('javascript-<?php echo $index; ?>', this)">JavaScript</button>
                    </div>
                    
                    <?php foreach (['curl', 'python', 'php', 'javascript'] as $i => $lang_type): ?>
                        <div id="<?php echo $lang_type; ?>-<?php echo $index; ?>" class="code-block tab-content" style="<?php echo $i === 0 ? '' : 'display:none;'; ?>">
                            <button class="copy-btn" onclick="copyToClipboard(`<?php echo htmlspecialchars(generateCodeSample($endpoint, $lang_type)); ?>`)">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="9" y="9" width="13" height="13" rx="2" ry="2"/>
                                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                                </svg>
                                <?php echo $t['copy']; ?>
                            </button>
                            <pre><code><?php echo htmlspecialchars(generateCodeSample($endpoint, $lang_type)); ?></code></pre>
                        </div>
                    <?php endforeach; ?>
                    
                    <?php if ($endpoint['method'] == 'GET'): ?>
                        <div class="test-section">
                            <h3 style="font-size: 18px; font-weight: 700;"><?php echo $t['live_test']; ?></h3>
                            <div id="test-form-<?php echo $index; ?>">
                                <label style="font-weight: 500; color: var(--text-secondary); font-size: 14px;"><?php echo $t['test_url']; ?>:</label>
                                <input type="text" id="test-url-<?php echo $index; ?>" value="<?php echo htmlspecialchars($endpoint['url']); ?>" placeholder="<?php echo $t['enter_url']; ?>">
                                <button class="btn btn-primary" onclick="testApi(<?php echo $index; ?>)">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="5 12 3 12 12 3 21 12 19 12"/>
                                        <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-7"/>
                                        <polyline points="9 21 9 12 15 12 15 21"/>
                                    </svg>
                                    <?php echo $t['send_request']; ?>
                                </button>
                            </div>
                            <div id="test-result-<?php echo $index; ?>" class="test-result" style="display:none;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                                    <strong><?php echo $t['response']; ?>:</strong>
                                    <span id="test-status-<?php echo $index; ?>" style="font-weight: 700; font-size: 13px;"></span>
                                </div>
                                <pre id="test-output-<?php echo $index; ?>" style="white-space: pre-wrap; margin: 0;"></pre>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            
        <?php else: ?>
            <div class="api-grid">
                <?php foreach ($apis as $api): ?>
                    <a href="?api=<?php echo $api['slug']; ?>&lang=<?php echo $lang; ?>" class="api-card">
                        <div class="card-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="16 18 22 12 16 6"/>
                                <polyline points="8 6 2 12 8 18"/>
                            </svg>
                        </div>
                        <h3><?php echo htmlspecialchars($api['name']); ?></h3>
                        <?php if (!empty($api['description'])): ?>
                            <p class="api-desc"><?php echo htmlspecialchars(mb_substr($api['description'], 0, 150)) . (mb_strlen($api['description']) > 150 ? '...' : ''); ?></p>
                        <?php endif; ?>
                        <span class="card-link">
                            <?php echo $t['view_docs']; ?>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 18l6-6-6-6"/>
                            </svg>
                        </span>
                    </a>
                <?php endforeach; ?>
                
                <?php if (count($apis) == 0): ?>
                    <div class="empty-state">
                        <svg class="empty-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/>
                            <polyline points="13 2 13 9 20 9"/>
                        </svg>
                        <p style="color: var(--text-secondary); font-size: 18px; margin-bottom: 16px;"><?php echo $t['no_api']; ?></p>
                        <a href="admin.php?lang=<?php echo $lang; ?>" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M13.8 12H3"/>
                            </svg>
                            <?php echo $t['login_admin']; ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <?php if (count($social_links) > 0): ?>
        <footer>
            <div class="social-links">
                <?php foreach ($social_links as $link): ?>
                    <a href="<?php echo htmlspecialchars($link['url']); ?>" class="social-link" target="_blank" rel="noopener">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/>
                            <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
                        </svg>
                        <?php echo htmlspecialchars($link['name']); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </footer>
    <?php endif; ?>
    
    <script>
        const translations = <?php echo json_encode($translations); ?>;
        const currentLang = '<?php echo $lang; ?>';
        const t = translations[currentLang];

        function toggleTheme() {
            const html = document.documentElement;
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            html.setAttribute('data-theme', newTheme);
            document.cookie = `theme=${newTheme}; path=/; max-age=31536000`;
            
            updateThemeIcons(newTheme);
            updateThemeButtonText(newTheme);
        }
        
        function updateThemeIcons(theme) {
            const sunIcons = document.querySelectorAll('[id^="sun-icon"]');
            const moonIcons = document.querySelectorAll('[id^="moon-icon"]');
            
            sunIcons.forEach(icon => {
                icon.style.display = theme === 'dark' ? 'none' : 'block';
            });
            moonIcons.forEach(icon => {
                icon.style.display = theme === 'dark' ? 'block' : 'none';
            });
        }
        
        function updateThemeButtonText(theme) {
            const themeLabel = document.querySelector('.theme-toggle-top span');
            if (themeLabel) {
                themeLabel.textContent = theme === 'dark' ? t.theme_dark : t.theme_light;
            }
        }
        
        // Initial theme
        const savedTheme = document.cookie.split('; ').find(row => row.startsWith('theme='));
        const initialTheme = savedTheme ? savedTheme.split('=')[1] : 'dark';
        document.documentElement.setAttribute('data-theme', initialTheme);
        updateThemeIcons(initialTheme);
        updateThemeButtonText(initialTheme);
        
        function showToast(message) {
            const toast = document.createElement('div');
            toast.className = 'toast';
            toast.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
                ${message}
            `;
            document.body.appendChild(toast);
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transition = 'opacity 0.3s ease';
                setTimeout(() => toast.remove(), 300);
            }, 2000);
        }
        
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                showToast(t.copied);
            }).catch(() => {
                showToast(t.copy_error);
            });
        }
        
        function showTab(tabId, btn) {
            const parent = btn.parentElement.parentElement;
            parent.querySelectorAll('.tab-content').forEach(el => el.style.display = 'none');
            parent.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
            
            document.getElementById(tabId).style.display = 'block';
            btn.classList.add('active');
        }
        
        async function testApi(index) {
            const url = document.getElementById('test-url-' + index).value;
            const resultDiv = document.getElementById('test-result-' + index);
            const output = document.getElementById('test-output-' + index);
            const status = document.getElementById('test-status-' + index);
            
            resultDiv.style.display = 'block';
            output.textContent = t.sending;
            status.textContent = '';
            
            try {
                const response = await fetch(url);
                const data = await response.text();
                
                status.textContent = 'Status: ' + response.status;
                status.style.color = response.ok ? 'var(--success)' : 'var(--danger)';
                
                try {
                    const jsonData = JSON.parse(data);
                    output.textContent = JSON.stringify(jsonData, null, 2);
                } catch {
                    output.textContent = data;
                }
            } catch (error) {
                status.textContent = 'Error';
                status.style.color = 'var(--danger)';
                output.textContent = t.connection_error + ': ' + error.message;
            }
        }
        
        function copyAsMarkdown() {
            let markdown = '# ' + document.querySelector('.page-title').textContent.trim() + '\n\n';
            
            const description = document.querySelector('.page-title + p');
            if (description) {
                markdown += description.textContent.trim() + '\n\n';
            }
            
            document.querySelectorAll('.endpoint-card').forEach(card => {
                const method = card.querySelector('.method-badge').textContent.trim();
                const url = card.querySelector('.url-display code').textContent.trim();
                
                markdown += '## ' + method + ' ' + url + '\n\n';
                
                const desc = card.querySelector('.endpoint-header span:last-child');
                if (desc && desc.textContent.trim()) {
                    markdown += desc.textContent.trim() + '\n\n';
                }
                
                const paramsTable = card.querySelector('.params-table');
                if (paramsTable) {
                    markdown += '### ' + t.parameters + '\n\n';
                    const headers = [];
                    paramsTable.querySelectorAll('thead th').forEach(th => headers.push(th.textContent.trim()));
                    markdown += '| ' + headers.join(' | ') + ' |\n';
                    markdown += '|' + headers.map(() => '-----').join('|') + '|\n';
                    
                    paramsTable.querySelectorAll('tbody tr').forEach(row => {
                        const cells = [];
                        row.querySelectorAll('td').forEach(td => cells.push(td.textContent.trim()));
                        markdown += '| ' + cells.join(' | ') + ' |\n';
                    });
                    markdown += '\n';
                }
            });
            
            navigator.clipboard.writeText(markdown).then(() => {
                showToast('Markdown ' + t.copied);
            });
        }
    </script>
</body>
</html>

<?php
// توابع تولید کد نمونه
function generateCodeSample($endpoint, $lang_type) {
    switch ($lang_type) {
        case 'curl':
            return generateCurlCode($endpoint);
        case 'python':
            return generatePythonCode($endpoint);
        case 'php':
            return generatePhpCode($endpoint);
        case 'javascript':
            return generateJavaScriptCode($endpoint);
        default:
            return '';
    }
}

function generateCurlCode($endpoint) {
    $url = $endpoint['url'];
    $method = $endpoint['method'];
    
    $code = "curl -X {$method} \\\n";
    $code .= "  '{$url}'";
    
    if ($method == 'POST' || $method == 'PUT') {
        $code .= " \\\n  -H 'Content-Type: application/json' \\\n";
        $code .= "  -d '{}'";
    }
    
    return $code;
}

function generatePythonCode($endpoint) {
    $url = $endpoint['url'];
    $method = strtolower($endpoint['method']);
    
    $code = "import requests\n\n";
    $code .= "url = '{$url}'\n\n";
    
    if ($method == 'get') {
        $code .= "response = requests.get(url)\n";
    } elseif ($method == 'post') {
        $code .= "headers = {'Content-Type': 'application/json'}\n";
        $code .= "data = {}\n";
        $code .= "response = requests.post(url, json=data, headers=headers)\n";
    } else {
        $code .= "response = requests.{$method}(url)\n";
    }
    
    $code .= "\nprint(response.json())";
    return $code;
}

function generatePhpCode($endpoint) {
    $url = $endpoint['url'];
    $method = $endpoint['method'];
    
    $code = "<?php\n\n";
    $code .= "\$url = '{$url}';\n\n";
    
    if ($method == 'GET') {
        $code .= "\$response = file_get_contents(\$url);\n";
    } else {
        $code .= "\$options = [\n";
        $code .= "    'http' => [\n";
        $code .= "        'method' => '{$method}',\n";
        $code .= "        'header' => 'Content-Type: application/json',\n";
        $code .= "        'content' => json_encode([])\n";
        $code .= "    ]\n";
        $code .= "];\n\n";
        $code .= "\$context = stream_context_create(\$options);\n";
        $code .= "\$response = file_get_contents(\$url, false, \$context);\n";
    }
    
    $code .= "\n\$data = json_decode(\$response, true);\n";
    $code .= "print_r(\$data);";
    
    return $code;
}

function generateJavaScriptCode($endpoint) {
    $url = $endpoint['url'];
    $method = $endpoint['method'];
    
    $code = "fetch('{$url}'";
    
    if ($method != 'GET') {
        $code .= ", {\n";
        $code .= "    method: '{$method}',\n";
        $code .= "    headers: {\n";
        $code .= "        'Content-Type': 'application/json'\n";
        $code .= "    },\n";
        $code .= "    body: JSON.stringify({})\n";
        $code .= "}";
    }
    
    $code .= ")\n";
    $code .= "    .then(response => response.json())\n";
    $code .= "    .then(data => console.log(data))\n";
    $code .= "    .catch(error => console.error('Error:', error));";
    
    return $code;
}
?>
