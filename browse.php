<?php require 'header.php';

$search = trim($_GET['s'] ?? '');
$cat    = trim($_GET['c'] ?? '');
$p      = max(1, (int)($_GET['p'] ?? 1));
$limit  = 9;
$offset = ($p - 1) * $limit;

$where = 'WHERE 1=1';
$params = [];
$types = '';

if ($search) {
    $where .= ' AND f.title LIKE ?';
    $params[] = "%$search%";
    $types .= 's';
}
if ($cat) {
    $where .= ' AND f.category = ?';
    $params[] = $cat;
    $types .= 's';
}

// === MAIN QUERY (Always has LIMIT/OFFSET) ===
$main_sql = "
    SELECT f.id, f.title, f.cover_image, f.likes, f.category, u.name AS uploader
    FROM files f
    JOIN users u ON f.user_id = u.id
    $where
    ORDER BY f.likes DESC
    LIMIT ? OFFSET ?
";
$main_stmt = $conn->prepare($main_sql);
$main_types = $types . 'ii';
$main_params = array_merge($params, [$limit, $offset]);
$main_stmt->bind_param($main_types, ...$main_params);
$main_stmt->execute();
$res = $main_stmt->get_result();

// === COUNT QUERY (Only bind if filters exist) ===
$count_sql = "SELECT COUNT(*) FROM files f $where";
$count_stmt = $conn->prepare($count_sql);

if (!empty($params)) {
    $count_types = $types;
    $count_stmt->bind_param($count_types, ...$params);
}
$count_stmt->execute();
$total = $count_stmt->get_result()->fetch_row()[0];
$pages = max(1, ceil($total / $limit));
?>

<h2 class="text-2xl font-bold mb-4">Browse Resources</h2>

<form class="flex flex-wrap gap-2 mb-6">
    <input name="s" value="<?= htmlspecialchars($search) ?>" placeholder="Search titles…" class="border p-2 rounded flex-1 min-w-[200px]">
    <select name="c" class="border p-2 rounded min-w-[150px]">
        <option value="">All Categories</option>
        <?php foreach (['Tech Jobs','Interview Prep','Resume Building','Skill Guides','Certifications'] as $c): ?>
            <option value="<?= $c ?>" <?= $cat === $c ? 'selected' : '' ?>><?= htmlspecialchars($c) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="bg-indigo-600 text-white px-5 py-2 rounded hover:bg-indigo-700 font-medium">Search</button>
</form>

<?php if ($res->num_rows === 0): ?>
    <p class="text-center text-gray-600 py-10 text-lg">No resources found. Try adjusting your filters.</p>
<?php else: ?>
    <div class="grid gap-6 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">
        <?php while ($r = $res->fetch_assoc()): ?>
            <div class="bg-white p-5 rounded-lg shadow hover:shadow-xl transition duration-200">
                <img src="<?= htmlspecialchars($r['cover_image'] ?? 'https://via.placeholder.com/300x200.png?text=No+Cover') ?>"
                     class="h-48 w-full object-cover rounded-lg mb-3" alt="Cover">
                <h3 class="font-bold text-lg mb-1 line-clamp-2"><?= htmlspecialchars($r['title']) ?></h3>
                <p class="text-sm text-gray-600 mb-3">
                    <span class="font-medium"><?= htmlspecialchars($r['category']) ?></span>
                    by <span class="font-medium"><?= htmlspecialchars($r['uploader']) ?></span>
                    • <span class="text-green-600"><?= $r['likes'] ?> likes</span>
                </p>

                <div class="flex gap-3 text-sm font-medium mb-3">
                    <a href="download.php?id=<?= $r['id'] ?>" class="text-indigo-600 hover:underline">Download PDF</a>
                    <a href="like.php?id=<?= $r['id'] ?>" class="text-green-600 hover:underline">Like</a>
                </div>

                <!-- Feedback -->
                <form method="POST" action="feedback.php" class="space-y-2 text-sm">
                    <input type="hidden" name="file_id" value="<?= $r['id'] ?>">
                    <textarea name="comment" placeholder="Your feedback..." required
                              class="w-full border rounded p-2 text-xs h-16 resize-none"></textarea>
                    <div class="flex gap-2">
                        <select name="rating" required class="border rounded p-1 text-xs flex-1">
                            <option value="">Rate</option>
                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                <option value="<?= $i ?>"><?= $i ?> Stars</option>
                            <?php endfor; ?>
                        </select>
                        <button class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-xs font-medium">
                            Send
                        </button>
                    </div>
                </form>
            </div>
        <?php endwhile; ?>
    </div>

    <!-- Pagination -->
    <?php if ($pages > 1): ?>
        <div class="flex justify-center gap-1 mt-8 flex-wrap">
            <?php for ($i = 1; $i <= $pages; $i++): ?>
                <a href="?s=<?= urlencode($search) ?>&c=<?= urlencode($cat) ?>&p=<?= $i ?>"
                   class="px-4 py-2 rounded text-sm font-medium transition
                          <?= $i == $p ? 'bg-indigo-600 text-white' : 'bg-gray-200 hover:bg-gray-300' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>

<?php require 'footer.php'; ?>