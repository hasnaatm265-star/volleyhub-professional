<?php
require_once 'config.php';require_once 'functions.php';
$match_id=(int)($_GET['id']??$_POST['match_id']??0);
if($_SERVER['REQUEST_METHOD']==='POST'){
 $s=$pdo->prepare("SELECT * FROM matches WHERE id=?");$s->execute([$match_id]);$m=$s->fetch();
 if(!$m){flash('Match not found.','error');redirect_to('scoring.php');}
 $homeSets=0;$awaySets=0;$setRows=[];
 for($i=1;$i<=5;$i++){ $h=(int)($_POST["home_$i"]??0);$a=(int)($_POST["away_$i"]??0);if($h||$a){$setRows[]=[$i,$h,$a];if($h>$a)$homeSets++;elseif($a>$h)$awaySets++;}}
 $pdo->beginTransaction();
 $pdo->prepare("DELETE FROM match_sets WHERE match_id=?")->execute([$match_id]);
 $ins=$pdo->prepare("INSERT INTO match_sets(match_id,set_number,home_score,away_score) VALUES(?,?,?,?)");
 foreach($setRows as $r)$ins->execute([$match_id,...$r]);
 $status=($homeSets>=($m['best_of']==3?2:3)||$awaySets>=($m['best_of']==3?2:3))?'Completed':'Live';
 $winner=$homeSets>$awaySets?(int)$m['home_team_id']:($awaySets>$homeSets?(int)$m['away_team_id']:null);
 $pdo->prepare("UPDATE matches SET home_sets=?,away_sets=?,status=?,winner_team_id=? WHERE id=?")->execute([$homeSets,$awaySets,$status,$winner,$match_id]);
 $pdo->commit();flash('Score saved successfully.');redirect_to('scoring.php?id='.$match_id);
}
$matches=$pdo->query("SELECT m.*,h.name home_name,a.name away_name FROM matches m LEFT JOIN teams h ON h.id=m.home_team_id LEFT JOIN teams a ON a.id=m.away_team_id ORDER BY m.match_date DESC")->fetchAll();
$current=null;$sets=[];
if($match_id){$s=$pdo->prepare("SELECT m.*,h.name home_name,a.name away_name FROM matches m LEFT JOIN teams h ON h.id=m.home_team_id LEFT JOIN teams a ON a.id=m.away_team_id WHERE m.id=?");$s->execute([$match_id]);$current=$s->fetch();if($current){$s=$pdo->prepare("SELECT * FROM match_sets WHERE match_id=? ORDER BY set_number");$s->execute([$match_id]);foreach($s->fetchAll() as $r)$sets[$r['set_number']]=$r;}}
$page='Live Scoring';require 'header.php';
?>
<div class="page-title"><div><div class="eyebrow">COURT SIDE</div><h1>Live Scoring</h1><p>Enter each set score and publish the result.</p></div></div>
<?php if(!$current):?><section class="panel"><h2>Select a match</h2><div class="cards-list"><?php foreach($matches as $m):?><a class="match-card match-select" href="scoring.php?id=<?=$m['id']?>"><div class="match-teams"><strong><?=e($m['home_name'])?></strong><span>VS</span><strong><?=e($m['away_name'])?></strong></div><div class="muted"><?=e($m['status'])?> · <?=e($m['venue'])?></div></a><?php endforeach;?><?php if(!$matches):?><p>No matches available. Create a fixture first.</p><?php endif;?></div></section>
<?php else:?><section class="scoreboard"><div class="eyebrow">MATCH SCORE · BEST OF <?=e($current['best_of'])?></div><div class="score-teams"><div><small>HOME</small><h2><?=e($current['home_name'])?></h2><strong><?=e($current['home_sets'])?></strong></div><span>:</span><div><small>AWAY</small><h2><?=e($current['away_name'])?></h2><strong><?=e($current['away_sets'])?></strong></div></div><span class="status <?=strtolower($current['status'])?>"><?=e($current['status'])?></span></section>
<section class="panel score-form"><h2>Set scores</h2><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="match_id" value="<?=$match_id?>"><div class="score-table"><div class="score-row header"><span>SET</span><span><?=e($current['home_name'])?></span><span><?=e($current['away_name'])?></span></div><?php for($i=1;$i<=($current['best_of']==3?3:5);$i++):?><div class="score-row"><strong>Set <?=$i?></strong><input type="number" min="0" name="home_<?=$i?>" value="<?=e($sets[$i]['home_score']??'')?>"><input type="number" min="0" name="away_<?=$i?>" value="<?=e($sets[$i]['away_score']??'')?>"></div><?php endfor;?></div><button class="btn primary">Save Score & Update Result</button><a class="btn ghost" href="matches.php">Back to fixtures</a></form></section><?php endif;?>
<?php require 'footer.php'; ?>
