<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SQL Function Output</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>SQL Function Output</h1>
            <a href="index.php" class="back-btn">← Back to Functions</a>
        </header>

        <?php
        require_once 'config.php';

        $function = isset($_GET['function']) ? $_GET['function'] : '';
        
        if (empty($function)) {
            echo "<p class='error'>No function specified.</p>";
            exit;
        }

        $description = getFunctionDescription($function);
        $exampleSQL = getExampleSQL($function);

        echo "<div class='function-info'>";
        echo "<h2>Function: " . htmlspecialchars($function) . "</h2>";
        echo "<p><strong>Description:</strong> " . htmlspecialchars($description) . "</p>";
        echo "</div>";

        echo "<div class='sql-query'>";
        echo "<h3>SQL Query Executed:</h3>";
        echo "<pre><code>" . htmlspecialchars($exampleSQL) . "</code></pre>";
        echo "</div>";

        echo "<div class='results'>";
        echo "<h3>Query Results:</h3>";

        try {
            $result = executeQuery($exampleSQL);
            
            if ($result) {
                if ($result->num_rows > 0) {
                    displayResults($result);
                } else {
                    echo "<p>Query executed successfully but returned no results.</p>";
                }
                $result->free();
            } else {
                echo "<p class='error'>Error executing query.</p>";
            }
        } catch (Exception $e) {
            echo "<p class='error'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
        }

        echo "</div>";

        if (isset($conn)) {
            $conn->close();
        }
        ?>

        <footer>
            <p>SQL Functions Demonstration | Function: <?php echo htmlspecialchars($function); ?></p>
        </footer>
    </div>
</body>
</html>