<?php
require_once 'config.php';

$stmt = $pdo->query("SELECT * FROM members ORDER BY id DESC");
$records = $stmt->fetchAll();

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Club Member Information System</title>
</head>
<body>

<h1>Club Member Information System</h1>

<a href="create.php">Add New Member</a>
<br><br>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Member Number</th>
    <th>Full Name</th>
    <th>Email</th>
    <th>Interest Group</th>
    <th>Membership Level</th>
    <th>Actions</th>
</tr>

<?php if ($records): ?>
    <?php foreach ($records as $record): ?>
    <tr>
        <td><?= e($record['id']) ?></td>
        <td><?= e($record['member_number']) ?></td>
        <td><?= e($record['full_name']) ?></td>
        <td><?= e($record['email']) ?></td>
        <td><?= e($record['interest_group']) ?></td>
        <td><?= e($record['membership_level']) ?></td>
        <td>
            <a href="view.php?id=<?= e($record['id']) ?>">View</a> |
            <a href="edit.php?id=<?= e($record['id']) ?>">Edit</a> |
            <a href="delete.php?id=<?= e($record['id']) ?>">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr><td colspan="7">No records found.</td></tr>
<?php endif; ?>

</table>

</body>
</html>