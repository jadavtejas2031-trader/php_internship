
<?php

include '../DAY-8/auth.php';

checkRole();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    exit("Invalid notice ID.");
}

$message = "";

// Fetch Notice
try {

    $query = "SELECT * FROM notices WHERE notice_id = :id";

    $result = $cn->prepare($query);
    $result->execute([':id' => $id]);

    $notice = $result->fetch();

    if (!$notice) {
        http_response_code(404);
        exit("Notice not found.");
    }

    // Fetch Categories
    $query = "SELECT * FROM categories";

    $result = $cn->prepare($query);
    $result->execute();

    $categories = $result->fetchAll();

} catch (PDOException $e) {

    error_log("Edit Fetch Error: " . $e->getMessage());

    exit("Unable to load notice.");

}

// Update Notice
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        exit("Invalid request.");
    }

    $category_id = (int)$_POST['category_id'];
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $publish_date = $_POST['publish_date'];
    $expiry_date = $_POST['expiry_date'];
    $status = $_POST['status'];

    if (
        $title === "" ||
        $description === "" ||
        !in_array($status, ['Active', 'Inactive'], true) ||
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $publish_date) ||
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $expiry_date) ||
        $expiry_date < $publish_date
    ) {

        $message = "Please enter valid details and dates.";

    } else {

        try {

            $query = "UPDATE notices SET
                        category_id = :category_id,
                        title = :title,
                        description = :description,
                        publish_date = :publish_date,
                        expiry_date = :expiry_date,
                        status = :status
                      WHERE notice_id = :id";

            $result = $cn->prepare($query);

            $result->execute([
                ':category_id' => $category_id,
                ':title' => $title,
                ':description' => $description,
                ':publish_date' => $publish_date,
                ':expiry_date' => $expiry_date,
                ':status' => $status,
                ':id' => $id
            ]);

            header("Location: index.php");
            exit;

        } catch (PDOException $e) {

            error_log("Notice Update Error: " . $e->getMessage());

            $message = "Unable to update notice.";

        }
    }

    // Keep submitted values on validation failure
    $notice['category_id'] = $category_id;
    $notice['title'] = $title;
    $notice['description'] = $description;
    $notice['publish_date'] = $publish_date;
    $notice['expiry_date'] = $expiry_date;
    $notice['status'] = $status;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Notice</title>
</head>
<body>

<h1>Edit Notice</h1>

<p><?= htmlspecialchars($message) ?></p>

<form method="POST">

    <input type="hidden" name="csrf_token"
           value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

    <label>Created By:</label>

    <input type="text"
           value="<?= htmlspecialchars($_SESSION['user_name']) ?>"
           readonly>

    <br><br>

    <label>Category:</label>

    <select name="category_id" required>

        <?php foreach ($categories as $category) { ?>

            <option
                value="<?= (int)$category['category_id'] ?>"
                <?= ($notice['category_id'] == $category['category_id']) ? 'selected' : '' ?>
            >

                <?= htmlspecialchars($category['category_name']) ?>

            </option>

        <?php } ?>

    </select>

    <br><br>

    <label>Title:</label>

    <input type="text"
           name="title"
           value="<?= htmlspecialchars($notice['title']) ?>"
           required>

    <br><br>

    <label>Description:</label>

    <textarea name="description" required><?= htmlspecialchars($notice['description']) ?></textarea>

    <br><br>

    <label>Publish Date:</label>

    <input type="date"
           name="publish_date"
           value="<?= htmlspecialchars($notice['publish_date']) ?>"
           required>

    <br><br>

    <label>Expiry Date:</label>

    <input type="date"
           name="expiry_date"
           value="<?= htmlspecialchars($notice['expiry_date']) ?>"
           required>

    <br><br>

    <label>Status:</label>

    <select name="status" required>

        <option value="Active"
            <?= $notice['status'] === 'Active' ? 'selected' : '' ?>>
            Active
        </option>

        <option value="Inactive"
            <?= $notice['status'] === 'Inactive' ? 'selected' : '' ?>>
            Inactive
        </option>

    </select>

    <br><br>

    <button type="submit">Update Notice</button>

    <a href="index.php">Cancel</a>

</form>

</body>
</html>
