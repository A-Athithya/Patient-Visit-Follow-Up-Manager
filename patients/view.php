<?php
require '../config/db.php';
include '../includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$sql = "
SELECT p.patient_id, p.name, p.dob, p.join_date,
CONCAT(TIMESTAMPDIFF(YEAR,p.dob,CURDATE()), 'y ', MOD(TIMESTAMPDIFF(MONTH,p.dob,CURDATE()),12), 'm') AS age_ym,
v.last_visit, v.total_visits,
CASE WHEN v.last_visit IS NULL THEN NULL ELSE DATEDIFF(CURDATE(), v.last_visit) END AS days_since_last_visit,
v.next_followup,
CASE WHEN v.next_followup IS NULL THEN NULL WHEN v.next_followup < CURDATE() THEN 'YES' ELSE 'NO' END AS followup_overdue
FROM patients p
LEFT JOIN (
  SELECT patient_id,
    MAX(visit_date) AS last_visit,
    COUNT(*) AS total_visits,
    MIN(CASE WHEN follow_up_due >= CURDATE() THEN follow_up_due END) AS next_followup
  FROM visits
  WHERE patient_id = :id
  GROUP BY patient_id
) v ON v.patient_id = p.patient_id
WHERE p.patient_id = :id2;
";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id, ':id2' => $id]);
$r = $stmt->fetch();

if (!$r) {
    echo "<div class='alert alert-danger'>Patient not found.</div>";
    include '../includes/footer.php';
    exit;
}
?>

<div class="card p-4 shadow">
  <h4><?= htmlspecialchars($r['name']) ?></h4>
  <p>DOB: <?= $r['dob'] ?></p>
  <p>Age: <?= $r['age_ym'] ?></p>
  <p>Total visits: <?= $r['total_visits'] ?? 0 ?></p>
  <p>Last visit: <?= $r['last_visit'] ?? 'N/A' ?></p>
  <p>Days since last visit: <?= $r['days_since_last_visit'] ?? 'N/A' ?></p>
  <p>Next follow-up: <?= $r['next_followup'] ?? 'N/A' ?></p>
  <p>Follow-up overdue: <?= $r['followup_overdue'] ?? 'N/A' ?></p>
</div>

<div class="mt-3">
  <a class="btn btn-info" href="../visits/patient_visits.php?id=<?= $r['patient_id'] ?>">View Visits</a>
</div>

<?php include '../includes/footer.php'; ?>
