<?php
if(isset($_GET['page'])){
$page=$_GET['page'];

if($page=='home'){
echo "
<h2 class='title'>My Activities</h2>
<div class='grid'>
<div class='card'><h3>HO 1.1: Student Info Page</h3><button onclick=\"window.location.href='ho1_1.php'\">Open Activity</button></div>
<div class='card'><h3>HO 1.2: Salary Calculator</h3><button onclick=\"window.location.href='ho1_2.php'\">Open Activity</button></div>
<div class='card'><h3>M1: Resume/CV</h3><button onclick=\"window.location.href='m1.php'\">Open Activity</button></div>
<div class='card'><h3>M2.1: Measure Converter Calculator</h3><button onclick=\"window.location.href='m2_1.php'\">Open Activity</button></div>
<div class='card'><h3>M2.2: Grade Ranking Program</h3><button onclick=\"window.location.href='m2_2.php'\">Open Activity</button></div>
<div class='card'><h3>M2.3: Two-digit Decimal Combination Table</h3><button onclick=\"window.location.href='m2_3.php'\">Open Activity</button></div>
</div>";
}
elseif($page=='act1'){
echo "<div class='contentBox'><h2>HO 1.1: Student Info Page</h2><p>Your Activity 1 content goes here.</p><button onclick=\"loadPage('home')\">Back</button></div>";
}
elseif($page=='act2'){
echo "<div class='contentBox'><h2>HO 1.2: Salary Calculator</h2><p>Your Activity 2 content goes here.</p><button onclick=\"loadPage('home')\">Back</button></div>";
}
elseif($page=='act3'){
echo "<div class='contentBox'><h2>M1: Resume/CV</h2><p>Your Activity 3 content goes here.</p><button onclick=\"loadPage('home')\">Back</button></div>";
}
elseif($page=='act4'){
echo "<div class='contentBox'><h2>M2.1: Measure Converter Calculator</h2><p>Your Activity 4 content goes here.</p><button onclick=\"loadPage('home')\">Back</button></div>";
}
elseif($page=='act5'){
echo "<div class='contentBox'><h2>M2.2: Grade Ranking Program</h2><p>Your Activity 5 content goes here.</p><button onclick=\"loadPage('home')\">Back</button></div>";
}
elseif($page=='act6'){
echo "<div class='contentBox'><h2>M2.3: Two-digit Decimal Combination Table</h2><p>Your Activity 6 content goes here.</p><button onclick=\"loadPage('home')\">Back</button></div>";
}

exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>My Activities</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&family=Orbitron:wght@500&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box}

body{
font-family:Poppins,Arial,sans-serif;
min-height:100vh;
background:linear-gradient(135deg,#e0f7fa,#fce7f3,#eef2ff);
color:#1e293b;
overflow-x:hidden
}

body::before,body::after{
content:'';
position:absolute;
border-radius:50%;
filter:blur(90px);
opacity:.4;
z-index:0
}
body::before{width:300px;height:300px;background:#22d3ee;top:60px;left:-100px}
body::after{width:350px;height:350px;background:#a78bfa;bottom:60px;right:-120px}

nav{
position:sticky;
top:0;
display:flex;
justify-content:center;
padding:20px;
z-index:10
}

.nav-wrapper{
display:flex;
gap:10px;
padding:12px;
border-radius:50px;
background:linear-gradient(270deg,#22d3ee,#6366f1,#ec4899,#22d3ee);
background-size:600% 600%;
animation:gradientMove 10s ease infinite;
box-shadow:0 10px 30px rgba(0,0,0,.15)
}

nav a{
text-decoration:none;
padding:10px 18px;
border-radius:30px;
background:rgba(30,41,59,0.85);
color:#f1f5f9;
font-weight:500;
transition:.3s;
backdrop-filter:blur(6px);
}

nav a:hover{
background:#0f172a;
color:#fff;
transform:translateY(-3px) scale(1.08);
box-shadow:0 5px 15px rgba(0,0,0,.25)
}

#content{
padding:50px 40px;
text-align:center;
position:relative;
z-index:1;
animation:fade .4s ease
}

.title{
font-family:Orbitron, sans-serif;
font-size:2.6rem;
margin-bottom:30px;
background:linear-gradient(135deg,#22d3ee,#6366f1,#ec4899);
-webkit-background-clip:text;
color:transparent
}

.grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
gap:30px
}

.card{
padding:35px;
border-radius:25px;
background:rgba(255,255,255,0.9);
backdrop-filter:blur(10px);
box-shadow:0 12px 30px rgba(0,0,0,.12);
transition:.35s;
min-height:180px;
display:flex;
flex-direction:column;
justify-content:space-between
}

.card:hover{
transform:translateY(-10px) scale(1.03)
}

button{
margin-top:20px;
padding:12px 24px;
border:none;
border-radius:30px;
background:linear-gradient(135deg,#22d3ee,#6366f1,#ec4899);
color:#fff;
font-weight:bold;
cursor:pointer;
transition:.3s;
width:100%
}

button:hover{
transform:scale(1.05)
}

.contentBox{
max-width:750px;
margin:auto;
padding:45px;
border-radius:25px;
background:rgba(255,255,255,0.95);
backdrop-filter:blur(10px);
box-shadow:0 15px 35px rgba(0,0,0,.12)
}

@keyframes fade{
from{opacity:0;transform:translateY(15px)}
to{opacity:1;transform:translateY(0)}
}

@keyframes gradientMove{
0%{background-position:0% 50%}
50%{background-position:100% 50%}
100%{background-position:0% 50%}
}
</style>

<script>
function loadPage(page){
var xhr=new XMLHttpRequest();
xhr.open("GET","?page="+page,true);
xhr.onload=function(){
if(this.status==200){
document.getElementById("content").innerHTML=this.responseText;
}
};
xhr.send();
}

window.onload=function(){
loadPage('home');
}
</script>

</head>
<body>

<nav>
<div class="nav-wrapper">
<a href="#" onclick="loadPage('home')">Home</a>
<a href="#" onclick="window.location.href='ho1_1.php'">Act 1</a>
<a href="#" onclick="window.location.href='ho1_2.php'">Act 2</a>
<a href="#" onclick="window.location.href='m1.php'">Act 3</a>
<a href="#" onclick="window.location.href='m2_1.php'">Act 4</a>
<a href="#" onclick="window.location.href='m2_2.php'">Act 5</a>
<a href="#" onclick="window.location.href='m2_3.php'">Act 6</a>
</div>
</nav>

<div id="content"></div>

</body>
</html>