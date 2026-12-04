<?php
$result = "";
$mode = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $text = $_POST["text"] ?? "";
    $action = $_POST["action"] ?? "";

    if ($action == "encode") {
        $result = base64_encode($text);
        $mode = "Base64 ကုဒ်ပြောင်းပြီးရလဒ်:";
    } elseif ($action == "decode") {
        $decoded = base64_decode($text, true);
        $result = ($decoded !== false) ? $decoded : "ကုဒ်ပုံစံ မှားယွင်းနေပါသည်!";
        $mode = "မူရင်းစာသား ပြန်ဖော်ပြီးရလဒ်:";
    } elseif ($action == "pass") {
        $chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*";
        $result = substr(str_shuffle(str_repeat($chars, 5)), 0, 14);
        $mode = "ထုတ်ပေးလိုက်သော Password အသစ်:";
    }
}
$user_ip = $_SERVER['REMOTE_ADDR'];
$user_agent = $_SERVER['HTTP_USER_AGENT'];
?>
<!DOCTYPE html>
<html lang="my">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TAR-CODER PHP Web Toolkit</title>
    <style>
        body { font-family: sans-serif; background: #0d1117; color: #c9d1d9; margin: 0; padding: 20px; }
        .box { max-width: 500px; margin: auto; background: #161b22; padding: 20px; border-radius: 10px; border: 1px solid #30363d; }
        h2 { color: #58a6ff; text-align: center; margin-top: 0; }
        textarea { width: 100%; height: 80px; background: #0d1117; color: #fff; border: 1px solid #30363d; border-radius: 6px; padding: 10px; box-sizing: border-box; }
        .btns { display: flex; gap: 8px; margin-top: 10px; flex-wrap: wrap; }
        button { flex: 1; padding: 10px; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; color: #fff; }
        .btn-blue { background: #238636; }
        .btn-purple { background: #8957e5; }
        .btn-orange { background: #d29922; }
        .res { margin-top: 15px; padding: 12px; background: #0d1117; border-left: 4px solid #58a6ff; word-break: break-all; }
        .info { font-size: 12px; color: #8b949e; margin-top: 20px; border-top: 1px solid #30363d; padding-top: 10px; }
    </style>
</head>
<body>
<div class="box">
    <h2>🛠️ TAR-CODER PHP Toolkit</h2>
    <form method="POST">
        <textarea name="text" placeholder="ဒီနေရာမှာ စာသား (သို့) Base64 ကုဒ် ရိုက်ထည့်ပါ..."></textarea>
        <div class="btns">
            <button type="submit" name="action" value="encode" class="btn-blue">🔒 Encode</button>
            <button type="submit" name="action" value="decode" class="btn-purple">🔓 Decode</button>
            <button type="submit" name="action" value="pass" class="btn-orange">🔑 Password ထုတ်</button>
        </div>
    </form>

    <?php if ($result !== ""): ?>
    <div class="res">
        <strong><?= htmlspecialchars($mode) ?></strong><br><br>
        <code><?= htmlspecialchars($result) ?></code>
    </div>
    <?php endif; ?>

    <div class="info">
        <b>Your IP:</b> <?= htmlspecialchars($user_ip) ?><br>
        <b>Device:</b> <?= htmlspecialchars($user_agent) ?>
    </div>
</div>
</body>
</html>
