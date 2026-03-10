<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberGyudon Portal</title>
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
        <h2>Welcome to CyberGyudon Portal</h2>
        <p style="margin-bottom: 20px; color: #999;">Internal corporate portal system v2.1.0</p>

        <div class="features">
            <div class="card">
                <div class="feature-icon">&#x1f4ac;</div>
                <h3>Bulletin Board</h3>
                <p>Share announcements and discuss topics with your team.</p>
                <p style="margin-top: 10px;"><a href="/board/">Go to Board &rarr;</a></p>
            </div>

            <div class="card">
                <div class="feature-icon">&#x1f50d;</div>
                <h3>Product Search</h3>
                <p>Search our product catalog and inventory database.</p>
                <p style="margin-top: 10px;"><a href="/search/">Go to Search &rarr;</a></p>
            </div>

            <div class="card">
                <div class="feature-icon">&#x1f4c1;</div>
                <h3>File Upload</h3>
                <p>Upload documents and files to the shared storage.</p>
                <p style="margin-top: 10px;"><a href="/upload/">Go to Upload &rarr;</a></p>
            </div>
        </div>

        <div class="card" style="margin-top: 30px;">
            <h3>System Information</h3>
            <table>
                <tr><th>Server</th><td><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Apache'; ?></td></tr>
                <tr><th>PHP Version</th><td><?php echo phpversion(); ?></td></tr>
                <tr><th>Server Time</th><td><?php echo date('Y-m-d H:i:s'); ?></td></tr>
                <tr><th>Remote Address</th><td><?php echo $_SERVER['REMOTE_ADDR']; ?></td></tr>
            </table>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 CyberGyudon Corp. Internal Use Only.</p>
    </footer>
</body>
</html>
