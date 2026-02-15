<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SQL Functions Demonstration</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>SQL Functions Demonstration</h1>
        </header>

        <?php
        require_once 'config.php';
        $categories = getFunctionCategories();
        ?>

        <?php foreach ($categories as $category => $functions): ?>
            <div class="category-section">
                
                <table class="function-table">
                    <thead>
                        <tr>
                            <th>SQL Function</th>
                            <th>Description</th>
                            <th>Example Code</th>
                            <th>Example Output</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($functions as $function): ?>
                            <?php
                            $description = getFunctionDescription($function);
                            $exampleSQL = getExampleSQL($function);
                            $outputFile = 'function_output.php?function=' . urlencode($function);
                            ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($function); ?></strong></td>
                                <td><?php echo htmlspecialchars($description); ?></td>
                                <td class="sql-code">
                                    <pre><code><?php echo htmlspecialchars($exampleSQL); ?></code></pre>
                                </td>
                                <td class="output-cell">
                                    <a href="<?php echo $outputFile; ?>" target="_blank" class="output-btn">
                                         View Output
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endforeach; ?>

        <footer>
            <p>SQL Functions Demonstration | Created for educational purposes</p>
            <p>Total Functions: 
                <?php 
                $total = 0;
                foreach ($categories as $funcs) {
                    $total += count($funcs);
                }
                echo $total;
                ?>
            </p>
        </footer>
    </div>
</body>
</html>