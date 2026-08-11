<?php
require_once 'config.php';

// اگر قبلاً نصب شده باشد
if ($is_installed) {
    header('Location: index.php');
    exit;
}

// تنظیم زبان
$default_lang = 'fa';
$supported_langs = ['fa', 'en', 'ar', 'es'];

// تشخیص زبان از URL یا cookie
if (isset($_GET['lang']) && in_array($_GET['lang'], $supported_langs)) {
    $lang = $_GET['lang'];
    setcookie('setup_lang', $lang, time() + 3600, '/');
} elseif (isset($_COOKIE['setup_lang']) && in_array($_COOKIE['setup_lang'], $supported_langs)) {
    $lang = $_COOKIE['setup_lang'];
} else {
    $lang = $default_lang;
}

// آرایه ترجمه‌ها
$translations = [
    'fa' => [
        'title' => 'نصب سیستم مستندات API',
        'subtitle' => 'مستندات API خود را مدیریت کنید',
        'step' => 'مرحله',
        'site_name' => 'نام سایت',
        'site_name_placeholder' => 'مثلاً: مستندات API من',
        'site_icon' => 'آیکون سایت (اختیاری)',
        'icon_upload_text' => 'کلیک کنید یا فایل را بکشید',
        'icon_formats' => 'فرمت‌های مجاز: ICO, PNG, JPG, SVG, WebP (حداکثر 2MB)',
        'db_type' => 'نوع دیتابیس',
        'sqlite_desc' => 'SQLite (پیشنهادی - سریع و آسان)',
        'mysql_desc' => 'MySQL (مناسب برای سایت‌های بزرگ)',
        'json_desc' => 'JSON (فایلی - بدون نیاز به دیتابیس)',
        'db_host' => 'هاست MySQL',
        'db_port' => 'پورت',
        'db_name' => 'نام دیتابیس',
        'db_user' => 'نام کاربری',
        'db_pass' => 'رمز عبور',
        'next_step' => 'مرحله بعد ←',
        'username' => 'نام کاربری ادمین',
        'username_placeholder' => 'admin',
        'password' => 'رمز عبور',
        'password_placeholder' => 'حداقل 6 کاراکتر',
        'password_confirm' => 'تکرار رمز عبور',
        'password_confirm_placeholder' => 'تکرار رمز عبور',
        'social_links' => 'شبکه‌های اجتماعی (اختیاری)',
        'social_name_placeholder' => 'نام (مثلاً: تلگرام)',
        'social_url_placeholder' => 'آدرس',
        'add_social' => '+ افزودن شبکه اجتماعی',
        'remove' => 'حذف',
        'install_btn' => '✅ نصب و راه‌اندازی',
        'success_title' => 'نصب با موفقیت انجام شد!',
        'enter_site' => '🎉 ورود به سایت',
        'delete_warning' => '⚠️ فراموش نکنید فایل setup.php را حذف کنید!',
        'error_empty_name' => 'لطفاً نام سایت را وارد کنید.',
        'error_empty_username' => 'لطفاً نام کاربری و رمز عبور را وارد کنید.',
        'error_password_match' => 'رمز عبور و تکرار آن مطابقت ندارند.',
        'error_password_short' => 'رمز عبور باید حداقل 6 کاراکتر باشد.',
        'error_db_connect' => 'خطا در ایجاد دیتابیس',
        'error_file_format' => 'فرمت فایل مجاز نیست.',
        'error_file_size' => 'حجم فایل نباید بیشتر از 2 مگابایت باشد.',
        'error_mysql_fields' => 'لطفاً نام دیتابیس و نام کاربری MySQL را وارد کنید.',
        'language' => 'زبان',
        'save' => 'ذخیره',
        'cancel' => 'انصراف',
        'remove_confirm' => 'حداقل یک فیلد باید وجود داشته باشد.',
        'site_description' => 'توضیحات کوتاه',
        'api_name' => 'نام API',
        'api_url' => 'آدرس API',
    ],
    'en' => [
        'title' => 'API Documentation System Setup',
        'subtitle' => 'Manage your API documentation',
        'step' => 'Step',
        'site_name' => 'Site Name',
        'site_name_placeholder' => 'e.g.: My API Documentation',
        'site_icon' => 'Site Icon (optional)',
        'icon_upload_text' => 'Click or drag file here',
        'icon_formats' => 'Allowed formats: ICO, PNG, JPG, SVG, WebP (max 2MB)',
        'db_type' => 'Database Type',
        'sqlite_desc' => 'SQLite (Recommended - Fast & Easy)',
        'mysql_desc' => 'MySQL (For large websites)',
        'json_desc' => 'JSON (File-based - No database needed)',
        'db_host' => 'MySQL Host',
        'db_port' => 'Port',
        'db_name' => 'Database Name',
        'db_user' => 'Username',
        'db_pass' => 'Password',
        'next_step' => 'Next Step →',
        'username' => 'Admin Username',
        'username_placeholder' => 'admin',
        'password' => 'Password',
        'password_placeholder' => 'At least 6 characters',
        'password_confirm' => 'Confirm Password',
        'password_confirm_placeholder' => 'Confirm password',
        'social_links' => 'Social Links (optional)',
        'social_name_placeholder' => 'Name (e.g.: Telegram)',
        'social_url_placeholder' => 'URL',
        'add_social' => '+ Add Social Link',
        'remove' => 'Remove',
        'install_btn' => '✅ Install & Setup',
        'success_title' => 'Installation Successful!',
        'enter_site' => '🎉 Enter Site',
        'delete_warning' => '⚠️ Don\'t forget to delete setup.php!',
        'error_empty_name' => 'Please enter site name.',
        'error_empty_username' => 'Please enter username and password.',
        'error_password_match' => 'Passwords do not match.',
        'error_password_short' => 'Password must be at least 6 characters.',
        'error_db_connect' => 'Database creation error',
        'error_file_format' => 'File format not allowed.',
        'error_file_size' => 'File size must not exceed 2MB.',
        'error_mysql_fields' => 'Please enter MySQL database name and username.',
        'language' => 'Language',
        'save' => 'Save',
        'cancel' => 'Cancel',
        'remove_confirm' => 'At least one field must exist.',
        'site_description' => 'Short Description',
        'api_name' => 'API Name',
        'api_url' => 'API URL',
    ],
    'ar' => [
        'title' => 'تثبيت نظام توثيق API',
        'subtitle' => 'إدارة توثيق API الخاص بك',
        'step' => 'الخطوة',
        'site_name' => 'اسم الموقع',
        'site_name_placeholder' => 'مثال: توثيق API الخاص بي',
        'site_icon' => 'أيقونة الموقع (اختياري)',
        'icon_upload_text' => 'انقر أو اسحب الملف هنا',
        'icon_formats' => 'الصيغ المسموحة: ICO, PNG, JPG, SVG, WebP (حد أقصى 2MB)',
        'db_type' => 'نوع قاعدة البيانات',
        'sqlite_desc' => 'SQLite (موصى به - سريع وسهل)',
        'mysql_desc' => 'MySQL (للمواقع الكبيرة)',
        'json_desc' => 'JSON (ملف - لا حاجة لقاعدة بيانات)',
        'db_host' => 'مضيف MySQL',
        'db_port' => 'المنفذ',
        'db_name' => 'اسم قاعدة البيانات',
        'db_user' => 'اسم المستخدم',
        'db_pass' => 'كلمة المرور',
        'next_step' => 'الخطوة التالية ←',
        'username' => 'اسم مستخدم المسؤول',
        'username_placeholder' => 'admin',
        'password' => 'كلمة المرور',
        'password_placeholder' => '6 أحرف على الأقل',
        'password_confirm' => 'تأكيد كلمة المرور',
        'password_confirm_placeholder' => 'تأكيد كلمة المرور',
        'social_links' => 'روابط التواصل الاجتماعي (اختياري)',
        'social_name_placeholder' => 'الاسم (مثال: تيليجرام)',
        'social_url_placeholder' => 'الرابط',
        'add_social' => '+ إضافة رابط اجتماعي',
        'remove' => 'حذف',
        'install_btn' => '✅ تثبيت وإعداد',
        'success_title' => 'تم التثبيت بنجاح!',
        'enter_site' => '🎉 دخول الموقع',
        'delete_warning' => '⚠️ لا تنسى حذف ملف setup.php!',
        'error_empty_name' => 'الرجاء إدخال اسم الموقع.',
        'error_empty_username' => 'الرجاء إدخال اسم المستخدم وكلمة المرور.',
        'error_password_match' => 'كلمات المرور غير متطابقة.',
        'error_password_short' => 'يجب أن تكون كلمة المرور 6 أحرف على الأقل.',
        'error_db_connect' => 'خطأ في إنشاء قاعدة البيانات',
        'error_file_format' => 'صيغة الملف غير مسموح بها.',
        'error_file_size' => 'يجب ألا يتجاوز حجم الملف 2 ميجابايت.',
        'error_mysql_fields' => 'الرجاء إدخال اسم قاعدة البيانات واسم مستخدم MySQL.',
        'language' => 'اللغة',
        'save' => 'حفظ',
        'cancel' => 'إلغاء',
        'remove_confirm' => 'يجب وجود حقل واحد على الأقل.',
        'site_description' => 'وصف قصير',
        'api_name' => 'اسم API',
        'api_url' => 'رابط API',
    ],
    'es' => [
        'title' => 'Instalación del Sistema de Documentación API',
        'subtitle' => 'Gestiona la documentación de tu API',
        'step' => 'Paso',
        'site_name' => 'Nombre del Sitio',
        'site_name_placeholder' => 'ej.: Mi Documentación API',
        'site_icon' => 'Icono del Sitio (opcional)',
        'icon_upload_text' => 'Haz clic o arrastra el archivo aquí',
        'icon_formats' => 'Formatos permitidos: ICO, PNG, JPG, SVG, WebP (máx 2MB)',
        'db_type' => 'Tipo de Base de Datos',
        'sqlite_desc' => 'SQLite (Recomendado - Rápido y Fácil)',
        'mysql_desc' => 'MySQL (Para sitios web grandes)',
        'json_desc' => 'JSON (Basado en archivos - Sin base de datos)',
        'db_host' => 'Host MySQL',
        'db_port' => 'Puerto',
        'db_name' => 'Nombre de la Base de Datos',
        'db_user' => 'Usuario',
        'db_pass' => 'Contraseña',
        'next_step' => 'Siguiente Paso →',
        'username' => 'Usuario Administrador',
        'username_placeholder' => 'admin',
        'password' => 'Contraseña',
        'password_placeholder' => 'Al menos 6 caracteres',
        'password_confirm' => 'Confirmar Contraseña',
        'password_confirm_placeholder' => 'Confirmar contraseña',
        'social_links' => 'Redes Sociales (opcional)',
        'social_name_placeholder' => 'Nombre (ej.: Telegram)',
        'social_url_placeholder' => 'URL',
        'add_social' => '+ Agregar Red Social',
        'remove' => 'Eliminar',
        'install_btn' => '✅ Instalar y Configurar',
        'success_title' => '¡Instalación Exitosa!',
        'enter_site' => '🎉 Entrar al Sitio',
        'delete_warning' => '⚠️ ¡No olvides eliminar setup.php!',
        'error_empty_name' => 'Por favor ingrese el nombre del sitio.',
        'error_empty_username' => 'Por favor ingrese usuario y contraseña.',
        'error_password_match' => 'Las contraseñas no coinciden.',
        'error_password_short' => 'La contraseña debe tener al menos 6 caracteres.',
        'error_db_connect' => 'Error al crear la base de datos',
        'error_file_format' => 'Formato de archivo no permitido.',
        'error_file_size' => 'El tamaño del archivo no debe exceder 2MB.',
        'error_mysql_fields' => 'Por favor ingrese el nombre de la base de datos y usuario MySQL.',
        'language' => 'Idioma',
        'save' => 'Guardar',
        'cancel' => 'Cancelar',
        'remove_confirm' => 'Debe existir al menos un campo.',
        'site_description' => 'Descripción Corta',
        'api_name' => 'Nombre API',
        'api_url' => 'URL API',
    ]
];

// تابع ترجمه
function __($key) {
    global $translations, $lang;
    return $translations[$lang][$key] ?? $translations['en'][$key] ?? $key;
}

// جهت متن بر اساس زبان
$rtl_languages = ['fa', 'ar'];
$is_rtl = in_array($lang, $rtl_languages);
$direction = $is_rtl ? 'rtl' : 'ltr';

$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;
$error = '';
$success = '';

// پردازش آپلود آیکون
function handleIconUpload() {
    global $lang, $translations;
    
    if (isset($_FILES['site_icon']) && $_FILES['site_icon']['error'] == 0) {
        $allowed = ['ico', 'png', 'jpg', 'jpeg', 'svg', 'webp'];
        $filename = $_FILES['site_icon']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (!in_array($ext, $allowed)) {
            return ['error' => $translations[$lang]['error_file_format'] . ' ' . implode(', ', $allowed)];
        }
        
        if ($_FILES['site_icon']['size'] > 2 * 1024 * 1024) {
            return ['error' => $translations[$lang]['error_file_size']];
        }
        
        $upload_dir = DATA_PATH . '/uploads';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        $new_filename = 'favicon.' . $ext;
        $upload_path = $upload_dir . '/' . $new_filename;
        
        if (move_uploaded_file($_FILES['site_icon']['tmp_name'], $upload_path)) {
            return ['success' => true, 'path' => 'data/uploads/' . $new_filename];
        }
        
        return ['error' => $translations[$lang]['error_db_connect']];
    }
    return ['success' => true, 'path' => ''];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($step == 1) {
        $site_name = trim($_POST['site_name'] ?? '');
        $db_type = $_POST['db_type'] ?? 'sqlite';
        
        if (empty($site_name)) {
            $error = __("error_empty_name");
        } else {
            $_SESSION['setup'] = [
                'site_name' => $site_name,
                'db_type' => $db_type
            ];
            
            $icon_result = handleIconUpload();
            if (isset($icon_result['error'])) {
                $error = $icon_result['error'];
            } else {
                $_SESSION['setup']['site_icon'] = $icon_result['path'];
                
                if ($db_type == 'sqlite') {
                    $random_name = generateRandomString(16);
                    $_SESSION['setup']['db_file'] = $random_name;
                    $_SESSION['setup']['db_name'] = $random_name . '.sqlite';
                } elseif ($db_type == 'json') {
                    $random_name = generateRandomString(16);
                    $_SESSION['setup']['db_file'] = $random_name;
                    $_SESSION['setup']['db_name'] = $random_name . '.json';
                } else {
                    $_SESSION['setup']['db_host'] = $_POST['db_host'] ?? 'localhost';
                    $_SESSION['setup']['db_name'] = $_POST['db_name'] ?? '';
                    $_SESSION['setup']['db_user'] = $_POST['db_user'] ?? '';
                    $_SESSION['setup']['db_pass'] = $_POST['db_pass'] ?? '';
                    $_SESSION['setup']['db_port'] = $_POST['db_port'] ?? '3306';
                    
                    if (empty($_SESSION['setup']['db_name']) || empty($_SESSION['setup']['db_user'])) {
                        $error = __("error_mysql_fields");
                    }
                }
                
                if (empty($error)) {
                    header('Location: setup.php?step=2&lang=' . $lang);
                    exit;
                }
            }
        }
    } elseif ($step == 2) {
        if (!isset($_SESSION['setup']) || !isset($_SESSION['setup']['site_name'])) {
            header('Location: setup.php?step=1&lang=' . $lang);
            exit;
        }
        
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $password_confirm = $_POST['password_confirm'] ?? '';
        
        if (empty($username) || empty($password)) {
            $error = __("error_empty_username");
        } elseif ($password != $password_confirm) {
            $error = __("error_password_match");
        } elseif (strlen($password) < 6) {
            $error = __("error_password_short");
        } else {
            $_SESSION['setup']['username'] = $username;
            $_SESSION['setup']['password'] = password_hash($password, PASSWORD_DEFAULT);
            
            $social_links = [];
            if (isset($_POST['social_name']) && isset($_POST['social_url'])) {
                foreach ($_POST['social_name'] as $key => $name) {
                    $name = trim($name);
                    $url = trim($_POST['social_url'][$key] ?? '');
                    if (!empty($name) && !empty($url)) {
                        $social_links[] = ['name' => $name, 'url' => $url];
                    }
                }
            }
            $_SESSION['setup']['social_links'] = $social_links;
            
            $db_type = $_SESSION['setup']['db_type'];
            
            try {
                if ($db_type == 'sqlite') {
                    $db_file = DATA_PATH . '/' . $_SESSION['setup']['db_name'];
                    $pdo = new PDO("sqlite:$db_file");
                    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    createTablesForSQLite($pdo);
                } elseif ($db_type == 'json') {
                    $json_file = DATA_PATH . '/' . $_SESSION['setup']['db_name'];
                    $initial_data = [
                        'settings' => [],
                        'apis' => [],
                        'endpoints' => [],
                        'parameters' => [],
                        'notes' => [],
                        'social_links' => []
                    ];
                    file_put_contents($json_file, json_encode($initial_data, JSON_PRETTY_PRINT));
                    $pdo = null;
                } else {
                    $dsn = "mysql:host={$_SESSION['setup']['db_host']};port={$_SESSION['setup']['db_port']};dbname={$_SESSION['setup']['db_name']};charset=utf8mb4";
                    $pdo = new PDO($dsn, $_SESSION['setup']['db_user'], $_SESSION['setup']['db_pass']);
                    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    createTablesForMySQL($pdo);
                }
                
                $config = [
                    'type' => $db_type,
                    'installed' => true,
                    'site_name' => $_SESSION['setup']['site_name'],
                    'site_icon' => $_SESSION['setup']['site_icon'] ?? '',
                ];
                
                if ($db_type == 'sqlite') {
                    $config['file'] = $_SESSION['setup']['db_name'];
                } elseif ($db_type == 'json') {
                    $config['file'] = $_SESSION['setup']['db_name'];
                } else {
                    $config['host'] = $_SESSION['setup']['db_host'];
                    $config['dbname'] = $_SESSION['setup']['db_name'];
                    $config['username'] = $_SESSION['setup']['db_user'];
                    $config['password'] = $_SESSION['setup']['db_pass'];
                    $config['port'] = $_SESSION['setup']['db_port'];
                }
                
                file_put_contents(DATA_PATH . '/db_config.json', json_encode($config, JSON_PRETTY_PRINT));
                
                if ($db_type == 'json') {
                    $json_data = json_decode(file_get_contents($json_file), true);
                    $json_data['settings'] = [
                        'site_name' => $_SESSION['setup']['site_name'],
                        'site_icon' => $_SESSION['setup']['site_icon'] ?? '',
                        'username' => $username,
                        'password' => $_SESSION['setup']['password'],
                        'db_type' => $db_type,
                        'installed' => '1',
                        'install_date' => date('Y-m-d H:i:s')
                    ];
                    
                    if (!empty($social_links)) {
                        $json_data['social_links'] = $social_links;
                    }
                    
                    file_put_contents($json_file, json_encode($json_data, JSON_PRETTY_PRINT));
                } else {
                    $settings = [
                        'site_name' => $_SESSION['setup']['site_name'],
                        'site_icon' => $_SESSION['setup']['site_icon'] ?? '',
                        'username' => $username,
                        'password' => $_SESSION['setup']['password'],
                        'db_type' => $db_type,
                        'installed' => '1',
                        'install_date' => date('Y-m-d H:i:s')
                    ];
                    
                    $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)");
                    foreach ($settings as $key => $value) {
                        $stmt->execute([$key, $value]);
                    }
                    
                    if (!empty($social_links)) {
                        $stmt = $pdo->prepare("INSERT INTO social_links (name, url) VALUES (?, ?)");
                        foreach ($social_links as $link) {
                            $stmt->execute([$link['name'], $link['url']]);
                        }
                    }
                }
                
                $success = __("success_title");
                $step = 3;
                unset($_SESSION['setup']);
                
            } catch (Exception $e) {
                $error = __("error_db_connect") . ': ' . $e->getMessage();
            }
        }
    }
}

function createTablesForSQLite($pdo) {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS settings (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            setting_key TEXT UNIQUE NOT NULL,
            setting_value TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");
    
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS apis (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            slug TEXT UNIQUE NOT NULL,
            description TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");
    
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS endpoints (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            api_id INTEGER NOT NULL,
            url TEXT NOT NULL,
            method TEXT DEFAULT 'GET',
            description TEXT,
            sample_response TEXT,
            sort_order INTEGER DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (api_id) REFERENCES apis(id) ON DELETE CASCADE
        )
    ");
    
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS parameters (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            endpoint_id INTEGER NOT NULL,
            param_name TEXT NOT NULL,
            param_type TEXT DEFAULT 'query',
            description TEXT,
            required INTEGER DEFAULT 0,
            example TEXT,
            sort_order INTEGER DEFAULT 0,
            FOREIGN KEY (endpoint_id) REFERENCES endpoints(id) ON DELETE CASCADE
        )
    ");
    
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS notes (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            endpoint_id INTEGER NOT NULL,
            note_type TEXT DEFAULT 'info',
            content TEXT,
            sort_order INTEGER DEFAULT 0,
            FOREIGN KEY (endpoint_id) REFERENCES endpoints(id) ON DELETE CASCADE
        )
    ");
    
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS social_links (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            url TEXT NOT NULL,
            icon TEXT,
            sort_order INTEGER DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");
}

function createTablesForMySQL($pdo) {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS settings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            setting_key VARCHAR(255) UNIQUE NOT NULL,
            setting_value TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS apis (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            slug VARCHAR(255) UNIQUE NOT NULL,
            description TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS endpoints (
            id INT AUTO_INCREMENT PRIMARY KEY,
            api_id INT NOT NULL,
            url TEXT NOT NULL,
            method VARCHAR(10) DEFAULT 'GET',
            description TEXT,
            sample_response TEXT,
            sort_order INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (api_id) REFERENCES apis(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS parameters (
            id INT AUTO_INCREMENT PRIMARY KEY,
            endpoint_id INT NOT NULL,
            param_name VARCHAR(255) NOT NULL,
            param_type VARCHAR(50) DEFAULT 'query',
            description TEXT,
            required TINYINT DEFAULT 0,
            example TEXT,
            sort_order INT DEFAULT 0,
            FOREIGN KEY (endpoint_id) REFERENCES endpoints(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS notes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            endpoint_id INT NOT NULL,
            note_type VARCHAR(50) DEFAULT 'info',
            content TEXT,
            sort_order INT DEFAULT 0,
            FOREIGN KEY (endpoint_id) REFERENCES endpoints(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS social_links (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            url TEXT NOT NULL,
            icon VARCHAR(255),
            sort_order INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $direction; ?>" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __("title"); ?></title>
    <style>
        :root {
            --bg-primary: #1a1a2e;
            --bg-secondary: #16213e;
            --text-primary: #e0e0e0;
            --text-secondary: #a0a0a0;
            --accent: #4ecdc4;
            --accent-hover: #45b7aa;
            --danger: #ff6b6b;
            --success: #51cf66;
            --warning: #ffd43b;
            --border: #2a2a4a;
            --card-bg: #1e1e3a;
            --input-bg: #2a2a4a;
            --input-border: #3a3a5a;
            --input-focus: #4ecdc4;
        }

        [data-theme="light"] {
            --bg-primary: #f8f9fa;
            --bg-secondary: #ffffff;
            --text-primary: #2c3e50;
            --text-secondary: #6c757d;
            --accent: #0d6efd;
            --accent-hover: #0b5ed7;
            --danger: #dc3545;
            --success: #198754;
            --warning: #ffc107;
            --border: #dee2e6;
            --card-bg: #ffffff;
            --input-bg: #ffffff;
            --input-border: #ced4da;
            --input-focus: #86b7fe;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 650px;
            padding: 20px;
        }

        .setup-card {
            background: var(--card-bg);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            border: 1px solid var(--border);
        }

        h1 {
            color: var(--accent);
            text-align: center;
            margin-bottom: 10px;
            font-size: 28px;
        }

        .subtitle {
            text-align: center;
            color: var(--text-secondary);
            margin-bottom: 20px;
        }

        .language-selector {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .lang-btn {
            padding: 8px 16px;
            border: 2px solid var(--border);
            background: var(--card-bg);
            color: var(--text-primary);
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .lang-btn:hover {
            border-color: var(--accent);
        }

        .lang-btn.active {
            background: var(--accent);
            color: #000;
            border-color: var(--accent);
            font-weight: bold;
        }

        .steps {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
            gap: 10px;
        }

        .step {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            background: var(--input-bg);
            border: 2px solid var(--border);
            color: var(--text-secondary);
        }

        .step.active {
            background: var(--accent);
            border-color: var(--accent);
            color: #000;
        }

        .step.completed {
            background: var(--success);
            border-color: var(--success);
            color: #000;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-primary);
            font-weight: 500;
        }

        input[type="text"],
        input[type="password"],
        input[type="url"],
        input[type="number"],
        select {
            width: 100%;
            padding: 12px;
            border: 2px solid var(--input-border);
            border-radius: 8px;
            background: var(--input-bg);
            color: var(--text-primary);
            font-size: 16px;
            transition: all 0.3s;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: var(--input-focus);
            box-shadow: 0 0 0 3px rgba(78, 205, 196, 0.1);
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-primary {
            background: var(--accent);
            color: #000;
            width: 100%;
        }

        .btn-primary:hover {
            background: var(--accent-hover);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .alert {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .alert-danger {
            background: rgba(220, 53, 69, 0.1);
            border: 1px solid var(--danger);
            color: var(--danger);
        }

        .alert-success {
            background: rgba(25, 135, 84, 0.1);
            border: 1px solid var(--success);
            color: var(--success);
        }

        .social-link-item {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
            align-items: center;
        }

        .social-link-item input {
            flex: 1;
        }

        .add-btn {
            background: var(--accent);
            color: #000;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }

        .remove-btn {
            background: var(--danger);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            white-space: nowrap;
        }

        .file-upload {
            border: 2px dashed var(--input-border);
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .file-upload:hover {
            border-color: var(--accent);
        }

        .file-upload input[type="file"] {
            display: none;
        }

        .file-upload-label {
            cursor: pointer;
            color: var(--text-secondary);
        }

        .preview-icon {
            max-width: 64px;
            max-height: 64px;
            margin-top: 10px;
        }

        #mysql-fields {
            display: none;
        }

        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            .setup-card {
                padding: 20px;
            }
            
            .social-link-item {
                flex-direction: column;
            }
            
            .remove-btn {
                width: 100%;
            }
            
            .language-selector {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="setup-card">
            <h1>🚀 <?php echo __("title"); ?></h1>
            <p class="subtitle"><?php echo __("subtitle"); ?></p>
            
            <div class="language-selector">
                <span style="color: var(--text-secondary); margin-<?php echo $is_rtl ? 'left' : 'right'; ?>: 10px;"><?php echo __("language"); ?>:</span>
                <a href="?step=<?php echo $step; ?>&lang=fa" class="lang-btn <?php echo $lang == 'fa' ? 'active' : ''; ?>">
                    🇮🇷 فارسی
                </a>
                <a href="?step=<?php echo $step; ?>&lang=en" class="lang-btn <?php echo $lang == 'en' ? 'active' : ''; ?>">
                    🇺🇸 English
                </a>
                <a href="?step=<?php echo $step; ?>&lang=ar" class="lang-btn <?php echo $lang == 'ar' ? 'active' : ''; ?>">
                    🇸🇦 العربية
                </a>
                <a href="?step=<?php echo $step; ?>&lang=es" class="lang-btn <?php echo $lang == 'es' ? 'active' : ''; ?>">
                    🇪🇸 Español
                </a>
            </div>
            
            <div class="steps">
                <div class="step <?php echo $step == 1 ? 'active' : ($step > 1 ? 'completed' : ''); ?>">1</div>
                <div class="step <?php echo $step == 2 ? 'active' : ($step > 2 ? 'completed' : ''); ?>">2</div>
                <div class="step <?php echo $step == 3 ? 'active' : ''; ?>">3</div>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
                <div style="text-align: center; margin-top: 20px;">
                    <a href="index.php" class="btn btn-primary" style="display: inline-block; text-align: center; text-decoration: none; width: auto; padding: 15px 40px;">
                        <?php echo __("enter_site"); ?>
                    </a>
                    <p style="margin-top: 15px; color: var(--danger); font-weight: bold;">
                        <?php echo __("delete_warning"); ?>
                    </p>
                </div>
            <?php endif; ?>
            
            <?php if ($step == 1 && !$success): ?>
                <form method="POST" enctype="multipart/form-data" id="setup-form">
                    <div class="form-group">
                        <label>📝 <?php echo __("site_name"); ?>:</label>
                        <input type="text" name="site_name" required placeholder="<?php echo __("site_name_placeholder"); ?>" value="<?php echo htmlspecialchars($_SESSION['setup']['site_name'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>🖼️ <?php echo __("site_icon"); ?>:</label>
                        <div class="file-upload" onclick="document.getElementById('icon-upload').click()">
                            <input type="file" id="icon-upload" name="site_icon" accept=".ico,.png,.jpg,.jpeg,.svg,.webp" onchange="previewIcon(this)">
                            <div class="file-upload-label">
                                <p>📁 <?php echo __("icon_upload_text"); ?></p>
                                <small><?php echo __("icon_formats"); ?></small>
                            </div>
                            <img id="icon-preview" class="preview-icon" style="display: none;">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>💾 <?php echo __("db_type"); ?>:</label>
                        <select name="db_type" id="db-type" required onchange="toggleDbFields()">
                            <option value="sqlite" <?php echo ($_SESSION['setup']['db_type'] ?? '') == 'sqlite' ? 'selected' : ''; ?>><?php echo __("sqlite_desc"); ?></option>
                            <option value="mysql" <?php echo ($_SESSION['setup']['db_type'] ?? '') == 'mysql' ? 'selected' : ''; ?>><?php echo __("mysql_desc"); ?></option>
                            <option value="json" <?php echo ($_SESSION['setup']['db_type'] ?? '') == 'json' ? 'selected' : ''; ?>><?php echo __("json_desc"); ?></option>
                        </select>
                    </div>
                    
                    <div id="mysql-fields" style="<?php echo ($_SESSION['setup']['db_type'] ?? '') == 'mysql' ? 'display:block;' : 'display:none;'; ?>">
                        <div class="form-group">
                            <label>🖥️ <?php echo __("db_host"); ?>:</label>
                            <input type="text" name="db_host" placeholder="localhost" value="<?php echo htmlspecialchars($_SESSION['setup']['db_host'] ?? 'localhost'); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>🔌 <?php echo __("db_port"); ?>:</label>
                            <input type="number" name="db_port" placeholder="3306" value="<?php echo htmlspecialchars($_SESSION['setup']['db_port'] ?? '3306'); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>📁 <?php echo __("db_name"); ?>:</label>
                            <input type="text" name="db_name" placeholder="my_database" value="<?php echo htmlspecialchars($_SESSION['setup']['db_name'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>👤 <?php echo __("db_user"); ?>:</label>
                            <input type="text" name="db_user" placeholder="root" value="<?php echo htmlspecialchars($_SESSION['setup']['db_user'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>🔒 <?php echo __("db_pass"); ?>:</label>
                            <input type="password" name="db_pass" placeholder="<?php echo __("db_pass"); ?>">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary"><?php echo __("next_step"); ?></button>
                </form>
            <?php endif; ?>
            
            <?php if ($step == 2 && !$success): ?>
                <form method="POST">
                    <div class="form-group">
                        <label>👤 <?php echo __("username"); ?>:</label>
                        <input type="text" name="username" required placeholder="<?php echo __("username_placeholder"); ?>" value="<?php echo htmlspecialchars($_SESSION['setup']['username'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>🔒 <?php echo __("password"); ?>:</label>
                        <input type="password" name="password" required placeholder="<?php echo __("password_placeholder"); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>🔒 <?php echo __("password_confirm"); ?>:</label>
                        <input type="password" name="password_confirm" required placeholder="<?php echo __("password_confirm_placeholder"); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>🔗 <?php echo __("social_links"); ?>:</label>
                        <div id="social-links">
                            <div class="social-link-item">
                                <input type="text" name="social_name[]" placeholder="<?php echo __("social_name_placeholder"); ?>">
                                <input type="url" name="social_url[]" placeholder="<?php echo __("social_url_placeholder"); ?>">
                                <button type="button" class="remove-btn" onclick="removeSocialLink(this)">🗑️ <?php echo __("remove"); ?></button>
                            </div>
                        </div>
                        <button type="button" class="add-btn" onclick="addSocialLink()"><?php echo __("add_social"); ?></button>
                    </div>
                    
                    <button type="submit" class="btn btn-primary"><?php echo __("install_btn"); ?></button>
                </form>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        function toggleDbFields() {
            const dbType = document.getElementById('db-type').value;
            const mysqlFields = document.getElementById('mysql-fields');
            
            if (dbType === 'mysql') {
                mysqlFields.style.display = 'block';
            } else {
                mysqlFields.style.display = 'none';
            }
        }
        
        function previewIcon(input) {
            const preview = document.getElementById('icon-preview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        function addSocialLink() {
            const container = document.getElementById('social-links');
            const newLink = document.createElement('div');
            newLink.className = 'social-link-item';
            newLink.innerHTML = `
                <input type="text" name="social_name[]" placeholder="<?php echo __("social_name_placeholder"); ?>">
                <input type="url" name="social_url[]" placeholder="<?php echo __("social_url_placeholder"); ?>">
                <button type="button" class="remove-btn" onclick="removeSocialLink(this)">🗑️ <?php echo __("remove"); ?></button>
            `;
            container.appendChild(newLink);
        }
        
        function removeSocialLink(button) {
            const items = document.querySelectorAll('.social-link-item');
            if (items.length > 1) {
                button.parentElement.remove();
            } else {
                alert('<?php echo __("remove_confirm"); ?>');
            }
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            toggleDbFields();
        });
    </script>
</body>
</html>
