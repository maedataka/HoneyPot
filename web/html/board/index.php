<?php
require_once __DIR__ . '/../includes/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['name']) && !empty($_POST['body'])) {
    // VULNERABLE: No input sanitization - Stored XSS
    $name = $_POST['name'];
    $body = $_POST['body'];

    $stmt = $conn->prepare("INSERT INTO posts (name, body, created_at) VALUES (?, ?, NOW())");
    $stmt->bind_param("ss", $name, $body);

    if ($stmt->execute()) {
        $message = '<div class="alert alert-success">Posted successfully.</div>';
    } else {
        $message = '<div class="alert alert-error">Failed to post: ' . $conn->error . '</div>';
    }
    $stmt->close();
}

$result = $conn->query("SELECT id, name, body, created_at FROM posts ORDER BY created_at DESC LIMIT 50");
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulletin Board - CyberGyudon</title>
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
        <h2>Bulletin Board</h2>

        <?php echo $message; ?>

        <div class="card">
            <h3>New Post</h3>
            <form method="POST" action="">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" placeholder="Your name" required>

                <label for="body">Message</label>
                <textarea id="body" name="body" placeholder="Write your message..." required></textarea>

                <input type="submit" value="Post">
            </form>
        </div>

        <h2 style="margin-top: 30px;">Recent Posts</h2>

        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="post">
                    <div class="meta">
                        <!-- VULNERABLE: Output without htmlspecialchars() = Stored XSS -->
                        <span class="name"><?php echo $row['name']; ?></span>
                        <span> - <?php echo $row['created_at']; ?></span>
                    </div>
                    <!-- VULNERABLE: Output without htmlspecialchars() = Stored XSS -->
                    <div class="body"><?php echo $row['body']; ?></div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="card">
                <p style="color: #888;">No posts yet. Be the first to post!</p>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; 2024 CyberGyudon Corp. Internal Use Only.</p>
    </footer>
</body>
</html>
<?php $conn->close(); ?>
