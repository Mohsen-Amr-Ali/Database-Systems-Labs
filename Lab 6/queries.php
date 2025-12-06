<?php
// SQL Query Variables - Define your queries here
$query1 = "SELECT customer_name
FROM customer
WHERE customer_name LIKE 'Ma%';
";

$query2 = "SELECT
    oi.order_id,
    COUNT(oi.item_id) AS item_count,
    SUM(oi.quantity * i.unit_price) AS total_price
FROM order_item AS oi
    JOIN item AS i ON oi.item_id = i.item_id
    
GROUP BY oi.order_id;
";

$query3 = "SELECT s.order_id
FROM shipment AS s
    JOIN warehouse AS w ON s.warehouse_id = w.warehouse_id
WHERE w.warehouse_city = 'Arica';
";

$query4 = "SELECT SUM(oi.quantity * i.unit_price) AS total_price
FROM shipment AS s
    JOIN order_item AS oi ON s.order_id = oi.order_id
    JOIN item AS i ON oi.item_id = i.item_id
WHERE s.warehouse_id = 8;
";

// Error descriptions
$error1_problem = "Can't have table name as ORDER because it's an SQL command: ORDER BY";
$error1_fix = "Changed table name to ORDERS";
$error2_problem = "Can't insert shipments because of FK violation; shipments reference warehouses and warehouses were empty";
$error2_fix = "Switched the postitions of warehouses and shipments in the DML";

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
    executeQuery($mysqli, $query4)
];

$queries = [$query1, $query2, $query3, $query4];

// Read DDL file
$ddlContent = file_get_contents('Lab 6 DDL.sql');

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
    
    // Apply htmlspecialchars to escape HTML entities
    $sql = htmlspecialchars($sql);
    
    // Restore strings with proper highlighting
    $sql = preg_replace('/\|\|\|STRING_START\|\|\|(.*?)\|\|\|STRING_END\|\|\|/', '<span class="sql-string">\'$1\'</span>', $sql);
    
    // Highlight keywords
    foreach ($keywords as $keyword) {
        $sql = preg_replace('/\b(' . $keyword . ')\b/i', '<span class="sql-keyword">$1</span>', $sql);
    }
    
    // Highlight numbers
    $sql = preg_replace('/\b(\d+)\b/', '<span class="sql-number">$1</span>', $sql);
    
    // Highlight comments
    $sql = preg_replace('/--([^\n]*)/', '<span class="sql-comment">--$1</span>', $sql);
    
    return $sql;
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lab 6 - SQL Queries</title>
  <link rel="icon" type="image/svg+xml" href="../Lab 4/favicon.svg">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container">
    <div class="top"></div>
    <div class="bottom"></div>

    <div class="content">
      <h1>Lab 6 - DDL, Queries & Errors</h1>
      
      <div class="button-container">
        <button class="view-toggle-btn active" onclick="showView('ddl')">DDL</button>
        <button class="view-toggle-btn" onclick="showView('queries')">Queries</button>
        <button class="view-toggle-btn" onclick="showView('errors')">Errors</button>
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
      
      <?php for ($i = 0; $i < 4; $i++): 
        // Calculate row count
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

      <!-- Errors View -->
      <div id="errors-view" class="view-section" style="display: none;">
        <div class="error-box">
          <div class="error-box-header" onclick="toggleError(0)">
            <h3>Error 1</h3>
            <span class="toggle-icon" id="error-toggle-0">▼</span>
          </div>
          <div class="error-content" id="error-content-0">
            <div class="error-image">
              <img src="Errors/Error_1.png" alt="Error 1" />
            </div>
            <div class="error-details">
              <div class="error-section">
                <h4>Problem:</h4>
                <p><?php echo empty($error1_problem) ? 'No problem description provided yet.' : htmlspecialchars($error1_problem); ?></p>
              </div>
              <div class="error-section">
                <h4>Fix:</h4>
                <p><?php echo empty($error1_fix) ? 'No fix description provided yet.' : htmlspecialchars($error1_fix); ?></p>
              </div>
            </div>
          </div>
        </div>

        <div class="error-box">
          <div class="error-box-header" onclick="toggleError(1)">
            <h3>Error 2</h3>
            <span class="toggle-icon" id="error-toggle-1">▼</span>
          </div>
          <div class="error-content" id="error-content-1">
            <div class="error-image">
              <img src="Errors/Error_2.png" alt="Error 2" />
            </div>
            <div class="error-details">
              <div class="error-section">
                <h4>Problem:</h4>
                <p><?php echo empty($error2_problem) ? 'No problem description provided yet.' : htmlspecialchars($error2_problem); ?></p>
              </div>
              <div class="error-section">
                <h4>Fix:</h4>
                <p><?php echo empty($error2_fix) ? 'No fix description provided yet.' : htmlspecialchars($error2_fix); ?></p>
              </div>
            </div>
          </div>
        </div>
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

    function toggleError(index) {
      const content = document.getElementById('error-content-' + index);
      const toggle = document.getElementById('error-toggle-' + index);
      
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
      const errorsView = document.getElementById('errors-view');
      const buttons = document.querySelectorAll('.view-toggle-btn');
      
      // Hide all views
      ddlView.style.display = 'none';
      queriesView.style.display = 'none';
      errorsView.style.display = 'none';
      
      // Remove active class from all buttons
      buttons.forEach(btn => btn.classList.remove('active'));
      
      // Show selected view and activate button
      if (view === 'ddl') {
        ddlView.style.display = 'block';
        buttons[0].classList.add('active');
      } else if (view === 'queries') {
        queriesView.style.display = 'block';
        buttons[1].classList.add('active');
      } else if (view === 'errors') {
        errorsView.style.display = 'block';
        buttons[2].classList.add('active');
      }
    }
  </script>
</body>
</html>

<?php
$mysqli->close();
?>
