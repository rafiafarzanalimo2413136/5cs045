<?php
// 5cs045-task1-2413136.php
// Student: Rafia Farzana Limo  (2413136)

// include DB connection (on mi-linux this file must be named db.php with real creds)
require_once("db.php"); // NOTE: on your repo use db.sample.php not db.php

// fetch all books
$sql = "SELECT * FROM books ORDER BY date_of_release DESC";
$result = $mysqli->query($sql);
if (!$result) {
    echo "<h2>Database query error: " . htmlspecialchars($mysqli->error) . "</h2>";
    exit();
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <title>Books list - Rafia Farzana Limo (2413136)</title>
    <style>
      body { font-family: Arial, sans-serif; margin: 20px; }
      table { border-collapse: collapse; width: 100%; max-width: 900px; }
      th, td { border: 1px solid #666; padding: 8px; text-align: left; }
      th { background: #eee; }
    </style>
  </head>
  <body>
    <h1>Books</h1>
    <p><strong>Student:</strong> Rafia Farzana Limo (2413136)</p>

    <table>
      <thead>
        <tr>
          <th>Book name</th>
          <th>Genre</th>
          <th>Price</th>
          <th>Date of release</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($row['book_name']); ?></td>
            <td><?php echo htmlspecialchars($row['genre']); ?></td>
            <td>£<?php echo number_format((float)$row['price'], 2); ?></td>
            <td><?php echo date("d/m/Y", strtotime($row['date_of_release'])); ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </body>
</html>
