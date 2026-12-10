<?php
require_once __DIR__.'/config.php';
require_once __DIR__.'/functions.php';
$page = $page ?? 'Dashboard';
$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($page)?> · VolleyHub</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
 <a class="brand" href="index.php"><span class="brand-ball">●</span> VOLLEYHUB</a>
 <button class="menu-toggle" onclick="document.querySelector('.nav').classList.toggle('show')">☰</button>
 <nav class="nav">
  <a href="index.php">Home</a><a href="teams.php">Teams</a><a href="players.php">Players</a>
  <a href="matches.php">Fixtures</a><a href="scoring.php">Live Scoring</a>
  <a href="tournaments.php">Tournaments</a><a href="standings.php">Standings</a><a href="coaches.php">Coaches</a><a href="venues.php">Venues</a><a href="stats.php">Stats</a><a href="attendance.php">Attendance</a><a href="notices.php">Notices</a><a href="contact.php">Contact</a>
 </nav>
</header>
<main class="container">
<?php if($flash): ?><div class="alert <?=e($flash['type'])?>"><?=e($flash['message'])?></div><?php endif; ?>
