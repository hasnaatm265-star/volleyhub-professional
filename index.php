<?php
require_once 'config.php'; require_once 'functions.php';
$page='Dashboard';
$stats=[
 ['Active Teams',count_rows($pdo,'teams',"WHERE status='Active'"),'◈'],
 ['Active Players',count_rows($pdo,'players',"WHERE status='Active'"),'♟'],
 ['Matches Played',count_rows($pdo,'matches',"WHERE status='Completed'"),'▣'],
 ['Tournaments',count_rows($pdo,'tournaments'),'🏆']
];
$upcoming=$pdo->query("SELECT m.*,h.name home_name,a.name away_name FROM matches m LEFT JOIN teams h ON h.id=m.home_team_id LEFT JOIN teams a ON a.id=m.away_team_id WHERE m.status IN ('Upcoming','Live') ORDER BY m.match_date IS NULL,m.match_date LIMIT 5")->fetchAll();
$notices=$pdo->query("SELECT * FROM notices WHERE published=1 ORDER BY created_at DESC LIMIT 3")->fetchAll();
require 'header.php';
?>
<section class="hero">
 <div class="eyebrow">YOUR CLUB. YOUR GAME.</div>
 <h1>Every point tells<br><span>a story.</span></h1>
 <p>A complete digital home for your club — teams, players, fixtures, live scores, tournaments and announcements.</p>
 <a class="btn primary" href="matches.php">Explore Fixtures <b>→</b></a>
 <div class="hero-orb">🏐</div>
</section>
<section class="stats-grid">
<?php foreach($stats as $s): ?><article class="stat-card"><div class="stat-icon"><?=$s[2]?></div><div class="stat-label"><?=e($s[0])?></div><div class="stat-value"><?=e($s[1])?></div></article><?php endforeach; ?>
</section>
<section class="section-head"><div><div class="eyebrow">MATCH CENTRE</div><h2>Upcoming Fixtures</h2></div><a class="text-link" href="matches.php">View all →</a></section>
<?php if(!$upcoming): ?><div class="empty-state"><div class="empty-icon">🏐</div><h3>No fixtures published yet</h3><p>Add teams first, then create your first match.</p><a class="btn primary" href="matches.php">Create a fixture</a></div>
<?php else: ?><div class="match-list"><?php foreach($upcoming as $m): ?><article class="match-card"><div class="match-date"><?= $m['match_date'] ? e(date('d M · h:i A',strtotime($m['match_date']))) : 'Date TBA' ?><span class="status <?=strtolower($m['status'])?>"><?=e($m['status'])?></span></div><div class="match-teams"><strong><?=e($m['home_name']??'TBD')?></strong><span>VS</span><strong><?=e($m['away_name']??'TBD')?></strong></div><div class="muted"><?=e($m['venue'])?></div><a class="text-link" href="scoring.php?id=<?=$m['id']?>">Score match →</a></article><?php endforeach; ?></div><?php endif; ?>
<?php if($notices): ?><section class="section-head"><div><div class="eyebrow">CLUB UPDATES</div><h2>Latest Notices</h2></div><a class="text-link" href="notices.php">All notices →</a></section><div class="notice-grid"><?php foreach($notices as $n): ?><article class="panel"><span class="tag"><?=e($n['priority'])?></span><h3><?=e($n['title'])?></h3><p><?=nl2br(e($n['body']))?></p></article><?php endforeach; ?></div><?php endif; ?>
<?php require 'footer.php'; ?>
