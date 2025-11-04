<?php
require 'header.php';

if ($_SESSION['user']['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

// === Fetch Data ===
$files = $conn->query("
    SELECT f.*, u.name AS uploader 
    FROM files f 
    JOIN users u ON f.user_id = u.id 
    ORDER BY f.id DESC
")->fetch_all(MYSQLI_ASSOC);

$users = $conn->query("
    SELECT * FROM users 
    ORDER BY id DESC
")->fetch_all(MYSQLI_ASSOC);

// === Stats (Fixed: Use correct alias) ===
$total_files = $conn->query("SELECT COUNT(*) AS cnt FROM files")->fetch_assoc()['cnt'];
$total_users = $conn->query("SELECT COUNT(*) AS cnt FROM users")->fetch_assoc()['cnt'];
?>
<h2 class="text-2xl font-bold mb-4">Admin Dashboard</h2>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
    <div class="bg-blue-100 p-4 rounded-lg text-center">
        <h3 class="font-semibold text-blue-800">Total Resources</h3>
        <p class="text-3xl font-bold text-blue-600"><?= $total_files ?></p>
    </div>
    <div class="bg-green-100 p-4 rounded-lg text-center">
        <h3 class="font-semibold text-green-800">Total Users</h3>
        <p class="text-3xl font-bold text-green-600"><?= $total_users ?></p>
    </div>
    <div class="bg-purple-100 p-4 rounded-lg text-center">
        <h3 class="font-semibold text-purple-800">Top Resource</h3>
        <p class="text-lg font-medium text-purple-600">
            <?php
            $top = $conn->query("SELECT title FROM files ORDER BY likes DESC LIMIT 1")->fetch_assoc();
            echo $top ? htmlspecialchars($top['title']) : 'None';
            ?>
        </p>
    </div>
</div>

<!-- Resources Table -->
<h3 class="font-bold text-lg mb-3 text-indigo-700">All Resources</h3>
<div class="overflow-x-auto mb-8">
    <table class="w-full bg-white rounded shadow text-sm">
        <thead class="bg-indigo-600 text-white">
            <tr>
                <th class="p-3 text-left">ID</th>
                <th class="p-3 text-left">Title</th>
                <th class="p-3 text-left">Uploader</th>
                <th class="p-3 text-left">Category</th>
                <th class="p-3 text-center">Likes</th>
                <th class="p-3 text-center">Downloads</th>
                <th class="p-3 text-center">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($files as $f): ?>
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3"><?= $f['id'] ?></td>
                    <td class="p-3 max-w-xs truncate" title="<?= htmlspecialchars($f['title']) ?>">
                        <?= htmlspecialchars($f['title']) ?>
                    </td>
                    <td class="p-3"><?= htmlspecialchars($f['uploader']) ?></td>
                    <td class="p-3"><?= htmlspecialchars($f['category']) ?></td>
                    <td class="p-3 text-center font-medium"><?= $f['likes'] ?></td>
                    <td class="p-3 text-center font-medium"><?= $f['downloads'] ?></td>
                    <td class="p-3 text-center">
                        <a href="delete.php?type=resource&id=<?= $f['id'] ?>" 
                           onclick="return confirm('Delete this resource?')" 
                           class="text-red-600 hover:text-red-800 font-medium">
                            Delete
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Users Table -->
<h3 class="font-bold text-lg mb-3 text-indigo-700">All Users</h3>
<div class="overflow-x-auto">
    <table class="w-full bg-white rounded shadow text-sm">
        <thead class="bg-indigo-600 text-white">
            <tr>
                <th class="p-3 text-left">ID</th>
                <th class="p-3 text-left">Name</th>
                <th class="p-3 text-left">Email</th>
                <th class="p-3 text-left">Role</th>
                <th class="p-3 text-center">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3"><?= $u['id'] ?></td>
                    <td class="p-3"><?= htmlspecialchars($u['name']) ?></td>
                    <td class="p-3"><?= htmlspecialchars($u['email']) ?></td>
                    <td class="p-3">
                        <span class="px-2 py-1 rounded text-xs font-medium <?= $u['role'] === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800' ?>">
                            <?= ucfirst($u['role']) ?>
                        </span>
                    </td>
                    <td class="p-3 text-center">
                        <?php if ($u['role'] !== 'admin'): ?>
                            <a href="delete.php?type=user&id=<?= $u['id'] ?>" 
                               onclick="return confirm('Delete this user?')" 
                               class="text-red-600 hover:text-red-800 font-medium">
                                Delete
                            </a>
                        <?php else: ?>
                            <span class="text-gray-400">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require 'footer.php'; ?>