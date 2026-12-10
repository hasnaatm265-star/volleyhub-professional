<?php
function count_rows(PDO $pdo, string $table, string $where=''): int {
    $allowed = ['teams','players','matches','tournaments','notices'];
    if (!in_array($table, $allowed, true)) return 0;
    return (int)$pdo->query("SELECT COUNT(*) FROM `$table` $where")->fetchColumn();
}
function all_teams(PDO $pdo): array {
    return $pdo->query("SELECT id,name FROM teams ORDER BY name")->fetchAll();
}
function team_name(PDO $pdo, ?int $id): string {
    if (!$id) return 'TBD';
    $s=$pdo->prepare("SELECT name FROM teams WHERE id=?"); $s->execute([$id]);
    return (string)($s->fetchColumn() ?: 'TBD');
}
function match_label(array $m): string {
    return e($m['home_name'] ?? 'TBD').' <span class="vs">VS</span> '.e($m['away_name'] ?? 'TBD');
}
