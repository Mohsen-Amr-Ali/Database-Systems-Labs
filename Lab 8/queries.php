
<?php
// SQL Query Variables - Define your queries here
$query1_label = "Names of all senior students who were ever enrolled in a class taught by the professor with id 1";

$query1 =
"SELECT DISTINCT student_name AS `Name`
FROM 
    student
    NATURAL JOIN enrolled
    NATURAL JOIN semester_course

WHERE `level` = 'SR' AND prof_id = 1"; 

$query2_label = "Names of all students and the courses their enrolled in, if any";

$query2 =
"SELECT DISTINCT
    student_name AS `Student Name`,
    COALESCE(`name`, 'No Courses') AS `Course Names`
FROM 
    student AS s
    LEFT OUTER JOIN enrolled AS e
        ON s.student_id = e.student_id
    LEFT OUTER JOIN course AS c
        ON e.course_code = c.course_code";


// Read DDL file
$ddlContent = file_exists('Lab 8 DDL.sql') ? file_get_contents('Lab 8 DDL.sql') : '';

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
    executeQuery($mysqli, $query2)
];

$queries = [$query1, $query2];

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
        'VARCHAR', 'INT', 'DECIMAL', 'DATETIME', 'DATE', 'TIME', 'TEXT', 'BLOB', 'YEAR', 'NATURAL', 'COALESCE'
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
  <title>Lab 8 - SQL Queries</title>
  <link rel="icon" type="image/svg+xml" href="../Lab 4/favicon.svg">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container">
    <div class="top"></div>
    <div class="bottom"></div>
    <div class="content">
      <h1>Lab 8 - DDL & Queries</h1>

      <div class="button-container">
        <button class="view-toggle-btn active" onclick="showView('ddl')">DDL</button>
        <button class="view-toggle-btn" onclick="showView('queries')">Queries</button>
      </div>

      <!-- DDL View -->
      <div id="ddl-view" class="view-section">
        <div class="ddl-box">
          <div class="ddl-header">
            <h3>Database Definition Language (DDL)</h3>
          </div>
          <div class="ddl-code">
            <pre><code><?php echo highlightSQL($ddlContent); ?></code></pre>
          </div>
        </div>
      </div>

      <!-- Queries View -->
      <div id="queries-view" class="view-section" style="display: none;">
      
      <?php $query_labels = [$query1_label, $query2_label]; ?>
      <?php for ($i = 0; $i < 2; $i++): 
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

    function showView(view) {
      const ddlView = document.getElementById('ddl-view');
      const queriesView = document.getElementById('queries-view');
      const buttons = document.querySelectorAll('.view-toggle-btn');
      ddlView.style.display = 'none';
      queriesView.style.display = 'none';
      buttons.forEach(btn => btn.classList.remove('active'));
      if (view === 'ddl') {
        ddlView.style.display = 'block';
        buttons[0].classList.add('active');
      } else if (view === 'queries') {
        queriesView.style.display = 'block';
        buttons[1].classList.add('active');
      }
    }
  </script>
</body>
</html>
<?php
$mysqli->close();
?>
