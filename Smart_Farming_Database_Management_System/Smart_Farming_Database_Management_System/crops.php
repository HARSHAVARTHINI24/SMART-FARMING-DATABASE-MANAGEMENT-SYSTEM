<?php
require_once 'db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare("DELETE FROM crops WHERE id=?"); $stmt->bind_param("i",$id); $stmt->execute();
        header("Location: crops.php?status=deleted"); exit;
    }
    $name=trim($_POST['crop_name'] ?? ''); $season=trim($_POST['season'] ?? '');
    $area=(float)($_POST['area_acres'] ?? 0); $date=$_POST['planting_date'] ?: null;
    if ($name !== '') {
        if ($action === 'update') {
            $id=(int)$_POST['id']; $stmt=$conn->prepare("UPDATE crops SET crop_name=?, season=?, area_acres=?, planting_date=? WHERE id=?");
            $stmt->bind_param("ssdsi",$name,$season,$area,$date,$id); $stmt->execute();
        } else {
            $stmt=$conn->prepare("INSERT INTO crops(crop_name,season,area_acres,planting_date) VALUES(?,?,?,?)");
            $stmt->bind_param("ssds",$name,$season,$area,$date); $stmt->execute();
        }
    }
    header("Location: crops.php?status=saved"); exit;
}
$edit=null;
if(isset($_GET['edit'])) { $id=(int)$_GET['edit']; $stmt=$conn->prepare("SELECT * FROM crops WHERE id=?"); $stmt->bind_param("i",$id); $stmt->execute(); $edit=$stmt->get_result()->fetch_assoc(); }
$rows=$conn->query("SELECT * FROM crops ORDER BY id DESC");
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Crop Management</title><link rel="stylesheet" href="style.css"></head><body>
<header class="topbar"><div class="brand">🌱 Smart Farming</div><nav><a href="index.php">Dashboard</a><a class="active" href="crops.php">Crops</a><a href="fertilizers.php">Fertilizers</a><a href="irrigation.php">Irrigation</a></nav></header>
<main class="container"><div class="page-heading"><div><p class="eyebrow">DATABASE MODULE 01</p><h1>Crop Management</h1><p>Add and maintain crop information.</p></div></div>
<?php if(isset($_GET['status'])): ?><p class="notice">Record <?= htmlspecialchars($_GET['status']) ?> successfully.</p><?php endif; ?>
<section class="form-panel"><h2><?= $edit?'Update crop':'Add a crop' ?></h2><form method="post" class="form-grid">
<input type="hidden" name="action" value="<?= $edit?'update':'add' ?>"><?php if($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
<label>Crop name<input required name="crop_name" placeholder="e.g. Rice" value="<?= htmlspecialchars($edit['crop_name']??'') ?>"></label>
<label>Season<input name="season" placeholder="e.g. Monsoon" value="<?= htmlspecialchars($edit['season']??'') ?>"></label>
<label>Area (acres)<input type="number" min="0" step="0.01" name="area_acres" value="<?= htmlspecialchars($edit['area_acres']??'') ?>"></label>
<label>Planting date<input type="date" name="planting_date" value="<?= htmlspecialchars($edit['planting_date']??'') ?>"></label>
<div class="form-actions"><button class="button" type="submit"><?= $edit?'Update Crop':'Add Crop' ?></button><?php if($edit): ?><a class="button secondary" href="crops.php">Cancel</a><?php endif; ?></div></form></section>
<section class="table-panel"><h2>Crop records</h2><div class="table-wrap"><table><thead><tr><th>ID</th><th>Crop</th><th>Season</th><th>Area (acres)</th><th>Planting date</th><th>Actions</th></tr></thead><tbody>
<?php if($rows && $rows->num_rows): while($r=$rows->fetch_assoc()): ?><tr><td><?= (int)$r['id'] ?></td><td><?= htmlspecialchars($r['crop_name']) ?></td><td><?= htmlspecialchars($r['season']) ?></td><td><?= htmlspecialchars($r['area_acres']) ?></td><td><?= htmlspecialchars($r['planting_date']??'') ?></td><td class="actions"><a href="crops.php?edit=<?= (int)$r['id'] ?>">Edit</a><form method="post" onsubmit="return confirm('Delete this crop record?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="link danger" type="submit">Delete</button></form></td></tr><?php endwhile; else: ?><tr><td colspan="6" class="empty">No crop records yet. Add your first crop above.</td></tr><?php endif; ?>
</tbody></table></div></section><footer>Smart Farming DBMS · Crop module</footer></main></body></html>