<?php
require '../config/db.php';
include '../includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$visits = $pdo->prepare("SELECT * FROM visits WHERE patient_id = ? ORDER BY visit_date ASC");
$visits->execute([$id]);
$rows_visits = $visits->fetchAll();

$summary = $pdo->prepare("
SELECT COUNT(*) AS total_visits,
MIN(visit_date) AS first_visit,
MAX(visit_date) AS last_visit,
DATEDIFF(MAX(visit_date), MIN(visit_date)) AS days_between_first_last
FROM visits WHERE patient_id = ?
");
$summary->execute([$id]);
$s = $summary->fetch();
?>

<div class="card p-3 shadow">
  <h4>Visit History</h4>
  <p>Total visits: <?= $s['total_visits'] ?? 0 ?></p>
  <p>First visit: <?= $s['first_visit'] ?? 'N/A' ?></p>
  <p>Last visit: <?= $s['last_visit'] ?? 'N/A' ?></p>
  <p>Days between first & last: <?= $s['days_between_first_last'] ?? 'N/A' ?></p>
</div>

<table class="table table-bordered">
  <thead><tr><th>Date</th><th>Consult</th><th>Lab</th><th>Follow-up due</th></tr></thead>
  <tbody>
    <?php foreach ($rows_visits as $v): ?>
    <tr>
      <td><?= $v['visit_date'] ?></td>
      <td><?= $v['consultation_fee'] ?></td>
      <td><?= $v['lab_fee'] ?></td>
      <td><?= $v['follow_up_due'] ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php include '../includes/footer.php'; ?>
