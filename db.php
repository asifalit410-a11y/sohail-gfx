<?php
// Database configuration & schema initializer for Sohail GFX
// Compatible with MySQL 8.0, 8.4+, MariaDB, and local JSON storage fallback

$settings = file_exists(__DIR__ . '/settings.php') ? require __DIR__ . '/settings.php' : [];

$db_host = getenv('DB_HOST') ?: '127.0.0.1';
$db_name = getenv('DB_NAME') ?: 'uuhp';
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASS') ?: '';

$pdo = null;
$db_connected = false;
$db_error = null;

try {
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT            => 2,
    ];
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, $options);
    $db_connected = true;

    // 1. Table for Contact / Hire Me inquiries
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS contacts (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            phone VARCHAR(40) DEFAULT '',
            service VARCHAR(100) DEFAULT '',
            budget VARCHAR(50) DEFAULT '',
            additional_requirements TEXT DEFAULT NULL,
            message TEXT NOT NULL,
            ip_address VARCHAR(45) DEFAULT '',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");

    // Ensure existing contacts table has phone & additional_requirements columns (MySQL 8.4 compatible)
    try {
        $cols = $pdo->query("SHOW COLUMNS FROM contacts")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('phone', $cols, true)) {
            $pdo->exec("ALTER TABLE contacts ADD COLUMN phone VARCHAR(40) DEFAULT '' AFTER email");
        }
        if (!in_array('additional_requirements', $cols, true)) {
            $pdo->exec("ALTER TABLE contacts ADD COLUMN additional_requirements TEXT DEFAULT NULL AFTER budget");
        }
    } catch (Exception $e) {}

    // 2. Table for Newsletter subscribers
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS newsletter_subscribers (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(150) NOT NULL UNIQUE,
            ip_address VARCHAR(45) DEFAULT '',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");

    // 3. Table for Orders & Payment Verification
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS orders (
            id INT AUTO_INCREMENT PRIMARY KEY,
            order_number VARCHAR(32) NOT NULL UNIQUE,
            customer_name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            whatsapp VARCHAR(30) NOT NULL,
            service VARCHAR(100) NOT NULL,
            description TEXT NOT NULL,
            requirements TEXT DEFAULT NULL,
            payment_method VARCHAR(50) NOT NULL,
            amount VARCHAR(50) NOT NULL,
            transaction_id VARCHAR(100) NOT NULL,
            screenshot_path VARCHAR(255) DEFAULT '',
            status ENUM('Payment Pending', 'Payment Under Review', 'Payment Verified', 'Order In Progress', 'Order Completed', 'Payment Rejected') DEFAULT 'Payment Under Review',
            admin_notes TEXT DEFAULT NULL,
            ip_address VARCHAR(45) DEFAULT '',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_order_num (order_number),
            INDEX idx_status (status),
            INDEX idx_email (email)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");

    // 4. Table for Admin Accounts
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS admins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");

    // 5. Table for Company Payment Accounts
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS payment_accounts (
            id VARCHAR(50) PRIMARY KEY,
            type VARCHAR(50) NOT NULL,
            name VARCHAR(100) NOT NULL,
            badge VARCHAR(100) DEFAULT '',
            account_title VARCHAR(100) NOT NULL,
            account_number VARCHAR(100) NOT NULL,
            bank_name VARCHAR(100) DEFAULT '',
            iban VARCHAR(100) DEFAULT '',
            instructions TEXT DEFAULT NULL,
            qr_image VARCHAR(255) DEFAULT '',
            is_active TINYINT(1) DEFAULT 1,
            sort_order INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");

    // 6. Table for Client Reviews
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS reviews (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            location VARCHAR(120) DEFAULT '',
            rating TINYINT NOT NULL DEFAULT 5,
            comment TEXT NOT NULL,
            badge_color VARCHAR(20) DEFAULT '#111111',
            ip_address VARCHAR(45) DEFAULT '',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");

    // Seed default admin if table is empty
    $chkAdmin = $pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();
    if ($chkAdmin == 0 && isset($settings['admin']['default_hash'])) {
        $stmtInit = $pdo->prepare("INSERT INTO admins (username, password_hash, name, email) VALUES (:u, :p, :n, :e)");
        $stmtInit->execute([
            ':u' => $settings['admin']['default_username'] ?? 'admin',
            ':p' => $settings['admin']['default_hash'],
            ':n' => 'Sohail Admin',
            ':e' => 'sohailgfx@example.com'
        ]);
    }

} catch (Exception $e) {
    $pdo = null;
    $db_connected = false;
    $db_error = $e->getMessage();
}

// -----------------------------------------------------------------
// Helper Functions: File Storage, Fallback, & Order Management
// -----------------------------------------------------------------

/**
 * Save data to JSON file as fallback or backup
 */
function save_to_json_fallback($filename, $data) {
    $dir = __DIR__ . '/../data';
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
    $file = $dir . '/' . $filename;
    $items = [];
    if (file_exists($file)) {
        $content = @file_get_contents($file);
        $items = json_decode($content, true) ?: [];
    }
    if (!isset($data['id'])) {
        $data['id'] = count($items) + 1;
    }
    if (!isset($data['created_at'])) {
        $data['created_at'] = date('Y-m-d H:i:s');
    }
    $items[] = $data;
    @file_put_contents($file, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    return true;
}

/**
 * Retrieve an order by order number from DB or JSON
 */
function get_order_by_number($order_number) {
    global $pdo;
    $order_number = trim($order_number);
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_number = :num LIMIT 1");
            $stmt->execute([':num' => $order_number]);
            $ord = $stmt->fetch();
            if ($ord) return $ord;
        } catch (Exception $e) {}
    }

    // Fallback to JSON
    $file = __DIR__ . '/../data/orders.json';
    if (file_exists($file)) {
        $items = json_decode(file_get_contents($file), true) ?: [];
        foreach ($items as $item) {
            if (isset($item['order_number']) && strcasecmp($item['order_number'], $order_number) === 0) {
                return $item;
            }
        }
    }
    return null;
}

/**
 * Update order status and optional notes
 */
function update_order_status($order_number, $status, $admin_notes = null) {
    global $pdo;
    $allowed = ['Payment Pending', 'Payment Under Review', 'Payment Verified', 'Order In Progress', 'Order Completed', 'Payment Rejected'];
    if (!in_array($status, $allowed)) {
        return false;
    }

    $updated = false;
    if ($pdo) {
        try {
            if ($admin_notes !== null) {
                $stmt = $pdo->prepare("UPDATE orders SET status = :s, admin_notes = :n WHERE order_number = :num");
                $stmt->execute([':s' => $status, ':n' => $admin_notes, ':num' => $order_number]);
            } else {
                $stmt = $pdo->prepare("UPDATE orders SET status = :s WHERE order_number = :num");
                $stmt->execute([':s' => $status, ':num' => $order_number]);
            }
            $updated = true;
        } catch (Exception $e) {}
    }

    // Also update in JSON file
    $file = __DIR__ . '/../data/orders.json';
    if (file_exists($file)) {
        $items = json_decode(file_get_contents($file), true) ?: [];
        foreach ($items as &$item) {
            if (isset($item['order_number']) && strcasecmp($item['order_number'], $order_number) === 0) {
                $item['status'] = $status;
                if ($admin_notes !== null) $item['admin_notes'] = $admin_notes;
                $item['updated_at'] = date('Y-m-d H:i:s');
                $updated = true;
                break;
            }
        }
        @file_put_contents($file, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    return $updated;
}

/**
 * Secure upload directory initialization
 */
function ensure_upload_directory() {
    $dir = __DIR__ . '/../uploads';
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
    // Protect upload directory against script execution
    $htaccess = $dir . '/.htaccess';
    if (!file_exists($htaccess)) {
        $rule = "# Block script execution in uploads directory\n";
        $rule .= "<FilesMatch \"\.(php|phtml|php3|php4|php5|php7|phps|cgi|pl|exe|sh|bat)$\">\n";
        $rule .= "    Order Allow,Deny\n";
        $rule .= "    Deny from all\n";
        $rule .= "</FilesMatch>\n";
        $rule .= "Options -Indexes -ExecCGI\n";
        @file_put_contents($htaccess, $rule);
    }
    return $dir;
}

/**
 * Retrieve all company payment accounts (from DB or JSON fallback)
 */
function get_payment_accounts($only_active = false) {
    global $pdo;
    $accounts = [];

    if ($pdo) {
        try {
            $sql = "SELECT * FROM payment_accounts";
            if ($only_active) $sql .= " WHERE is_active = 1";
            $sql .= " ORDER BY sort_order ASC, id ASC";
            $stmt = $pdo->query($sql);
            $accounts = $stmt->fetchAll();
        } catch (Exception $e) {}
    }

    if (empty($accounts)) {
        $file = __DIR__ . '/../data/payment_accounts.json';
        if (file_exists($file)) {
            $items = json_decode(file_get_contents($file), true) ?: [];
            if ($only_active) {
                $accounts = array_values(array_filter($items, function($a) {
                    return !empty($a['is_active']);
                }));
            } else {
                $accounts = $items;
            }
        }
    }

    return $accounts;
}

/**
 * Save or update a company payment account
 */
function save_payment_account($acc) {
    global $pdo;
    $id = trim($acc['id'] ?? '');
    if (empty($id)) {
        $id = 'acc_' . preg_replace('/[^a-z0-9]/', '', strtolower($acc['type'] ?? 'acc')) . '_' . substr(bin2hex(random_bytes(3)), 0, 5);
        $acc['id'] = $id;
    }

    $saved = false;
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO payment_accounts 
                (id, type, name, badge, account_title, account_number, bank_name, iban, instructions, qr_image, is_active, sort_order)
                VALUES (:id, :type, :name, :badge, :title, :num, :bank, :iban, :inst, :qr, :active, :sort)
                ON DUPLICATE KEY UPDATE
                    type = VALUES(type),
                    name = VALUES(name),
                    badge = VALUES(badge),
                    account_title = VALUES(account_title),
                    account_number = VALUES(account_number),
                    bank_name = VALUES(bank_name),
                    iban = VALUES(iban),
                    instructions = VALUES(instructions),
                    qr_image = VALUES(qr_image),
                    is_active = VALUES(is_active),
                    sort_order = VALUES(sort_order),
                    updated_at = CURRENT_TIMESTAMP
            ");
            $stmt->execute([
                ':id'     => $acc['id'],
                ':type'   => $acc['type'] ?? 'custom',
                ':name'   => $acc['name'] ?? 'Account',
                ':badge'  => $acc['badge'] ?? '',
                ':title'  => $acc['account_title'] ?? '',
                ':num'    => $acc['account_number'] ?? '',
                ':bank'   => $acc['bank_name'] ?? '',
                ':iban'   => $acc['iban'] ?? '',
                ':inst'   => $acc['instructions'] ?? '',
                ':qr'     => $acc['qr_image'] ?? '',
                ':active' => !empty($acc['is_active']) ? 1 : 0,
                ':sort'   => intval($acc['sort_order'] ?? 0)
            ]);
            $saved = true;
        } catch (Exception $e) {}
    }

    // Always keep JSON fallback in sync
    $file = __DIR__ . '/../data/payment_accounts.json';
    $items = [];
    if (file_exists($file)) {
        $items = json_decode(file_get_contents($file), true) ?: [];
    }
    $found = false;
    foreach ($items as &$it) {
        if ($it['id'] === $acc['id']) {
            $it = array_merge($it, $acc);
            $found = true;
            break;
        }
    }
    if (!$found) {
        $items[] = $acc;
    }
    @file_put_contents($file, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    return $acc;
}

/**
 * Delete a company payment account
 */
function delete_payment_account($acc_id) {
    global $pdo;
    $deleted = false;
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("DELETE FROM payment_accounts WHERE id = :id");
            $stmt->execute([':id' => $acc_id]);
            $deleted = true;
        } catch (Exception $e) {}
    }

    $file = __DIR__ . '/../data/payment_accounts.json';
    if (file_exists($file)) {
        $items = json_decode(file_get_contents($file), true) ?: [];
        $items = array_values(array_filter($items, function($it) use ($acc_id) {
            return $it['id'] !== $acc_id;
        }));
        @file_put_contents($file, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        $deleted = true;
    }
    return $deleted;
}
