<?php
/**
 * mobile-only.php
 * Include at the VERY TOP of the page (before any HTML output):
 *   <?php include __DIR__ . '/mobile-only.php'; ?>
 */

$ua = $_SERVER['HTTP_USER_AGENT'] ?? '';

$isMobile = (bool) preg_match(
    '/Android|iPhone|iPod|iPad|Mobile|Tablet|Windows Phone|IEMobile|BlackBerry|BB10|Opera Mini|Opera Mobi|webOS|Silk|Kindle|SamsungBrowser/i',
    $ua
);

if (!$isMobile) {
    header('Vary: User-Agent');
    header('Cache-Control: no-store');
    http_response_code(200); // use 403 if you prefer
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>KIMSHEALTH Emergency</title>
  <style>
    body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#134a96;font-family:Arial,Helvetica,sans-serif;color:#fff;text-align:center;padding:24px;box-sizing:border-box}
    .box{max-width:460px;background:#2262b5;border-top:4px solid #e30613;border-radius:10px;padding:36px 28px;box-shadow:0 8px 24px rgba(0,0,0,.3)}
    img{max-width:160px;margin-bottom:20px;background:#fff;padding:8px;border-radius:6px}
    h1{font-size:22px;margin:0 0 12px}
    p{font-size:15px;line-height:1.6;margin:0 0 8px}
    a{color:#fff;font-weight:700;text-decoration:none}
  </style>
</head>
<body>
  <div class="box">
    <img src="image/logo.png" alt="KIMSHEALTH">
    <h1>Please open on your mobile</h1>
    <p>This page is available only on mobile devices.</p>
    <p>For emergencies, call <a href="tel:04714712800">0471 4712800</a></p>
  </div>
</body>
</html>
<?php
    exit;
}
?>