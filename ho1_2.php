<?php
$result="";
if($_SERVER["REQUEST_METHOD"]=="POST"){
$salary=$_POST["salary"];
$grade=$_POST["grade"];
if(!is_numeric($salary)||!is_numeric($grade)||$salary<0||$grade<0||$grade>100){
$result="Invalid performance score.";
}else{
if($grade>=90){$rate=0.20;}
elseif($grade>=80){$rate=0.15;}
elseif($grade>=70){$rate=0.10;}
elseif($grade>=60){$rate=0.05;}
else{$rate=0;}
$bonus=$salary*$rate;
$final=$salary+$bonus;
$result="Base Salary: ₱".number_format($salary,2)."<br>Bonus (".($rate*100)."%): ₱".number_format($bonus,2)."<hr><strong>Final Salary: ₱".number_format($final,2)."</strong>";
if($rate==0){$result.="<br>No Bonus";}
}
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Bonus Evaluation</title>
<style>
body{font-family:Arial;background:linear-gradient(135deg,#e0f2fe,#f8fafc);color:#1e293b;display:flex;justify-content:center;align-items:center;height:100vh;margin:0}
.container{background:#fff;padding:30px;border-radius:12px;text-align:center;width:340px;box-shadow:0 10px 25px rgba(0,0,0,.1)}
input{width:100%;padding:10px;margin:10px 0;border:1px solid #cbd5f5;border-radius:6px}
button{width:100%;padding:10px;border:none;border-radius:6px;background:#3b82f6;color:#fff;cursor:pointer;font-weight:bold}
button:hover{background:#2563eb}
.result{margin-top:15px;font-size:15px}
hr{margin:10px 0}

</style>
</head>
<body>
<div class="container">
<h2>Bonus Evaluation</h2>
<form method="post">
<input type="number" name="salary" placeholder="Enter Salary" required>
<input type="number" name="grade" placeholder="Enter Salary Grade (0-100)" required>
<button type="submit">Compute</button>
</form>
<div class="result"><?php echo $result;?></div>
</div>
<button onclick="window.location.href='ho1_3.php'" style="position:fixed;bottom:20px;right:20px;padding:14px 26px;border:none;border-radius:40px;background:linear-gradient(135deg,#22d3ee,#6366f1,#ec4899);color:#fff;font-weight:bold;cursor:pointer;z-index:9999;box-shadow:0 10px 25px rgba(0,0,0,0.25);transition:all .3s ease;width:auto;display:inline-block;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">← Home</button>
</body>
</html>