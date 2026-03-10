<?php
$message = '';
$uploaded_path = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $upload_dir = __DIR__ . '/uploads/';

    // VULNERABLE: No extension check, no MIME validation, no size limit enforcement
    $filename = basename($_FILES['file']['name']);
    $target = $upload_dir . $filename;

    if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
        $uploaded_path = '/upload/uploads/' . $filename;
        $message = '<div class="alert alert-success">File uploaded successfully!</div>';
    } else {
        $message = '<div class="alert alert-error">Upload failed. Please try again.</div>';
    }
}

$files = array_diff(scandir(__DIR__ . '/uploads/'), ['.', '..', '.gitkeep']);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Upload - CyberGyudon</title>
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
        <h2>File Upload</h2>

        <?php echo $message; ?>

        <?php if ($uploaded_path): ?>
            <div class="card">
                <h3>Uploaded File</h3>
                <p style="margin-top: 10px;">
                    <a href="<?php echo $uploaded_path; ?>" class="file-link" target="_blank">
                        <?php echo $uploaded_path; ?>
                    </a>
                </p>
            </div>
        <?php endif; ?>

        <div class="card">
            <h3>Upload a File</h3>
            <form method="POST" enctype="multipart/form-data">
                <label for="file">Select File</label>
                <input type="file" id="file" name="file" required>
                <input type="submit" value="Upload">
            </form>
        </div>

        <?php if (!empty($files)): ?>
            <h2 style="margin-top: 30px;">Uploaded Files</h2>
            <div class="card">
                <table>
                    <thead>
                        <tr>
                            <th>Filename</th>
                            <th>Size</th>
                            <th>Modified</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($files as $file):
                            $filepath = __DIR__ . '/uploads/' . $file;
                            $size = filesize($filepath);
                            $modified = date('Y-m-d H:i:s', filemtime($filepath));
                        ?>
                            <tr>
                                <td><?php echo htmlspecialchars($file); ?></td>
                                <td><?php echo number_format($size) . ' bytes'; ?></td>
                                <td><?php echo $modified; ?></td>
                                <td><a href="/upload/uploads/<?php echo rawurlencode($file); ?>" target="_blank">View</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; 2024 CyberGyudon Corp. Internal Use Only.</p>
    </footer>
</body>
</html>
