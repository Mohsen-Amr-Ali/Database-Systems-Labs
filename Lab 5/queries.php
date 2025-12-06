<?php
$query1 = "SELECT name FROM member WHERE join_date > '2000-09-01'";
$query2 = "SELECT name, pub_id FROM publisher";
$query3 = "SELECT * FROM member WHERE join_date > '1995-10-01' AND join_date < '2019-10-01'";
$query4 = "SELECT * FROM book WHERE pub_id = 2 OR (price > 15 AND price < 20)";
$query5 = "SELECT * FROM borrowing_book WHERE member_id = 5";


$mysqli = new mysqli("localhost", "root", "", "lab5");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}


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


$results = [
    executeQuery($mysqli, $query1),
    executeQuery($mysqli, $query2),
    executeQuery($mysqli, $query3),
    executeQuery($mysqli, $query4),
    executeQuery($mysqli, $query5)
];

$queries = [$query1, $query2, $query3, $query4, $query5];

// Read DDL file
$ddlContent = file_get_contents('Lab 5 DDL.sql');
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lab 5 - SQL Queries</title>
  <link rel="icon" type="image/svg+xml" href="../Lab 4/favicon.svg">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container">
    <div class="top"></div>
    <div class="bottom"></div>

    <div class="content">
      <h1>Lab 5 - DDL and SQL Query</h1>
      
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
            <pre><code><?php echo htmlspecialchars($ddlContent); ?></code></pre>
          </div>
        </div>
      </div>

      <!-- Queries View -->
      <div id="queries-view" class="view-section" style="display: none;">
      
      <?php for ($i = 0; $i < 5; $i++): 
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
              <pre><code><?php echo htmlspecialchars($queries[$i] ?: 'No query provided'); ?></code></pre>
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
      
      if (view === 'ddl') {
        ddlView.style.display = 'block';
        queriesView.style.display = 'none';
        buttons[0].classList.add('active');
        buttons[1].classList.remove('active');
      } else {
        ddlView.style.display = 'none';
        queriesView.style.display = 'block';
        buttons[1].classList.add('active');
        buttons[0].classList.remove('active');
      }
    }
  </script>
</body>
</html>

<?php
$mysqli->close();
?>
