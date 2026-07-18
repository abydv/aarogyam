<?php
/**
 * Aarogyam One-Click Web Installer for Shared Hosting
 * ---------------------------------------------------
 * 1. Upload the entire aarogyam/ folder to your hosting.
 * 2. Point your domain document root to aarogyam/public
 *    (or move contents of public/ up if you cannot).
 * 3. Visit /install.php in your browser and follow the wizard.
 * 4. After success, DELETE this file.
 */

$step = $_POST['step'] ?? 'welcome';
$err  = null;
$root = __DIR__;
$envPath = $root . '/.env';

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function write_env(array $cfg): void {
    global $envPath, $root;
    $source = file_exists($envPath) ? file_get_contents($envPath) : file_get_contents($root.'/env');
    $lines = explode("\n", $source);
    $set = function(string &$src, string $key, string $val) {
        $pattern = '/^\s*#?\s*' . preg_quote($key, '/') . '\s*=.*$/m';
        $replacement = $key . " = " . $val;
        if (preg_match($pattern, $src)) $src = preg_replace($pattern, $replacement, $src);
        else $src .= "\n" . $replacement;
    };
    $src = $source;
    $set($src, 'CI_ENVIRONMENT', 'production');
    $set($src, 'app.baseURL', "'".$cfg['baseURL']."'");
    if ($cfg['driver'] === 'MySQLi') {
        $set($src, 'database.default.DBDriver', 'MySQLi');
        $set($src, 'database.default.hostname', $cfg['db_host']);
        $set($src, 'database.default.database', $cfg['db_name']);
        $set($src, 'database.default.username', $cfg['db_user']);
        $set($src, 'database.default.password', $cfg['db_pass']);
        $set($src, 'database.default.port', $cfg['db_port']);
        $set($src, 'database.default.charset', 'utf8mb4');
        $set($src, 'database.default.DBCollat', 'utf8mb4_unicode_ci');
    } else {
        $set($src, 'database.default.DBDriver', 'SQLite3');
        $set($src, 'database.default.database', 'aarogyam.sqlite');
    }
    $set($src, 'razorpay.keyId', "'".$cfg['rzp_key']."'");
    $set($src, 'razorpay.keySecret', "'".$cfg['rzp_secret']."'");
    $set($src, 'email.fromEmail', "'".$cfg['from_email']."'");
    $set($src, 'email.fromName', "'".$cfg['from_name']."'");
    $set($src, 'email.adminEmail', "'".$cfg['admin_email']."'");
    $set($src, 'email.SMTPHost', "'".$cfg['smtp_host']."'");
    $set($src, 'email.SMTPUser', "'".$cfg['smtp_user']."'");
    $set($src, 'email.SMTPPass', "'".$cfg['smtp_pass']."'");
    $set($src, 'email.SMTPPort', $cfg['smtp_port']);
    $set($src, 'contact.phone', "'".$cfg['contact_phone']."'");
    $set($src, 'contact.email', "'".$cfg['contact_email']."'");
    $set($src, 'contact.whatsapp', "'".$cfg['contact_whatsapp']."'");
    $set($src, 'contact.address', "'".$cfg['contact_address']."'");
    file_put_contents($envPath, $src);
}

if ($step === 'install') {
    $cfg = [
        'baseURL' => rtrim($_POST['baseURL'] ?? '', '/') . '/',
        'driver'  => $_POST['driver'] ?? 'MySQLi',
        'db_host' => trim($_POST['db_host'] ?? 'localhost'),
        'db_name' => trim($_POST['db_name'] ?? ''),
        'db_user' => trim($_POST['db_user'] ?? ''),
        'db_pass' => $_POST['db_pass'] ?? '',
        'db_port' => trim($_POST['db_port'] ?? '3306'),
        'rzp_key' => trim($_POST['rzp_key'] ?? ''),
        'rzp_secret' => trim($_POST['rzp_secret'] ?? ''),
        'from_email' => trim($_POST['from_email'] ?? ''),
        'from_name'  => trim($_POST['from_name'] ?? 'Kesav Aarogyam'),
        'admin_email'=> trim($_POST['admin_email'] ?? ''),
        'smtp_host'  => trim($_POST['smtp_host'] ?? ''),
        'smtp_user'  => trim($_POST['smtp_user'] ?? ''),
        'smtp_pass'  => $_POST['smtp_pass'] ?? '',
        'smtp_port'  => trim($_POST['smtp_port'] ?? '587'),
        'contact_phone'   => trim($_POST['contact_phone'] ?? ''),
        'contact_email'   => trim($_POST['contact_email'] ?? ''),
        'contact_whatsapp'=> trim($_POST['contact_whatsapp'] ?? ''),
        'contact_address' => trim($_POST['contact_address'] ?? ''),
    ];
    try {
        // Validate DB
        if ($cfg['driver'] === 'MySQLi') {
            $mysqli = @new mysqli($cfg['db_host'], $cfg['db_user'], $cfg['db_pass'], $cfg['db_name'], (int)$cfg['db_port']);
            if ($mysqli->connect_errno) throw new Exception("DB connect: ".$mysqli->connect_error);
            $mysqli->close();
        } else {
            @touch($root.'/writable/aarogyam.sqlite');
            if (! is_writable($root.'/writable/aarogyam.sqlite')) throw new Exception('writable/ not writable — chmod 777 writable/');
        }
        write_env($cfg);

        // Run migrations + seed via CLI
        chdir($root);
        $out1 = shell_exec('php spark migrate 2>&1');
        $out2 = shell_exec('php spark db:seed DefaultSeeder 2>&1');

        $step = 'done';
        $migrate_out = $out1 . "\n" . $out2;
    } catch (Throwable $e) {
        $err = $e->getMessage();
        $step = 'form';
    }
}
?><!doctype html>
<html><head><title>Aarogyam Installer</title>
<style>
body{font-family:Georgia,serif;background:#f6ecd4;color:#3b2416;margin:0;padding:40px}
.wrap{max-width:720px;margin:0 auto;background:#fbf5e4;border:2px solid #b58a3c;padding:30px;box-shadow:0 6px 20px rgba(70,45,20,.2)}
h1{font-family:'Cinzel',serif;color:#7a4a1e}
label{display:block;font-weight:bold;margin-top:14px;font-size:.9rem}
input,select,textarea{width:100%;padding:8px;border:1px solid #8a6a3a;font-family:inherit;font-size:1rem;background:#fff}
.btn{background:#a25a08;color:#fff;padding:12px 24px;border:0;font-family:'Cinzel',serif;letter-spacing:.1em;text-transform:uppercase;cursor:pointer;margin-top:20px}
.err{background:#f4d9d9;border:1px solid #7a1f1f;padding:10px 14px;margin:14px 0;color:#7a1f1f}
.ok{background:#e5efd0;border:1px solid #3d5a28;padding:10px 14px;margin:14px 0;color:#28401a}
.grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
pre{background:#111;color:#0f0;padding:12px;overflow:auto;font-size:.85rem}
h2{color:#3d5a28;border-bottom:1px solid #b58a3c;padding-bottom:6px;margin-top:26px}
</style>
</head><body>
<div class="wrap">
<h1>ॐ Aarogyam Installer</h1>
<p>Set up Kesav Aarogyam Naturopathy in a few clicks.</p>

<?php if ($step === 'welcome' || $step === 'form'): ?>
  <?php if ($err): ?><div class="err">Error: <?= h($err) ?></div><?php endif; ?>
  <form method="post">
    <input type="hidden" name="step" value="install">

    <h2>Site</h2>
    <label>Base URL (must end with /)</label>
    <input name="baseURL" value="<?= h($_POST['baseURL'] ?? 'https://yourdomain.com/') ?>" required>

    <h2>Database</h2>
    <label>Database Driver</label>
    <select name="driver">
      <option value="MySQLi">MySQL (recommended for shared hosting)</option>
      <option value="SQLite3">SQLite (single-file, no config)</option>
    </select>
    <div class="grid">
      <div><label>DB Host</label><input name="db_host" value="localhost"></div>
      <div><label>DB Port</label><input name="db_port" value="3306"></div>
    </div>
    <label>DB Name</label><input name="db_name">
    <div class="grid">
      <div><label>DB User</label><input name="db_user"></div>
      <div><label>DB Password</label><input type="password" name="db_pass"></div>
    </div>

    <h2>Razorpay (Payments)</h2>
    <p style="font-size:.85rem">Get from <a href="https://dashboard.razorpay.com" target="_blank">dashboard.razorpay.com</a> → Settings → API Keys.</p>
    <label>Key ID</label><input name="rzp_key" placeholder="rzp_test_XXXX or rzp_live_XXXX">
    <label>Key Secret</label><input name="rzp_secret">

    <h2>Email (SMTP)</h2>
    <div class="grid">
      <div><label>From Email</label><input type="email" name="from_email"></div>
      <div><label>From Name</label><input name="from_name" value="Kesav Aarogyam"></div>
    </div>
    <label>Admin (recipient) Email</label><input type="email" name="admin_email">
    <div class="grid">
      <div><label>SMTP Host</label><input name="smtp_host" placeholder="smtp.gmail.com"></div>
      <div><label>SMTP Port</label><input name="smtp_port" value="587"></div>
    </div>
    <div class="grid">
      <div><label>SMTP Username</label><input name="smtp_user"></div>
      <div><label>SMTP Password / App Password</label><input type="password" name="smtp_pass"></div>
    </div>

    <h2>Contact Details (shown on site)</h2>
    <div class="grid">
      <div><label>Phone</label><input name="contact_phone" value="+91-9876543210"></div>
      <div><label>WhatsApp</label><input name="contact_whatsapp" value="+91-9876543210"></div>
    </div>
    <label>Contact Email</label><input name="contact_email" type="email">
    <label>Address</label><textarea name="contact_address" rows="2">Kesav Aarogyam Naturopathy &amp; Panchkarma Center, Haridwar, India</textarea>

    <button class="btn" type="submit">Install</button>
  </form>
<?php elseif ($step === 'done'): ?>
  <div class="ok"><strong>Installation complete!</strong></div>
  <p>Default admin login:</p>
  <ul>
    <li>URL: <code><?= h(rtrim($_POST['baseURL'] ?? '', '/')) ?>/auth/login</code></li>
    <li>Email: <code>admin@aarogyamnaturopathy.in</code></li>
    <li>Password: <code>admin@123</code> <em>(change immediately after first login)</em></li>
  </ul>
  <p>Demo patient: <code>patient@test.com</code> / <code>patient@123</code></p>
  <p><strong>IMPORTANT: Delete this <code>install.php</code> file for security.</strong></p>
  <h2>Migration Output</h2>
  <pre><?= h($migrate_out ?? '') ?></pre>
<?php endif; ?>
</div>
</body></html>
