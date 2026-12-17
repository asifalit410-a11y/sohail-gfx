<?php
// =============================================================
// Sohail GFX - Secure Admin Dashboard & Order Management
// =============================================================

// Secure session initiation
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
session_start();

require_once __DIR__ . '/config/db.php';
$settings = file_exists(__DIR__ . '/config/settings.php') ? require __DIR__ . '/config/settings.php' : [];

// CSRF Token Generation
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$login_error = '';
$action_msg = '';

// Handle Logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
    header('Location: admin.php');
    exit;
}

// Handle Login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_submit'])) {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $login_error = 'Security session expired. Please refresh and try again.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $authenticated = false;
        $admin_name = 'Admin';

        // 1. Try DB lookup
        if ($pdo) {
            try {
                $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = :u LIMIT 1");
                $stmt->execute([':u' => $username]);
                $adminRow = $stmt->fetch();
                if ($adminRow && password_verify($password, $adminRow['password_hash'])) {
                    $authenticated = true;
                    $admin_name = $adminRow['name'];
                }
            } catch (Exception $e) {}
        }

        // 2. Fallback to settings.php hash
        if (!$authenticated && isset($settings['admin'])) {
            if ($username === ($settings['admin']['default_username'] ?? 'admin')) {
                if (password_verify($password, $settings['admin']['default_hash'] ?? '')) {
                    $authenticated = true;
                    $admin_name = 'Sohail Admin';
                }
            }
        }

        if ($authenticated) {
            session_regenerate_id(true);
            $_SESSION['admin_logged'] = true;
            $_SESSION['admin_user'] = $username;
            $_SESSION['admin_name'] = $admin_name;
            header('Location: admin.php');
            exit;
        } else {
            $login_error = 'Invalid username or password. Please try again.';
        }
    }
}

// Check Authentication
$is_logged_in = !empty($_SESSION['admin_logged']);

// If Logged in, handle status updates & data fetching
$orders = [];
$messages = [];
$subscribers = [];
$client_reviews = [];

if ($is_logged_in) {
    // Handle Order Status Update
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_order_status'])) {
        $token = $_POST['csrf_token'] ?? '';
        if (hash_equals($_SESSION['csrf_token'], $token)) {
            $ord_num = trim($_POST['order_number'] ?? '');
            $new_status = trim($_POST['status'] ?? '');
            $admin_notes = trim($_POST['admin_notes'] ?? '');

            if (update_order_status($ord_num, $new_status, $admin_notes)) {
                $action_msg = "✓ Order {$ord_num} updated to '{$new_status}' successfully!";
            } else {
                $action_msg = "✗ Could not update order {$ord_num}.";
            }
        }
    }

    // Handle Delete Client Review
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_review'])) {
        $token = $_POST['csrf_token'] ?? '';
        if (hash_equals($_SESSION['csrf_token'], $token)) {
            $rev_id = trim($_POST['review_id'] ?? '');
            if ($rev_id !== '') {
                if ($pdo && ctype_digit($rev_id)) {
                    try {
                        $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = :id");
                        $stmt->execute([':id' => (int)$rev_id]);
                    } catch (Exception $e) {}
                }
                $rfile = __DIR__ . '/data/reviews.json';
                if (file_exists($rfile)) {
                    $rJson = json_decode(file_get_contents($rfile), true) ?: [];
                    $newRJson = array_values(array_filter($rJson, function($item) use ($rev_id) {
                        return (string)($item['id'] ?? '') !== $rev_id;
                    }));
                    @file_put_contents($rfile, json_encode($newRJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
                }
                $action_msg = "✓ Review #{$rev_id} deleted successfully!";
            }
        }
    }

    // Handle Delete Order
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_order'])) {
        $token = $_POST['csrf_token'] ?? '';
        if (hash_equals($_SESSION['csrf_token'], $token)) {
            $del_num = trim($_POST['order_number'] ?? '');
            if (!empty($del_num)) {
                // Delete screenshot if exists
                if ($pdo) {
                    try {
                        $st = $pdo->prepare("SELECT screenshot_path FROM orders WHERE order_number = :n LIMIT 1");
                        $st->execute([':n' => $del_num]);
                        $r = $st->fetch();
                        if ($r && !empty($r['screenshot_path']) && file_exists(__DIR__ . '/' . $r['screenshot_path'])) {
                            @unlink(__DIR__ . '/' . $r['screenshot_path']);
                        }
                        $stmt = $pdo->prepare("DELETE FROM orders WHERE order_number = :n");
                        $stmt->execute([':n' => $del_num]);
                    } catch (Exception $e) {}
                }
                // Delete from JSON
                $file = __DIR__ . '/data/orders.json';
                if (file_exists($file)) {
                    $jsonArr = json_decode(file_get_contents($file), true) ?: [];
                    $newJson = [];
                    foreach ($jsonArr as $jo) {
                        if (($jo['order_number'] ?? '') === $del_num) {
                            if (!empty($jo['screenshot_path']) && file_exists(__DIR__ . '/' . $jo['screenshot_path'])) {
                                @unlink(__DIR__ . '/' . $jo['screenshot_path']);
                            }
                        } else {
                            $newJson[] = $jo;
                        }
                    }
                    file_put_contents($file, json_encode($newJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
                }
                $action_msg = "✓ Order {$del_num} deleted successfully!";
            }
        }
    }

    // Handle Delete Project Inquiry
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_inquiry'])) {
        $token = $_POST['csrf_token'] ?? '';
        if (hash_equals($_SESSION['csrf_token'], $token)) {
            $del_id = trim($_POST['inquiry_id'] ?? '');
            if ($del_id !== '') {
                if ($pdo && ctype_digit($del_id)) {
                    try {
                        $stmt = $pdo->prepare("DELETE FROM contacts WHERE id = :id");
                        $stmt->execute([':id' => (int)$del_id]);
                    } catch (Exception $e) {}
                }
                $mfile = __DIR__ . '/data/messages.json';
                if (file_exists($mfile)) {
                    $mJson = json_decode(file_get_contents($mfile), true) ?: [];
                    $newMJson = array_values(array_filter($mJson, function($item) use ($del_id) {
                        return (string)($item['id'] ?? '') !== $del_id;
                    }));
                    @file_put_contents($mfile, json_encode($newMJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
                }
                $action_msg = "✓ Project inquiry #{$del_id} deleted successfully!";
            }
        }
    }

    // Handle FormSubmit / Email Notification Settings Save
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_email_settings'])) {
        $token = $_POST['csrf_token'] ?? '';
        if (hash_equals($_SESSION['csrf_token'], $token)) {
            $new_email = trim($_POST['inquiry_email'] ?? 'msohailgfx@gmail.com');
            $new_token = trim($_POST['formsubmit_token'] ?? '');
            if (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
                $action_msg = "✗ Please enter a valid receiving email address.";
            } else {
                $cfg_path = __DIR__ . '/config/settings.php';
                $cfg = file_exists($cfg_path) ? (require $cfg_path) : [];
                $cfg['inquiry_email'] = $new_email;
                $cfg['formsubmit_token'] = $new_token;
                $export = "<?php\nreturn " . var_export($cfg, true) . ";\n";
                if (@file_put_contents($cfg_path, $export) !== false) {
                    $settings = $cfg;
                    $action_msg = "✓ Email notification settings saved successfully!";
                } else {
                    $action_msg = "✗ Could not write config/settings.php.";
                }
            }
        }
    }

    // Fetch Orders from DB and JSON, then merge by order_number
    $dbOrders = [];
    if ($pdo) {
        try {
            $stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC");
            $dbOrders = $stmt->fetchAll();
        } catch (Exception $e) {}
    }

    $jsonOrders = [];
    $file = __DIR__ . '/data/orders.json';
    if (file_exists($file)) {
        $jsonOrders = json_decode(file_get_contents($file), true) ?: [];
    }

    // Merge by order_number
    $mergedMap = [];
    foreach ($dbOrders as $o) {
        if (!empty($o['order_number'])) {
            $mergedMap[$o['order_number']] = $o;
        }
    }
    foreach ($jsonOrders as $o) {
        if (!empty($o['order_number'])) {
            if (!isset($mergedMap[$o['order_number']])) {
                $mergedMap[$o['order_number']] = $o;
            } else {
                if (!empty($o['admin_notes']) && empty($mergedMap[$o['order_number']]['admin_notes'])) {
                    $mergedMap[$o['order_number']]['admin_notes'] = $o['admin_notes'];
                }
            }
        }
    }

    $orders = array_values($mergedMap);
    usort($orders, function($a, $b) {
        return strtotime($b['created_at'] ?? 'now') - strtotime($a['created_at'] ?? 'now');
    });

    // Fetch Messages
    if ($pdo) {
        try {
            $stmt = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC");
            $messages = $stmt->fetchAll();
        } catch (Exception $e) {}
    }
    if (empty($messages)) {
        $file = __DIR__ . '/data/messages.json';
        if (file_exists($file)) {
            $messages = array_reverse(json_decode(file_get_contents($file), true) ?: []);
        }
    }

    // Fetch Subscribers
    if ($pdo) {
        try {
            $stmt = $pdo->query("SELECT * FROM newsletter_subscribers ORDER BY created_at DESC");
            $subscribers = $stmt->fetchAll();
        } catch (Exception $e) {}
    }
    // Fetch Submitted Client Reviews
    if ($pdo) {
        try {
            $stmt = $pdo->query("SELECT * FROM reviews ORDER BY id DESC");
            $client_reviews = $stmt->fetchAll();
        } catch (Exception $e) {}
    }
    if (empty($client_reviews)) {
        $rfile = __DIR__ . '/data/reviews.json';
        if (file_exists($rfile)) {
            $client_reviews = array_reverse(json_decode(file_get_contents($rfile), true) ?: []);
        }
    }
    // Fetch Company Payment Accounts
    $payment_accounts = get_payment_accounts();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $is_logged_in ? 'Admin Portal &bull; Sohail GFX' : 'Admin Login &bull; Sohail GFX' ?></title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Inter+Tight:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{--bg:#f6f5f1;--ink:#111;--card:#ffffff;--mute:#77756f;--line:#e2e0d8}
body{margin:0;background:var(--bg);font-family:'Inter Tight',system-ui,sans-serif;color:var(--ink);padding:clamp(20px,4vw,40px) clamp(16px,4vw,40px)}
.container{max-width:1280px;margin:0 auto}
header{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px;margin-bottom:32px;padding-bottom:20px;border-bottom:1px solid var(--line)}
.brand{font-family:'Outfit',sans-serif;font-size:24px;font-weight:700}
.brand span{color:#8f6a36}
.nav-links{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
.btn{display:inline-flex;align-items:center;gap:6px;padding:10px 18px;border-radius:999px;font-size:13px;font-weight:600;text-decoration:none;border:1px solid transparent;cursor:pointer;transition:all .2s}
.btn.dark{background:#111;color:#fff}
.btn.dark:hover{background:#2a2a2a}
.btn.light{background:var(--card);color:#111;border-color:var(--line)}
.btn.light:hover{background:#fff}
.btn.sm{padding:6px 12px;font-size:12px}
.btn.danger{background:#fee2e2;color:#991b1b;border-color:#fca5a5}
.btn.danger:hover{background:#fecaca}

/* Login Box */
.login-wrap{min-height:75vh;display:flex;align-items:center;justify-content:center}
.login-box{background:#fff;border:1px solid var(--line);border-radius:24px;box-shadow:0 24px 60px rgba(0,0,0,.06);padding:clamp(28px,5vw,44px);width:100%;max-width:440px}
.login-box h2{margin:0 0 8px;font:700 28px 'Outfit',sans-serif;letter-spacing:-.03em}
.login-box p{margin:0 0 24px;font-size:13px;color:var(--mute)}
.login-input{width:100%;border:1px solid #dcdad4;background:#fcfbf9;border-radius:12px;padding:12px 14px;font:14px 'Inter Tight',sans-serif;box-sizing:border-box;margin-bottom:14px;outline:none}
.login-input:focus{border-color:#111;background:#fff}
.login-btn{width:100%;padding:14px;background:#111;color:#fff;border:0;border-radius:999px;font:600 14px 'Inter Tight',sans-serif;cursor:pointer;transition:background .2s}
.login-btn:hover{background:#2b2b2b}
.alert-box{padding:12px 16px;border-radius:12px;font-size:13px;font-weight:500;margin-bottom:18px}
.alert-box.err{background:#fee2e2;color:#991b1b;border:1px solid #fca5a5}
.alert-box.succ{background:#dcfce7;color:#166534;border:1px solid #86efac}

/* Dashboard Grid & Cards */
.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:32px}
.stat-card{background:var(--card);border-radius:20px;padding:20px 22px;box-shadow:0 10px 30px rgba(0,0,0,.04);border:1px solid var(--line)}
.stat-card span{display:block;font-size:12px;color:var(--mute);margin-bottom:6px;font-weight:500}
.stat-card b{display:block;font-size:32px;font-family:'Outfit',sans-serif;font-weight:700}
.stat-card.alert-card{border-color:#f59e0b;background:#fffdfa}

.badge-status{display:inline-flex;align-items:center;gap:6px;font-size:11px;padding:4px 10px;border-radius:999px;font-weight:600}
.badge-status.live{background:#e7f7ed;color:#186938}
.badge-status.file{background:#fef3c7;color:#92400e}

.section{background:var(--card);border-radius:24px;padding:28px clamp(16px,3vw,32px);box-shadow:0 12px 35px rgba(0,0,0,.05);border:1px solid var(--line);margin-bottom:32px}
.section h2{margin:0 0 16px;font-family:'Outfit',sans-serif;font-size:22px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px}
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse;font-size:13px;text-align:left}
th{padding:12px 14px;background:#f9f8f5;border-bottom:1px solid var(--line);color:var(--mute);font-weight:600;white-space:nowrap}
td{padding:14px;border-bottom:1px solid #f0eee9;vertical-align:middle}
tr:hover td{background:#faf9f6}

/* Status Pills */
.pill-status{display:inline-block;padding:4px 10px;border-radius:999px;font-size:11px;font-weight:700;white-space:nowrap}
.pill-status.under-review{background:#fff3cd;color:#856404}
.pill-status.verified{background:#cce5ff;color:#004085}
.pill-status.in-progress{background:#e2dcf7;color:#3b2c85}
.pill-status.completed{background:#d4edda;color:#155724}
.pill-status.rejected{background:#f8d7da;color:#721c24}
.pill-status.pending{background:#e2e3e5;color:#383d41}

.receipt-thumb{width:46px;height:46px;object-fit:cover;border-radius:8px;border:1px solid #ddd;cursor:pointer;transition:transform .2s}
.receipt-thumb:hover{transform:scale(1.1)}
.empty{text-align:center;padding:40px 20px;color:var(--mute);font-size:14px}

/* Screenshot Preview Modal */
.img-modal{display:none;position:fixed;inset:0;z-index:300;background:rgba(0,0,0,.85);align-items:center;justify-content:center;padding:20px}
.img-modal.active{display:flex}
.img-modal-content{position:relative;background:#fff;border-radius:20px;padding:20px;max-width:85vw;max-height:90vh;display:flex;flex-direction:column;align-items:center}
.img-modal-content img{max-width:100%;max-height:75vh;object-fit:contain;border-radius:10px}
.img-modal-close{position:absolute;top:10px;right:14px;background:#111;color:#fff;border:0;width:32px;height:32px;border-radius:50%;font-size:16px;cursor:pointer}
</style>
</head>
<body>
<div class="container">

<?php if (!$is_logged_in): ?>
  <!-- ========================================== -->
  <!-- 1. ADMIN LOGIN FORM                        -->
  <!-- ========================================== -->
  <div class="login-wrap">
    <div class="login-box">
      <div style="font-size:32px;margin-bottom:8px;">🔒</div>
      <h2>Admin Portal</h2>
      <p>Sign in to manage client orders, verify payments, and view project inquiries.</p>

      <?php if (!empty($login_error)): ?>
        <div class="alert-box err"><?= htmlspecialchars($login_error) ?></div>
      <?php endif; ?>

      <form method="POST" action="admin.php">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
        
        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">Username</label>
        <input type="text" name="username" class="login-input" placeholder="Enter username" autocomplete="off" required autofocus>

        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">Password</label>
        <div style="position:relative;margin-bottom:14px;">
          <input type="password" name="password" id="loginPasswordInput" class="login-input" placeholder="Enter password" autocomplete="new-password" style="margin-bottom:0;padding-right:44px;" required>
          <button type="button" id="togglePasswordBtn" onclick="togglePasswordEye()" aria-label="Toggle password visibility" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;padding:6px;display:flex;align-items:center;color:#666;" title="Show/Hide Password">
            <svg id="eyeOpenSvg" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
            <svg id="eyeClosedSvg" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
          </button>
        </div>

        <button type="submit" name="login_submit" class="login-btn">Log In to Dashboard →</button>
      </form>

      <div style="margin-top:20px;padding-top:16px;border-top:1px solid #eee;font-size:12px;color:var(--mute);text-align:center;">
        <a href="index.php" style="display:inline-block;color:#2557e8;text-decoration:none;font-weight:600;">← Back to Website</a>
      </div>
    </div>
  </div>

<?php else: ?>
  <!-- ========================================== -->
  <!-- 2. FULL AUTHENTICATED DASHBOARD            -->
  <!-- ========================================== -->
  <header>
    <div>
      <div class="brand">Sohail GFX <span>Admin Portal</span></div>
      <div style="font-size:12px;color:var(--mute);margin-top:4px">
        Logged in as: <strong><?= htmlspecialchars($_SESSION['admin_user'] ?? 'admin') ?></strong> &bull;
        Engine: <span class="badge-status <?= $db_connected ? 'live' : 'file' ?>">
          <?= $db_connected ? '● MySQL: uuhp' : '● Local JSON Storage' ?>
        </span>
      </div>
    </div>
    <div class="nav-links">
      <a href="index.php" target="_blank" class="btn light">View Live Site ↗</a>
      <a href="setup_db.php" class="btn light">Database Setup</a>
      <a href="admin.php" class="btn light">Refresh ⟳</a>
      <a href="admin.php?action=logout" class="btn danger">Logout 🚪</a>
    </div>
  </header>

  <?php if (!empty($action_msg)): ?>
    <div class="alert-box <?= strpos($action_msg, '✓') !== false ? 'succ' : 'err' ?>"><?= htmlspecialchars($action_msg) ?></div>
  <?php endif; ?>

  <!-- Stats Grid -->
  <?php
    $underReviewCount = 0;
    $verifiedCount = 0;
    $completedCount = 0;
    foreach ($orders as $ord) {
        $st = $ord['status'] ?? '';
        if ($st === 'Payment Under Review') $underReviewCount++;
        elseif ($st === 'Payment Verified' || $st === 'Order In Progress') $verifiedCount++;
        elseif ($st === 'Order Completed') $completedCount++;
    }
  ?>
  <div class="stats-grid">
    <div class="stat-card <?= $underReviewCount > 0 ? 'alert-card' : '' ?>">
      <span>🔔 Needs Review</span>
      <b style="color:<?= $underReviewCount > 0 ? '#b45309' : '#111' ?>"><?= $underReviewCount ?></b>
    </div>
    <div class="stat-card">
      <span>Total Client Orders</span>
      <b><?= count($orders) ?></b>
    </div>
    <div class="stat-card">
      <span>Active / Verified</span>
      <b><?= $verifiedCount ?></b>
    </div>
    <div class="stat-card">
      <span>Completed Orders</span>
      <b style="color:#15803d;"><?= $completedCount ?></b>
    </div>
    <div class="stat-card">
      <span>Project Inquiries</span>
      <b><?= count($messages) ?></b>
    </div>
    <div class="stat-card">
      <span>Subscribers</span>
      <b><?= count($subscribers) ?></b>
    </div>
  </div>

  <!-- SECTION 1: CUSTOMER ORDERS & PAYMENTS -->
  <div class="section">
    <h2>
      <span>Customer Orders &amp; Payment Verifications (<?= count($orders) ?>)</span>
      <div style="font-size:13px;display:flex;gap:8px;">
        <input type="text" id="orderSearchInput" placeholder="Search orders..." style="padding:6px 12px;border:1px solid #ddd;border-radius:999px;font:13px 'Inter Tight',sans-serif;outline:none;">
      </div>
    </h2>

    <?php if (empty($orders)): ?>
      <div class="empty">No customer orders booked yet. Customers can book and pay from the website!</div>
    <?php else: ?>
      <div class="table-wrap">
        <table id="ordersTable">
          <thead>
            <tr>
              <th>Order ID</th>
              <th>Customer</th>
              <th>Service &amp; Amount</th>
              <th>Payment Details</th>
              <th>Proof / Screenshot</th>
              <th>Status</th>
              <th>Manage Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($orders as $o): ?>
              <?php
                $s = $o['status'] ?? 'Payment Under Review';
                $pillCls = 'pending';
                if ($s === 'Payment Verified') $pillCls = 'verified';
                elseif ($s === 'Payment Under Review') $pillCls = 'under-review';
                elseif ($s === 'Order In Progress') $pillCls = 'in-progress';
                elseif ($s === 'Order Completed') $pillCls = 'completed';
                elseif ($s === 'Payment Rejected') $pillCls = 'rejected';

                $waClean = preg_replace('/[^0-9]/', '', $o['whatsapp'] ?? '');
                $screenshot = $o['screenshot_path'] ?? '';
              ?>
              <tr>
                <td>
                  <strong style="font-family:monospace;font-size:14px;"><?= htmlspecialchars($o['order_number'] ?? 'N/A') ?></strong><br>
                  <small style="color:var(--mute);"><?= htmlspecialchars($o['created_at'] ?? '') ?></small>
                </td>
                <td>
                  <strong><?= htmlspecialchars($o['customer_name'] ?? 'N/A') ?></strong><br>
                  <a href="https://wa.me/<?= $waClean ?>" target="_blank" style="color:#16a34a;font-weight:600;text-decoration:none;">💬 <?= htmlspecialchars($o['whatsapp'] ?? '') ?></a><br>
                  <a href="mailto:<?= htmlspecialchars($o['email'] ?? '') ?>" style="color:#2557e8;font-size:12px;"><?= htmlspecialchars($o['email'] ?? '') ?></a>
                </td>
                <td>
                  <strong><?= htmlspecialchars($o['service'] ?? 'N/A') ?></strong><br>
                  <span style="font-size:13px;font-weight:700;color:#8f6a36;"><?= htmlspecialchars($o['amount'] ?? '') ?></span>
                  <details style="margin-top:4px;font-size:11px;color:#555;">
                    <summary style="cursor:pointer;color:#888;">View Brief</summary>
                    <p style="margin:4px 0;white-space:pre-wrap;"><?= htmlspecialchars($o['description'] ?? '') ?></p>
                    <?php if (!empty($o['requirements'])): ?>
                      <p style="margin:2px 0;color:#666;"><strong>Req:</strong> <?= htmlspecialchars($o['requirements']) ?></p>
                    <?php endif; ?>
                  </details>
                </td>
                <td>
                  <span class="tag-badge"><?= htmlspecialchars($o['payment_method'] ?? 'N/A') ?></span><br>
                  <div style="font-size:12px;margin-top:4px;">
                    <span style="color:#777;">TID:</span> <strong><?= htmlspecialchars($o['transaction_id'] ?? 'N/A') ?></strong>
                  </div>
                </td>
                <td>
                  <?php if (!empty($screenshot) && file_exists(__DIR__ . '/' . $screenshot)): ?>
                    <img src="<?= htmlspecialchars($screenshot) ?>" class="receipt-thumb" onclick="openReceiptModal('<?= htmlspecialchars($screenshot) ?>', '<?= htmlspecialchars($o['order_number'] ?? '') ?>', '<?= htmlspecialchars($o['transaction_id'] ?? '') ?>')" title="Click to inspect receipt">
                  <?php elseif (!empty($screenshot)): ?>
                    <a href="<?= htmlspecialchars($screenshot) ?>" target="_blank" class="btn light sm">View Proof</a>
                  <?php else: ?>
                    <span style="color:var(--mute);font-size:12px;">No file</span>
                  <?php endif; ?>
                </td>
                <td>
                  <span class="pill-status <?= $pillCls ?>"><?= htmlspecialchars($s) ?></span>
                  <?php if (!empty($o['admin_notes'])): ?>
                    <div style="font-size:11px;color:#666;margin-top:4px;">
                      <em>Note: <?= htmlspecialchars($o['admin_notes']) ?></em>
                    </div>
                  <?php endif; ?>
                </td>
                <td>
                  <form method="POST" action="admin.php" style="display:flex;flex-direction:column;gap:6px;">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                    <input type="hidden" name="order_number" value="<?= htmlspecialchars($o['order_number'] ?? '') ?>">
                    
                    <select name="status" style="padding:5px 8px;border-radius:8px;border:1px solid #ccc;font-size:12px;">
                      <option value="Payment Under Review" <?= $s==='Payment Under Review'?'selected':'' ?>>Under Review</option>
                      <option value="Payment Verified" <?= $s==='Payment Verified'?'selected':'' ?>>Verify Payment ✓</option>
                      <option value="Order In Progress" <?= $s==='Order In Progress'?'selected':'' ?>>In Progress ⚙</option>
                      <option value="Order Completed" <?= $s==='Order Completed'?'selected':'' ?>>Completed ★</option>
                      <option value="Payment Rejected" <?= $s==='Payment Rejected'?'selected':'' ?>>Reject ✗</option>
                    </select>

                    <input type="text" name="admin_notes" placeholder="Optional note to client" value="<?= htmlspecialchars($o['admin_notes'] ?? '') ?>" style="padding:4px 8px;border-radius:6px;border:1px solid #ddd;font-size:11px;">
                    
                    <button type="submit" name="update_order_status" class="btn dark sm" style="align-self:flex-start;">Update</button>
                    </form>
                    <form method="POST" action="admin.php" style="margin-top:6px;" onsubmit="return confirm('⚠️ Are you sure you want to permanently delete order <?= htmlspecialchars($o['order_number'] ?? '') ?>?');">
                      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                      <input type="hidden" name="order_number" value="<?= htmlspecialchars($o['order_number'] ?? '') ?>">
                      <input type="hidden" name="delete_order" value="1">
                      <button type="submit" class="btn danger sm" style="width:100%;justify-content:center;font-size:11px;padding:3px 8px;">🗑️ Delete Order</button>
                    </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

  <!-- SECTION 2: CLIENT PROJECT INQUIRIES (HIRE ME) -->
  <div class="section">
    <h2>Client Project Inquiries (Hire Me) <span style="font-size:13px;font-weight:500;color:var(--mute)"><?= count($messages) ?> total</span></h2>
    <?php if (empty($messages)): ?>
      <div class="empty">No project inquiries yet. Test the "Hire me" button on the website!</div>
    <?php else: ?>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Client Details</th>
              <th>Service &amp; Budget</th>
              <th>Project Description &amp; Requirements</th>
              <th>Date</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($messages as $i => $m): ?>
              <?php $inq_id = (string)($m['id'] ?? ''); ?>
              <tr>
                <td><strong>#<?= htmlspecialchars($inq_id ?: (string)($i + 1)) ?></strong></td>
                <td>
                  <strong><?= htmlspecialchars($m['name'] ?? 'N/A') ?></strong><br>
                  <a href="mailto:<?= htmlspecialchars($m['email'] ?? '') ?>" style="color:#2557e8;font-size:12.5px;"><?= htmlspecialchars($m['email'] ?? '') ?></a>
                  <?php if (!empty($m['phone'])): ?>
                    <div style="font-size:12px;color:#444;margin-top:3px;">📞 <?= htmlspecialchars($m['phone']) ?></div>
                  <?php endif; ?>
                </td>
                <td>
                  <span class="tag-badge"><?= htmlspecialchars($m['service'] ?? 'General') ?></span>
                  <div style="margin-top:6px;font-size:13px;">
                    <span style="color:var(--mute);font-size:11.5px;">Budget:</span>
                    <strong style="color:#15803d;"><?= htmlspecialchars($m['budget'] ?? 'N/A') ?></strong>
                  </div>
                </td>
                <td style="max-width:380px;">
                  <div style="white-space:pre-wrap;line-height:1.45;"><?= htmlspecialchars($m['message'] ?? '') ?></div>
                  <?php if (!empty($m['additional_requirements'])): ?>
                    <div style="margin-top:8px;padding:6px 10px;background:#f9f8f5;border-left:3px solid #8f6a36;border-radius:4px;font-size:12px;color:#444;">
                      <strong>Additional Requirements:</strong> <?= htmlspecialchars($m['additional_requirements']) ?>
                    </div>
                  <?php endif; ?>
                </td>
                <td style="color:var(--mute);white-space:nowrap;font-size:12px;"><?= htmlspecialchars($m['created_at'] ?? '') ?></td>
                <td style="white-space:nowrap;">
                  <a href="mailto:<?= htmlspecialchars($m['email'] ?? '') ?>?subject=<?= rawurlencode('Re: ' . ($m['service'] ?? 'Project Inquiry') . ' - Sohail GFX') ?>" class="btn dark sm" style="margin-bottom:6px;">✉️ Reply</a>
                  <?php if ($inq_id !== ''): ?>
                    <form method="POST" action="admin.php" onsubmit="return confirm('Delete inquiry #<?= htmlspecialchars($inq_id) ?>?');">
                      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                      <input type="hidden" name="inquiry_id" value="<?= htmlspecialchars($inq_id) ?>">
                      <input type="hidden" name="delete_inquiry" value="1">
                      <button type="submit" class="btn danger sm">🗑️ Delete</button>
                    </form>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

  <!-- SECTION 3: NEWSLETTER SUBSCRIBERS -->
  <div class="section">
    <h2>Newsletter Subscribers <span style="font-size:13px;font-weight:500;color:var(--mute)"><?= count($subscribers) ?> total</span></h2>
    <?php if (empty($subscribers)): ?>
      <div class="empty">No subscribers yet. Enter an email in the footer newsletter box to test!</div>
    <?php else: ?>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Email Address</th>
              <th>Subscribed At</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($subscribers as $i => $s): ?>
              <tr>
                <td><?= $i + 1 ?></td>
                <td><strong><?= htmlspecialchars($s['email'] ?? '') ?></strong></td>
                <td style="color:var(--mute)"><?= htmlspecialchars($s['created_at'] ?? '') ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

  <!-- SECTION 4: CLIENT SUBMITTED REVIEWS -->
  <div class="section">
    <h2>Client Submitted Reviews <span style="font-size:13px;font-weight:500;color:var(--mute)"><?= count($client_reviews) ?> total</span></h2>
    <?php if (empty($client_reviews)): ?>
      <div class="empty">No client-submitted reviews yet. Visitors can submit reviews using the "Write a Client Review" button on the homepage.</div>
    <?php else: ?>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Client</th>
              <th>Rating</th>
              <th>Review Comment</th>
              <th>Date</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($client_reviews as $i => $cr): ?>
              <?php
                $cr_id = (string)($cr['id'] ?? '');
                $cr_rating = max(1, min(5, (int)($cr['rating'] ?? 5)));
              ?>
              <tr>
                <td><strong>#<?= htmlspecialchars($cr_id ?: (string)($i + 1)) ?></strong></td>
                <td>
                  <strong><?= htmlspecialchars($cr['name'] ?? 'Client') ?></strong><br>
                  <span style="font-size:12px;color:var(--mute);"><?= htmlspecialchars($cr['location'] ?? '') ?></span>
                </td>
                <td style="color:#e0a526;white-space:nowrap;font-size:14px;"><?= str_repeat('★', $cr_rating) . str_repeat('☆', 5 - $cr_rating) ?></td>
                <td style="max-width:400px;white-space:pre-wrap;"><?= htmlspecialchars($cr['comment'] ?? '') ?></td>
                <td style="color:var(--mute);white-space:nowrap;font-size:12px;"><?= htmlspecialchars($cr['created_at'] ?? '') ?></td>
                <td>
                  <?php if ($cr_id !== ''): ?>
                    <form method="POST" action="admin.php" onsubmit="return confirm('Delete review #<?= htmlspecialchars($cr_id) ?>?');">
                      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                      <input type="hidden" name="review_id" value="<?= htmlspecialchars($cr_id) ?>">
                      <input type="hidden" name="delete_review" value="1">
                      <button type="submit" class="btn danger sm">🗑️ Delete</button>
                    </form>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

  <!-- SECTION 5: EMAIL NOTIFICATION CONFIGURATION (FORMSUBMIT) -->
  <div class="section">
    <h2>Email Notification Settings (FormSubmit)</h2>
    <p style="font-size:13px;color:var(--mute);margin:0 0 16px;">
      Receiving Gmail address and optional FormSubmit random hash token (if FormSubmit asks to activate again on localhost, paste the hash string shown after clicking "Activate Form").
    </p>
    <form method="POST" action="admin.php" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:14px;align-items:end;">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
      <div>
        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">Receiving Email Address</label>
        <input type="email" name="inquiry_email" class="login-input" style="margin-bottom:0;" value="<?= htmlspecialchars($settings['inquiry_email'] ?? 'msohailgfx@gmail.com') ?>" required>
      </div>
      <div>
        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">FormSubmit Alias Token (Optional)</label>
        <input type="text" name="formsubmit_token" class="login-input" style="margin-bottom:0;" placeholder="e.g. c277d8d5f1... or leave blank" value="<?= htmlspecialchars($settings['formsubmit_token'] ?? '') ?>">
      </div>
      <div>
        <button type="submit" name="save_email_settings" class="btn dark">Save Email Settings ✓</button>
      </div>
    </form>
  </div>

<?php endif; ?>

</div>

<!-- Screenshot Fullscreen Modal -->
<div class="img-modal" id="receiptModal" onclick="closeReceiptModal(event)">
  <div class="img-modal-content">
    <button type="button" class="img-modal-close" onclick="closeReceiptModalDirect()">✕</button>
    <div style="margin-bottom:10px;text-align:center;">
      <h4 id="receiptModalTitle" style="margin:0;font:700 16px 'Outfit',sans-serif;">Payment Receipt</h4>
      <span id="receiptModalTid" style="font-size:12px;color:var(--mute);"></span>
    </div>
    <img id="receiptModalImg" src="" alt="Payment Receipt">
  </div>
</div>

<script>
function togglePasswordEye() {
  var pwd = document.getElementById('loginPasswordInput');
  var openSvg = document.getElementById('eyeOpenSvg');
  var closedSvg = document.getElementById('eyeClosedSvg');
  if (!pwd) return;
  if (pwd.type === 'password') {
    pwd.type = 'text';
    if (openSvg) openSvg.style.display = 'none';
    if (closedSvg) closedSvg.style.display = 'block';
  } else {
    pwd.type = 'password';
    if (openSvg) openSvg.style.display = 'block';
    if (closedSvg) closedSvg.style.display = 'none';
  }
}

function openReceiptModal(src, ordNum, tid) {
  document.getElementById('receiptModalImg').src = src;
  document.getElementById('receiptModalTitle').textContent = 'Receipt: ' + ordNum;
  document.getElementById('receiptModalTid').textContent = 'Transaction ID: ' + tid;
  document.getElementById('receiptModal').classList.add('active');
}
function closeReceiptModal(e) {
  if (e.target === document.getElementById('receiptModal')) {
    document.getElementById('receiptModal').classList.remove('active');
  }
}
function closeReceiptModalDirect() {
  document.getElementById('receiptModal').classList.remove('active');
}

// Live Search Filter
var searchInput = document.getElementById('orderSearchInput');
if (searchInput) {
  searchInput.addEventListener('keyup', function() {
    var val = this.value.toLowerCase();
    var rows = document.querySelectorAll('#ordersTable tbody tr');
    rows.forEach(function(row) {
      row.style.display = row.textContent.toLowerCase().includes(val) ? '' : 'none';
    });
  });
}
</script>

</body>
</html>
