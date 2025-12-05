<?php
require '../config/db.php';
include '../includes/header.php';

$upcoming = $pdo->query("
SELECT p.name, v.visit_date, v.follow_up_due
FROM visits v
JOIN patients p ON p.patient_id = v.patient_id
WHERE v.follow_up_due BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
ORDER BY v.follow_up_due
")->fetchAll();

$overdue = $pdo->query("
SELECT p.name, v.visit_date, v.follow_up_due
FROM visits v
JOIN patients p ON p.patient_id = v.patient_id
WHERE v.follow_up_due < CURDATE()
ORDER BY v.follow_up_due
")->fetchAll();

$missed = $pdo->query("
SELECT p.name, v.follow_up_due
FROM visits v
JOIN patients p ON p.patient_id = v.patient_id
WHERE v.follow_up_due < CURDATE()
AND NOT EXISTS (
  SELECT 1 FROM visits v2
  WHERE v2.patient_id = v.patient_id
    AND v2.visit_date > v.follow_up_due
)
GROUP BY p.patient_id, v.follow_up_due
")->fetchAll();
?>

<div class="card p-3 shadow mb-3">
  <h4>Follow-Up Reports</h4>

  <h5>Upcoming (next 7 days)</h5>
  <table class="table table-bordered">
    <thead><tr><th>Patient</th><th>Visit</th><th>Follow-up due</th></tr></thead>
    <tbody>
      <?php foreach ($upcoming as $r): ?>
      <tr><td><?= htmlspecialchars($r['name']) ?></td><td><?= $r['visit_date'] ?></td><td><?= $r['follow_up_due'] ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <h5>Overdue</h5>
  <table class="table table-bordered">
    <thead><tr><th>Patient</th><th>Visit</th><th>Follow-up due</th></tr></thead>
    <tbody>
      <?php foreach ($overdue as $r): ?>
      <tr><td><?= htmlspecialchars($r['name']) ?></td><td><?= $r['visit_date'] ?></td><td><?= $r['follow_up_due'] ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <h5>Missed (no visit after due date)</h5>
  <table class="table table-bordered">
    <thead><tr><th>Patient</th><th>Follow-up due</th></tr></thead>
    <tbody>
      <?php foreach ($missed as $r): ?>
      <tr><td><?= htmlspecialchars($r['name']) ?></td><td><?= $r['follow_up_due'] ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include '../includes/footer.php'; ?>
