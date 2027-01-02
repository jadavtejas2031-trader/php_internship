<!--Connect PHP to MySQL with PDO
Create a reusable database connection with PDO and error handling. List all notices from the database on a page.-->
<?php
    $host = 'localhost';
    $database = 'notice_board';
    $user = 'root';
    $pass = '';

    try{
        $cn = new PDO(
            "mysql:host=$host;dbname=$database",
             $user,
             $pass
            );
        $cn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    catch(PDOException $e){
         error_log("Database connection error: " . $e->getMessage());

         exit("Unable to connect to the database. Please try again later.");
    }

?>

