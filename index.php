<?php include 'includes/header.php'; ?>

<div class="card p-4 shadow">
    <h3>Clinic Mini System</h3>
    <p>Use the menu to manage patients, visits and reports. All date logic is handled by SQL.</p>

    <div class="mt-3">
        <a class="btn btn-primary me-2" href="patients/list.php">Patients</a>
        <a class="btn btn-primary me-2" href="visits/list.php">Visits</a>
        <a class="btn btn-secondary me-2" href="reports/summary.php">Summary Report</a>
        <a class="btn btn-secondary me-2" href="reports/followups.php">Follow-ups</a>
        <a class="btn btn-secondary me-2" href="reports/monthly.php">Monthly</a>
        <a class="btn btn-warning" href="reports/charts.php">Charts Dashboard</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
