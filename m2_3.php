<!DOCTYPE html>
<html>
<head>
    <title>Two-Digit Combinations</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            background-color: #f5f5f5;
        }

        .container {
            width: 800px;
            margin: 50px auto;
            border: 2px solid green;
            padding: 20px;
            background-color: #eee;
            font-size: 18px;
            line-height: 1.8;
        }
    </style>
</head>
<body>

<div class="container">
<?php
for ($i = 0; $i <= 99; $i++) {
    echo str_pad($i, 2, "0", STR_PAD_LEFT);
    if ($i < 99) {
        echo ", ";
    } else {
        echo ",";
    }
}
?>
</div>
<button onclick="window.location.href='ho1_3.php'" style="position:fixed;bottom:20px;right:20px;padding:14px 26px;border:none;border-radius:40px;background:linear-gradient(135deg,#22d3ee,#6366f1,#ec4899);color:#fff;font-weight:bold;cursor:pointer;z-index:9999;box-shadow:0 10px 25px rgba(0,0,0,0.25);transition:all .3s ease;width:auto;display:inline-block;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">← Home</button>
</body>
</html>