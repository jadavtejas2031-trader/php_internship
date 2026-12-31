i connect php database to mysql for fetching data from database 
# Day 6 – Connect PHP to MySQL with PDO

Create a reusable database connection using PDO with error handling and display all notices from the MySQL database on a webpage.


## 1. Database Details
- Database Name: `notice_board`
- Table Name: `notices`
- Database Server: `localhost`
- Username: `root`

**database.php**
- Connect PHP with MySQL using PDO.
- Set database connection details.
- Use `try-catch` for error handling.
- Set `PDO::ATTR_ERRMODE` to `PDO::ERRMODE_EXCEPTION`.

**notice_board.php**
- Include the database connection file.
- Execute SELECT query to retrieve all notices.
- Use `fetchAll(PDO::FETCH_ASSOC)` to fetch records.
- Use `foreach` loop to display notices.
- Use `htmlspecialchars()` to safely display notice data.

## 3. SQL Query
```sql
SELECT * FROM notices;
```

## 4. PHP Concepts Used
1. PDO Database Connection
2. Try-Catch Error Handling
3. Include Statement
4. SELECT Query
5. query()
6. fetchAll()
7. PDO::FETCH_ASSOC
8. foreach Loop
9. htmlspecialchars()

## 5. Output
Successfully connected PHP to MySQL database and displayed all notices from the database in an HTML table.

## 6. Result
The task was completed successfully. All notices were fetched from the MySQL database and displayed on the College Events Notice Board webpage.
