<?php
// get_doctors.php - returns doctors.json as JSON for AJAX
header("Content-Type: application/json");
echo file_get_contents(__DIR__ . "/doctors.json");
?>
