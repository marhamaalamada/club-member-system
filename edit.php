<?php
require_once 'config.php';

$errors = [];
$id = null;

$member_number = '';
$full_name = '';
$email = '';
$interest_group = '';
$membership_level = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        exit('Record not found. <a href="index.php">Back</a>');
    }

    $check = $pdo->prepare("SELECT id FROM members WHERE id = :id");
    $check->execute([':id' => $id]);

    if (!$check->fetch()) {
        exit('Record not found. <a href="index.php">Back</a>');
    }

    $member_number = trim($_POST['member_number'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $interest_group = trim($_POST['interest_group'] ?? '');
    $membership_level = trim($_POST['membership_level'] ?? '');

    if ($member_number === '' || strlen($member_number) > 30) {
        $errors[] = 'Member number is required and must not exceed 30 characters.';
    }

    if ($full_name === '' || strlen($full_name) > 100) {
        $errors[] = 'Full name is required and must not exceed 100 characters.';
    }

    if ($email === '' || strlen($email) > 100 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address (maximum 100 characters).';
    }

    if ($interest_group === '' || strlen($interest_group) > 100) {
        $errors[] = 'Interest group is required and must not exceed 100 characters.';
    }

    if (!in_array($membership_level, ['1', '2', '3', '4'], true)) {
        $errors[] = 'Membership level must be 1, 2, 3, or 4.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "UPDATE members SET
            member_number = :member_number,
            full_name = :full_name,
            email = :email,
            interest_group = :interest_group,
            membership_level = :membership_level
            WHERE id = :id"
        );

        $stmt->execute([
            ':member_number' => $member_number,
            ':full_name' => $full_name,
            ':email' => $email,
            ':interest_group' => $interest_group,
            ':membership_level' => (int)$membership_level,
            ':id' => $id
        ]);

        header('Location: index.php');
        exit;
    }

} else {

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

    $member_number = $record['member_number'];
    $full_name = $record['full_name'];
    $email = $record['email'];
    $interest_group = $record['interest_group'];
    $membership_level = (string)$record['membership_level'];
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Member</title>
</head>
<body>

<h1>Edit Club Member</h1>

<?php foreach ($errors as $error): ?>
    <p style="color:red;"><?= e($error) ?></p>
<?php endforeach; ?>

<form method="POST">

    <input type="hidden" name="id" value="<?= e($id) ?>">

    <label>Member Number:</label><br>
    <input type="text" name="member_number" maxlength="30"
           required value="<?= e($member_number) ?>">
    <br><br>

    <label>Full Name:</label><br>
    <input type="text" name="full_name" maxlength="100"
           required value="<?= e($full_name) ?>">
    <br><br>

    <label>Email:</label><br>
    <input type="email" name="email" maxlength="100"
           required value="<?= e($email) ?>">
    <br><br>

    <label>Interest Group:</label><br>
    <input type="text" name="interest_group" maxlength="100"
           required value="<?= e($interest_group) ?>">
    <br><br>

    <label>Membership Level:</label><br>
    <select name="membership_level" required>
        <option value="">Select Level</option>
        <?php foreach (['1','2','3','4'] as $level): ?>
            <option value="<?= $level ?>"
                <?= $membership_level === $level ? 'selected' : '' ?>>
                <?= $level ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <button type="submit">Update Member</button>
    <a href="index.php">Cancel</a>

</form>

</body>
</html>