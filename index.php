<?php
session_start();

// 設定帳號密碼 (你可以改成社區要用的)
$users = [
    'auditor' => 'audit123',   // 委員訪客帳號
    'admin'   => 'admin456'    // 管理員帳號
];

// 判斷使用者角色對應的根目錄
$role_root = [
    'auditor' => '/volume1/ShequAudit',   // 委員只能看這個資料夾
    'admin'   => '/volume1'
];
// 處理登出
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

// 處理登入
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (isset($users[$username]) && $users[$username] === $password) {
        $_SESSION['user'] = $username;
        $_SESSION['root'] = $role_root[$username];
        header('Location: browse.php');
        exit;
    } else {
        $error = '帳號或密碼錯誤';
    }
}

// 顯示登入表單 (如果尚未登入)
if (!isset($_SESSION['user'])) {
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>社區稽核系統登入</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .login { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 300px; }
        input { width: 100%; padding: 8px; margin: 8px 0; box-sizing: border-box; }
        button { background: #007BFF; color: white; border: none; padding: 10px; width: 100%; cursor: pointer; }
        .error { color: red; }
    </style>
</head>
<body>
    <div class="login">
        <h2>社區稽核文件系統</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="post">
            <input type="text" name="username" placeholder="帳號" required>
            <input type="password" name="password" placeholder="密碼" required>
            <button type="submit">登入</button>
        </form>
        <p style="font-size:12px; margin-top:20px;">※ 委員請使用 auditor / audit123<br>※ 管理員請使用 admin / admin456</p>
    </div>
</body>
</html>
<?php
    exit;
}
?>