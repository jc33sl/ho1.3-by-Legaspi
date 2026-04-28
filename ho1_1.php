<?php
$name = $studentId = $age = $dob = $gender = $nationality = "";
$address = $mobile = $email = "";
$course = $year = $section = $school = "";
$guardian = $relationship = $guardianMobile = "";
$hobbies = $blood = $remarks = "";
$nameError = $mobileError = "";
$submitted = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $studentId = $_POST["studentId"];
    $age = $_POST["age"];
    $dob = $_POST["dob"];
    $gender = $_POST["gender"];
    $nationality = $_POST["nationality"];
    $address = $_POST["address"];
    $mobile = preg_replace("/\D/", "", $_POST["mobile"]);
    $email = $_POST["email"];
    $course = $_POST["course"];
    $year = $_POST["year"];
    $section = $_POST["sectionInput"];
    $school = $_POST["school"];
    $guardian = $_POST["guardian"];
    $relationship = $_POST["relationship"];
    $guardianMobile = preg_replace("/\D/", "", $_POST["guardianMobile"]);
    $hobbies = $_POST["hobbies"];
    $blood = $_POST["blood"];
    $remarks = $_POST["remarks"];
    $valid = true;
    if (!preg_match("/^[A-Za-z ]+$/", $name)) {
        $nameError = "Use letters only";
        $valid = false;
    }
    if (!preg_match("/^09\d{9}$/", $mobile)) {
        $mobileError = "Follow 09XXXXXXXXX format";
        $valid = false;
    }
    if (!preg_match("/^09\d{9}$/", $guardianMobile)) {
        $valid = false;
    }
    if ($valid) {
        $submitted = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Info Portal</title>
<style>
*{box-sizing:border-box}
body{margin:0;font-family:Poppins,Arial,sans-serif;background:linear-gradient(135deg,#0f172a,#020617);color:#e2e8f0}
body::before{content:"";position:fixed;width:100%;height:100%;background:radial-gradient(circle at 10% 20%,rgba(56,189,248,0.15),transparent),radial-gradient(circle at 90% 80%,rgba(168,85,247,0.15),transparent);z-index:-1}
.container{max-width:850px;margin:40px auto;padding:30px;border-radius:18px;background:rgba(15,23,42,0.9);backdrop-filter:blur(12px);box-shadow:0 10px 40px rgba(0,0,0,0.6);border:1px solid rgba(255,255,255,0.05)}
h2{text-align:center;margin-bottom:25px;color:#f1f5f9}
.section{margin-bottom:22px;padding:18px;border-radius:14px;background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.04)}
.section h3{margin-bottom:12px;font-size:15px;color:#38bdf8}
input,select,textarea{width:100%;padding:11px;margin-top:8px;border-radius:10px;border:1px solid rgba(255,255,255,0.08);background:rgba(2,6,23,0.6);color:#e2e8f0;outline:none}
.helper{font-size:11px;color:#94a3b8;margin-top:3px}
.error{font-size:12px;color:#fb7185}
button{width:100%;padding:13px;margin-top:10px;border:none;border-radius:12px;background:linear-gradient(45deg,#38bdf8,#6366f1);color:#fff;font-size:15px;cursor:pointer}
#summary{
margin-top:20px;
padding:20px;
border-radius:14px;
background:rgba(56,189,248,0.08);
border:1px solid rgba(56,189,248,0.3);
}
</style>
</head>
<body>
<div class="container">
<h2>Student Information Portal</h2>
<form method="POST">
<div class="section">
<h3>Personal Details</h3>
<input type="text" name="name" placeholder="Full Name" value="<?= $name ?>" required>
<span class="error"><?= $nameError ?></span>
<input type="text" name="studentId" placeholder="Student ID" value="<?= $studentId ?>" required>
<input type="number" name="age" placeholder="Age" value="<?= $age ?>" required>
<input type="date" name="dob" value="<?= $dob ?>" required>
<select name="gender" required>
<option value="">Gender</option>
<option <?= $gender=="Male"?"selected":"" ?>>Male</option>
<option <?= $gender=="Female"?"selected":"" ?>>Female</option>
<option <?= $gender=="Other"?"selected":"" ?>>Other</option>
</select>
<input type="text" name="nationality" placeholder="Nationality" value="<?= $nationality ?>" required>
</div>
<div class="section">
<h3>Contact Information</h3>
<input type="text" name="address" placeholder="Address" value="<?= $address ?>" required>
<input type="text" name="mobile" placeholder="Mobile Number" value="<?= $mobile ?>" required>
<span class="helper">09XXXXXXXXX format</span>
<span class="error"><?= $mobileError ?></span>
<input type="email" name="email" placeholder="Email" value="<?= $email ?>" required>
</div>
<div class="section">
<h3>Academic Information</h3>
<input type="text" name="course" placeholder="Course" value="<?= $course ?>" required>
<select name="year" required>
<option value="">Year Level</option>
<option <?= $year=="1st Year"?"selected":"" ?>>1st Year</option>
<option <?= $year=="2nd Year"?"selected":"" ?>>2nd Year</option>
<option <?= $year=="3rd Year"?"selected":"" ?>>3rd Year</option>
<option <?= $year=="4th Year"?"selected":"" ?>>4th Year</option>
</select>
<input type="text" name="sectionInput" placeholder="Section" value="<?= $section ?>" required>
<input type="text" name="school" placeholder="School" value="<?= $school ?>" required>
</div>
<div class="section">
<h3>Emergency Contact</h3>
<input type="text" name="guardian" placeholder="Guardian Name" value="<?= $guardian ?>" required>
<input type="text" name="relationship" placeholder="Relationship" value="<?= $relationship ?>" required>
<input type="text" name="guardianMobile" placeholder="Guardian Number" value="<?= $guardianMobile ?>" required>
</div>
<div class="section">
<h3>Additional Info</h3>
<textarea name="hobbies"><?= $hobbies ?></textarea>
<select name="blood">
<option value="">Blood Type</option>
<option <?= $blood=="A+"?"selected":"" ?>>A+</option>
<option <?= $blood=="A-"?"selected":"" ?>>A-</option>
<option <?= $blood=="B+"?"selected":"" ?>>B+</option>
<option <?= $blood=="B-"?"selected":"" ?>>B-</option>
<option <?= $blood=="AB+"?"selected":"" ?>>AB+</option>
<option <?= $blood=="AB-"?"selected":"" ?>>AB-</option>
<option <?= $blood=="O+"?"selected":"" ?>>O+</option>
<option <?= $blood=="O-"?"selected":"" ?>>O-</option>
</select>
<textarea name="remarks"><?= $remarks ?></textarea>
</div>
<button type="submit">Submit</button>
</form>
<?php if ($submitted): ?>
<div id="summary">
<h3 style="color:#38bdf8;">Submission Summary</h3>
<p><b>Name:</b> <?= $name ?></p>
<p><b>Student ID:</b> <?= $studentId ?></p>
<p><b>Age:</b> <?= $age ?></p>
<p><b>DOB:</b> <?= $dob ?></p>
<p><b>Gender:</b> <?= $gender ?></p>
<p><b>Nationality:</b> <?= $nationality ?></p>
<p><b>Address:</b> <?= $address ?></p>
<p><b>Mobile:</b> <?= $mobile ?></p>
<p><b>Email:</b> <?= $email ?></p>
<p><b>Course:</b> <?= $course ?></p>
<p><b>Year Level:</b> <?= $year ?></p>
<p><b>Section:</b> <?= $section ?></p>
<p><b>School:</b> <?= $school ?></p>
<p><b>Guardian:</b> <?= $guardian ?></p>
<p><b>Relationship:</b> <?= $relationship ?></p>
<p><b>Guardian Mobile:</b> <?= $guardianMobile ?></p>
<p><b>Hobbies:</b> <?= $hobbies ?></p>
<p><b>Blood Type:</b> <?= $blood ?></p>
<p><b>Remarks:</b> <?= $remarks ?></p>
</div>
<?php endif; ?>
</div>
<button onclick="window.location.href='ho1_3.php'" style="position:fixed;bottom:20px;right:20px;padding:14px 26px;border:none;border-radius:40px;background:linear-gradient(135deg,#22d3ee,#6366f1,#ec4899);color:#fff;font-weight:bold;cursor:pointer;z-index:9999;box-shadow:0 10px 25px rgba(0,0,0,0.25);transition:all .3s ease;width:auto;display:inline-block;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">← Home</button>
</body>
</html>