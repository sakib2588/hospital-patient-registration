<?php
// views/dashboard.php - protected page with AJAX doctor loader
session_start();

// Logout
if (isset($_GET["logout"])) {
    session_unset();
    session_destroy();
    setcookie("hosp_user", "", time() - 3600, "/");
    header("Location: login.php");
    exit;
}

// Auth check
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

$user      = $_SESSION["username"];
$cookieMsg = isset($_COOKIE["hosp_user"])
    ? "Cookie 'hosp_user' is set (Remember Me active)."
    : "No 'hosp_user' cookie found.";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Hospital Portal</title>
    <style>
        body { font-family: Arial; padding: 30px; background: #f4f4ff; }
        h2 { color:#225; }
        table { border-collapse: collapse; margin-top: 15px; background: #fff; }
        th, td { border: 1px solid #888; padding: 8px 12px; }
        th { background: #225; color: #fff; }
        .err { color:red; }
        button { padding: 8px 14px; cursor: pointer; }
    </style>
</head>
<body>

<h2>Welcome, <?php echo htmlspecialchars($user); ?>!</h2>
<p><?php echo $cookieMsg; ?></p>
<p><a href="dashboard.php?logout=1">Logout</a></p>

<hr>

<h3>Available Doctors</h3>
<button onclick="loadDoctors()">Load Available Doctors</button>
<p id="status"></p>

<table>
    <thead>
        <tr><th>ID</th><th>Name</th><th>Specialization</th><th>Availability</th></tr>
    </thead>
    <tbody id="doctorsTable"></tbody>
</table>

<!-- Raw AJAX using XMLHttpRequest - no libraries, no page reload -->
<script>
function loadDoctors() {
    const statusEl = document.getElementById("status");
    const tbody    = document.getElementById("doctorsTable");
    statusEl.textContent = "Loading...";
    tbody.innerHTML = "";

    const xhr = new XMLHttpRequest();
    xhr.open("GET", "../get_doctors.php", true);

    xhr.onload = function() {
        if (xhr.status == 200) {
            const doctors = JSON.parse(xhr.responseText);
            if (doctors.length == 0) {
                statusEl.innerHTML = "<span class='err'>No doctors available.</span>";
                return;
            }
            let rows = "";
            for (let i = 0; i < doctors.length; i++) {
                const d = doctors[i];
                rows += `<tr><td>${d.id}</td><td>${d.name}</td><td>${d.specialization}</td><td>${d.availability}</td></tr>`;
            }
            tbody.innerHTML = rows;
            statusEl.textContent = `Loaded ${doctors.length} doctors.`;
        } else {
            statusEl.innerHTML = "<span class='err'>Failed to load doctors.</span>";
        }
    };

    xhr.onerror = function() {
        statusEl.innerHTML = "<span class='err'>Network error while loading doctors.</span>";
    };

    xhr.send();
}
</script>

</body>
</html>
