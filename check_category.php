<?php
require 'db.php';

echo "<h2>All products in your database:</h2>";
echo "<table border='1' cellpadding='8' style='border-collapse:collapse; font-family:sans-serif;'>";
echo "<tr style='background:#111; color:#fff;'>
        <th>ID</th>
        <th>Name</th>
        <th>Category (exact value)</th>
        <th>Price</th>
      </tr>";

$result = $conn->query("SELECT id, name, category, price FROM products");

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td style='color:red; font-weight:bold;'>{$row['category']}</td>
                <td>{$row['price']}</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='4'>No products found or DB error: " . $conn->error . "</td></tr>";
}

echo "</table>";
echo "<br><p style='font-family:sans-serif;'>Tell me the exact values in the <b>Category</b> column (shown in red above).</p>";
?>
