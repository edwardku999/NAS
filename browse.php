<?php
session_start();

// 檢查是否已登入
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$root = $_SESSION['root'];
$current = isset($_GET['dir']) ? $_GET['dir'] : $root;

// 安全性：禁止目錄穿越
if (strpos(realpath($current), realpath($root)) !== 0) {
    die('非法路徑');
}

// 處理檔案預覽（直接顯示內容）
if (isset($_GET['preview'])) {
    $file = $_GET['preview'];
    if (file_exists($file) && is_file($file)) {
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if ($ext == 'pdf') {
            header('Content-Type: application/pdf');
            header('Content-Disposition: inline; filename="' . basename($file) . '"');
            readfile($file);
            exit;
        } elseif (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
            header('Content-Type: image/' . $ext);
            readfile($file);
            exit;
        } else {
            // 不支援的格式就下載
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . basename($file) . '"');
            readfile($file);
            exit;
        }
    } else {
        die('檔案不存在');
    }
}

// 處理檔案下載
if (isset($_GET['download'])) {
    $file = $_GET['download'];
    if (file_exists($file) && is_file($file)) {
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($file) . '"');
        readfile($file);
        exit;
    }
}

// 讀取目前目錄內容
$items = scandir($current);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>稽核文件瀏覽</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .container { max-width: 1000px; margin: auto; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #ccc; padding-bottom: 10px; }
        .file-list { margin-top: 20px; }
        .file-item { padding: 8px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; }
        .file-item a { text-decoration: none; color: #007BFF; }
        .folder { font-weight: bold; }
        .logout { background: #dc3545; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; }
        .updir { margin-bottom: 15px; display: inline-block; background: #6c757d; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h3>歡迎，<?php echo htmlspecialchars($_SESSION['user']); ?></h3>
        <a href="?logout=1" class="logout">登出</a>
    </div>

    <div class="file-list">
        <p>目前位置：<?php echo str_replace($root, '', $current) ?: '/'; ?></p>

        <?php if ($current !== $root): ?>
            <a href="?dir=<?php echo urlencode(dirname($current)); ?>" class="updir">⬆ 返回上一層</a>
        <?php endif; ?>

        <?php
        foreach ($items as $item) {
            if ($item == '.' || $item == '..') continue;
            $fullpath = $current . DIRECTORY_SEPARATOR . $item;
            if (is_dir($fullpath)) {
                echo "<div class='file-item folder'>📁 <a href='?dir=" . urlencode($fullpath) . "'>$item</a></div>";
            } else {
                $ext = strtolower(pathinfo($item, PATHINFO_EXTENSION));
                if (in_array($ext, ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'txt', 'doc', 'docx', 'xls', 'xlsx'])) {
                    // 可預覽的檔案：PDF 和圖片提供預覽連結，其他只提供下載
                    if (in_array($ext, ['pdf', 'jpg', 'jpeg', 'png', 'gif'])) {
                        echo "<div class='file-item'>📄 <a href='?preview=" . urlencode($fullpath) . "' target='_blank'>$item</a> <a href='?download=" . urlencode($fullpath) . "'>⬇ 下載</a></div>";
                    } else {
                        echo "<div class='file-item'>📄 $item <a href='?download=" . urlencode($fullpath) . "'>⬇ 下載</a></div>";
                    }
                } else {
                    echo "<div class='file-item'>📄 $item (不支援預覽)</div>";
                }
            }
        }
        ?>
    </div>
</div>
</body>
</html>