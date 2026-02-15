<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sql-functions-demo');

function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    
    $conn->set_charset("utf8");
    
    return $conn;
}

function executeQuery($sql) {
    $conn = getDBConnection();
    $result = $conn->query($sql);
    
    if (!$result) {
        die("Query failed: " . $conn->error . "<br>SQL: " . $sql);
    }
    
    return $result;
}

function displayResults($result, $columns = null) {
    if ($result->num_rows > 0) {
        echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
        
        // Header
        echo "<tr style='background-color: #f2f2f2;'>";
        if ($columns) {
            foreach ($columns as $col) {
                echo "<th>" . htmlspecialchars($col) . "</th>";
            }
        } else {
            while ($field = $result->fetch_field()) {
                echo "<th>" . htmlspecialchars($field->name) . "</th>";
            }
        }
        echo "</tr>";
        
        // Data rows
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            foreach ($row as $value) {
                echo "<td>" . htmlspecialchars($value ?? 'NULL') . "</td>";
            }
            echo "</tr>";
        }
        
        echo "</table>";
        echo "<p><strong>Total rows:</strong> " . $result->num_rows . "</p>";
    } else {
        echo "<p>No results found.</p>";
    }
}

function getFunctionCategories() {
    return [
        'String Functions' => [
            'ASCII', 'CHAR_LENGTH', 'CHARACTER_LENGTH', 'CONCAT', 'CONCAT_WS',
            'FIELD', 'FIND_IN_SET', 'FORMAT', 'INSERT', 'INSTR',
            'LCASE', 'LEFT', 'LENGTH', 'LOCATE', 'LOWER',
            'LPAD', 'LTRIM', 'MID', 'POSITION', 'REPEAT',
            'REPLACE', 'REVERSE', 'RIGHT', 'RPAD', 'RTRIM',
            'SPACE', 'STRCMP', 'SUBSTR', 'SUBSTRING', 'SUBSTRING_INDEX',
            'TRIM', 'UCASE', 'UPPER'
        ],
        'Numeric Functions' => [
            'ABS', 'ACOS', 'ASIN', 'ATAN', 'ATAN2',
            'AVG', 'CEIL', 'CEILING', 'COS', 'COT',
            'COUNT', 'DEGREES', 'DIV', 'EXP', 'FLOOR',
            'GREATEST', 'LEAST', 'LN', 'LOG', 'LOG10',
            'LOG2', 'MAX', 'MIN', 'MOD', 'PI',
            'POW', 'POWER', 'RADIANS', 'RAND', 'ROUND',
            'SIGN', 'SIN', 'SQRT', 'SUM', 'TAN',
            'TRUNCATE'
        ],
        'Date Functions' => [
            'ADDDATE', 'ADDTIME', 'CURDATE', 'CURRENT_DATE', 'CURRENT_TIME',
            'CURRENT_TIMESTAMP', 'CURTIME', 'DATE', 'DATEDIFF', 'DATE_ADD',
            'DATE_FORMAT', 'DATE_SUB', 'DAY', 'DAYNAME', 'DAYOFMONTH',
            'DAYOFWEEK', 'DAYOFYEAR', 'EXTRACT', 'FROM_DAYS', 'HOUR',
            'LAST_DAY', 'LOCALTIME', 'LOCALTIMESTAMP', 'MAKEDATE', 'MAKETIME',
            'MICROSECOND', 'MINUTE', 'MONTH', 'MONTHNAME', 'NOW',
            'PERIOD_ADD', 'PERIOD_DIFF', 'QUARTER', 'SECOND', 'SEC_TO_TIME',
            'STR_TO_DATE', 'SUBDATE', 'SUBTIME', 'SYSDATE', 'TIME',
            'TIME_FORMAT', 'TIME_TO_SEC', 'TIMEDIFF', 'TIMESTAMP', 'TO_DAYS',
            'WEEK', 'WEEKDAY', 'WEEKOFYEAR', 'YEAR', 'YEARWEEK'
        ],
        'Advanced Functions' => [
            'BIN', 'BINARY', 'CASE', 'CAST', 'COALESCE',
            'CONNECTION_ID', 'CONV', 'CONVERT', 'CURRENT_USER', 'DATABASE',
            'IF', 'IFNULL', 'ISNULL', 'LAST_INSERT_ID', 'NULLIF',
            'SESSION_USER', 'SYSTEM_USER', 'USER', 'VERSION'
        ]
    ];
}

function getFunctionDescription($function) {
    $descriptions = [
        // String Functions
        'ASCII' => 'Returns the ASCII value for the specific character',
        'CHAR_LENGTH' => 'Returns the length of a string (in characters)',
        'CHARACTER_LENGTH' => 'Returns the length of a string (in characters)',
        'CONCAT' => 'Adds two or more expressions together',
        'CONCAT_WS' => 'Adds two or more expressions together with a separator',
        'FIELD' => 'Returns the index position of a value in a list of values',
        'FIND_IN_SET' => 'Returns the position of a string within a list of strings',
        'FORMAT' => 'Formats a number to a format like "#,###,###.##", rounded to a specified number of decimal places',
        'INSERT' => 'Inserts a string within a string at the specified position and for a certain number of characters',
        'INSTR' => 'Returns the position of the first occurrence of a string in another string',
        'LCASE' => 'Converts a string to lower-case',
        'LEFT' => 'Extracts a number of characters from a string (starting from left)',
        'LENGTH' => 'Returns the length of a string (in bytes)',
        'LOCATE' => 'Returns the position of the first occurrence of a substring in a string',
        'LOWER' => 'Converts a string to lower-case',
        'LPAD' => 'Left-pads a string with another string, to a certain length',
        'LTRIM' => 'Removes leading spaces from a string',
        'MID' => 'Extracts a substring from a string (starting at any position)',
        'POSITION' => 'Returns the position of the first occurrence of a substring in a string',
        'REPEAT' => 'Repeats a string as many times as specified',
        'REPLACE' => 'Replaces all occurrences of a substring within a string, with a new substring',
        'REVERSE' => 'Reverses a string and returns the result',
        'RIGHT' => 'Extracts a number of characters from a string (starting from right)',
        'RPAD' => 'Right-pads a string with another string, to a certain length',
        'RTRIM' => 'Removes trailing spaces from a string',
        'SPACE' => 'Returns a string of the specified number of space characters',
        'STRCMP' => 'Compares two strings',
        'SUBSTR' => 'Extracts a substring from a string (starting at any position)',
        'SUBSTRING' => 'Extracts a substring from a string (starting at any position)',
        'SUBSTRING_INDEX' => 'Returns a substring of a string before a specified number of delimiter occurs',
        'TRIM' => 'Removes leading and trailing spaces from a string',
        'UCASE' => 'Converts a string to upper-case',
        'UPPER' => 'Converts a string to upper-case',
        
        // Numeric Functions
        'ABS' => 'Returns the absolute value of a number',
        'ACOS' => 'Returns the arc cosine of a number',
        'ASIN' => 'Returns the arc sine of a number',
        'ATAN' => 'Returns the arc tangent of one or two numbers',
        'ATAN2' => 'Returns the arc tangent of two numbers',
        'AVG' => 'Returns the average value of an expression',
        'CEIL' => 'Returns the smallest integer value that is >= to a number',
        'CEILING' => 'Returns the smallest integer value that is >= to a number',
        'COS' => 'Returns the cosine of a number',
        'COT' => 'Returns the cotangent of a number',
        'COUNT' => 'Returns the number of records returned by a select query',
        'DEGREES' => 'Converts a value in radians to degrees',
        'DIV' => 'Used for integer division',
        'EXP' => 'Returns e raised to the power of a specified number',
        'FLOOR' => 'Returns the largest integer value that is <= to a number',
        'GREATEST' => 'Returns the greatest value of the list of arguments',
        'LEAST' => 'Returns the smallest value of the list of arguments',
        'LN' => 'Returns the natural logarithm of a number',
        'LOG' => 'Returns the natural logarithm of a number, or the logarithm of a number to a specified base',
        'LOG10' => 'Returns the natural logarithm of a number to base 10',
        'LOG2' => 'Returns the natural logarithm of a number to base 2',
        'MAX' => 'Returns the maximum value in a set of values',
        'MIN' => 'Returns the minimum value in a set of values',
        'MOD' => 'Returns the remainder of a number divided by another number',
        'PI' => 'Returns the value of PI',
        'POW' => 'Returns the value of a number raised to the power of another number',
        'POWER' => 'Returns the value of a number raised to the power of another number',
        'RADIANS' => 'Converts a degree value into radians',
        'RAND' => 'Returns a random number',
        'ROUND' => 'Rounds a number to a specified number of decimal places',
        'SIGN' => 'Returns the sign of a number',
        'SIN' => 'Returns the sine of a number',
        'SQRT' => 'Returns the square root of a number',
        'SUM' => 'Calculates the sum of a set of values',
        'TAN' => 'Returns the tangent of a number',
        'TRUNCATE' => 'Truncates a number to the specified number of decimal places',
        
        // Date Functions
        'ADDDATE' => 'Adds a time/date interval to a date and then returns the date',
        'ADDTIME' => 'Adds a time interval to a time/datetime and then returns the time/datetime',
        'CURDATE' => 'Returns the current date',
        'CURRENT_DATE' => 'Returns the current date',
        'CURRENT_TIME' => 'Returns the current time',
        'CURRENT_TIMESTAMP' => 'Returns the current date and time',
        'CURTIME' => 'Returns the current time',
        'DATE' => 'Extracts the date part from a datetime expression',
        'DATEDIFF' => 'Returns the number of days between two date values',
        'DATE_ADD' => 'Adds a time/date interval to a date and then returns the date',
        'DATE_FORMAT' => 'Formats a date',
        'DATE_SUB' => 'Subtracts a time/date interval from a date and then returns the date',
        'DAY' => 'Returns the day of the month for a given date',
        'DAYNAME' => 'Returns the weekday name for a given date',
        'DAYOFMONTH' => 'Returns the day of the month for a given date',
        'DAYOFWEEK' => 'Returns the weekday index for a given date',
        'DAYOFYEAR' => 'Returns the day of the year for a given date',
        'EXTRACT' => 'Extracts a part from a given date',
        'FROM_DAYS' => 'Returns a date from a numeric datevalue',
        'HOUR' => 'Returns the hour part for a given date',
        'LAST_DAY' => 'Extracts the last day of the month for a given date',
        'LOCALTIME' => 'Returns the current date and time',
        'LOCALTIMESTAMP' => 'Returns the current date and time',
        'MAKEDATE' => 'Creates and returns a date based on a year and a number of days value',
        'MAKETIME' => 'Creates and returns a time based on an hour, minute, and second value',
        'MICROSECOND' => 'Returns the microsecond part of a time/datetime',
        'MINUTE' => 'Returns the minute part of a time/datetime',
        'MONTH' => 'Returns the month part for a given date',
        'MONTHNAME' => 'Returns the name of the month for a given date',
        'NOW' => 'Returns the current date and time',
        'PERIOD_ADD' => 'Adds a specified number of months to a period',
        'PERIOD_DIFF' => 'Returns the difference between two periods',
        'QUARTER' => 'Returns the quarter of the year for a given date value',
        'SECOND' => 'Returns the seconds part of a time/datetime',
        'SEC_TO_TIME' => 'Returns a time value based on the specified seconds',
        'STR_TO_DATE' => 'Returns a date based on a string and a format',
        'SUBDATE' => 'Subtracts a time/date interval from a date and then returns the date',
        'SUBTIME' => 'Subtracts a time interval from a datetime and then returns the time/datetime',
        'SYSDATE' => 'Returns the current date and time',
        'TIME' => 'Extracts the time part from a given time/datetime',
        'TIME_FORMAT' => 'Formats a time by a specified format',
        'TIME_TO_SEC' => 'Converts a time value into seconds',
        'TIMEDIFF' => 'Returns the difference between two time/datetime expressions',
        'TIMESTAMP' => 'Returns a datetime value based on a date or datetime value',
        'TO_DAYS' => 'Returns the number of days between a date and date "0000-00-00"',
        'WEEK' => 'Returns the week number for a given date',
        'WEEKDAY' => 'Returns the weekday number for a given date',
        'WEEKOFYEAR' => 'Returns the week number for a given date',
        'YEAR' => 'Returns the year part for a given date',
        'YEARWEEK' => 'Returns the year and week number for a given date',
        
        // Advanced Functions
        'BIN' => 'Returns a binary representation of a number',
        'BINARY' => 'Converts a value to a binary string',
        'CASE' => 'Goes through conditions and return a value when the first condition is met',
        'CAST' => 'Converts a value (of any type) into a specified datatype',
        'COALESCE' => 'Returns the first non-null value in a list',
        'CONNECTION_ID' => 'Returns the unique connection ID for the current connection',
        'CONV' => 'Converts a number from one numeric base system to another',
        'CONVERT' => 'Converts a value into the specified datatype or character set',
        'CURRENT_USER' => 'Returns the user name and host name for the MySQL account that the server used to authenticate the current client',
        'DATABASE' => 'Returns the name of the current database',
        'IF' => 'Returns a value if a condition is TRUE, or another value if a condition is FALSE',
        'IFNULL' => 'Return a specified value if the expression is NULL, otherwise return the expression',
        'ISNULL' => 'Returns 1 or 0 depending on whether an expression is NULL',
        'LAST_INSERT_ID' => 'Returns the AUTO_INCREMENT id of the last row that has been inserted or updated in a table',
        'NULLIF' => 'Compares two expressions and returns NULL if they are equal. Otherwise, the first expression is returned',
        'SESSION_USER' => 'Returns the current MySQL user name and host name',
        'SYSTEM_USER' => 'Returns the current MySQL user name and host name',
        'USER' => 'Returns the current MySQL user name and host name',
        'VERSION' => 'Returns the current version of the MySQL database'
    ];
    
    return $descriptions[$function] ?? 'Description not available';
}


function getExampleSQL($function) {
    $examples = [
        // String Functions
        'ASCII' => "SELECT first_name, ASCII(first_name) AS ascii_first_char FROM employees LIMIT 5",
        'CHAR_LENGTH' => "SELECT first_name, CHAR_LENGTH(first_name) AS char_count FROM employees LIMIT 5",
        'CHARACTER_LENGTH' => "SELECT first_name, CHARACTER_LENGTH(first_name) AS char_length FROM employees LIMIT 5",
        'CONCAT' => "SELECT CONCAT(first_name, ' ', last_name) AS full_name FROM employees LIMIT 5",
        'CONCAT_WS' => "SELECT CONCAT_WS(' - ', first_name, last_name, department) AS info FROM employees LIMIT 5",
        'FIELD' => "SELECT FIELD('IT', 'Sales', 'IT', 'Marketing', 'HR') AS position",
        'FIND_IN_SET' => "SELECT FIND_IN_SET('IT', 'Sales,IT,Marketing,HR') AS position_in_set",
        'FORMAT' => "SELECT FORMAT(1234567.89, 2) AS formatted_number",
        'INSERT' => "SELECT INSERT('Hello World', 7, 5, 'MySQL') AS inserted_string",
        'INSTR' => "SELECT INSTR(email, '@') AS at_position FROM employees LIMIT 5",
        'LCASE' => "SELECT LCASE(department) AS dept_lower FROM employees GROUP BY department",
        'LEFT' => "SELECT LEFT(phone, 3) AS area_code FROM customers LIMIT 5",
        'LENGTH' => "SELECT product_name, LENGTH(product_name) AS name_length_bytes FROM products LIMIT 5",
        'LOCATE' => "SELECT LOCATE('a', first_name) AS position_a FROM employees LIMIT 5",
        'LOWER' => "SELECT LOWER(department) AS dept_lower FROM employees GROUP BY department",
        'LPAD' => "SELECT LPAD(salary, 10, '*') AS padded_salary FROM employees LIMIT 5",
        'LTRIM' => "SELECT LTRIM('  Hello World') AS trimmed_left",
        'MID' => "SELECT MID(product_name, 2, 4) AS mid_chars FROM products LIMIT 5",
        'POSITION' => "SELECT POSITION('a' IN first_name) AS pos_a FROM employees LIMIT 5",
        'REPEAT' => "SELECT REPEAT('SQL', 3) AS repeated_string",
        'REPLACE' => "SELECT REPLACE(phone, '-', '') AS clean_phone FROM customers LIMIT 5",
        'REVERSE' => "SELECT REVERSE(company_name) AS reversed_name FROM customers LIMIT 5",
        'RIGHT' => "SELECT RIGHT(phone, 4) AS last_four FROM customers LIMIT 5",
        'RPAD' => "SELECT RPAD(first_name, 10, '.') AS padded_name FROM employees LIMIT 5",
        'RTRIM' => "SELECT RTRIM('Hello World  ') AS trimmed_right",
        'SPACE' => "SELECT CONCAT('John', SPACE(5), 'Doe') AS name_with_spaces",
        'STRCMP' => "SELECT STRCMP('abc', 'abc') AS compare_equal, STRCMP('abc', 'abd') AS compare_less",
        'SUBSTR' => "SELECT SUBSTR(product_name, 2, 4) AS substr_chars FROM products LIMIT 5",
        'SUBSTRING' => "SELECT SUBSTRING(product_name, 1, 5) AS short_name FROM products LIMIT 5",
        'SUBSTRING_INDEX' => "SELECT SUBSTRING_INDEX(email, '@', 1) AS username FROM employees LIMIT 5",
        'TRIM' => "SELECT TRIM('  Hello World  ') AS trimmed_string",
        'UCASE' => "SELECT UCASE(city) AS city_upper FROM customers LIMIT 5",
        'UPPER' => "SELECT UPPER(city) AS city_upper FROM customers LIMIT 5",
        
        // Numeric Functions
        'ABS' => "SELECT salary, ABS(salary - 70000) AS diff_from_70k FROM employees LIMIT 5",
        'ACOS' => "SELECT ACOS(0.5) AS acos_value, DEGREES(ACOS(0.5)) AS acos_degrees",
        'ASIN' => "SELECT ASIN(0.5) AS asin_value, DEGREES(ASIN(0.5)) AS asin_degrees",
        'ATAN' => "SELECT ATAN(1) AS atan_value, DEGREES(ATAN(1)) AS atan_degrees",
        'ATAN2' => "SELECT ATAN2(1, 1) AS atan2_value, DEGREES(ATAN2(1, 1)) AS atan2_degrees",
        'AVG' => "SELECT AVG(salary) AS average_salary FROM employees",
        'CEIL' => "SELECT AVG(salary) AS avg_salary, CEIL(AVG(salary)) AS ceiling_avg FROM employees",
        'CEILING' => "SELECT AVG(salary) AS avg_salary, CEILING(AVG(salary)) AS ceiling_avg FROM employees",
        'COS' => "SELECT COS(0) AS cos_0, COS(PI()/2) AS cos_90deg",
        'COT' => "SELECT COT(PI()/4) AS cot_45deg",
        'COUNT' => "SELECT COUNT(*) AS total_employees FROM employees",
        'DEGREES' => "SELECT DEGREES(PI()) AS degrees_pi, DEGREES(PI()/2) AS degrees_90",
        'DIV' => "SELECT 10 DIV 3 AS division_result",
        'EXP' => "SELECT EXP(1) AS e, EXP(2) AS e_squared",
        'FLOOR' => "SELECT AVG(salary) AS avg_salary, FLOOR(AVG(salary)) AS floor_avg FROM employees",
        'GREATEST' => "SELECT GREATEST(10, 20, 30, 5) AS greatest_num",
        'LEAST' => "SELECT LEAST(10, 20, 30, 5) AS least_num",
        'LN' => "SELECT LN(2.71828) AS natural_log",
        'LOG' => "SELECT LOG(2.71828) AS ln_e, LOG(100, 10) AS log10_100",
        'LOG10' => "SELECT LOG10(100) AS log10_100, LOG10(1000) AS log10_1000",
        'LOG2' => "SELECT LOG2(8) AS log2_8",
        'MAX' => "SELECT MAX(salary) AS max_salary FROM employees",
        'MIN' => "SELECT MIN(salary) AS min_salary FROM employees",
        'MOD' => "SELECT employee_id, MOD(employee_id, 2) AS even_odd FROM employees LIMIT 5",
        'PI' => "SELECT PI() AS pi_value",
        'POW' => "SELECT POW(2, 3) AS two_cubed, POW(10, 2) AS ten_squared",
        'POWER' => "SELECT POWER(2, 3) AS two_cubed, POWER(10, 2) AS ten_squared",
        'RADIANS' => "SELECT RADIANS(180) AS radians_180",
        'RAND' => "SELECT RAND() AS random_number, RAND(100) AS seeded_random",
        'ROUND' => "SELECT AVG(salary) AS avg_salary, ROUND(AVG(salary), 0) AS rounded_avg FROM employees",
        'SIGN' => "SELECT SIGN(salary - 70000) AS salary_sign FROM employees LIMIT 5",
        'SIN' => "SELECT SIN(PI()/2) AS sin_90deg",
        'SQRT' => "SELECT SQRT(quantity_in_stock) AS sqrt_stock FROM products LIMIT 5",
        'SUM' => "SELECT SUM(salary) AS total_salary FROM employees",
        'TAN' => "SELECT TAN(PI()/4) AS tan_45deg",
        'TRUNCATE' => "SELECT TRUNCATE(123.4567, 2) AS truncated, TRUNCATE(123.4567, -1) AS truncated_tens",
        
        // Date Functions
        'ADDDATE' => "SELECT ADDDATE(hire_date, INTERVAL 1 YEAR) AS anniversary FROM employees LIMIT 5",
        'ADDTIME' => "SELECT ADDTIME('2024-02-15 14:30:00', '02:30:00') AS add_time",
        'CURDATE' => "SELECT CURDATE() AS current_date",
        'CURRENT_DATE' => "SELECT CURRENT_DATE() AS current_date",
        'CURRENT_TIME' => "SELECT CURRENT_TIME() AS current_time",
        'CURRENT_TIMESTAMP' => "SELECT CURRENT_TIMESTAMP() AS current_datetime",
        'CURTIME' => "SELECT CURTIME() AS current_time",
        'DATE' => "SELECT DATE('2024-02-15 14:30:00') AS date_part",
        'DATEDIFF' => "SELECT DATEDIFF(end_date, start_date) AS project_days FROM projects LIMIT 5",
        'DATE_ADD' => "SELECT DATE_ADD(hire_date, INTERVAL 1 YEAR) AS anniversary FROM employees LIMIT 5",
        'DATE_FORMAT' => "SELECT hire_date, DATE_FORMAT(hire_date, '%M %d, %Y') AS formatted_date FROM employees LIMIT 5",
        'DATE_SUB' => "SELECT DATE_SUB(CURDATE(), INTERVAL 30 DAY) AS thirty_days_ago",
        'DAY' => "SELECT hire_date, DAY(hire_date) AS hire_day FROM employees LIMIT 5",
        'DAYNAME' => "SELECT hire_date, DAYNAME(hire_date) AS day_of_week FROM employees LIMIT 5",
        'DAYOFMONTH' => "SELECT hire_date, DAYOFMONTH(hire_date) AS day_of_month FROM employees LIMIT 5",
        'DAYOFWEEK' => "SELECT hire_date, DAYOFWEEK(hire_date) AS weekday_sun_sat FROM employees LIMIT 5",
        'DAYOFYEAR' => "SELECT hire_date, DAYOFYEAR(hire_date) AS day_of_year FROM employees LIMIT 5",
        'EXTRACT' => "SELECT EXTRACT(YEAR_MONTH FROM hire_date) AS year_month FROM employees LIMIT 5",
        'FROM_DAYS' => "SELECT FROM_DAYS(738000) AS date_from_days",
        'HOUR' => "SELECT HOUR(NOW()) AS current_hour",
        'LAST_DAY' => "SELECT hire_date, LAST_DAY(hire_date) AS last_day_of_month FROM employees LIMIT 5",
        'LOCALTIME' => "SELECT LOCALTIME() AS local_datetime",
        'LOCALTIMESTAMP' => "SELECT LOCALTIMESTAMP() AS local_timestamp",
        'MAKEDATE' => "SELECT MAKEDATE(2024, 60) AS date_from_dayofyear",
        'MAKETIME' => "SELECT MAKETIME(14, 30, 45) AS time_from_parts",
        'MICROSECOND' => "SELECT MICROSECOND('2024-02-15 14:30:45.123456') AS microseconds",
        'MINUTE' => "SELECT MINUTE(NOW()) AS current_minute",
        'MONTH' => "SELECT hire_date, MONTH(hire_date) AS hire_month FROM employees LIMIT 5",
        'MONTHNAME' => "SELECT hire_date, MONTHNAME(hire_date) AS month_name FROM employees LIMIT 5",
        'NOW' => "SELECT NOW() AS current_datetime",
        'PERIOD_ADD' => "SELECT PERIOD_ADD(202401, 3) AS add_3_months",
        'PERIOD_DIFF' => "SELECT PERIOD_DIFF(202412, 202401) AS months_between",
        'QUARTER' => "SELECT hire_date, QUARTER(hire_date) AS quarter FROM employees LIMIT 5",
        'SECOND' => "SELECT SECOND(NOW()) AS current_second",
        'SEC_TO_TIME' => "SELECT SEC_TO_TIME(3661) AS time_from_seconds",
        'STR_TO_DATE' => "SELECT STR_TO_DATE('15-02-2024', '%d-%m-%Y') AS parsed_date",
        'SUBDATE' => "SELECT SUBDATE(hire_date, INTERVAL 1 YEAR) AS one_year_before FROM employees LIMIT 5",
        'SUBTIME' => "SELECT SUBTIME('2024-02-15 14:30:00', '02:30:00') AS sub_time",
        'SYSDATE' => "SELECT SYSDATE() AS system_datetime",
        'TIME' => "SELECT TIME('2024-02-15 14:30:45') AS time_part",
        'TIME_FORMAT' => "SELECT TIME_FORMAT('14:30:45', '%h:%i %p') AS formatted_time",
        'TIME_TO_SEC' => "SELECT TIME_TO_SEC('01:01:01') AS seconds_from_time",
        'TIMEDIFF' => "SELECT TIMEDIFF('17:00:00', '09:00:00') AS work_hours",
        'TIMESTAMP' => "SELECT TIMESTAMP('2024-02-15', '14:30:00') AS timestamp_value",
        'TO_DAYS' => "SELECT TO_DAYS('2024-02-15') AS days_since_year0",
        'WEEK' => "SELECT hire_date, WEEK(hire_date) AS week_number FROM employees LIMIT 5",
        'WEEKDAY' => "SELECT hire_date, WEEKDAY(hire_date) AS weekday_index FROM employees LIMIT 5",
        'WEEKOFYEAR' => "SELECT WEEKOFYEAR('2024-02-15') AS week_of_year",
        'YEAR' => "SELECT hire_date, YEAR(hire_date) AS hire_year FROM employees LIMIT 5",
        'YEARWEEK' => "SELECT YEARWEEK('2024-02-15') AS year_week",
        
        // Advanced Functions
        'BIN' => "SELECT BIN(10) AS binary_value",
        'BINARY' => "SELECT BINARY 'MySQL' AS binary_string",
        'CASE' => "SELECT product_name, unit_price,\n  CASE \n    WHEN unit_price < 50 THEN 'Budget'\n    WHEN unit_price < 200 THEN 'Standard'\n    ELSE 'Premium'\n  END AS price_category\nFROM products LIMIT 5",
        'CAST' => "SELECT CAST('2024-02-15' AS DATE) AS date_value",
        'COALESCE' => "SELECT first_name, COALESCE(commission_pct, 0) AS commission FROM employees LIMIT 5",
        'CONNECTION_ID' => "SELECT CONNECTION_ID() AS connection_id",
        'CONV' => "SELECT CONV('FF', 16, 10) AS hex_to_dec, CONV('1111', 2, 10) AS bin_to_dec",
        'CONVERT' => "SELECT CONVERT('2024-02-15', DATE) AS date_value",
        'CURRENT_USER' => "SELECT CURRENT_USER() AS current_user",
        'DATABASE' => "SELECT DATABASE() AS current_database",
        'IF' => "SELECT first_name, salary, IF(salary > 70000, 'High', 'Low') AS salary_level FROM employees LIMIT 5",
        'IFNULL' => "SELECT first_name, IFNULL(commission_pct, 0) AS commission FROM employees LIMIT 5",
        'ISNULL' => "SELECT first_name, ISNULL(commission_pct) AS is_null FROM employees LIMIT 5",
        'LAST_INSERT_ID' => "SELECT LAST_INSERT_ID() AS last_insert_id",
        'NULLIF' => "SELECT NULLIF(10, 10) AS null_result, NULLIF(10, 5) AS not_null_result",
        'SESSION_USER' => "SELECT SESSION_USER() AS session_user",
        'SYSTEM_USER' => "SELECT SYSTEM_USER() AS system_user",
        'USER' => "SELECT USER() AS current_user",
        'VERSION' => "SELECT VERSION() AS mysql_version"
    ];
    
    return $examples[$function] ?? "SELECT 'Example not available' AS message";
}
?>