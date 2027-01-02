<!--Connect PHP to MySQL with PDO
Create a reusable database connection with PDO and error handling. List all notices from the database on a page.-->
<?php
include 'database.php';

echo "<h1>College Events Notice Board</h1>";

try {

    // Fetch notices (Newest first)
    $q = "SELECT * FROM notices ORDER BY notice_id DESC";

    $r = $cn->query($q);

    $notices = $r->fetchAll(PDO::FETCH_ASSOC);

    // Check if notices are available
    if (count($notices) > 0) {

        echo "<table border='1'>";
        echo "<tr>
                <th>Notice Id</th>
                <th>Title</th>
                <th>Description</th>
              </tr>";

        foreach ($notices as $notice) {

            echo "<tr>
                    <td>" . htmlspecialchars($notice['notice_id']) . "</td>
                    <td>" . htmlspecialchars($notice['title']) . "</td>
                    <td>" . htmlspecialchars($notice['description']) . "</td>
                  </tr>";
        }

        echo "</table>";

    } else {

        echo "<p>No notices available.</p>";

    }

} catch (PDOException $e) {

    // Log error for developer
    error_log("Notice fetching error: " . $e->getMessage());

    // Simple message for user
    echo "<p>Something went wrong. Please try again later.</p>";

}
<!--Connect PHP to MySQL with PDO
Create a reusable database connection with PDO and error handling. List all notices from the database on a page.-->
<?php
  include 'database.php';

  echo "<h1>College Events Notice Board</h1>";
// Fetch notices from the database and display them in a table 
// Use htmlspecialchars to prevent XSS attacks when displaying data 
// Use PDO to query the database and fetch all notices 

  $q="select * from notices";
//Execute the query and fetch all notices as an associative array
  $r = $cn->query($q);
//Fetch all notices as an associative array
  $notices = $r->fetchAll(PDO::FETCH_ASSOC);

  echo "<table border='1'>";
  echo "<tr><th>Notice Id</th><th>Title</th><th>Description</th></tr>";
  foreach ($notices as $notice) {
    
    echo "<tr><td>" . htmlspecialchars($notice['notice_id']) . "</td>
         <td>" . htmlspecialchars($notice['title']) . "</td>
         <td>" . htmlspecialchars($notice['description']) . "</td>
         </tr>";
  }
  echo "</table>";
?>
