<!DOCTYPE html>
<html lang="en">
<?php
// Hardened session start
session_start([
    'cookie_httponly' => true,
    'use_strict_mode' => true,
    'cookie_secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);

require_once __DIR__ . '/Database/config.php';
require_once __DIR__ . '/Database/functions.php';

// Page defaults (can be overridden by individual pages)
$pageTitle = $pageTitle ?? "Atomic FlyFF";
$pageDescription = $pageDescription ?? "Power your adventure in the most explosive FlyFF experience.";
?>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?></title>

  <?php include __DIR__ . '/Includes/meta.php'; ?>

  <!-- TailwindCSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Custom Styles -->
  <link rel="stylesheet" href="/Assets/css/style.css">
</head>

<body class="bg-[#0A0F1C] text-white">

  <!-- Navbar -->
  <?php @include __DIR__ . "/Includes/navbar.php"; ?>

  <!-- Modals -->
  <?php @include __DIR__ . "/Modals/register_modal.php"; ?>
  <?php @include __DIR__ . "/Modals/login_modal.php"; ?>

  <!-- Hero Section -->
  <?php @include __DIR__ . "/Includes/hero.php"; ?>

  <!-- Dynamic Sections -->
  <?php @include __DIR__ . "/Includes/news.php"; ?>
  <?php @include __DIR__ . "/Includes/chronicles.php"; ?>
  <?php @include __DIR__ . "/Includes/download.php"; ?>

  <!-- Footer -->
  <?php @include __DIR__ . "/Includes/footer.php"; ?>

  <!-- Scripts -->
  <script type="module" src="/Assets/js/main.js" defer></script>
</body>
</html>
