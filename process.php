
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

function clean($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

$fields = [
"Full Name" => "fullname",
"Date of Birth" => "dob",
"Gender" => "gender",
"Email Address" => "email",
"Mobile Number" => "mobile",
"House / Flat Number" => "house",
"Landmark" => "landmark",
"Street / Area" => "street",
"City" => "city",
"State" => "state",
"PIN Code" => "pin",
"College Name" => "college",
"Course" => "course",
"Year of Study" => "year"
];

foreach ($fields as $label => $key) {
    if (!isset($_POST[$key]) || trim($_POST[$key]) == "") {
        if ($key != "landmark") {
            die("Please fill all required fields.");
        }
    }
}

if (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
    die("Invalid email address.");
}

if (!preg_match("/^[0-9]{10}$/", $_POST["mobile"]) ||
    !preg_match("/^[0-9]{6}$/", $_POST["pin"])) {
    die("Invalid mobile number or PIN code.");
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Registration Successful</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<header>
<h1>CampusConnect</h1>
<p>Student Registration Portal</p>
</header>

<div class="success">
<h2>✓ Registration Successful!</h2>
<p>Your student registration details have been recorded successfully.</p>
</div>

<h2>Registration Details</h2>

<div class="details">

<?php
foreach ($fields as $label => $key) {
    $value = clean($_POST[$key] ?? "");
    echo "<div class='row'>";
    echo "<strong>" . $label . "</strong>";
    echo "<span>" . ($value != "" ? $value : "Not provided") . "</span>";
    echo "</div>";
}
?>

</div>

<div class="buttons">
<button onclick="window.print()">Print Receipt</button>
<a href="index.php" class="back">New Registration</a>
</div>

</div>

</body>
</html>

<?php
}
else {
    header("Location: index.php");
    exit();
}
?>
