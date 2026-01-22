
<!DOCTYPE html>
<html>
<head>
    <title>SQL Injection Lab</title>
</head>
<body>
    <h1>SQL Injection to RCE Lab</h1>
    
    <form method="GET">
        <input type="text" name="id" placeholder="Enter User ID" 
               value="<?php echo isset($_GET['id']) ? htmlspecialchars($_GET['id']) : ''; ?>">
        <button type="submit">Search</button>
    </form>
    
    <hr>
    
    <?php
    include 'database.php';
    
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $sql = "SELECT name FROM dex_pkm WHERE id = $id";
        
        echo "<div class='result'>";
        echo "<h3>Query Executed:</h3>";
        echo "<pre>$sql</pre>";
        
        $result = mysqli_query($conn, $sql);
        
        if ($result instanceof mysqli_result) {
            if (mysqli_num_rows($result) > 0) {
                echo "<h3>Rows Data:</h3>";
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<pre>";
                    print_r($row);
                    echo "</pre>";
                }
            } else {
                echo "<h3>No row found with id = $id</h3>";
            }
        } else if ($result === true) {
            echo "<h3>✅ Query executed successfully!</h3>";
            echo "<p>please check the destination folder.</p>";
        } else {
            echo "<h3>❌ SQL Error:</h3>";
            echo "<pre>" . mysqli_error($conn) . "</pre>";
        }
        echo "</div>";
    }
    
    mysqli_close($conn);
    ?> 
    
    <hr>
</body>
</html>