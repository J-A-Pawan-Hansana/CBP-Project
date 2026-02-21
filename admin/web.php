<?php
$contentFile = 'content.json';
$data = [
    "about" => "Default About Us content.",
    "subjects" => [],
    "teachers" => []
];

if (file_exists($contentFile)) {
    $json = file_get_contents($contentFile);
    $data = json_decode($json, true);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Naithalama Higher Education Center</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { font-family: 'Montserrat', sans-serif; background-color: #f4f5f7; color: #333; }
        .navbar { background-color: #003366; }
        .navbar-brand { font-weight: 600; font-size: 1.8rem; }
        .nav-link { color: #fff !important; font-weight: 500; }
        .header-section { background-color: #003366; color: white; text-align: center; padding: 100px 0; margin-bottom: 50px; }
        .header-section h1 { font-size: 3rem; font-weight: 700; }
        h2 { color: #003366; font-size: 2rem; font-weight: 600; margin: 30px 0; }
        .card { box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-radius: 10px; margin-bottom: 30px; }
        .card img { height: 200px; object-fit: cover; }
        .teacher-card { display: flex; align-items: center; box-shadow: 0 4px 10px rgba(0,0,0,0.1); padding: 20px; margin-bottom: 20px; }
        .teacher-card img { border-radius: 50%; width: 120px; height: 120px; object-fit: cover; margin-right: 20px; }
        .footer { background-color: #003366; color: white; text-align: center; padding: 20px; margin-top: 40px; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="#">Naithalama Higher Education Center</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#subjects">Subjects</a></li>
                <li class="nav-item"><a class="nav-link" href="#teachers">Teachers</a></li>
            </ul>
        </div>
    </div>
</nav>

<section class="header-section">
    <div class="container">
        <h1>Welcome to Naithalama Higher Education Center</h1>
        <p>Your journey to excellence starts here</p>
    </div>
</section>

<section id="about" class="text-center">
    <div class="container">
        <h2>About Us</h2>
        <p><?= nl2br(htmlspecialchars($data['about'])) ?></p>
    </div>
</section>

<section id="subjects">
    <div class="container">
        <h2>Subjects</h2>
        <div class="row">
            <?php foreach ($data['subjects'] as $subject): ?>
                <div class="col-md-4">
                    <div class="card">
                        <img src="<?= htmlspecialchars($subject['image']) ?>" class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($subject['title']) ?></h5>
                            <p class="card-text"><?= htmlspecialchars($subject['description']) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="teachers">
    <div class="container">
        <h2>Our Teachers</h2>
        <div class="row">
            <?php foreach ($data['teachers'] as $teacher): ?>
                <div class="col-md-6">
                    <div class="teacher-card">
                        <img src="<?= htmlspecialchars($teacher['image']) ?>" alt="">
                        <div>
                            <h5><?= htmlspecialchars($teacher['name']) ?></h5>
                            <p><?= htmlspecialchars($teacher['subject']) ?></p>
                            <p><?= htmlspecialchars($teacher['position']) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<div class="footer">
    &copy; <?= date('Y') ?> Naithalama Higher Education Center. All rights reserved.
</div>
</body>
</html>
