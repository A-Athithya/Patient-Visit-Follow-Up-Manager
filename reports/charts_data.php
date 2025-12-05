<?php
require '../config/db.php';

$visits = $pdo->query("
SELECT DATE_FORMAT(visit_date,'%Y-%m') AS month,
       COUNT(*) AS total
FROM visits
WHERE visit_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
GROUP BY month
ORDER BY month
")->fetchAll();

$joins = $pdo->query("
SELECT DATE_FORMAT(join_date,'%Y-%m') AS month,
       COUNT(*) AS total
FROM patients
WHERE join_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
GROUP BY month
ORDER BY month
")->fetchAll();

echo json_encode([
    "visits" => $visits,
    "joins"  => $joins
]);
