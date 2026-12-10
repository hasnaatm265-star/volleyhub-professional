<?php
require_once 'config.php'; require_once 'functions.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $action=$_POST['action']??'';
 if($action==='delete'){ $s=$pdo->prepare("DELETE FROM teams WHERE id=?");$s->execute([(int)$_POST['id']]);flash('Team deleted.');redirect_to('teams.php');}
 if($action==='save'){
  $id=(int)($_POST['id']??0);$name=trim($_POST['name']??'');
  if($name===''){flash('Team name is required.','error');redirect_to('teams.php');}
  $data=[$name,trim($_POST['short_name']??''),trim($_POST['coach']??''),trim($_POST['city']??''),trim($_POST['description']??''),$_POST['status']??'Active'];
  if($id){$data[]=$id;$pdo->prepare("UPDATE teams SET name=?,short_name=?,coach=?,city=?,description=?,status=? WHERE id=?")->execute($data);flash('Team updated.');}
  else{$pdo->prepare("INSERT INTO teams(name,short_name,coach,city,description,status) VALUES(?,?,?,?,?,?)")->execute($data);flash('Team added successfully.');}
  redirect_to('teams.php');
 }
}
$edit=null;if(isset($_GET['edit'])){$s=$pdo->prepare("SELECT * FROM teams WHERE id=?");$s->execute([(int)$_GET['edit']]);$edit=$s->fetch();}
$teams=$pdo->query("SELECT t.*,(SELECT COUNT(*) FROM players p WHERE p.team_id=t.id) player_count FROM teams t ORDER BY t.created_at DESC")->fetchAll();
$page='Teams';require 'header.php';
?>
<div class="page-title"><div><div class="eyebrow">CLUB DIRECTORY</div><h1>Our Teams</h1><p>Build and manage your club roster.</p></div><span class="count-pill"><?=count($teams)?> teams</span></div>
<div class="content-grid"><section class="panel form-panel"><h2><?=$edit?'Edit Team':'Add New Team'?></h2><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?=e($edit['id']??'')?>"><label>Team name *</label><input name="name" required value="<?=e($edit['name']??'')?>" placeholder="e.g. Haq Sin Volleyball Club"><div class="two-col"><div><label>Short name</label><input name="short_name" value="<?=e($edit['short_name']??'')?>"></div><div><label>Coach</label><input name="coach" value="<?=e($edit['coach']??'')?>"></div></div><label>City / Area</label><input name="city" value="<?=e($edit['city']??'')?>"><label>Description</label><textarea name="description" rows="3"><?=e($edit['description']??'')?></textarea><label>Status</label><select name="status"><option>Active</option><option <?=($edit['status']??'')==='Inactive'?'selected':''?>>Inactive</option></select><button class="btn primary full">Save Team</button><?php if($edit): ?><a class="btn ghost full" href="teams.php">Cancel edit</a><?php endif; ?></form></section>
<section class="cards-list"><?php if(!$teams): ?><div class="empty-state"><div class="empty-icon">◈</div><h3>No teams yet</h3><p>Use the form to add your first club team.</p></div><?php endif; ?><?php foreach($teams as $t): ?><article class="team-card"><div class="team-mark">🏐</div><div class="grow"><h3><?=e($t['name'])?></h3><p><?=e($t['city']?:'Club team')?> · Coach: <?=e($t['coach']?:'Not assigned')?></p><div class="card-meta"><span><?=e($t['player_count'])?> players</span><span class="status <?=strtolower($t['status'])?>"><?=e($t['status'])?></span></div></div><div class="actions"><a href="?edit=<?=$t['id']?>" class="mini-btn">Edit</a><form method="post" onsubmit="return confirm('Delete this team? Players will become unassigned.')"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$t['id']?>"><button class="mini-btn danger">Delete</button></form></div></article><?php endforeach; ?></section></div>
<?php require 'footer.php'; ?>
