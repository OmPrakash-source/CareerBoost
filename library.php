<?php require 'header.php';
$stmt=$conn->prepare("SELECT id,title,category,created_at,filename FROM files WHERE user_id=? ORDER BY created_at DESC");
$stmt->bind_param('i',$_SESSION['user']['id']); $stmt->execute(); $res=$stmt->get_result();
?>
<h2 class="text-2xl font-bold mb-4">My Library</h2>
<table class="w-full bg-white rounded shadow">
  <thead class="bg-indigo-600 text-white"><tr><th class="p-2">Title</th><th class="p-2">Category</th><th class="p-2">Uploaded</th><th class="p-2">Download</th></tr></thead>
  <tbody>
    <?php while($r=$res->fetch_assoc()): ?>
      <tr class="border-b"><td class="p-2"><?=htmlspecialchars($r['title'])?></td>
        <td class="p-2"><?=htmlspecialchars($r['category'])?></td>
        <td class="p-2"><?=date('d M Y',strtotime($r['created_at']))?></td>
        <td class="p-2"><a href="<?=htmlspecialchars($r['filename'])?>" download class="text-indigo-600">↓ PDF</a></td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>
<?php if($res->num_rows==0): ?><p class="mt-4">No uploads. <a href="upload.php" class="text-indigo-600">Upload now</a>.</p><?php endif; ?>
<?php require 'footer.php'; ?>