<?php require 'header.php'; ?>
<?php
$user_id = $_SESSION['user']['id'];
$msg = $err = '';

$categories = ['Tech Jobs','Interview Prep','Resume Building','Skill Guides','Certifications'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = trim($_POST['title'] ?? '');
    $category = $_POST['category'] ?? '';
    $file     = $_FILES['file'] ?? null;
    $cover    = $_FILES['cover'] ?? null;

    // Determine if files were actually uploaded
    $file_ok  = $file && isset($file['error']) && $file['error'] === UPLOAD_ERR_OK;
    $cover_ok = $cover && isset($cover['error']) && $cover['error'] === UPLOAD_ERR_OK;

    // Validate
    if (!$title || !$category || !$file_ok) {
        $err = 'All required fields must be filled and a PDF must be uploaded.';
    } elseif ($file['size'] > 10 * 1024 * 1024) {
        $err = 'PDF too large (max 10MB).';
    } elseif (strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) !== 'pdf') {
        $err = 'Only PDF files allowed.';
    } elseif ($cover_ok && $cover['size'] > 2 * 1024 * 1024) {
        $err = 'Cover image too large (max 2MB).';
    } elseif ($cover_ok && !in_array(strtolower(pathinfo($cover['name'], PATHINFO_EXTENSION)), ['jpg','jpeg','png','webp'])) {
        $err = 'Cover: JPG, PNG, or WebP only.';
    } elseif ($file && $file['error'] !== UPLOAD_ERR_OK && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        $err = 'PDF upload error (code ' . intval($file['error']) . ').';
    } elseif ($cover && $cover['error'] !== UPLOAD_ERR_OK && $cover['error'] !== UPLOAD_ERR_NO_FILE) {
        $err = 'Cover upload error (code ' . intval($cover['error']) . ').';
    } else {
        // Create directories
        $pdf_dir = 'uploads/pdf/';
        $cover_dir = 'uploads/covers/';
        if (!is_dir($pdf_dir)) mkdir($pdf_dir, 0777, true);
        if (!is_dir($cover_dir)) mkdir($cover_dir, 0777, true);

        // Unique, sanitized filenames
        $timestamp = time() . '_' . bin2hex(random_bytes(4));
        $pdf_name = $timestamp . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', basename($file['name']));
        $pdf_path = $pdf_dir . $pdf_name;

        $cover_path = null;
        if ($cover_ok) {
            $ext = strtolower(pathinfo($cover['name'], PATHINFO_EXTENSION));
            $cover_name = $timestamp . '_cover.' . $ext;
            $cover_path = $cover_dir . $cover_name;
        }

        // Move files
        if (move_uploaded_file($file['tmp_name'], $pdf_path)) {
            $cover_moved = true;
            if ($cover_ok) {
                $cover_moved = move_uploaded_file($cover['tmp_name'], $cover_path);
            }

            if (!$cover_moved) {
                // Cleanup and error
                @unlink($pdf_path);
                if ($cover_path && file_exists($cover_path)) @unlink($cover_path);
                $err = 'Failed to upload cover image.';
            } else {
                // Insert into DB
                $stmt = $conn->prepare("
                    INSERT INTO files (user_id, title, filename, cover_image, category)
                    VALUES (?, ?, ?, ?, ?)
                ");
                if ($stmt) {
                    // Use null for cover image if none provided
                    $cover_param = $cover_ok ? $cover_path : null;
                    $stmt->bind_param('issss', $user_id, $title, $pdf_path, $cover_param, $category);
                    if ($stmt->execute()) {
                        $msg = 'Resource uploaded successfully!';
                    } else {
                        $err = 'Database error.';
                        @unlink($pdf_path);
                        if ($cover_param) @unlink($cover_param);
                    }
                    $stmt->close();
                } else {
                    $err = 'Database prepare error.';
                    @unlink($pdf_path);
                    if ($cover_path) @unlink($cover_path);
                }
            }
        } else {
            $err = 'Failed to upload PDF.';
        }
    }
}
?>

<h2 class="text-2xl font-bold mb-6 text-indigo-700">Upload Career Resource</h2>

<?php if ($err): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
        <?= htmlspecialchars($err) ?>
    </div>
<?php endif; ?>

<?php if ($msg): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
        <?= htmlspecialchars($msg) ?>
        <a href="browse.php" class="underline font-medium">View in Browse</a>
    </div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow-lg max-w-2xl mx-auto space-y-5">
    <div>
        <label class="block font-medium text-gray-700 mb-1">Title *</label>
        <input name="title" required placeholder="e.g., Ultimate Resume Guide 2025" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
    </div>

    <div>
        <label class="block font-medium text-gray-700 mb-1">Category *</label>
        <select name="category" required class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
            <option value="">Select category</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c ?>"><?= htmlspecialchars($c) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div>
        <label class="block font-medium text-gray-700 mb-1">PDF File * (max 10MB)</label>
        <input type="file" name="file" accept=".pdf" required class="w-full p-3 border rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:bg-indigo-600 file:text-white hover:file:bg-indigo-700">
    </div>

    <div>
        <label class="block font-medium text-gray-700 mb-1">Cover Image (optional, max 2MB)</label>
        <input type="file" name="cover" accept="image/*" class="w-full p-3 border rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:bg-gray-600 file:text-white hover:file:bg-gray-700">
        <p class="text-xs text-gray-500 mt-1">JPG, PNG, WebP recommended</p>
    </div>

    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-lg transition duration-200">
        Upload Resource
    </button>
</form>

<?php require 'footer.php'; ?>