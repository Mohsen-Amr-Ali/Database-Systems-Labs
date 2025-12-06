<?php
// SQL Query Variables - Define your queries here
$query1 = 
"SELECT 
    w.warehouse_id AS `Warehouse Id`, 
    w.warehouse_city AS City, 
    Count(s.order_id) AS `Number of Orders`
FROM
    warehouse AS w
    LEFT OUTER JOIN shipment AS s
    ON w.warehouse_id = s.warehouse_id
    
GROUP BY w.warehouse_id";

$query2 = 
"SELECT
    c.customer_name AS `Customer Name`,
    COUNT(o.order_id) AS `Number of Orders`
FROM
    customer AS c
    LEFT OUTER JOIN orders AS o
    ON c.customer_id = o.customer_id
    
GROUP BY c.customer_id";

$query3 = 
"SELECT
    i.item_id AS Item,
    i.unit_price AS Price
FROM 
    item AS i
WHERE 
    i.item_id NOT IN(
     SELECT oi.item_id
     FROM order_item AS oi
    )";

// Database connection
$mysqli = new mysqli("localhost", "root", "", "lab6");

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
];

$queries = [$query1, $query2, $query3];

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
        'VARCHAR', 'INT', 'DECIMAL', 'DATETIME', 'DATE', 'TIME', 'TEXT', 'BLOB'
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
  <title>Lab 7 - SQL Queries</title>
  <link rel="icon" type="image/svg+xml" href="../Lab 4/favicon.svg">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container">
    <div class="top"></div>
    <div class="bottom"></div>
    <div class="content">
      <h1>Lab 7 - SQL Queries</h1>
      <div id="queries-view" class="view-section">
      <?php for ($i = 0; $i < 3; $i++): 
        $rowCount = 0;
        if (isset($results[$i]['data'])) {
          $rowCount = count($results[$i]['data']);
        } elseif (isset($results[$i]['success'])) {
          $rowCount = $mysqli->affected_rows;
        }
      ?>
        <div class="query-box">
          <div class="query-header" onclick="toggleQuery(<?php echo $i; ?>)">
            <h3>Query <?php echo $i + 1; ?></h3>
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
