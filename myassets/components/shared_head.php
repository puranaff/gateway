<?php
/**
 * COMPONENT: shared_head.php
 * Reusable <head> section CSS/JS includes for all public pages.
 * Usage: include AFTER <title> and meta tags.
 * Requires: $seo_logo to be set before inclusion.
 */
if (!isset($seo_logo)) $seo_logo = 'myassets/images/favicon.png';
?>
<link rel="shortcut icon" href="<?php echo htmlspecialchars($seo_logo); ?>" type="image/x-icon">
<link rel="icon" type="image/png" sizes="32x32" href="<?php echo htmlspecialchars($seo_logo); ?>">
<link rel="icon" type="image/png" sizes="16x16" href="<?php echo htmlspecialchars($seo_logo); ?>">
<link rel="apple-touch-icon" sizes="180x180" href="<?php echo htmlspecialchars($seo_logo); ?>">

<!-- Default Open Graph image (fallback for all pages) -->
<?php
$og_image_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'free.upigateway.dev') . '/' . ltrim($seo_logo, '/');
?>
<meta property="og:image" content="<?php echo $og_image_url; ?>">
<meta property="og:image:width" content="512">
<meta property="og:image:height" content="512">
<meta property="og:image:type" content="image/png">
<meta name="twitter:image" content="<?php echo $og_image_url; ?>">

<link rel="stylesheet" href="myassets/css/bootstrap.min.css">
<link rel="stylesheet" href="myassets/css/font-awesome.min.css">
<link rel="stylesheet" href="myassets/css/slick.min.css">
<link rel="stylesheet" href="myassets/css/aos.css">
<link rel="stylesheet" href="myassets/css/main.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
