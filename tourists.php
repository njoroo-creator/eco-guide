<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'tourist'){
    header("Location: index.php?msg=Please login first");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EcoGuide - Kakamega Explorer</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body{
            margin:0;
            font-family: Arial, sans-serif;
            background:#0f172a;
            color:#fff;
        }

        .hero{
            height:60vh;
            background:url('https://images.unsplash.com/photo-1501785888041-af3ef285b470') center/cover;
            display:flex;
            align-items:center;
            justify-content:center;
            text-align:center;
            position:relative;
        }

        .hero::after{
            content:'';
            position:absolute;
            top:0;left:0;
            width:100%;height:100%;
            background:rgba(0,0,0,0.6);
        }

        .hero h1{
            position:relative;
            font-size:40px;
        }

        .container{
            padding:30px;
        }

        .card{
            background:#1e293b;
            padding:20px;
            margin:20px 0;
            border-radius:12px;
        }

        .card img{
            width:100%;
            border-radius:10px;
            height:250px;
            object-fit:cover;
        }

        .btn{
            display:inline-block;
            padding:10px 15px;
            margin-top:10px;
            background:#22c55e;
            color:#000;
            text-decoration:none;
            border-radius:8px;
            font-weight:bold;
        }

        iframe{
            width:100%;
            height:250px;
            border:0;
            border-radius:10px;
        }

        .guide-box{
            background:#0f766e;
            padding:10px;
            border-radius:8px;
            margin-top:10px;
        }

        .topbar{
            padding:10px 20px;
            display:flex;
            justify-content:space-between;
            background:#111827;
        }

        .logout{
            color:#fff;
            text-decoration:none;
            background:#ef4444;
            padding:8px 12px;
            border-radius:6px;
        }
    </style>
</head>
<body>

<div class="topbar">
    <div>EcoGuide Kakamega Explorer</div>
    <a class="logout" href="logout.php">Logout</a>
</div>

<div class="hero">
    <h1>Discover Kakamega County Adventures</h1>
</div>

<div class="container">

    <!-- Kakamega Forest -->
    <div class="card">
        <h2>Kakamega Forest</h2>
        <img src="https://images.unsplash.com/photo-1441974231531-c6227db76b6e" alt="Kakamega Forest">
        <p>Experience Kenya’s only tropical rainforest with rare birds, butterflies, and scenic trails.</p>

        <iframe src="https://www.google.com/maps?q=Kakamega+Forest&output=embed"></iframe>

        <div class="guide-box">
            Guide: <b>John Mwangi</b> | Phone: +254700111222
        </div>

        <a class="btn" href="#">Book Guide</a>
    </div>

    <!-- Crying Stone -->
    <div class="card">
        <h2>Crying Stone of Ilesi</h2>
        <img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee" alt="Crying Stone">
        <p>A legendary rock formation that appears to “cry” water, a cultural and natural wonder.</p>

        <iframe src="https://www.google.com/maps?q=Crying+Stone+Ilesi&output=embed"></iframe>

        <div class="guide-box">
            Guide: <b>Mary Achieng</b> | Phone: +254701333444
        </div>

        <a class="btn" href="#">Book Guide</a>
    </div>

    <!-- Malava Forest Example -->
    <div class="card">
        <h2>Malava Forest Walk</h2>
        <img src="https://images.unsplash.com/photo-1470770841072-f978cf4d019e" alt="Forest Walk">
        <p>Quiet nature trails perfect for hiking and wildlife exploration.</p>

        <iframe src="https://www.google.com/maps?q=Malava+Forest+Kenya&output=embed"></iframe>

        <div class="guide-box">
            Guide: <b>Peter Wekesa</b> | Phone: +254702555666
        </div>

        <a class="btn" href="#">Book Guide</a>
    </div>

</div>

</body>
</html>
