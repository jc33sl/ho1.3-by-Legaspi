<!DOCTYPE html>
<html>
<head>
    <title>Grade Ranking</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            background-color: #f5f5f5;
        }

        .container {
            width: 800px;
            margin: 50px auto;
            border: 2px solid green;
            padding: 30px;
            background-color: #eee;
        }

        .name-box {
            border: 2px solid green;
            padding: 10px;
            width: 60%;
            margin-bottom: 20px;
            font-size: 22px;
        }

        .row {
            display: flex;
            align-items: center;
        }

        .box {
            border: 2px solid green;
            width: 150px;
            height: 120px;
            margin-right: 20px;
            text-align: center;
            padding-top: 20px;
            font-size: 22px;
        }

        .picture {
            border: 2px solid green;
            width: 180px;
            height: 180px;
            text-align: center;
            padding-top: 70px;
            font-size: 20px;
        }

        form {
            margin-bottom: 20px;
        }

        input[type="number"], input[type="text"] {
            padding: 5px;
            font-size: 16px;
        }

        input[type="submit"] {
            padding: 5px 10px;
            font-size: 16px;
        }
    </style>
</head>
<body>

<div class="container">

    <form method="post">
        Name: <input type="text" name="name" required>
        Grade: <input type="number" name="grade" required>
        <input type="submit" value="Compute">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST['name'];
        $grade = $_POST['grade'];
        $rank = "";

        if ($grade >= 93 && $grade <= 100) {
            $rank = "A";
        } elseif ($grade >= 90) {
            $rank = "A-";
        } elseif ($grade >= 87) {
            $rank = "B+";
        } elseif ($grade >= 83) {
            $rank = "B";
        } elseif ($grade >= 80) {
            $rank = "B-";
        } elseif ($grade >= 77) {
            $rank = "C+";
        } elseif ($grade >= 73) {
            $rank = "C";
        } elseif ($grade >= 70) {
            $rank = "C-";
        } elseif ($grade >= 67) {
            $rank = "D+";
        } elseif ($grade >= 63) {
            $rank = "D";
        } elseif ($grade >= 60) {
            $rank = "D-";
        } else {
            $rank = "F";
        }
    ?>

    <div class="name-box">
        Name: <?php echo htmlspecialchars($name); ?>
    </div>

    <div class="row">
        <div class="box">
            Rank:<br>
            <?php echo $rank; ?>
        </div>

        <div class="box">
            Grade:<br>
            <?php echo $grade; ?>
        </div>

        <div class="picture">
            Picture
        </div>
    </div>

    <?php } ?>

</div>
<button onclick="window.location.href='ho1_3.php'" style="position:fixed;bottom:20px;right:20px;padding:14px 26px;border:none;border-radius:40px;background:linear-gradient(135deg,#22d3ee,#6366f1,#ec4899);color:#fff;font-weight:bold;cursor:pointer;z-index:9999;box-shadow:0 10px 25px rgba(0,0,0,0.25);transition:all .3s ease;width:auto;display:inline-block;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">← Home</button>
</body>
</html>