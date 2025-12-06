<?php
// SQL Query Variables - Define your queries here
$query1_label = "Courses with more than 2 students enrolled in Spring 2016";
$query1 = 
"SELECT 
    c.course_code AS 'Course Code',
    c.name AS 'Course Name'
FROM
    course As c
    JOIN enrolled AS e
    ON c.course_code = e.course_code
Where 
    e.quarter = 'spring'
    AND e.year = 2016

Group by e.course_code
Having Count(student_id)>2;
";

#SELECT s.student_name AS 'Name'
#FROM 




$query2_label = "Students who enrolled in every course taught by the professor with id 2";
$query2 =
    "SELECT s.student_name AS 'Name'
From 
    student AS s
    JOIN enrolled AS e
        ON s.student_id = e.student_id
    JOIN semester_course AS sc
        ON e.course_code = sc.course_code
        AND e.quarter = sc.quarter 
        AND e.year = sc.year
WHERE sc.prof_id = 2

GROUP BY s.student_name, s.student_id
HAVING COUNT(DISTINCT e.course_code) = (
    SELECT COUNT(DISTINCT course_code) 
    FROM semester_course
    WHERE prof_id = 2
);";

$query3_label = "Professors in dept 1-4 who taught less than 2 courses ";
$query3 =
"SELECT
    p.prof_name AS 'Name',
    p.prof_id  AS 'ID',
    COUNT(DISTINCT sc.course_code) AS 'Number of Courses'
FROM 
    professor AS p
    LEFT JOIN semester_course AS sc
    ON p.prof_id = sc.prof_id
WHERE
    p.dept_id IN (1, 2, 3, 4)
    
GROUP BY p.prof_id, p.prof_name
HAVING COUNT(DISTINCT sc.course_code) < 2";

$query4_label = "Courses taught by the same professor twice or more";
$query4 =
"SELECT
    c.name AS 'Course Name',
    c.course_code AS 'Course code',
    p.prof_name AS 'Prof. Name',
    p.prof_id  AS 'Prof. ID',
    COUNT(sc.prof_id) AS 'Times taught'
FROM
    professor AS p
    JOIN semester_course AS sc
        ON p.prof_id = sc.prof_id
    JOIN course AS c
        ON sc.course_code = c.course_code

GROUP BY sc.course_code, p.prof_id, p.prof_name
HAVING COUNT(sc.prof_id) >= 2";

// Database connection
$mysqli = new mysqli("localhost", "root", "", "lab8");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Function to execute query and return results
function executeQuery($mysqli, $query) {
    if (empty($query)) {
        return ['error' => 'Query is empty'];
    }
    
    $result = $mysqli->query($query);
    
    if ($result === false) {
        return ['error' => $mysqli->error];
    }
    
    if ($result === true) {
        return ['success' => 'Query executed successfully. Rows affected: ' . $mysqli->affected_rows];
    }
    
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    
    return ['data' => $data];
}

// Execute all queries
$results = [
    executeQuery($mysqli, $query1),
    executeQuery($mysqli, $query2),
    executeQuery($mysqli, $query3),
    executeQuery($mysqli, $query4)
];

$queries = [$query1, $query2, $query3, $query4];
$query_labels = [$query1_label, $query2_label, $query3_label, $query4_label];

// Function to highlight SQL syntax
function highlightSQL($sql) {
    $keywords = [
        'SELECT', 'FROM', 'WHERE', 'JOIN', 'INNER', 'LEFT', 'RIGHT', 'OUTER', 'ON', 'AS', 
        'GROUP BY', 'ORDER BY', 'HAVING', 'LIMIT', 'OFFSET', 'UNION', 'DISTINCT', 'ALL',
        'INSERT', 'INTO', 'VALUES', 'UPDATE', 'SET', 'DELETE', 'CREATE', 'TABLE', 'DATABASE',
        'ALTER', 'DROP', 'INDEX', 'VIEW', 'TRIGGER', 'PROCEDURE', 'FUNCTION', 'PRIMARY KEY',
        'FOREIGN KEY', 'REFERENCES', 'CONSTRAINT', 'NOT NULL', 'UNIQUE', 'DEFAULT', 'CHECK',
        'AUTO_INCREMENT', 'USE', 'AND', 'OR', 'NOT', 'IN', 'BETWEEN', 'LIKE', 'IS', 'NULL',
        'COUNT', 'SUM', 'AVG', 'MAX', 'MIN', 'CASE', 'WHEN', 'THEN', 'ELSE', 'END',
        'VARCHAR', 'INT', 'DECIMAL', 'DATETIME', 'DATE', 'TIME', 'TEXT', 'BLOB', 'YEAR',
        'EXISTS', 'ANY', 'SOME'
    ];
    // First, highlight strings before htmlspecialchars (to preserve quotes)
    $sql = preg_replace_callback("/'([^']*)'/", function($matches) {
        return '|||STRING_START|||' . $matches[1] . '|||STRING_END|||';
    }, $sql);
    $sql = htmlspecialchars($sql);
    $sql = preg_replace('/\|\|\|STRING_START\|\|\|(.*?)\|\|\|STRING_END\|\|\|/', '<span class="sql-string">\'$1\'</span>', $sql);
    foreach ($keywords as $keyword) {
        $sql = preg_replace('/\b(' . $keyword . ')\b/i', '<span class="sql-keyword">$1</span>', $sql);
    }
    $sql = preg_replace('/\b(\d+)\b/', '<span class="sql-number">$1</span>', $sql);
    $sql = preg_replace('/--([^\n]*)/', '<span class="sql-comment">--$1</span>', $sql);
    return $sql;
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lab 9 - SQL Queries</title>
  <link rel="icon" type="image/svg+xml" href="../Lab 4/favicon.svg">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container">
    <div class="top"></div>
    <div class="bottom"></div>
    <div class="content">
      <h1>Lab 9 - SQL Queries</h1>

      <div id="queries-view" class="view-section">
      
      <?php for ($i = 0; $i < 4; $i++): 
        $rowCount = 0;
        if (isset($results[$i]['data'])) {
          $rowCount = count($results[$i]['data']);
        } elseif (isset($results[$i]['success'])) {
          $rowCount = $mysqli->affected_rows;
        }
      ?>
        <div class="query-box">
          <div class="query-header" onclick="toggleQuery(<?php echo $i; ?>)">
            <h3>Query <?php echo $i + 1; ?><?php if (!empty($query_labels[$i])): ?>: <?php echo htmlspecialchars($query_labels[$i]); ?><?php endif; ?></h3>
            <span class="toggle-icon" id="toggle-<?php echo $i; ?>">▼</span>
          </div>
          <div class="query-content" id="content-<?php echo $i; ?>">
            <div class="query-sql">
              <pre><code><?php echo highlightSQL($queries[$i] ?: 'No query provided'); ?></code></pre>
              <span class="row-count">
                <?php if (isset($results[$i]['data'])): ?>
                  <?php echo $rowCount; ?> row<?php echo $rowCount != 1 ? 's' : ''; ?> returned
                <?php elseif (isset($results[$i]['success'])): ?>
                  <?php echo $rowCount; ?> row<?php echo $rowCount != 1 ? 's' : ''; ?> affected
                <?php endif; ?>
              </span>
            </div>
            <div class="query-results">
            <h4>Results:</h4>
            <?php if (isset($results[$i]['error'])): ?>
              <div class="error-message">
                <strong>Error:</strong> <?php echo htmlspecialchars($results[$i]['error']); ?>
              </div>
            <?php elseif (isset($results[$i]['success'])): ?>
              <div class="success-message">
                <?php echo htmlspecialchars($results[$i]['success']); ?>
              </div>
            <?php elseif (isset($results[$i]['data'])): ?>
              <?php if (empty($results[$i]['data'])): ?>
                <div class="info-message">No results returned</div>
              <?php else: ?>
                <div class="table-wrapper">
                  <table>
                    <thead>
                      <tr>
                        <?php foreach (array_keys($results[$i]['data'][0]) as $column): ?>
                          <th><?php echo htmlspecialchars($column); ?></th>
                        <?php endforeach; ?>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($results[$i]['data'] as $row): ?>
                        <tr>
                          <?php foreach ($row as $value): ?>
                            <td><?php echo htmlspecialchars($value ?? 'NULL'); ?></td>
                          <?php endforeach; ?>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              <?php endif; ?>
            <?php endif; ?>
          </div>
          </div>
        </div>
      <?php endfor; ?>
      </div>
    </div>
  </div>
  <script>
    function toggleQuery(index) {
      const content = document.getElementById('content-' + index);
      const toggle = document.getElementById('toggle-' + index);
      if (content.style.display === 'none') {
        content.style.display = 'block';
        toggle.textContent = '▼';
      } else {
        content.style.display = 'none';
        toggle.textContent = '►';
      }
    }
  </script>
</body>
</html>
<?php
$mysqli->close();
?>
