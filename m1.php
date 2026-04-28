<?php
$firstname="John Carlo";
$lastname="Legaspi";
$middle="S.";
$phone="0906-509-1865";
$email="johncarlolegaspi27@gmail.com";
$address="Blk. 17 lot 36 Maligaya St. Villa Muzon Subdivision, Barangay Muzon, City of San Jose del Monte, Bulacan, 3023.";

$summary="My dedication to leadership, productivity, and motivating people is in line with the skills needed to succeed in an IT Cyber Security position. My commitment to self-improvement shows that I can adjust and keep up with the rapidly evolving Cyber Security field. My ability to foresee and mitigate potential threats is demonstrated by my active approach, and my ability to create collaboration highlights my capability to operate successfully within a team to guard digital assets. All things considered, I am highly qualified to succeed in an IT Cyber Security position.";

$skills=["Maintains professionalism at all times","Ability to execute crucial tasks","Good speaker and listener","Problem solver"];
$languages=["Filipino","English"];
?>
<!DOCTYPE html>
<html>
<head>
<title>Resume</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<style>
body{margin:0;font-family:'Poppins',sans-serif;background:#f5f5f5}
.container{display:flex;max-width:1000px;margin:auto;background:white}
.left{width:30%;background:#2f3e4e;color:white;padding:25px}
.right{width:70%;padding:40px}
.profile{text-align:center;margin-bottom:20px}
.profile img{width:130px;height:130px;border-radius:50%;object-fit:cover}
h1{margin:0;font-size:34px;font-weight:600;color:#333}
.subtitle{color:#1f3a5f;margin-bottom:15px;font-weight:500}
h2{font-size:18px;border-bottom:1px solid #ccc;padding-bottom:5px;margin-top:20px}
.section{margin-bottom:20px}
p{font-size:13px;line-height:1.6;text-align:justify}
ul{padding-left:18px}
li{font-size:13px;margin-bottom:5px}
.bold{font-weight:600}
.left h2{border-color:#fff}
.references{display:flex;gap:40px}
.ref{width:50%}
.edu-normal{text-align:left}
.profile img{
    width:190px;
    height:190px;
    border-radius:50%;
    object-fit:cover;
}
</style>
</head>
<body>
<div class="container">

<div class="left">
<div class="profile">
<img src="ID%20Picture.jpg" alt="Profile Picture">
</div>

<div class="section">
<h2>Contact</h2>
<p><span class="bold">Phone</span><br><?php echo $phone; ?></p>
<p><span class="bold">Email</span><br><?php echo $email; ?></p>
<p><span class="bold">Address</span><br><?php echo $address; ?></p>
</div>

<div class="section">
<h2>Education</h2>
<p>2011-2019<br>Kinder - Grade 7<br>Olive Grove School</p>
<p>2019-2023<br>Grade 8 - Grade 11 STEM<br>Colegio de San Jose del Monte</p>
<p>2023-2024<br>Grade 12 STEM<br>STI College San Jose del Monte</p>
<p class="edu-normal">2024-2028<br>Bachelor of Science in Information Technology major in Cyber Security<br>FEU Institute of Technology</p>
</div>

<div class="section">
<h2>Skills</h2>
<ul>
<?php foreach($skills as $s){echo "<li>$s</li>";} ?>
</ul>
</div>

<div class="section">
<h2>Language</h2>
<ul>
<?php foreach($languages as $l){echo "<li>$l</li>";} ?>
</ul>
</div>
</div>

<div class="right">
<h1><?php echo "$firstname $middle $lastname"; ?></h1>
<div class="subtitle">BSITCST Student</div>
<p><?php echo $summary; ?></p>

<div class="section">
<h2>Experience</h2>

<p><span class="bold">2019-2020</span><br>Colegio de San Jose del Monte<br><span class="bold">Public Relations Officer of Grade 8 - Fidelity</span><br>
Being the former class PRO of Grade 8 - Fidelity was an enriching experience that allowed me to develop valuable leadership skills and foster a sense of unity among my peers. It provided me with opportunities to organize events, communicate effectively, and represent the interests of my classmates. Overall, it was a rewarding experience that contributed to my personal growth and helped me make meaningful connections within my school community.</p>

<p><span class="bold">2021-2022</span><br>Colegio de San Jose del Monte<br><span class="bold">Secretary of Grade 10 - Charity</span><br>
Serving as the former class secretary of Grade 10 - Charity was an exceptional experience that enabled me to refine my organizational abilities and strengthen my communication skills. Through my role, I played a pivotal part in facilitating the smooth operation of class affairs and promoting compassion among my peers. It was a rewarding opportunity that allowed me to leave a positive impact on my class and cultivate lasting relationships.</p>

<p><span class="bold">2023-2024</span><br>STI College San Jose del Monte<br><span class="bold">Safety and Security Deputy Commander</span><br>
As the former Safety and Security Deputy Commander of the Student Executive Council at STI College San Jose del Monte, I am entrusted with a crucial role in ensuring the well-being of my fellow students. This position offers me a rewarding experience where I actively contribute to maintaining a safe and secure environment within the campus. My leadership in this capacity not only enhances safety protocols but also fosters a sense of community and responsibility, making it a fulfilling and enriching experience overall.</p>

<p><span class="bold">2024-2025</span><br>FEU Institute of Technology Freshmen Society<br><span class="bold">President</span><br>
Serving as the former President of the FEU Institute of Technology Freshmen Society strengthened my leadership and communication skills. I led initiatives that supported freshmen students, organized events, and worked with various student bodies to ensure a smooth transition into college life. This role enhanced my ability to manage responsibilities effectively while fostering a welcoming and inclusive environment.</p>

</div>

<div class="section">
<h2>Reference</h2>
<div class="references">
<div class="ref">
<p><span class="bold">Harold Angelo Caguring</span><br>Licensed Professional Teacher<br>Phone: 0966-287-3861<br>Email: gelocaguring@gmail.com</p>
</div>
<div class="ref">
<p><span class="bold">Robelyn Grapinag</span><br>Licensed Professional Teacher<br>Phone: 0922-653-0457<br>Email: robelyn.grapinag@sjdelmonte.sti.edu.ph</p>
</div>
</div>
</div>

</div>
</div>
<button onclick="window.location.href='ho1_3.php'" style="position:fixed;bottom:20px;right:20px;padding:14px 26px;border:none;border-radius:40px;background:linear-gradient(135deg,#22d3ee,#6366f1,#ec4899);color:#fff;font-weight:bold;cursor:pointer;z-index:9999;box-shadow:0 10px 25px rgba(0,0,0,0.25);transition:all .3s ease;width:auto;display:inline-block;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">← Home</button>
</body>

</html>