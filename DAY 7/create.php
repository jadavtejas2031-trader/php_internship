
<?php

include '../DAY-8/auth.php';

checkRole();

$message = "";

// CSRF Token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Fetch Categories
try {

    $query = "SELECT * FROM categories ORDER BY category_name";

    $result = $cn->prepare($query);
    $result->execute();

    $categories = $result->fetchAll();

} catch (PDOException $e) {

    error_log("Category Fetch Error: " . $e->getMessage());

    exit("Unable to load categories.");

}

// Insert Notice
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        exit("Invalid request. Please try again.");
    }

    $user_id = $_SESSION['user_id'];

    $category_id = (int)$_POST['category_id'];
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $publish_date = $_POST['publish_date'];
    $expiry_date = $_POST['expiry_date'];
    $status = $_POST['status'];

    if (
        $title === "" ||
        $description === "" ||
        $publish_date === "" ||
        $expiry_date === "" ||
        !in_array($status, ['Active', 'Inactive'], true) ||
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $publish_date) ||
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $expiry_date) ||
        $expiry_date < $publish_date
    ) {

        $message = "Please enter valid notice details and dates.";

    } else {

        try {

            $query = "INSERT INTO notices
                    (user_id, category_id, title, description,
                     publish_date, expiry_date, status)
                    VALUES
                    (:user_id, :category_id, :title, :description,
                     :publish_date, :expiry_date, :status)";

            $result = $cn->prepare($query);

            $result->execute([
                ':user_id' => $user_id,
                ':category_id' => $category_id,
                ':title' => $title,
                ':description' => $description,
                ':publish_date' => $publish_date,
                ':expiry_date' => $expiry_date,
                ':status' => $status
            ]);

            header("Location: index.php");
            exit;

        } catch (PDOException $e) {

            error_log("Notice Insert Error: " . $e->getMessage());

            $message = "Unable to create notice. Please try again.";

        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Notice</title>
</head>
<body>

<h1>Create New Notice</h1>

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

        <option value="">Select Category</option>

        <?php foreach ($categories as $category) { ?>

            <option value="<?= (int)$category['category_id'] ?>">
                <?= htmlspecialchars($category['category_name']) ?>
            </option>

        <?php } ?>

    </select>

    <br><br>

    <label>Title:</label>

    <input type="text" name="title" required>

    <br><br>

    <label>Description:</label>

    <textarea name="description" required></textarea>

    <br><br>

    <label>Publish Date:</label>

    <input type="date" name="publish_date" required>

    <br><br>

    <label>Expiry Date:</label>

    <input type="date" name="expiry_date" required>

    <br><br>

    <label>Status:</label>

    <select name="status" required>
        <option value="Active">Active</option>
        <option value="Inactive">Inactive</option>
    </select>

    <br><br>

    <button type="submit">Create Notice</button>

    <a href="index.php">Cancel</a>

</form>

</body>
</html>
