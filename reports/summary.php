<?php
require '../config/db.php';
include '../includes/header.php';

$sql = "
SELECT p.patient_id, p.name,
CONCAT(TIMESTAMPDIFF(YEAR,p.dob,CURDATE()), 'y ', MOD(TIMESTAMPDIFF(MONTH,p.dob,CURDATE()),12),'m') AS age,
IFNULL(vs.total_visits,0) AS total_visits,
vs.last_visit,
CASE WHEN vs.last_visit IS NULL THEN NULL ELSE DATEDIFF(CURDATE(), vs.last_visit) END AS days_since_last_visit,
vs.next_followup
FROM patients p
LEFT JOIN (
  SELECT patient_id,
         COUNT(*) AS total_visits,
         MAX(visit_date) AS last_visit,
         MIN(CASE WHEN follow_up_due >= CURDATE() THEN follow_up_due END) AS next_followup
  FROM visits
  GROUP BY patient_id
) vs ON vs.patient_id = p.patient_id
ORDER BY p.name;
";
$rows = $pdo->query($sql)->fetchAll();
?>

<div class="card p-3 shadow">
  <h4>Full Summary</h4>
  <table class="table table-bordered table-hover">
    <thead><tr><th>Name</th><th>Age</th><th>Total Visits</th><th>Last Visit</th><th>Days Since Last</th><th>Next Follow-up</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= htmlspecialchars($r['name']) ?></td>
        <td><?= $r['age'] ?></td>
        <td><?= $r['total_visits'] ?></td>
        <td><?= $r['last_visit'] ?></td>
        <td><?= $r['days_since_last_visit'] ?></td>
        <td><?= $r['next_followup'] ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include '../includes/footer.php'; ?>
