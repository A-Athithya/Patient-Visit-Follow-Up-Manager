<?php
require '../config/db.php';
include '../includes/header.php';

$visits = $pdo->query("
SELECT YEAR(visit_date) AS y, MONTH(visit_date) AS m, COUNT(*) AS total
FROM visits
WHERE visit_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
GROUP BY y,m
ORDER BY y DESC, m DESC
")->fetchAll();

$joins = $pdo->query("
SELECT YEAR(join_date) AS y, MONTH(join_date) AS m, COUNT(*) AS total
FROM patients
WHERE join_date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
GROUP BY y,m
ORDER BY y DESC, m DESC
")->fetchAll();
?>

<div class="card p-3 shadow">
  <h4>Monthly Reports</h4>

  <h5>Visits (last 6 months)</h5>
  <table class="table table-bordered">
    <thead><tr><th>Year</th><th>Month</th><th>Count</th></tr></thead>
    <tbody>
      <?php foreach ($visits as $v): ?>
      <tr><td><?= $v['y'] ?></td><td><?= $v['m'] ?></td><td><?= $v['total'] ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <h5>Patients joined (last 12 months)</h5>
  <table class="table table-bordered">
    <thead><tr><th>Year</th><th>Month</th><th>Count</th></tr></thead>
    <tbody>
      <?php foreach ($joins as $j): ?>
      <tr><td><?= $j['y'] ?></td><td><?= $j['m'] ?></td><td><?= $j['total'] ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <h5>Visits linked to patient join-month</h5>
  <?php
  $linked = $pdo->query("
  SELECT DATE_FORMAT(p.join_date,'%Y-%m') AS join_month,
    COUNT(DISTINCT p.patient_id) AS patients_joined,
    COUNT(v.visit_id) AS visits_from_joined_patients
  FROM patients p
  LEFT JOIN visits v ON v.patient_id = p.patient_id
  WHERE p.join_date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
  GROUP BY join_month
  ORDER BY join_month DESC
  ")->fetchAll();
  ?>
  <table class="table table-bordered">
    <thead><tr><th>Join Month</th><th>Patients Joined</th><th>Visits by these patients</th></tr></thead>
    <tbody>
      <?php foreach ($linked as $row): ?>
      <tr>
        <td><?= $row['join_month'] ?></td>
        <td><?= $row['patients_joined'] ?></td>
        <td><?= $row['visits_from_joined_patients'] ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include '../includes/footer.php'; ?>
