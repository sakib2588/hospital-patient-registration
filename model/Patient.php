<?php
// model/Patient.php - handles all DB work for patients
// Connect to MySQL (hardcoded as the spec asks)
function db_connect() {
    $conn = mysqli_connect("localhost", "root", "", "hospital_db");
    if (!$conn) {
        die("DB connection failed: " . mysqli_connect_error()); // die() stops execution and shows the error message
    }
    return $conn;
}
// Check if email is already registered -> blocks duplicates
function emailExists($email) {
    $conn = db_connect();
    $email = mysqli_real_escape_string($conn, $email);
    $sql = "SELECT id FROM patients WHERE email='$email'";
    $result = mysqli_query($conn, $sql);
    $exists = (mysqli_num_rows($result) > 0);
    mysqli_close($conn);
    return $exists;
}
// Insert a new patient into the table after moving the uploaded photo
function addPatient($name, $email, $phone, $age, $gender, $password, $photoTmp, $photoName) {
    // Move photo to uploads folder with a unique timestamped name
    $newName = time() . "_" . basename($photoName);
    move_uploaded_file($photoTmp, __DIR__ . "/../views/static/uploads/" . $newName);

    // Save to database
    $conn = db_connect();
    $sql  = "INSERT INTO patients (name, email, phone, age, gender, password, photo)
             VALUES ('$name', '$email', '$phone', '$age', '$gender', '$password', '$newName')";
    mysqli_query($conn, $sql);
    mysqli_close($conn);
}
?>
