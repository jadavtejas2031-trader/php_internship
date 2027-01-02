
<?php

include '../DAY-8/auth.php';

checkLogin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    http_response_code(400);
    exit("Invalid notice ID.");
}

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
              WHERE notices.notice_id = :id";

    $result = $cn->prepare($query);

    $result->execute([
        ':id' => $id
    ]);

    $notice = $result->fetch();

    if (!$notice) {
        http_response_code(404);
        exit("Notice not found.");
    }

} catch (PDOException $e) {

    error_log("View Notice Error: " . $e->getMessage());

    http_response_code(500);
    exit("Unable to load notice.");

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>View Notice</title>
</head>
<body>

<h1>Notice Details</h1>

<table border="1" cellpadding="10">

<tr>
    <td>Notice ID</td>
    <td><?= (int)$notice['notice_id'] ?></td>
</tr>

<tr>
    <td>User Name</td>
    <td><?= htmlspecialchars($notice['user_name']) ?></td>
</tr>

<tr>
    <td>Role</td>
    <td><?= htmlspecialchars($notice['role']) ?></td>
</tr>

<tr>
    <td>Category</td>
    <td><?= htmlspecialchars($notice['category_name']) ?></td>
</tr>

<tr>
    <td>Title</td>
    <td><?= htmlspecialchars($notice['title']) ?></td>
</tr>

<tr>
    <td>Description</td>
    <td><?= htmlspecialchars($notice['description']) ?></td>
</tr>

<tr>
    <td>Publish Date</td>
    <td><?= htmlspecialchars($notice['publish_date']) ?></td>
</tr>

<tr>
    <td>Expiry Date</td>
    <td><?= htmlspecialchars($notice['expiry_date']) ?></td>
</tr>

<tr>
    <td>Status</td>
    <td><?= htmlspecialchars($notice['status']) ?></td>
</tr>

</table>

<br>

<a href="index.php">Back to Notice Board</a>

</body>
</html>
