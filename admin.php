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

// تنظیم زبان
$default_lang = 'fa';
$supported_langs = ['fa', 'en', 'ar', 'es'];

// تشخیص زبان از URL یا cookie
if (isset($_GET['lang']) && in_array($_GET['lang'], $supported_langs)) {
    $lang = $_GET['lang'];
    setcookie('admin_lang', $lang, time() + (86400 * 30), '/');
} elseif (isset($_COOKIE['admin_lang']) && in_array($_COOKIE['admin_lang'], $supported_langs)) {
    $lang = $_COOKIE['admin_lang'];
} else {
    $lang = $default_lang;
}

// آرایه ترجمه‌ها
$translations = [
    'fa' => [
        'login_title' => 'ورود به پنل مدیریت',
        'username' => 'نام کاربری',
        'password' => 'رمز عبور',
        'login_btn' => 'ورود',
        'login_error' => 'نام کاربری یا رمز عبور اشتباه است.',
        'dashboard' => 'داشبورد',
        'view_site' => 'مشاهده سایت',
        'logout' => 'خروج',
        'delete_setup_warning' => 'هشدار امنیتی: فایل setup.php را حذف کنید!',
        'click_to_delete' => 'برای حذف کلیک کنید',
        'your_apis' => 'API های شما',
        'add_new_api' => 'افزودن API جدید',
        'edit' => 'ویرایش',
        'delete' => 'حذف',
        'save' => 'ذخیره',
        'cancel' => 'انصراف',
        'back' => 'بازگشت',
        'no_api_yet' => 'هنوز هیچ API اضافه نشده است.',
        'add_api_title' => 'افزودن API جدید',
        'edit_api_title' => 'ویرایش API',
        'api_name' => 'نام API',
        'api_name_placeholder' => 'مثلاً: API جستجوی آهنگ',
        'api_description' => 'توضیحات کوتاه',
        'api_description_placeholder' => 'توضیح کوتاهی درباره این API بنویسید...',
        'save_api' => 'ذخیره API',
        'update_api' => 'بروزرسانی API',
        'api_not_found' => 'API مورد نظر یافت نشد.',
        'api_added' => 'API با موفقیت اضافه شد.',
        'api_updated' => 'API با موفقیت ویرایش شد.',
        'api_deleted' => 'API با موفقیت حذف شد.',
        'api_name_duplicate' => 'خطا: نام API تکراری است.',
        'confirm_delete_api' => 'آیا از حذف این API اطمینان دارید؟',
        'add_endpoint' => 'افزودن Endpoint جدید',
        'edit_endpoint' => 'ویرایش Endpoint',
        'existing_endpoints' => 'Endpoint های موجود:',
        'no_endpoint_yet' => 'هنوز هیچ Endpoint اضافه نشده است.',
        'endpoint_url' => 'آدرس URL',
        'endpoint_url_placeholder' => 'https://example.com/api/endpoint',
        'endpoint_method' => 'متد',
        'endpoint_description' => 'توضیحات',
        'endpoint_description_placeholder' => 'توضیحات مربوط به این endpoint...',
        'sample_response' => 'نمونه خروجی (Response)',
        'sample_response_placeholder' => '{"status": "success", "data": {...}}',
        'param_count' => 'تعداد پارامترها',
        'params_title' => 'پارامتر',
        'param_name' => 'نام پارامتر',
        'param_name_placeholder' => 'مثلاً: q',
        'param_desc' => 'توضیحات',
        'param_desc_placeholder' => 'توضیح پارامتر...',
        'param_example' => 'نمونه',
        'param_example_placeholder' => 'مقدار نمونه...',
        'param_required' => 'اجباری',
        'notes_title' => 'نکات',
        'note_type' => 'نوع نکته',
        'note_info' => 'اطلاعات',
        'note_warning' => 'هشدار',
        'note_tip' => 'نکته',
        'note_content_placeholder' => 'متن نکته...',
        'add_note' => 'افزودن نکته',
        'remove_note' => 'حذف',
        'save_endpoint' => 'ذخیره Endpoint',
        'update_endpoint' => 'بروزرسانی Endpoint',
        'endpoint_added' => 'Endpoint با موفقیت اضافه شد.',
        'endpoint_updated' => 'Endpoint با موفقیت ویرایش شد.',
        'endpoint_deleted' => 'Endpoint با موفقیت حذف شد.',
        'confirm_delete_endpoint' => 'آیا از حذف این Endpoint اطمینان دارید؟',
        'endpoint_not_found' => 'Endpoint مورد نظر یافت نشد.',
        'language' => 'زبان',
        'save_changes' => 'ذخیره تغییرات',
    ],
    'en' => [
        'login_title' => 'Admin Panel Login',
        'username' => 'Username',
        'password' => 'Password',
        'login_btn' => 'Login',
        'login_error' => 'Invalid username or password.',
        'dashboard' => 'Dashboard',
        'view_site' => 'View Site',
        'logout' => 'Logout',
        'delete_setup_warning' => 'Security Warning: Delete setup.php file!',
        'click_to_delete' => 'Click to delete',
        'your_apis' => 'Your APIs',
        'add_new_api' => 'Add New API',
        'edit' => 'Edit',
        'delete' => 'Delete',
        'save' => 'Save',
        'cancel' => 'Cancel',
        'back' => 'Back',
        'no_api_yet' => 'No APIs added yet.',
        'add_api_title' => 'Add New API',
        'edit_api_title' => 'Edit API',
        'api_name' => 'API Name',
        'api_name_placeholder' => 'e.g.: Song Search API',
        'api_description' => 'Short Description',
        'api_description_placeholder' => 'Write a short description about this API...',
        'save_api' => 'Save API',
        'update_api' => 'Update API',
        'api_not_found' => 'API not found.',
        'api_added' => 'API added successfully.',
        'api_updated' => 'API updated successfully.',
        'api_deleted' => 'API deleted successfully.',
        'api_name_duplicate' => 'Error: API name already exists.',
        'confirm_delete_api' => 'Are you sure you want to delete this API?',
        'add_endpoint' => 'Add New Endpoint',
        'edit_endpoint' => 'Edit Endpoint',
        'existing_endpoints' => 'Existing Endpoints:',
        'no_endpoint_yet' => 'No endpoints added yet.',
        'endpoint_url' => 'URL Address',
        'endpoint_url_placeholder' => 'https://example.com/api/endpoint',
        'endpoint_method' => 'Method',
        'endpoint_description' => 'Description',
        'endpoint_description_placeholder' => 'Description about this endpoint...',
        'sample_response' => 'Sample Response',
        'sample_response_placeholder' => '{"status": "success", "data": {...}}',
        'param_count' => 'Number of Parameters',
        'params_title' => 'Parameter',
        'param_name' => 'Parameter Name',
        'param_name_placeholder' => 'e.g.: q',
        'param_desc' => 'Description',
        'param_desc_placeholder' => 'Parameter description...',
        'param_example' => 'Example',
        'param_example_placeholder' => 'Sample value...',
        'param_required' => 'Required',
        'notes_title' => 'Notes',
        'note_type' => 'Note Type',
        'note_info' => 'Information',
        'note_warning' => 'Warning',
        'note_tip' => 'Tip',
        'note_content_placeholder' => 'Note text...',
        'add_note' => 'Add Note',
        'remove_note' => 'Remove',
        'save_endpoint' => 'Save Endpoint',
        'update_endpoint' => 'Update Endpoint',
        'endpoint_added' => 'Endpoint added successfully.',
        'endpoint_updated' => 'Endpoint updated successfully.',
        'endpoint_deleted' => 'Endpoint deleted successfully.',
        'confirm_delete_endpoint' => 'Are you sure you want to delete this Endpoint?',
        'endpoint_not_found' => 'Endpoint not found.',
        'language' => 'Language',
        'save_changes' => 'Save Changes',
    ],
    'ar' => [
        'login_title' => 'تسجيل الدخول للوحة التحكم',
        'username' => 'اسم المستخدم',
        'password' => 'كلمة المرور',
        'login_btn' => 'دخول',
        'login_error' => 'اسم المستخدم أو كلمة المرور غير صحيحة.',
        'dashboard' => 'لوحة التحكم',
        'view_site' => 'مشاهدة الموقع',
        'logout' => 'خروج',
        'delete_setup_warning' => 'تحذير أمني: احذف ملف setup.php!',
        'click_to_delete' => 'انقر للحذف',
        'your_apis' => 'واجهات API الخاصة بك',
        'add_new_api' => 'إضافة API جديد',
        'edit' => 'تعديل',
        'delete' => 'حذف',
        'save' => 'حفظ',
        'cancel' => 'إلغاء',
        'back' => 'رجوع',
        'no_api_yet' => 'لم تتم إضافة أي API بعد.',
        'add_api_title' => 'إضافة API جديد',
        'edit_api_title' => 'تعديل API',
        'api_name' => 'اسم API',
        'api_name_placeholder' => 'مثال: API البحث عن الأغاني',
        'api_description' => 'وصف قصير',
        'api_description_placeholder' => 'اكتب وصفاً قصيراً عن API هذا...',
        'save_api' => 'حفظ API',
        'update_api' => 'تحديث API',
        'api_not_found' => 'API غير موجود.',
        'api_added' => 'تمت إضافة API بنجاح.',
        'api_updated' => 'تم تحديث API بنجاح.',
        'api_deleted' => 'تم حذف API بنجاح.',
        'api_name_duplicate' => 'خطأ: اسم API موجود مسبقاً.',
        'confirm_delete_api' => 'هل أنت متأكد من حذف API هذا؟',
        'add_endpoint' => 'إضافة Endpoint جديد',
        'edit_endpoint' => 'تعديل Endpoint',
        'existing_endpoints' => 'Endpoints الموجودة:',
        'no_endpoint_yet' => 'لم تتم إضافة أي Endpoint بعد.',
        'endpoint_url' => 'رابط URL',
        'endpoint_url_placeholder' => 'https://example.com/api/endpoint',
        'endpoint_method' => 'الطريقة',
        'endpoint_description' => 'الوصف',
        'endpoint_description_placeholder' => 'وصف حول هذا endpoint...',
        'sample_response' => 'نموذج الاستجابة',
        'sample_response_placeholder' => '{"status": "success", "data": {...}}',
        'param_count' => 'عدد المعاملات',
        'params_title' => 'معامل',
        'param_name' => 'اسم المعامل',
        'param_name_placeholder' => 'مثال: q',
        'param_desc' => 'الوصف',
        'param_desc_placeholder' => 'وصف المعامل...',
        'param_example' => 'مثال',
        'param_example_placeholder' => 'قيمة نموذجية...',
        'param_required' => 'إجباري',
        'notes_title' => 'ملاحظات',
        'note_type' => 'نوع الملاحظة',
        'note_info' => 'معلومات',
        'note_warning' => 'تحذير',
        'note_tip' => 'نصيحة',
        'note_content_placeholder' => 'نص الملاحظة...',
        'add_note' => 'إضافة ملاحظة',
        'remove_note' => 'حذف',
        'save_endpoint' => 'حفظ Endpoint',
        'update_endpoint' => 'تحديث Endpoint',
        'endpoint_added' => 'تمت إضافة Endpoint بنجاح.',
        'endpoint_updated' => 'تم تحديث Endpoint بنجاح.',
        'endpoint_deleted' => 'تم حذف Endpoint بنجاح.',
        'confirm_delete_endpoint' => 'هل أنت متأكد من حذف Endpoint هذا؟',
        'endpoint_not_found' => 'Endpoint غير موجود.',
        'language' => 'اللغة',
        'save_changes' => 'حفظ التغييرات',
    ],
    'es' => [
        'login_title' => 'Iniciar Sesión - Panel de Administración',
        'username' => 'Usuario',
        'password' => 'Contraseña',
        'login_btn' => 'Iniciar Sesión',
        'login_error' => 'Usuario o contraseña incorrectos.',
        'dashboard' => 'Panel',
        'view_site' => 'Ver Sitio',
        'logout' => 'Cerrar Sesión',
        'delete_setup_warning' => '¡Advertencia de Seguridad: Elimina el archivo setup.php!',
        'click_to_delete' => 'Haz clic para eliminar',
        'your_apis' => 'Tus APIs',
        'add_new_api' => 'Agregar Nueva API',
        'edit' => 'Editar',
        'delete' => 'Eliminar',
        'save' => 'Guardar',
        'cancel' => 'Cancelar',
        'back' => 'Volver',
        'no_api_yet' => 'No se han agregado APIs todavía.',
        'add_api_title' => 'Agregar Nueva API',
        'edit_api_title' => 'Editar API',
        'api_name' => 'Nombre de la API',
        'api_name_placeholder' => 'ej.: API de Búsqueda de Canciones',
        'api_description' => 'Descripción Corta',
        'api_description_placeholder' => 'Escribe una descripción corta sobre esta API...',
        'save_api' => 'Guardar API',
        'update_api' => 'Actualizar API',
        'api_not_found' => 'API no encontrada.',
        'api_added' => 'API agregada exitosamente.',
        'api_updated' => 'API actualizada exitosamente.',
        'api_deleted' => 'API eliminada exitosamente.',
        'api_name_duplicate' => 'Error: El nombre de la API ya existe.',
        'confirm_delete_api' => '¿Estás seguro de que deseas eliminar esta API?',
        'add_endpoint' => 'Agregar Nuevo Endpoint',
        'edit_endpoint' => 'Editar Endpoint',
        'existing_endpoints' => 'Endpoints Existentes:',
        'no_endpoint_yet' => 'No se han agregado endpoints todavía.',
        'endpoint_url' => 'Dirección URL',
        'endpoint_url_placeholder' => 'https://example.com/api/endpoint',
        'endpoint_method' => 'Método',
        'endpoint_description' => 'Descripción',
        'endpoint_description_placeholder' => 'Descripción sobre este endpoint...',
        'sample_response' => 'Respuesta de Ejemplo',
        'sample_response_placeholder' => '{"status": "success", "data": {...}}',
        'param_count' => 'Número de Parámetros',
        'params_title' => 'Parámetro',
        'param_name' => 'Nombre del Parámetro',
        'param_name_placeholder' => 'ej.: q',
        'param_desc' => 'Descripción',
        'param_desc_placeholder' => 'Descripción del parámetro...',
        'param_example' => 'Ejemplo',
        'param_example_placeholder' => 'Valor de ejemplo...',
        'param_required' => 'Obligatorio',
        'notes_title' => 'Notas',
        'note_type' => 'Tipo de Nota',
        'note_info' => 'Información',
        'note_warning' => 'Advertencia',
        'note_tip' => 'Consejo',
        'note_content_placeholder' => 'Texto de la nota...',
        'add_note' => 'Agregar Nota',
        'remove_note' => 'Eliminar',
        'save_endpoint' => 'Guardar Endpoint',
        'update_endpoint' => 'Actualizar Endpoint',
        'endpoint_added' => 'Endpoint agregado exitosamente.',
        'endpoint_updated' => 'Endpoint actualizado exitosamente.',
        'endpoint_deleted' => 'Endpoint eliminado exitosamente.',
        'confirm_delete_endpoint' => '¿Estás seguro de que deseas eliminar este Endpoint?',
        'endpoint_not_found' => 'Endpoint no encontrado.',
        'language' => 'Idioma',
        'save_changes' => 'Guardar Cambios',
    ]
];

// تابع ترجمه
function __t($key) {
    global $translations, $lang;
    return $translations[$lang][$key] ?? $translations['en'][$key] ?? $key;
}

// جهت متن
$rtl_languages = ['fa', 'ar'];
$is_rtl = in_array($lang, $rtl_languages);
$direction = $is_rtl ? 'rtl' : 'ltr';

// بررسی لاگین
if (!checkAdminLogin()) {
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        
        $stored_username = $settings->get('username');
        $stored_password = $settings->get('password');
        
        if ($username === $stored_username && password_verify($password, $stored_password)) {
            $_SESSION['admin_logged_in'] = true;
            header('Location: admin.php?lang=' . $lang);
            exit;
        } else {
            $login_error = __t('login_error');
        }
    }
    
    // نمایش فرم لاگین
    ?>
    <!DOCTYPE html>
    <html lang="<?php echo $lang; ?>" dir="<?php echo $direction; ?>" data-theme="dark">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo __t('login_title'); ?></title>
        <style>
            :root {
                --bg-primary: #1a1a2e;
                --bg-secondary: #16213e;
                --text-primary: #e0e0e0;
                --text-secondary: #a0a0a0;
                --accent: #4ecdc4;
                --accent-hover: #45b7aa;
                --danger: #ff6b6b;
                --border: #2a2a4a;
                --card-bg: #1e1e3a;
                --input-bg: #2a2a4a;
                --input-border: #3a3a5a;
            }
            
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: var(--bg-primary);
                color: var(--text-primary);
                display: flex;
                align-items: center;
                justify-content: center;
                min-height: 100vh;
                margin: 0;
            }
            
            .login-card {
                background: var(--card-bg);
                padding: 40px;
                border-radius: 15px;
                box-shadow: 0 10px 40px rgba(0,0,0,0.3);
                border: 1px solid var(--border);
                width: 100%;
                max-width: 400px;
            }
            
            h2 {
                text-align: center;
                color: var(--accent);
                margin-bottom: 20px;
            }
            
            .language-selector {
                display: flex;
                justify-content: center;
                gap: 8px;
                margin-bottom: 20px;
                flex-wrap: wrap;
            }

            .lang-btn {
                padding: 6px 12px;
                border: 2px solid var(--border);
                background: var(--card-bg);
                color: var(--text-primary);
                border-radius: 6px;
                cursor: pointer;
                font-size: 12px;
                text-decoration: none;
                transition: all 0.3s;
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
            
            .form-group {
                margin-bottom: 20px;
            }
            
            label {
                display: block;
                margin-bottom: 8px;
                font-weight: 500;
            }
            
            input {
                width: 100%;
                padding: 12px;
                border: 2px solid var(--input-border);
                border-radius: 8px;
                background: var(--input-bg);
                color: var(--text-primary);
                font-size: 16px;
            }
            
            button {
                width: 100%;
                padding: 12px;
                background: var(--accent);
                color: #000;
                border: none;
                border-radius: 8px;
                font-size: 16px;
                font-weight: 600;
                cursor: pointer;
            }
            
            .alert {
                padding: 12px;
                border-radius: 8px;
                margin-bottom: 20px;
                background: rgba(255,107,107,0.1);
                border: 1px solid var(--danger);
                color: var(--danger);
            }
        </style>
    </head>
    <body>
        <div class="login-card">
            <h2>🔐 <?php echo __t('login_title'); ?></h2>
            
            <div class="language-selector">
                <a href="?lang=fa" class="lang-btn <?php echo $lang == 'fa' ? 'active' : ''; ?>">🇮🇷 فارسی</a>
                <a href="?lang=en" class="lang-btn <?php echo $lang == 'en' ? 'active' : ''; ?>">🇺🇸 English</a>
                <a href="?lang=ar" class="lang-btn <?php echo $lang == 'ar' ? 'active' : ''; ?>">🇸🇦 العربية</a>
                <a href="?lang=es" class="lang-btn <?php echo $lang == 'es' ? 'active' : ''; ?>">🇪🇸 Español</a>
            </div>
            
            <?php if (isset($login_error)): ?>
                <div class="alert"><?php echo $login_error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>👤 <?php echo __t('username'); ?></label>
                    <input type="text" name="username" required>
                </div>
                <div class="form-group">
                    <label>🔒 <?php echo __t('password'); ?></label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" name="login"><?php echo __t('login_btn'); ?></button>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// لاگ اوت
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php?lang=' . $lang);
    exit;
}

// حذف فایل setup.php
if (isset($_GET['delete_setup']) && file_exists('setup.php')) {
    unlink('setup.php');
    header('Location: admin.php?lang=' . $lang);
    exit;
}

// عملیات CRUD
$action = $_GET['action'] ?? 'dashboard';
$api_id = isset($_GET['api_id']) ? (int)$_GET['api_id'] : 0;
$endpoint_id = isset($_GET['endpoint_id']) ? (int)$_GET['endpoint_id'] : 0;
$message = '';
$message_type = '';

// اضافه کردن API جدید
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_api'])) {
    $name = trim($_POST['api_name'] ?? '');
    $description = trim($_POST['api_description'] ?? '');
    $slug = createSlug($name);
    
    if (!empty($name)) {
        $stmt = $db->prepare("INSERT INTO apis (name, slug, description) VALUES (?, ?, ?)");
        try {
            $stmt->execute([$name, $slug, $description]);
            $api_id = $db->lastInsertId();
            $message = __t('api_added');
            $message_type = 'success';
            header("Location: admin.php?action=edit_api&api_id=$api_id&lang=$lang");
            exit;
        } catch (Exception $e) {
            $message = __t('api_name_duplicate');
            $message_type = 'error';
        }
    }
}

// ویرایش API
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_api']) && $api_id > 0) {
    $name = trim($_POST['api_name'] ?? '');
    $description = trim($_POST['api_description'] ?? '');
    
    if (!empty($name)) {
        $stmt = $db->prepare("UPDATE apis SET name = ?, description = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
        $stmt->execute([$name, $description, $api_id]);
        $message = __t('api_updated');
        $message_type = 'success';
    }
}

// حذف API
if (isset($_GET['delete_api']) && $api_id > 0) {
    $stmt = $db->prepare("DELETE FROM apis WHERE id = ?");
    $stmt->execute([$api_id]);
    $message = __t('api_deleted');
    $message_type = 'success';
    $action = 'dashboard';
}

// اضافه کردن Endpoint
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_endpoint']) && $api_id > 0) {
    $url = trim($_POST['url'] ?? '');
    $method = $_POST['method'] ?? 'GET';
    $description = $_POST['endpoint_description'] ?? '';
    $sample_response = trim($_POST['sample_response'] ?? '');
    $param_count = isset($_POST['param_count']) ? (int)$_POST['param_count'] : 0;
    
    if (!empty($url)) {
        $stmt = $db->prepare("INSERT INTO endpoints (api_id, url, method, description, sample_response) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$api_id, $url, $method, $description, $sample_response]);
        $new_endpoint_id = $db->lastInsertId();
        
        for ($i = 1; $i <= $param_count; $i++) {
            $param_name = $_POST["param_name_$i"] ?? '';
            $param_desc = $_POST["param_desc_$i"] ?? '';
            $param_example = $_POST["param_example_$i"] ?? '';
            $param_required = isset($_POST["param_required_$i"]) ? 1 : 0;
            
            if (!empty($param_name)) {
                $stmt = $db->prepare("INSERT INTO parameters (endpoint_id, param_name, description, example, required) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$new_endpoint_id, $param_name, $param_desc, $param_example, $param_required]);
            }
        }
        
        if (isset($_POST['notes'])) {
            foreach ($_POST['notes'] as $note) {
                if (!empty($note['content'])) {
                    $note_type = $note['type'] ?? 'info';
                    $stmt = $db->prepare("INSERT INTO notes (endpoint_id, note_type, content) VALUES (?, ?, ?)");
                    $stmt->execute([$new_endpoint_id, $note_type, $note['content']]);
                }
            }
        }
        
        $message = __t('endpoint_added');
        $message_type = 'success';
    }
}

// ویرایش Endpoint
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_endpoint']) && $endpoint_id > 0) {
    $url = trim($_POST['url'] ?? '');
    $method = $_POST['method'] ?? 'GET';
    $description = $_POST['endpoint_description'] ?? '';
    $sample_response = trim($_POST['sample_response'] ?? '');
    
    if (!empty($url)) {
        $stmt = $db->prepare("UPDATE endpoints SET url = ?, method = ?, description = ?, sample_response = ? WHERE id = ?");
        $stmt->execute([$url, $method, $description, $sample_response, $endpoint_id]);
        
        $stmt = $db->prepare("DELETE FROM parameters WHERE endpoint_id = ?");
        $stmt->execute([$endpoint_id]);
        
        $stmt = $db->prepare("DELETE FROM notes WHERE endpoint_id = ?");
        $stmt->execute([$endpoint_id]);
        
        $param_count = isset($_POST['param_count']) ? (int)$_POST['param_count'] : 0;
        for ($i = 1; $i <= $param_count; $i++) {
            $param_name = $_POST["param_name_$i"] ?? '';
            $param_desc = $_POST["param_desc_$i"] ?? '';
            $param_example = $_POST["param_example_$i"] ?? '';
            $param_required = isset($_POST["param_required_$i"]) ? 1 : 0;
            
            if (!empty($param_name)) {
                $stmt = $db->prepare("INSERT INTO parameters (endpoint_id, param_name, description, example, required) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$endpoint_id, $param_name, $param_desc, $param_example, $param_required]);
            }
        }
        
        if (isset($_POST['notes'])) {
            foreach ($_POST['notes'] as $note) {
                if (!empty($note['content'])) {
                    $note_type = $note['type'] ?? 'info';
                    $stmt = $db->prepare("INSERT INTO notes (endpoint_id, note_type, content) VALUES (?, ?, ?)");
                    $stmt->execute([$endpoint_id, $note_type, $note['content']]);
                }
            }
        }
        
        $message = __t('endpoint_updated');
        $message_type = 'success';
    }
}

// حذف Endpoint
if (isset($_GET['delete_endpoint']) && $endpoint_id > 0) {
    $stmt = $db->prepare("DELETE FROM endpoints WHERE id = ?");
    $stmt->execute([$endpoint_id]);
    $message = __t('endpoint_deleted');
    $message_type = 'success';
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $direction; ?>" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __t('dashboard'); ?> - <?php echo htmlspecialchars($settings->get('site_name', 'API Documentation')); ?></title>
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
            --info: #4dabf7;
            --border: #2a2a4a;
            --card-bg: #1e1e3a;
            --input-bg: #2a2a4a;
            --input-border: #3a3a5a;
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
            --info: #0dcaf0;
            --border: #dee2e6;
            --card-bg: #ffffff;
            --input-bg: #ffffff;
            --input-border: #ced4da;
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
        }

        .admin-header {
            background: var(--bg-secondary);
            border-bottom: 1px solid var(--border);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .admin-header h1 {
            font-size: 20px;
            color: var(--accent);
        }

        .header-actions {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .language-selector {
            display: flex;
            gap: 5px;
        }

        .lang-btn {
            padding: 4px 8px;
            border: 1px solid var(--border);
            background: var(--card-bg);
            color: var(--text-primary);
            border-radius: 4px;
            cursor: pointer;
            font-size: 11px;
            text-decoration: none;
            transition: all 0.3s;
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

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .message {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .message.success {
            background: rgba(81, 207, 102, 0.1);
            border: 1px solid var(--success);
            color: var(--success);
        }

        .message.error {
            background: rgba(255, 107, 107, 0.1);
            border: 1px solid var(--danger);
            color: var(--danger);
        }

        .warning-banner {
            background: rgba(255, 107, 107, 0.1);
            border: 2px solid var(--danger);
            color: var(--danger);
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: bold;
            text-align: center;
        }

        .warning-banner a {
            color: var(--danger);
            font-weight: bold;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }

        .btn-primary {
            background: var(--accent);
            color: #000;
        }

        .btn-primary:hover {
            background: var(--accent-hover);
            transform: translateY(-2px);
        }

        .btn-danger {
            background: var(--danger);
            color: white;
        }

        .btn-danger:hover {
            opacity: 0.9;
        }

        .btn-sm {
            padding: 5px 12px;
            font-size: 12px;
        }

        .btn-warning {
            background: var(--warning);
            color: #000;
        }

        .card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }

        input[type="text"],
        input[type="url"],
        input[type="number"],
        textarea,
        select {
            width: 100%;
            padding: 10px;
            border: 2px solid var(--input-border);
            border-radius: 6px;
            background: var(--input-bg);
            color: var(--text-primary);
            font-size: 14px;
            font-family: inherit;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .api-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 20px;
            transition: all 0.3s;
        }

        .api-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .api-card h3 {
            margin-bottom: 10px;
            color: var(--accent);
        }

        .api-card p {
            color: var(--text-secondary);
            margin-bottom: 15px;
            font-size: 14px;
        }

        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge-get { background: #4ecdc4; color: #000; }
        .badge-post { background: #4dabf7; color: #000; }
        .badge-put { background: #ffd43b; color: #000; }
        .badge-delete { background: #ff6b6b; color: #000; }

        .endpoint-item {
            background: var(--input-bg);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            border-<?php echo $is_rtl ? 'right' : 'left'; ?>: 4px solid var(--accent);
        }

        .endpoint-actions {
            display: flex;
            gap: 5px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        @media (max-width: 768px) {
            .admin-header {
                padding: 15px;
                flex-direction: column;
            }
            
            .container {
                padding: 10px;
            }
            
            .grid {
                grid-template-columns: 1fr;
            }
            
            .header-actions {
                flex-direction: column;
                width: 100%;
            }
            
            .language-selector {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <h1>🔧 <?php echo __t('dashboard'); ?> - <?php echo htmlspecialchars($settings->get('site_name')); ?></h1>
        <div class="header-actions">
            <div class="language-selector">
                <span style="color: var(--text-secondary); font-size: 12px;"><?php echo __t('language'); ?>:</span>
                <a href="?lang=fa<?php echo $action != 'dashboard' ? "&action=$action&api_id=$api_id" : ''; ?>" class="lang-btn <?php echo $lang == 'fa' ? 'active' : ''; ?>">🇮🇷</a>
                <a href="?lang=en<?php echo $action != 'dashboard' ? "&action=$action&api_id=$api_id" : ''; ?>" class="lang-btn <?php echo $lang == 'en' ? 'active' : ''; ?>">🇺🇸</a>
                <a href="?lang=ar<?php echo $action != 'dashboard' ? "&action=$action&api_id=$api_id" : ''; ?>" class="lang-btn <?php echo $lang == 'ar' ? 'active' : ''; ?>">🇸🇦</a>
                <a href="?lang=es<?php echo $action != 'dashboard' ? "&action=$action&api_id=$api_id" : ''; ?>" class="lang-btn <?php echo $lang == 'es' ? 'active' : ''; ?>">🇪🇸</a>
            </div>
            <a href="index.php" class="btn btn-primary btn-sm" target="_blank">👁️ <?php echo __t('view_site'); ?></a>
            <a href="?logout&lang=<?php echo $lang; ?>" class="btn btn-danger btn-sm">🚪 <?php echo __t('logout'); ?></a>
        </div>
    </div>
    
    <div class="container">
        <?php if (file_exists('setup.php')): ?>
            <div class="warning-banner">
                ⚠️ <?php echo __t('delete_setup_warning'); ?> 
                <a href="?delete_setup&lang=<?php echo $lang; ?>"><?php echo __t('click_to_delete'); ?></a>
            </div>
        <?php endif; ?>
        
        <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if ($action == 'dashboard' || $action == ''): ?>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
                <h2>📚 <?php echo __t('your_apis'); ?></h2>
                <a href="?action=add_api&lang=<?php echo $lang; ?>" class="btn btn-primary">+ <?php echo __t('add_new_api'); ?></a>
            </div>
            
            <div class="grid">
                <?php
                $apis = $db->query("SELECT * FROM apis ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
                foreach ($apis as $api):
                ?>
                    <div class="api-card">
                        <h3><?php echo htmlspecialchars($api['name']); ?></h3>
                        <?php if (!empty($api['description'])): ?>
                            <p><?php echo htmlspecialchars(substr($api['description'], 0, 100)) . (strlen($api['description']) > 100 ? '...' : ''); ?></p>
                        <?php endif; ?>
                        <div style="margin-top: 15px; display: flex; gap: 5px; flex-wrap: wrap;">
                            <a href="?action=edit_api&api_id=<?php echo $api['id']; ?>&lang=<?php echo $lang; ?>" class="btn btn-primary btn-sm">✏️ <?php echo __t('edit'); ?></a>
                            <a href="?delete_api=1&api_id=<?php echo $api['id']; ?>&lang=<?php echo $lang; ?>" class="btn btn-danger btn-sm" onclick="return confirm('<?php echo __t('confirm_delete_api'); ?>')">🗑️ <?php echo __t('delete'); ?></a>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <?php if (count($apis) == 0): ?>
                    <p style="text-align: center; color: var(--text-secondary); grid-column: 1 / -1;"><?php echo __t('no_api_yet'); ?></p>
                <?php endif; ?>
            </div>
            
        <?php elseif ($action == 'add_api'): ?>
            <h2>➕ <?php echo __t('add_api_title'); ?></h2>
            <div class="card">
                <form method="POST">
                    <div class="form-group">
                        <label>📝 <?php echo __t('api_name'); ?>:</label>
                        <input type="text" name="api_name" required placeholder="<?php echo __t('api_name_placeholder'); ?>">
                    </div>
                    <div class="form-group">
                        <label>📝 <?php echo __t('api_description'); ?>:</label>
                        <textarea name="api_description" placeholder="<?php echo __t('api_description_placeholder'); ?>"></textarea>
                    </div>
                    <button type="submit" name="add_api" class="btn btn-primary"><?php echo __t('save_api'); ?></button>
                    <a href="?action=dashboard&lang=<?php echo $lang; ?>" class="btn btn-danger"><?php echo __t('cancel'); ?></a>
                </form>
            </div>
            
        <?php elseif ($action == 'edit_api' && $api_id > 0): ?>
            <?php
            $api = $db->prepare("SELECT * FROM apis WHERE id = ?");
            $api->execute([$api_id]);
            $api = $api->fetch(PDO::FETCH_ASSOC);
            
            if (!$api) {
                echo '<div class="message error">' . __t('api_not_found') . '</div>';
                exit;
            }
            
            $endpoints = $db->prepare("SELECT * FROM endpoints WHERE api_id = ? ORDER BY sort_order, created_at");
            $endpoints->execute([$api_id]);
            $endpoints = $endpoints->fetchAll(PDO::FETCH_ASSOC);
            ?>
            
            <h2>✏️ <?php echo __t('edit_api_title'); ?>: <?php echo htmlspecialchars($api['name']); ?></h2>
            
            <div class="card">
                <form method="POST">
                    <input type="hidden" name="api_id" value="<?php echo $api_id; ?>">
                    <div class="form-group">
                        <label>📝 <?php echo __t('api_name'); ?>:</label>
                        <input type="text" name="api_name" required value="<?php echo htmlspecialchars($api['name']); ?>">
                    </div>
                    <div class="form-group">
                        <label>📝 <?php echo __t('api_description'); ?>:</label>
                        <textarea name="api_description"><?php echo htmlspecialchars($api['description'] ?? ''); ?></textarea>
                    </div>
                    <button type="submit" name="edit_api" class="btn btn-primary">💾 <?php echo __t('save_changes'); ?></button>
                </form>
            </div>
            
            <div style="margin: 20px 0; display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="?action=add_endpoint&api_id=<?php echo $api_id; ?>&lang=<?php echo $lang; ?>" class="btn btn-primary">+ <?php echo __t('add_endpoint'); ?></a>
                <a href="?action=dashboard&lang=<?php echo $lang; ?>" class="btn btn-danger"><?php echo __t('back'); ?></a>
            </div>
            
            <h3><?php echo __t('existing_endpoints'); ?></h3>
            <?php foreach ($endpoints as $endpoint): ?>
                <div class="endpoint-item">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; flex-wrap: wrap; gap: 10px;">
                        <div>
                            <span class="badge badge-<?php echo strtolower($endpoint['method']); ?>"><?php echo $endpoint['method']; ?></span>
                            <code style="margin-<?php echo $is_rtl ? 'right' : 'left'; ?>: 10px; color: var(--text-secondary);"><?php echo htmlspecialchars(substr($endpoint['url'], 0, 80)); ?>...</code>
                        </div>
                    </div>
                    
                    <?php if ($endpoint['description']): ?>
                        <p style="margin-bottom: 10px; font-size: 14px;"><?php echo htmlspecialchars(substr($endpoint['description'], 0, 100)); ?>...</p>
                    <?php endif; ?>
                    
                    <div class="endpoint-actions">
                        <a href="?action=edit_endpoint&api_id=<?php echo $api_id; ?>&endpoint_id=<?php echo $endpoint['id']; ?>&lang=<?php echo $lang; ?>" class="btn btn-warning btn-sm">✏️ <?php echo __t('edit'); ?></a>
                        <a href="?delete_endpoint=1&endpoint_id=<?php echo $endpoint['id']; ?>&api_id=<?php echo $api_id; ?>&lang=<?php echo $lang; ?>" class="btn btn-danger btn-sm" onclick="return confirm('<?php echo __t('confirm_delete_endpoint'); ?>')">🗑️ <?php echo __t('delete'); ?></a>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <?php if (count($endpoints) == 0): ?>
                <p style="text-align: center; color: var(--text-secondary);"><?php echo __t('no_endpoint_yet'); ?></p>
            <?php endif; ?>
            
        <?php elseif (($action == 'add_endpoint' || $action == 'edit_endpoint') && $api_id > 0): ?>
            <?php
            $is_edit = ($action == 'edit_endpoint' && $endpoint_id > 0);
            $endpoint = null;
            $existing_params = [];
            $existing_notes = [];
            
            if ($is_edit) {
                $stmt = $db->prepare("SELECT * FROM endpoints WHERE id = ? AND api_id = ?");
                $stmt->execute([$endpoint_id, $api_id]);
                $endpoint = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (!$endpoint) {
                    echo '<div class="message error">' . __t('endpoint_not_found') . '</div>';
                    exit;
                }
                
                $stmt = $db->prepare("SELECT * FROM parameters WHERE endpoint_id = ? ORDER BY sort_order");
                $stmt->execute([$endpoint_id]);
                $existing_params = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                $stmt = $db->prepare("SELECT * FROM notes WHERE endpoint_id = ? ORDER BY sort_order");
                $stmt->execute([$endpoint_id]);
                $existing_notes = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
            ?>
            
            <h2><?php echo $is_edit ? '✏️ ' . __t('edit_endpoint') : '➕ ' . __t('add_endpoint'); ?></h2>
            <div class="card">
                <form method="POST">
                    <input type="hidden" name="api_id" value="<?php echo $api_id; ?>">
                    <?php if ($is_edit): ?>
                        <input type="hidden" name="endpoint_id" value="<?php echo $endpoint_id; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label>🌐 <?php echo __t('endpoint_url'); ?>:</label>
                        <input type="url" name="url" required placeholder="<?php echo __t('endpoint_url_placeholder'); ?>" value="<?php echo $is_edit ? htmlspecialchars($endpoint['url']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>📡 <?php echo __t('endpoint_method'); ?>:</label>
                        <select name="method" required>
                            <option value="GET" <?php echo ($is_edit && $endpoint['method'] == 'GET') ? 'selected' : ''; ?>>GET</option>
                            <option value="POST" <?php echo ($is_edit && $endpoint['method'] == 'POST') ? 'selected' : ''; ?>>POST</option>
                            <option value="PUT" <?php echo ($is_edit && $endpoint['method'] == 'PUT') ? 'selected' : ''; ?>>PUT</option>
                            <option value="DELETE" <?php echo ($is_edit && $endpoint['method'] == 'DELETE') ? 'selected' : ''; ?>>DELETE</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>📝 <?php echo __t('endpoint_description'); ?>:</label>
                        <textarea name="endpoint_description" placeholder="<?php echo __t('endpoint_description_placeholder'); ?>"><?php echo $is_edit ? htmlspecialchars($endpoint['description']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>📤 <?php echo __t('sample_response'); ?>:</label>
                        <textarea name="sample_response" placeholder='<?php echo __t('sample_response_placeholder'); ?>' style="font-family: monospace;"><?php echo $is_edit ? htmlspecialchars($endpoint['sample_response'] ?? '') : ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>🔢 <?php echo __t('param_count'); ?>:</label>
                        <input type="number" name="param_count" id="param_count" min="0" max="20" value="<?php echo $is_edit ? count($existing_params) : 0; ?>" onchange="generateParamFields()">
                    </div>
                    
                    <div id="params_container">
                        <?php if ($is_edit): ?>
                            <script>
                                window.existingParams = <?php echo json_encode($existing_params); ?>;
                            </script>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label>📌 <?php echo __t('notes_title'); ?>:</label>
                        <div id="notes_container">
                            <?php if ($is_edit && count($existing_notes) > 0): ?>
                                <?php foreach ($existing_notes as $index => $note): ?>
                                    <div style="margin-bottom: 10px;">
                                        <select name="notes[<?php echo $index; ?>][type]">
                                            <option value="info" <?php echo $note['note_type'] == 'info' ? 'selected' : ''; ?>>ℹ️ <?php echo __t('note_info'); ?></option>
                                            <option value="warning" <?php echo $note['note_type'] == 'warning' ? 'selected' : ''; ?>>⚠️ <?php echo __t('note_warning'); ?></option>
                                            <option value="tip" <?php echo $note['note_type'] == 'tip' ? 'selected' : ''; ?>>💡 <?php echo __t('note_tip'); ?></option>
                                        </select>
                                        <textarea name="notes[<?php echo $index; ?>][content]" placeholder="<?php echo __t('note_content_placeholder'); ?>" style="margin-top: 5px;"><?php echo htmlspecialchars($note['content']); ?></textarea>
                                        <button type="button" class="btn btn-danger btn-sm" onclick="this.parentElement.remove()" style="margin-top: 5px;"><?php echo __t('remove_note'); ?></button>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div style="margin-bottom: 10px;">
                                    <select name="notes[0][type]">
                                        <option value="info">ℹ️ <?php echo __t('note_info'); ?></option>
                                        <option value="warning">⚠️ <?php echo __t('note_warning'); ?></option>
                                        <option value="tip">💡 <?php echo __t('note_tip'); ?></option>
                                    </select>
                                    <textarea name="notes[0][content]" placeholder="<?php echo __t('note_content_placeholder'); ?>" style="margin-top: 5px;"></textarea>
                                </div>
                            <?php endif; ?>
                        </div>
                        <button type="button" class="btn btn-primary btn-sm" onclick="addNote()" style="margin-top: 10px;">+ <?php echo __t('add_note'); ?></button>
                    </div>
                    
                    <button type="submit" name="<?php echo $is_edit ? 'edit_endpoint' : 'add_endpoint'; ?>" class="btn btn-primary">
                        <?php echo $is_edit ? '💾 ' . __t('update_endpoint') : '💾 ' . __t('save_endpoint'); ?>
                    </button>
                    <a href="?action=edit_api&api_id=<?php echo $api_id; ?>&lang=<?php echo $lang; ?>" class="btn btn-danger"><?php echo __t('cancel'); ?></a>
                </form>
            </div>
        <?php endif; ?>
    </div>
    
    <script>
        function generateParamFields() {
            const count = parseInt(document.getElementById('param_count').value) || 0;
            const container = document.getElementById('params_container');
            const existingParams = window.existingParams || [];
            
            container.innerHTML = '';
            
            for (let i = 1; i <= count; i++) {
                const existing = existingParams[i-1] || {};
                const paramDiv = document.createElement('div');
                paramDiv.style.cssText = 'margin-bottom: 20px; padding: 15px; background: var(--input-bg); border-radius: 8px;';
                paramDiv.innerHTML = `
                    <h4 style="margin-bottom: 10px;"><?php echo __t('params_title'); ?> ${i}</h4>
                    <div class="form-group">
                        <label><?php echo __t('param_name'); ?>:</label>
                        <input type="text" name="param_name_${i}" placeholder="<?php echo __t('param_name_placeholder'); ?>" value="${existing.param_name || ''}">
                    </div>
                    <div class="form-group">
                        <label><?php echo __t('param_desc'); ?>:</label>
                        <input type="text" name="param_desc_${i}" placeholder="<?php echo __t('param_desc_placeholder'); ?>" value="${existing.description || ''}">
                    </div>
                    <div class="form-group">
                        <label><?php echo __t('param_example'); ?>:</label>
                        <input type="text" name="param_example_${i}" placeholder="<?php echo __t('param_example_placeholder'); ?>" value="${existing.example || ''}">
                    </div>
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="param_required_${i}" ${existing.required == 1 ? 'checked' : ''}> <?php echo __t('param_required'); ?>
                        </label>
                    </div>
                `;
                container.appendChild(paramDiv);
            }
        }
        
        function addNote() {
            const container = document.getElementById('notes_container');
            const index = container.children.length;
            const noteDiv = document.createElement('div');
            noteDiv.style.cssText = 'margin-bottom: 10px;';
            noteDiv.innerHTML = `
                <select name="notes[${index}][type]">
                    <option value="info">ℹ️ <?php echo __t('note_info'); ?></option>
                    <option value="warning">⚠️ <?php echo __t('note_warning'); ?></option>
                    <option value="tip">💡 <?php echo __t('note_tip'); ?></option>
                </select>
                <textarea name="notes[${index}][content]" placeholder="<?php echo __t('note_content_placeholder'); ?>" style="margin-top: 5px;"></textarea>
                <button type="button" class="btn btn-danger btn-sm" onclick="this.parentElement.remove()" style="margin-top: 5px;"><?php echo __t('remove_note'); ?></button>
            `;
            container.appendChild(noteDiv);
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            generateParamFields();
        });
    </script>
</body>
</html>
