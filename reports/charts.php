<?php include '../includes/header.php'; ?>

<h3 class="mb-4">Charts Dashboard</h3>

<div class="card p-4 mb-4 shadow">
    <h5>Visits (Last 6 Months)</h5>
    <canvas id="visitsChart" height="150"></canvas>
</div>

<div class="card p-4 mb-4 shadow">
    <h5>New Patients Joined</h5>
    <canvas id="joinChart" height="150"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
fetch("charts_data.php")
  .then(r => r.json())
  .then(data => {

    new Chart(document.getElementById("visitsChart"), {
        type: "line",
        data: {
            labels: data.visits.map(v => v.month),
            datasets: [{
                label: "Visits",
                data: data.visits.map(v => v.total),
                borderColor: "blue",
                fill: false
            }]
        }
    });

    new Chart(document.getElementById("joinChart"), {
        type: "bar",
        data: {
            labels: data.joins.map(v => v.month),
            datasets: [{
                label: "Patients Joined",
                data: data.joins.map(v => v.total),
                backgroundColor: "green"
            }]
        }
    });

  });
</script>

<?php include '../includes/footer.php'; ?>
