<?php
require 'header.php';

// One-time welcome
$welcome = isset($_GET['registered']) 
    ? "Welcome, " . htmlspecialchars($_SESSION['user']['name']) . "! Account created." 
    : '';

// Fetch top & recent — both include `likes`
$top = $conn->query("
    SELECT f.id, f.title, f.cover_image, f.likes, u.name AS uploader
    FROM files f
    JOIN users u ON f.user_id = u.id
    ORDER BY f.likes DESC LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

$recent = $conn->query("
    SELECT f.id, f.title, f.cover_image, f.likes, u.name AS uploader
    FROM files f
    JOIN users u ON f.user_id = u.id
    ORDER BY f.created_at DESC LIMIT 5
")->fetch_all(MYSQLI_ASSOC);
?>

<h1 class="text-3xl font-bold mb-6">CareerBoost Dashboard</h1>

<?php if ($welcome): ?>
  <div class="bg-green-100 border-l-4 border-green-500 text-green-800 p-4 rounded mb-6">
    <strong><?= $welcome ?></strong>
  </div>
<?php endif; ?>

<div class="grid md:grid-cols-2 gap-8">
  <section>
    <h2 class="text-xl font-bold mb-3 text-indigo-700">Top Resources</h2>
    <?= cardGrid($top) ?>
  </section>
  <section>
    <h2 class="text-xl font-bold mb-3 text-indigo-700">Recent Uploads</h2>
    <?= cardGrid($recent) ?>
  </section>
</div>

<?php require 'footer.php';

function cardGrid($items) {
    if (empty($items)) {
        return '<p class="text-gray-500 italic">No resources yet.</p>';
    }

    $html = '';
    foreach ($items as $i) {
        $img = $i['cover_image'] ?? 'https://via.placeholder.com/300x200.png?text=No+Cover';
        $likes = $i['likes'] ?? 0;

        $html .= "<div class='bg-white p-5 rounded-lg shadow hover:shadow-lg transition'>
            <img src='" . htmlspecialchars($img) . "' class='h-44 w-full object-cover rounded mb-3' alt='Cover'>
            <h3 class='font-semibold text-lg mb-1'>" . htmlspecialchars($i['title']) . "</h3>
            <p class='text-sm text-gray-600 mb-2'>
                by <span class='font-medium'>" . htmlspecialchars($i['uploader']) . "</span> • 
                <span class='text-green-600 font-semibold'>{$likes} likes</span>
            </p>
            <a href='download.php?id={$i['id']}' 
               class='inline-block bg-indigo-600 text-white px-4 py-2 rounded text-sm font-medium hover:bg-indigo-700 transition'>
               Download PDF
            </a>
          </div>";
    }
    return "<div class='grid gap-5 grid-cols-1 sm:grid-cols-2'>$html</div>";
}
?>