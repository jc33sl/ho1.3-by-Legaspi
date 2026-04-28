<?php
$result = "";

$value = $_POST["value"] ?? "";
$type = $_POST["type"] ?? "";
$from = $_POST["from"] ?? "";
$to = $_POST["to"] ?? "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!is_numeric($value) || $value < 0 || !$type || !$from || !$to) {
        $result = "Invalid input";
    } else {
        switch ($from) {
            case "mm": $meters = $value / 1000; break;
            case "cm": $meters = $value / 100; break;
            case "m": $meters = $value; break;
            case "km": $meters = $value * 1000; break;
            case "in": $meters = $value * 0.0254; break;
            case "ft": $meters = $value * 0.3048; break;
            case "yd": $meters = $value * 0.9144; break;
            case "mi": $meters = $value * 1609.344; break;
        }

        switch ($to) {
            case "mm": $converted = $meters * 1000; break;
            case "cm": $converted = $meters * 100; break;
            case "m": $converted = $meters; break;
            case "km": $converted = $meters / 1000; break;
            case "in": $converted = $meters / 0.0254; break;
            case "ft": $converted = $meters / 0.3048; break;
            case "yd": $converted = $meters / 0.9144; break;
            case "mi": $converted = $meters / 1609.344; break;
        }

        $result = round($converted, 4) . " " . $to;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Length Converter</title>
<style>
body{
    font-family:Arial;
    background:linear-gradient(135deg,#e0f2fe,#f8fafc);
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}
.container{
    background:white;
    padding:30px;
    border-radius:15px;
    width:360px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
    text-align:center;
}
h2{margin-bottom:15px}
input,select,button{
    width:100%;
    padding:10px;
    margin:8px 0;
    border-radius:8px;
    border:1px solid #ccc;
}
button{
    background:#2563eb;
    color:white;
    border:none;
    cursor:pointer;
}
button:hover{background:#1d4ed8}
.result{
    margin-top:15px;
    font-weight:bold;
}
.note{
    font-size:12px;
    color:#6b7280;
}
</style>

<script>
function updateUnits(){
    const type=document.getElementById("type").value;
    const from=document.getElementById("from");
    const to=document.getElementById("to");

    let metric=["mm","cm","m","km"];
    let imperial=["in","ft","yd","mi"];

    function fill(select,arr){
        select.innerHTML="";
        arr.forEach(u=>{
            let o=document.createElement("option");
            o.value=u;
            o.text=u;
            select.appendChild(o);
        });
    }

    if(type==="metric"){
        fill(from,metric);
        fill(to,metric);
    } else if(type==="imperial"){
        fill(from,imperial);
        fill(to,imperial);
    } else if(type==="m2i"){
        fill(from,metric);
        fill(to,imperial);
    } else if(type==="i2m"){
        fill(from,imperial);
        fill(to,metric);
    }
}
</script>

</head>

<body>

<div class="container">
    <h2>Length Converter</h2>

    <form method="POST">
        <input type="text" name="value" placeholder="Enter value" required>

        <select name="type" id="type" onchange="updateUnits()" required>
            <option value="">Select Conversion Type</option>
            <option value="metric">Metric</option>
            <option value="imperial">Imperial</option>
            <option value="m2i">Metric → Imperial</option>
            <option value="i2m">Imperial → Metric</option>
        </select>

        <select name="from" id="from" required></select>
        <select name="to" id="to" required></select>

        <button type="submit">Convert</button>
    </form>

    <div class="note">Choose a category first</div>

    <div class="result"><?php echo $result; ?></div>
</div>
<button onclick="window.location.href='ho1_3.php'" style="position:fixed;bottom:20px;right:20px;padding:14px 26px;border:none;border-radius:40px;background:linear-gradient(135deg,#22d3ee,#6366f1,#ec4899);color:#fff;font-weight:bold;cursor:pointer;z-index:9999;box-shadow:0 10px 25px rgba(0,0,0,0.25);transition:all .3s ease;width:auto;display:inline-block;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">← Home</button>
</body>
</html>