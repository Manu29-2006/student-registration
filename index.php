
<!DOCTYPE html>
<html>
<head>
<title>Student Registration Portal</title>
<link rel="stylesheet" href="style.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>
</head>
<body>

<div class="container">

<header>
<h1>CampusConnect</h1>
<p>Student Registration Portal</p>
</header>

<h2>Student Registration Form</h2>
<p class="info">Fill in the details to complete your registration.</p>

<form action="process.php" method="POST" id="regForm">

<fieldset>
<legend>01 - Personal Information</legend>

<label>Full Name *</label>
<input type="text" name="fullname" placeholder="Enter your full name" required>

<label>Date of Birth *</label>
<input type="date" name="dob" required>

<label>Gender *</label>
<div class="radio">
<label><input type="radio" name="gender" value="Male" required> Male</label>
<label><input type="radio" name="gender" value="Female"> Female</label>
<label><input type="radio" name="gender" value="Other"> Other</label>
</div>
</fieldset>

<fieldset>
<legend>02 - Contact & Address Information</legend>

<label>Email Address *</label>
<input type="email" name="email" placeholder="student@example.com" required>

<label>Mobile Number *</label>
<input type="text" name="mobile" id="mobile" placeholder="10-digit mobile number" required>

<label>House / Flat Number *</label>
<input type="text" name="house" required>

<label>Landmark</label>
<input type="text" name="landmark">

<label>Street / Area *</label>
<textarea name="street" required></textarea>

<label>City *</label>
<input type="text" name="city" required>

<label>State *</label>
<select name="state" required>
<option value="">Select State</option>
<option>Karnataka</option>
<option>Kerala</option>
<option>Tamil Nadu</option>
<option>Maharashtra</option>
<option>Andhra Pradesh</option>
<option>Telangana</option>
<option>Goa</option>
</select>

<label>PIN Code *</label>
<input type="text" name="pin" id="pin" required>
</fieldset>

<fieldset>
<legend>03 - Academic Information</legend>

<label>College Name *</label>
<input type="text" name="college" required>

<label>Course *</label>
<select name="course" required>
<option value="">Select Course</option>
<option>B.Tech / B.E.</option>
<option>BCA</option>
<option>B.Sc.</option>
<option>B.Com.</option>
<option>MCA</option>
<option>M.Tech</option>
</select>

<label>Year of Study *</label>
<select name="year" required>
<option value="">Select Year</option>
<option>1st Year</option>
<option>2nd Year</option>
<option>3rd Year</option>
<option>4th Year</option>
</select>
</fieldset>

<div class="buttons">
<button type="submit">Submit Registration →</button>
<button type="reset" class="reset">Reset</button>
</div>

</form>
</div>

</body>
</html>
