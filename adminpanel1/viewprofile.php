<?php
$name = "Gautam Patil";
$job_title = "Full Stack Developer";
$email = "gautam@example.com";
$phone = "+91 9876543210";
$address = "Pune, Maharashtra, India";

$summary = "Motivated and detail-oriented developer with experience in web development, PHP, MySQL, and modern front-end frameworks.";

$skills = ["PHP", "MySQL", "HTML", "CSS", "JavaScript", "ReactJS", "Git", "Bootstrap"];

$experience = [
    [
        "role" => "Web Developer",
        "company" => "ABC Software Pvt Ltd",
        "year" => "2022 - Present",
        "details" => "Developed full-stack modules using PHP & MySQL. Improved UI with React & Bootstrap."
    ],
    [
        "role" => "Intern Developer",
        "company" => "TechLabs",
        "year" => "2021 - 2022",
        "details" => "Assisted in backend API development and database design."
    ],
];

$education = [
    [
        "degree" => "BSc Computer Science",
        "college" => "Savitribai Phule Pune University",
        "year" => "2018 - 2021"
    ],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Resume</title>

<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background: #f5f5f5;
    }
    .resume-container {
        width: 800px;
        background: white;
        margin: 30px auto;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0px 0px 10px #ccc;
    }
    h1 { margin: 0; font-size: 32px; }
    .title { color: #555; font-size: 18px; margin-bottom: 20px; }

    .section-title {
        font-size: 20px;
        margin-top: 25px;
        border-bottom: 2px solid #ddd;
        padding-bottom: 5px;
    }

    ul { padding-left: 20px; }
    .list-item { margin-bottom: 8px; }

    .contact-info p { margin: 5px 0; }
</style>
</head>
<body>

<div class="resume-container">

    <h1><?php echo $name; ?></h1>
    <div class="title"><?php echo $job_title; ?></div>

    <div class="contact-info">
        <p><strong>Email:</strong> <?php echo $email; ?></p>
        <p><strong>Phone:</strong> <?php echo $phone; ?></p>
        <p><strong>Address:</strong> <?php echo $address; ?></p>
    </div>

    <h2 class="section-title">Professional Summary</h2>
    <p><?php echo $summary; ?></p>

    <h2 class="section-title">Skills</h2>
    <ul>
        <?php foreach($skills as $skill) { echo "<li class='list-item'>$skill</li>"; } ?>
    </ul>

    <h2 class="section-title">Work Experience</h2>
    <?php foreach($experience as $exp) { ?>
        <p><strong><?php echo $exp['role']; ?></strong> - <?php echo $exp['company']; ?> (<?php echo $exp['year']; ?>)</p>
        <p><?php echo $exp['details']; ?></p>
    <?php } ?>

    <h2 class="section-title">Education</h2>
    <?php foreach($education as $edu) { ?>
        <p><strong><?php echo $edu['degree']; ?></strong> - <?php echo $edu['college']; ?> (<?php echo $edu['year']; ?>)</p>
    <?php } ?>

</div>

</body>
</html>
