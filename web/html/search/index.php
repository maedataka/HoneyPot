<?php
require_once __DIR__ . '/../includes/db.php';

$query = isset($_GET['q']) ? $_GET['q'] : '';
$results = null;
$error = '';

if ($query !== '') {
    // VULNERABLE: Direct string concatenation = SQL Injection
    $sql = "SELECT id, name, description, price, stock FROM products WHERE name LIKE '%" . $query . "%' OR description LIKE '%" . $query . "%'";

    $results = $conn->query($sql);

    if (!$results) {
        $error = "Query error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Search - CyberGyudon</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1><span>&gt;_</span> CyberGyudon Portal</h1>
            <nav>
                <a href="/">Home</a>
                <a href="/board/">Board</a>
                <a href="/search/">Search</a>
                <a href="/upload/">Upload</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <h2>Product Search</h2>

        <div class="card">
            <form method="GET" action="">
                <label for="q">Search Products</label>
                <input type="search" id="q" name="q" placeholder="Enter product name or keyword..."
                       value="<?php echo isset($_GET['q']) ? $_GET['q'] : ''; ?>">
                <input type="submit" value="Search">
            </form>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if ($query !== '' && $results): ?>
            <h2 style="margin-top: 20px;">
                Search Results for "<?php echo $query; ?>"
                (<?php echo $results->num_rows; ?> found)
            </h2>

            <?php if ($results->num_rows > 0): ?>
                <div class="card">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Product Name</th>
                                <th>Description</th>
                                <th>Price</th>
                                <th>Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $results->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo $row['name']; ?></td>
                                    <td><?php echo $row['description']; ?></td>
                                    <td>&yen;<?php echo number_format($row['price']); ?></td>
                                    <td><?php echo $row['stock']; ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="card">
                    <p style="color: #888;">No products found matching your search.</p>
                </div>
            <?php endif; ?>
        <?php elseif ($query === ''): ?>
            <div class="card" style="margin-top: 20px;">
                <h3>Popular Products</h3>
                <p style="color: #888; margin-top: 10px;">Enter a search term above to find products in our catalog.</p>
                <?php
                $popular = $conn->query("SELECT id, name, price FROM products ORDER BY stock DESC LIMIT 5");
                if ($popular && $popular->num_rows > 0):
                ?>
                <table style="margin-top: 15px;">
                    <thead>
                        <tr><th>ID</th><th>Name</th><th>Price</th></tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $popular->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['name']; ?></td>
                                <td>&yen;<?php echo number_format($row['price']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; 2024 CyberGyudon Corp. Internal Use Only.</p>
    </footer>
</body>
</html>
<?php $conn->close(); ?>
