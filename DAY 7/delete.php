
<?php

include '../DAY-8/auth.php';

checkRole();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Invalid request method.");
}

// CSRF Check
if (
    !isset($_POST['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    http_response_code(403);
    exit("Invalid security token.");
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    exit("Invalid notice ID.");
}

try {

    $query = "DELETE FROM notices WHERE notice_id = :id";

    $result = $cn->prepare($query);

    $result->execute([
        ':id' => $id
    ]);

    if ($result->rowCount() === 0) {
        exit("Notice not found.");
    }

    header("Location: index.php");
    exit;

} catch (PDOException $e) {

    error_log("Notice Delete Error: " . $e->getMessage());

    http_response_code(500);

    exit("Unable to delete notice. Please try again.");

}

?>
