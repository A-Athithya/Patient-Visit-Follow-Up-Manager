<?php
require '../config/db.php';
include '../includes/header.php';

$rows = $pdo->query("
SELECT p.*,
CASE
  WHEN DATE_FORMAT(CONCAT(YEAR(CURDATE()),'-', DATE_FORMAT(dob,'%m-%d')),'%m-%d') = '02-29'
       AND NOT (YEAR(CURDATE()) % 400 = 0 OR (YEAR(CURDATE()) % 4 = 0 AND YEAR(CURDATE()) % 100 <> 0))
  THEN DATE(CONCAT(YEAR(CURDATE()), '-03-01'))
  ELSE DATE(CONCAT(YEAR(CURDATE()), '-', DATE_FORMAT(dob, '%m-%d')))
END AS this_year_bday,
DATEDIFF(
  CASE
    WHEN DATE_FORMAT(CONCAT(YEAR(CURDATE()),'-', DATE_FORMAT(dob,'%m-%d')),'%m-%d') = '02-29'
         AND NOT (YEAR(CURDATE()) % 400 = 0 OR (YEAR(CURDATE()) % 4 = 0 AND YEAR(CURDATE()) % 100 <> 0))
    THEN DATE(CONCAT(YEAR(CURDATE()), '-03-01'))
    ELSE DATE(CONCAT(YEAR(CURDATE()), '-', DATE_FORMAT(dob, '%m-%d')))
  END,
  CURDATE()
) AS days_until_bday
FROM patients p
HAVING days_until_bday BETWEEN 0 AND 30
ORDER BY days_until_bday
")->fetchAll();
?>

<div class="card p-3 shadow">
  <h4>Birthdays (next 30 days)</h4>
  <table class="table table-bordered">
    <thead><tr><th>Name</th><th>DOB</th><th>Birthday This Year</th><th>Days Left</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $b): ?>
      <tr>
        <td><?= htmlspecialchars($b['name']) ?></td>
        <td><?= $b['dob'] ?></td>
        <td><?= $b['this_year_bday'] ?></td>
        <td><?= $b['days_until_bday'] ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <h5>Turning 40 / 50 / 60 this year</h5>
  <?php
  $ages = [40,50,60];
  foreach ($ages as $age) {
    $list = $pdo->query("
      SELECT name, dob
      FROM patients
      WHERE TIMESTAMPDIFF(YEAR, dob, CONCAT(YEAR(CURDATE()), '-12-31')) = $age
    ")->fetchAll();
    echo "<h6>Turning $age</h6>";
    if (!$list) {
      echo "<p>None</p>";
    } else {
      echo "<ul>";
      foreach ($list as $l) echo "<li>{$l['name']} - {$l['dob']}</li>";
      echo "</ul>";
    }
  }
  ?>
</div>

<?php include '../includes/footer.php'; ?>
