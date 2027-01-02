
<?php

include '../DAY-8/auth.php';

checkLogin();

$role = $_SESSION['role'];
$message = "";

try {

    $query = "SELECT
                notices.*,
                users.user_name,
                users.role,
                categories.category_name
              FROM notices
              INNER JOIN users
                ON notices.user_id = users.user_id
              INNER JOIN categories
                ON notices.category_id = categories.category_id
              ORDER BY notices.notice_id DESC";

    $result = $cn->prepare($query);
    $result->execute();

    $notices = $result->fetchAll();

} catch (PDOException $e) {

    error_log("Notice Fetch Error: " . $e->getMessage());

    $notices = [];
    $message = "Unable to load notices. Please try again.";

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>College Notice Board</title>
</head>
<body>

<h1>College Events Notice Board</h1>

<h3>
    Welcome,
    <?= htmlspecialchars($_SESSION['user_name']) ?>
</h3>

<p>
    Your Role:
    <?= htmlspecialchars($role) ?>
</p>


<form method="POST" action="../DAY-8/logout.php">

    <input type="hidden"
           name="csrf_token"
           value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

    <button type="submit">Logout</button>

</form>


<hr>

<h2>All Events / Notices</h2>

<?php if ($role === 'Admin' || $role === 'Faculty') { ?>

    <a href="create.php">Create New Notice</a>

<?php } ?>

<p>
    <?= htmlspecialchars($message) ?>
</p>

<?php if (empty($notices)) { ?>

    <h3>No notices available!</h3>

<?php } else { ?>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Description</th>
    <th>Category</th>
    <th>Created By</th>
    <th>Publish Date</th>
    <th>Expiry Date</th>
    <th>Status</th>
    <th>View</th>

    <?php if ($role === 'Admin' || $role === 'Faculty') { ?>
        <th>Edit</th>
        <th>Delete</th>
    <?php } ?>

</tr>

<?php foreach ($notices as $notice) { ?>

<tr>

    <td><?= (int)$notice['notice_id'] ?></td>

    <td>
        <?= htmlspecialchars($notice['title']) ?>
    </td>

    <td>
        <?= htmlspecialchars($notice['description']) ?>
    </td>

    <td>
        <?= htmlspecialchars($notice['category_name']) ?>
    </td>

    <td>
        <?= htmlspecialchars($notice['user_name']) ?>
    </td>

    <td>
        <?= htmlspecialchars(date('d-m-Y', strtotime($notice['publish_date']))) ?>
    </td>

    <td>
        <?= htmlspecialchars(date('d-m-Y', strtotime($notice['expiry_date']))) ?>
    </td>

    <td>
        <?= htmlspecialchars($notice['status']) ?>
    </td>

    <td>
        <a href="view.php?id=<?= (int)$notice['notice_id'] ?>">
            View
        </a>
    </td>

    <?php if ($role === 'Admin' || $role === 'Faculty') { ?>

    <td>
        <a href="edit.php?id=<?= (int)$notice['notice_id'] ?>">
            Edit
        </a>
    </td>

    <td>
        <form method="POST" action="delete.php"
              onsubmit="return confirm('Delete this notice?')">

            <input type="hidden" name="id"
                   value="<?= (int)$notice['notice_id'] ?>">

            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <button type="submit">Delete</button>

        </form>
    </td>

    <?php } ?>

</tr>

<?php } ?>

</table>

<?php } ?>

</body>
</html>
