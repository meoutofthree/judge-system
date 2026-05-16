<?php

$total = 0;

$fields = [
    "dev_req", "acc_req",
    "dev_tools", "acc_tools",
    "dev_pres", "acc_pres",
    "dev_team", "acc_team"
];

foreach ($fields as $field) {
    if (isset($_POST[$field]) && $_POST[$field] !== "") {
        $total += intval($_POST[$field]);
    }
}

$judge_name = $_POST["judge_name"] ?? "";
$members = $_POST["members"] ?? "";
$group_number = $_POST["group_number"] ?? "";
$project_title = $_POST["project_title"] ?? "";
$comments = $_POST["comments"] ?? "";

?>

<!DOCTYPE html>
<html>
<head>
    <title>Scores Submitted</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="rubric">
    <div class="title">Scores Submitted Successfully!</div>

    <div style="padding: 25px; color: white; font-size: 20px;">
        <p><b>Group Members:</b> <?php echo $members; ?></p>
        <p><b>Group Number:</b> <?php echo $group_number; ?></p>
        <p><b>Project Title:</b> <?php echo $project_title; ?></p>
        <p><b>Judge's Name:</b> <?php echo $judge_name; ?></p>
        <p><b>Total Score:</b> <?php echo $total; ?></p>
        <p><b>Comments:</b> <?php echo $comments; ?></p>

        <a href="dashboard.php" style="color:white;">Go Back</a>
    </div>
</div>

</body>
</html>