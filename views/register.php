<!DOCTYPE html>
<html>
<head>
    <title>Patient Registration - Hospital Portal</title>
    <style>
        body { font-family: Arial; background:#eef; padding:30px; }
        table { background:#fff; padding:20px; border:1px solid #ccc; }
        h2 { color:#225; }
        .err { color:red; background:#fee; padding:8px; border:1px solid red; }
        input { padding:5px; width:220px; }
    </style>

    <!-- Client side JavaScript validation (3+ rules) -->
    <script>
    function validateForm() {
        var name     = document.getElementById("name").value;
        var email    = document.getElementById("email").value;
        var phone    = document.getElementById("phone").value;
        var age      = document.getElementById("age").value;
        var pass     = document.getElementById("password").value;
        var conf     = document.getElementById("confirm").value;

        // Rule 1: no field empty
        if (name == "" || email == "" || phone == "" || age == "" || pass == "" || conf == "") {
            alert("All fields are required.");
            return false;
        }
        // Rule 2: age must be 18 or above
        if (isNaN(age) || parseInt(age) < 18) {
            alert("Age must be a number and at least 18.");
            return false;
        }
        // Rule 3: passwords must match
        if (pass != conf) {
            alert("Password and Confirm Password do not match.");
            return false;
        }
        return true;
    }
    </script>
</head>
<body>

<h2>Hospital - Patient Registration</h2>

<?php
// Show server-side errors if controller bounced us back
if (isset($errorList) && $errorList != "") {
    echo "<div class='err'><b>Please fix the following:</b><br>" . $errorList . "</div>";
}
?>

<form action="../controllers/RegisterController.php"
      method="POST"
      enctype="multipart/form-data"
      onsubmit="return validateForm();">

    <table>
        <tr>
            <td>Full Name:</td>
            <td><input type="text" id="name" name="name"></td>
        </tr>
        <tr>
            <td>Email:</td>
            <td><input type="text" id="email" name="email"></td>
        </tr>
        <tr>
            <td>Phone:</td>
            <td><input type="text" id="phone" name="phone"></td>
        </tr>
        <tr>
            <td>Age:</td>
            <td><input type="text" id="age" name="age"></td>
        </tr>
        <tr>
            <td>Gender:</td>
            <td>
                <label><input type="radio" name="gender" value="Male"> Male</label>
                <label><input type="radio" name="gender" value="Female"> Female</label>
            </td>
        </tr>
        <tr>
            <td>Password:</td>
            <td><input type="password" id="password" name="password"></td>
        </tr>
        <tr>
            <td>Confirm Password:</td>
            <td><input type="password" id="confirm" name="confirm"></td>
        </tr>
        <tr>
            <td>Patient ID Photo (JPG/PNG, max 2MB):</td>
            <td><input type="file" name="photo" accept="image/jpeg,image/png"></td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" value="Register">
            </td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                Already registered? <a href="login.php">Login here</a>
            </td>
        </tr>
    </table>
</form>

</body>
</html>
