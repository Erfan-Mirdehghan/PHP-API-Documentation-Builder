<?php
session_start();

// تشخیص مسیر نصب
define('BASE_PATH', __DIR__);
define('DATA_PATH', BASE_PATH . '/data');

// ایجاد پوشه data اگر وجود نداشته باشد
if (!file_exists(DATA_PATH)) {
    mkdir(DATA_PATH, 0755, true);
}

// بررسی نصب بودن سیستم
$is_installed = false;
$db_config = null;
$db_config_file = DATA_PATH . '/db_config.json';

if (file_exists($db_config_file)) {
    $db_config = json_decode(file_get_contents($db_config_file), true);
    if ($db_config && isset($db_config['installed']) && $db_config['installed'] === true) {
        $is_installed = true;
    }
}

if (!$is_installed && basename($_SERVER['PHP_SELF']) != 'setup.php') {
    header('Location: setup.php');
    exit;
}

// کلاس مدیریت دیتابیس
class Database {
    private $db = null;
    private $type;
    private $config;
    
    public function __construct() {
        $config_file = DATA_PATH . '/db_config.json';
        
        if (!file_exists($config_file)) {
            throw new Exception('فایل تنظیمات دیتابیس یافت نشد.');
        }
        
        $this->config = json_decode(file_get_contents($config_file), true);
        $this->type = $this->config['type'] ?? 'sqlite';
        
        if ($this->type != 'json') {
            $this->connect();
        }
    }
    
    private function connect() {
        try {
            if ($this->type == 'sqlite') {
                $db_file = DATA_PATH . '/' . ($this->config['file'] ?? 'database.sqlite');
                if (!file_exists($db_file)) {
                    throw new Exception("فایل دیتابیس SQLite یافت نشد: $db_file");
                }
                $this->db = new PDO("sqlite:$db_file");
                $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                // فعال کردن کلید خارجی در SQLite
                $this->db->exec("PRAGMA foreign_keys = ON");
            } elseif ($this->type == 'mysql') {
                $dsn = "mysql:host={$this->config['host']};port={$this->config['port']};dbname={$this->config['dbname']};charset=utf8mb4";
                $this->db = new PDO($dsn, $this->config['username'], $this->config['password']);
                $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $this->db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            }
        } catch (Exception $e) {
            throw new Exception("خطا در اتصال به دیتابیس: " . $e->getMessage());
        }
    }
    
    public function getDb() {
        if ($this->type == 'json') {
            return $this->getJsonDb();
        }
        return $this->db;
    }
    
    public function getType() {
        return $this->type;
    }
    
    private function getJsonDb() {
        $json_file = DATA_PATH . '/' . ($this->config['file'] ?? 'data.json');
        if (!file_exists($json_file)) {
            throw new Exception("فایل JSON یافت نشد: $json_file");
        }
        
        $data = json_decode(file_get_contents($json_file), true);
        if (!$data) {
            $data = [
                'settings' => [],
                'apis' => [],
                'endpoints' => [],
                'parameters' => [],
                'notes' => [],
                'social_links' => []
            ];
        }
        return new JsonDBHandler($data, $json_file);
    }
}

// کلاس مدیریت JSON
class JsonDBHandler {
    private $data;
    private $file;
    
    public function __construct(&$data, $file) {
        $this->data = &$data;
        $this->file = $file;
    }
    
    private function save() {
        file_put_contents($this->file, json_encode($this->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
    
    public function query($sql) {
        // پشتیبانی از کوئری‌های ساده
        if (stripos($sql, 'FROM apis') !== false) {
            $apis = isset($this->data['apis']) ? $this->data['apis'] : [];
            
            // مرتب‌سازی بر اساس created_at
            if (stripos($sql, 'ORDER BY created_at DESC') !== false) {
                usort($apis, function($a, $b) {
                    return strtotime($b['created_at'] ?? '0') - strtotime($a['created_at'] ?? '0');
                });
            }
            
            return new JsonResult($apis);
        } elseif (stripos($sql, 'FROM social_links') !== false) {
            $links = isset($this->data['social_links']) ? $this->data['social_links'] : [];
            return new JsonResult($links);
        } elseif (stripos($sql, 'FROM settings') !== false) {
            // تبدیل settings به فرمت مناسب
            $settings = [];
            if (isset($this->data['settings'])) {
                foreach ($this->data['settings'] as $key => $value) {
                    $settings[] = ['setting_key' => $key, 'setting_value' => $value];
                }
            }
            return new JsonResult($settings);
        } elseif (stripos($sql, 'FROM endpoints') !== false) {
            $endpoints = isset($this->data['endpoints']) ? $this->data['endpoints'] : [];
            
            // فیلتر بر اساس api_id
            if (preg_match('/WHERE api_id = (\d+)/i', $sql, $matches)) {
                $api_id = (int)$matches[1];
                $endpoints = array_filter($endpoints, function($ep) use ($api_id) {
                    return ($ep['api_id'] ?? 0) == $api_id;
                });
            }
            
            // فیلتر بر اساس id و api_id
            if (preg_match('/WHERE id = (\d+) AND api_id = (\d+)/i', $sql, $matches)) {
                $id = (int)$matches[1];
                $api_id = (int)$matches[2];
                $endpoints = array_filter($endpoints, function($ep) use ($id, $api_id) {
                    return ($ep['id'] ?? 0) == $id && ($ep['api_id'] ?? 0) == $api_id;
                });
            }
            
            return new JsonResult(array_values($endpoints));
        } elseif (stripos($sql, 'FROM parameters') !== false) {
            $params = isset($this->data['parameters']) ? $this->data['parameters'] : [];
            
            if (preg_match('/WHERE endpoint_id = (\d+)/i', $sql, $matches)) {
                $endpoint_id = (int)$matches[1];
                $params = array_filter($params, function($p) use ($endpoint_id) {
                    return ($p['endpoint_id'] ?? 0) == $endpoint_id;
                });
            }
            
            return new JsonResult(array_values($params));
        } elseif (stripos($sql, 'FROM notes') !== false) {
            $notes = isset($this->data['notes']) ? $this->data['notes'] : [];
            
            if (preg_match('/WHERE endpoint_id = (\d+)/i', $sql, $matches)) {
                $endpoint_id = (int)$matches[1];
                $notes = array_filter($notes, function($n) use ($endpoint_id) {
                    return ($n['endpoint_id'] ?? 0) == $endpoint_id;
                });
            }
            
            return new JsonResult(array_values($notes));
        }
        
        return new JsonResult([]);
    }
    
    public function prepare($sql) {
        return new JsonStatement($sql, $this->data, $this->file);
    }
    
    public function exec($sql) {
        return true;
    }
    
    public function lastInsertId() {
        $maxId = 0;
        
        // پیدا کردن بزرگترین id در همه جداول
        foreach (['apis', 'endpoints', 'parameters', 'notes', 'social_links'] as $table) {
            if (isset($this->data[$table])) {
                foreach ($this->data[$table] as $item) {
                    if (isset($item['id']) && $item['id'] > $maxId) {
                        $maxId = $item['id'];
                    }
                }
            }
        }
        
        return $maxId;
    }
}

class JsonStatement {
    private $sql;
    private $data;
    private $file;
    private $params = [];
    
    public function __construct($sql, &$data, $file) {
        $this->sql = $sql;
        $this->data = &$data;
        $this->file = $file;
    }
    
    public function execute($params = []) {
        $this->params = $params;
        
        // INSERT INTO apis
        if (stripos($this->sql, 'INSERT INTO apis') !== false) {
            if (!isset($this->data['apis'])) {
                $this->data['apis'] = [];
            }
            
            $new_id = count($this->data['apis']) + 1;
            $new_api = [
                'id' => $new_id,
                'name' => $params[0] ?? '',
                'slug' => $params[1] ?? '',
                'description' => $params[2] ?? '',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            $this->data['apis'][] = $new_api;
            $this->save();
            return true;
        }
        
        // UPDATE apis
        if (stripos($this->sql, 'UPDATE apis') !== false) {
            if (isset($this->data['apis'])) {
                $api_id = end($params);
                foreach ($this->data['apis'] as &$api) {
                    if ($api['id'] == $api_id) {
                        $api['name'] = $params[0] ?? $api['name'];
                        $api['description'] = $params[1] ?? ($api['description'] ?? '');
                        $api['updated_at'] = date('Y-m-d H:i:s');
                        break;
                    }
                }
                $this->save();
            }
            return true;
        }
        
        // DELETE FROM apis
        if (stripos($this->sql, 'DELETE FROM apis') !== false) {
            $id = $params[0] ?? 0;
            if (isset($this->data['apis'])) {
                // حذف API
                $this->data['apis'] = array_values(array_filter($this->data['apis'], function($api) use ($id) {
                    return $api['id'] != $id;
                }));
                
                // حذف endpoint های مربوطه
                $endpoint_ids = [];
                if (isset($this->data['endpoints'])) {
                    foreach ($this->data['endpoints'] as $ep) {
                        if ($ep['api_id'] == $id) {
                            $endpoint_ids[] = $ep['id'];
                        }
                    }
                    $this->data['endpoints'] = array_values(array_filter($this->data['endpoints'], function($ep) use ($id) {
                        return $ep['api_id'] != $id;
                    }));
                }
                
                // حذف پارامترهای مربوطه
                if (isset($this->data['parameters']) && !empty($endpoint_ids)) {
                    $this->data['parameters'] = array_values(array_filter($this->data['parameters'], function($p) use ($endpoint_ids) {
                        return !in_array($p['endpoint_id'], $endpoint_ids);
                    }));
                }
                
                // حذف نکات مربوطه
                if (isset($this->data['notes']) && !empty($endpoint_ids)) {
                    $this->data['notes'] = array_values(array_filter($this->data['notes'], function($n) use ($endpoint_ids) {
                        return !in_array($n['endpoint_id'], $endpoint_ids);
                    }));
                }
                
                $this->save();
            }
            return true;
        }
        
        // INSERT INTO endpoints
        if (stripos($this->sql, 'INSERT INTO endpoints') !== false) {
            if (!isset($this->data['endpoints'])) {
                $this->data['endpoints'] = [];
            }
            
            $new_id = count($this->data['endpoints']) + 1;
            $new_endpoint = [
                'id' => $new_id,
                'api_id' => $params[0] ?? 0,
                'url' => $params[1] ?? '',
                'method' => $params[2] ?? 'GET',
                'description' => $params[3] ?? '',
                'sample_response' => $params[4] ?? '',
                'sort_order' => 0,
                'created_at' => date('Y-m-d H:i:s')
            ];
            $this->data['endpoints'][] = $new_endpoint;
            $this->save();
            return true;
        }
        
        // UPDATE endpoints
        if (stripos($this->sql, 'UPDATE endpoints') !== false) {
            if (isset($this->data['endpoints'])) {
                $endpoint_id = end($params);
                foreach ($this->data['endpoints'] as &$ep) {
                    if ($ep['id'] == $endpoint_id) {
                        $ep['url'] = $params[0] ?? $ep['url'];
                        $ep['method'] = $params[1] ?? $ep['method'];
                        $ep['description'] = $params[2] ?? ($ep['description'] ?? '');
                        $ep['sample_response'] = $params[3] ?? ($ep['sample_response'] ?? '');
                        break;
                    }
                }
                $this->save();
            }
            return true;
        }
        
        // DELETE FROM endpoints
        if (stripos($this->sql, 'DELETE FROM endpoints') !== false) {
            $id = $params[0] ?? 0;
            if (isset($this->data['endpoints'])) {
                $this->data['endpoints'] = array_values(array_filter($this->data['endpoints'], function($ep) use ($id) {
                    return $ep['id'] != $id;
                }));
                
                // حذف پارامترهای مربوطه
                if (isset($this->data['parameters'])) {
                    $this->data['parameters'] = array_values(array_filter($this->data['parameters'], function($p) use ($id) {
                        return $p['endpoint_id'] != $id;
                    }));
                }
                
                // حذف نکات مربوطه
                if (isset($this->data['notes'])) {
                    $this->data['notes'] = array_values(array_filter($this->data['notes'], function($n) use ($id) {
                        return $n['endpoint_id'] != $id;
                    }));
                }
                
                $this->save();
            }
            return true;
        }
        
        // INSERT INTO parameters
        if (stripos($this->sql, 'INSERT INTO parameters') !== false) {
            if (!isset($this->data['parameters'])) {
                $this->data['parameters'] = [];
            }
            
            $new_id = count($this->data['parameters']) + 1;
            $new_param = [
                'id' => $new_id,
                'endpoint_id' => $params[0] ?? 0,
                'param_name' => $params[1] ?? '',
                'description' => $params[2] ?? '',
                'example' => $params[3] ?? '',
                'required' => $params[4] ?? 0,
                'param_type' => 'query',
                'sort_order' => 0
            ];
            $this->data['parameters'][] = $new_param;
            $this->save();
            return true;
        }
        
        // DELETE FROM parameters
        if (stripos($this->sql, 'DELETE FROM parameters') !== false) {
            $id = $params[0] ?? 0;
            if (isset($this->data['parameters'])) {
                $this->data['parameters'] = array_values(array_filter($this->data['parameters'], function($p) use ($id) {
                    return $p['endpoint_id'] != $id;
                }));
                $this->save();
            }
            return true;
        }
        
        // INSERT INTO notes
        if (stripos($this->sql, 'INSERT INTO notes') !== false) {
            if (!isset($this->data['notes'])) {
                $this->data['notes'] = [];
            }
            
            $new_id = count($this->data['notes']) + 1;
            $new_note = [
                'id' => $new_id,
                'endpoint_id' => $params[0] ?? 0,
                'note_type' => $params[1] ?? 'info',
                'content' => $params[2] ?? '',
                'sort_order' => 0
            ];
            $this->data['notes'][] = $new_note;
            $this->save();
            return true;
        }
        
        // DELETE FROM notes
        if (stripos($this->sql, 'DELETE FROM notes') !== false) {
            $id = $params[0] ?? 0;
            if (isset($this->data['notes'])) {
                $this->data['notes'] = array_values(array_filter($this->data['notes'], function($n) use ($id) {
                    return $n['endpoint_id'] != $id;
                }));
                $this->save();
            }
            return true;
        }
        
        // INSERT INTO settings
        if (stripos($this->sql, 'INSERT INTO settings') !== false ||
            stripos($this->sql, 'INSERT OR REPLACE INTO settings') !== false) {
            if (!isset($this->data['settings'])) {
                $this->data['settings'] = [];
            }
            
            $key = $params[0] ?? '';
            $value = $params[1] ?? '';
            $this->data['settings'][$key] = $value;
            $this->save();
            return true;
        }
        
        // INSERT INTO social_links
        if (stripos($this->sql, 'INSERT INTO social_links') !== false) {
            if (!isset($this->data['social_links'])) {
                $this->data['social_links'] = [];
            }
            
            $new_id = count($this->data['social_links']) + 1;
            $new_link = [
                'id' => $new_id,
                'name' => $params[0] ?? '',
                'url' => $params[1] ?? '',
                'icon' => '',
                'sort_order' => 0,
                'created_at' => date('Y-m-d H:i:s')
            ];
            $this->data['social_links'][] = $new_link;
            $this->save();
            return true;
        }
        
        return true;
    }
    
    public function fetch($mode = null) {
        return null;
    }
    
    public function fetchAll($mode = null) {
        return [];
    }
    
    private function save() {
        file_put_contents($this->file, json_encode($this->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}

class JsonResult {
    private $data;
    private $position = 0;
    
    public function __construct($data) {
        $this->data = is_array($data) ? array_values($data) : [];
    }
    
    public function fetchAll($mode = null) {
        return $this->data;
    }
    
    public function fetch($mode = null) {
        if ($this->position < count($this->data)) {
            return $this->data[$this->position++];
        }
        return null;
    }
}

// کلاس مدیریت تنظیمات
class Settings {
    private $db;
    private $database;
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    public function get($key, $default = '') {
        try {
            $stmt = $this->db->query("SELECT * FROM settings");
            $settings = $stmt->fetchAll();
            
            foreach ($settings as $setting) {
                if (isset($setting['setting_key']) && $setting['setting_key'] == $key) {
                    return $setting['setting_value'] ?? $default;
                }
            }
        } catch (Exception $e) {
            // اگر جدول settings وجود نداشت یا خطایی رخ داد
        }
        
        return $default;
    }
    
    public function set($key, $value) {
        try {
            $stmt = $this->db->prepare("INSERT OR REPLACE INTO settings (setting_key, setting_value) VALUES (?, ?)");
            return $stmt->execute([$key, $value]);
        } catch (Exception $e) {
            return false;
        }
    }
    
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM settings");
        $settings = [];
        $rows = $stmt->fetchAll();
        foreach ($rows as $row) {
            if (isset($row['setting_key'])) {
                $settings[$row['setting_key']] = $row['setting_value'] ?? '';
            }
        }
        return $settings;
    }
}

// توابع کمکی
function generateRandomString($length = 16) {
    return bin2hex(random_bytes($length / 2));
}

function createSlug($string) {
    // حذف کاراکترهای خاص
    $string = preg_replace('/[^a-zA-Z0-9\s\-]/', '', $string);
    // تبدیل به حروف کوچک
    $string = strtolower(trim($string));
    // جایگزینی فاصله با خط تیره
    $string = preg_replace('/[\s]+/', '-', $string);
    // حذف خط تیره‌های اضافی
    $string = preg_replace('/-+/', '-', $string);
    return $string;
}

function checkAdminLogin() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

// تنظیم تم
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'dark';
?>
