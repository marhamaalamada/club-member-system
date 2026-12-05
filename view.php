<?php
require_once 'config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit('Record not found. <a href="index.php">Back</a>');
}

$stmt = $pdo->prepare("SELECT * FROM members WHERE id = :id");
$stmt->execute([':id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Record not found. <a href="index.php">Back</a>');
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Member</title>
</head>
<body>

<h1>Club Member Details</h1>

<p><strong>ID:</strong> <?= e($record['id']) ?></p>
<p><strong>Member Number:</strong> <?= e($record['member_number']) ?></p>
<p><strong>Full Name:</strong> <?= e($record['full_name']) ?></p>
<p><strong>Email:</strong> <?= e($record['email']) ?></p>
<p><strong>Interest Group:</strong> <?= e($record['interest_group']) ?></p>
<p><strong>Membership Level:</strong> <?= e($record['membership_level']) ?></p>

<a href="index.php">Back</a>

</body>
</html>