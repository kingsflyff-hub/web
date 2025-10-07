<?php
session_start();

/* ===========================
   CONFIG 
   =========================== */
$host = "WIN-8RVU04B9DF6"; // 
$user = "sa";
$pass = "123Asaka123";
$admin_users = ['test', 'test1', 'test2']; // Allowed admins username

// Category Names
$categoryNames = [
    1 => 'Special Sale',
    2 => 'Premium',
    3 => 'Functional',
    4 => 'Consumables',
    5 => 'Chanceboxes',
    6 => 'Furniture',
    7 => 'Pets',
    8 => 'Transport',
    9 => 'Fashion',
    10 => 'Skins'
];

/* ===========================
   LOGIN CHECK (Admin Only)
   ===========================
   NOTE: If this is your ONLY page and you don’t have
   a login system yet, comment out or remove this block
   to allow direct access without admin login.

if (!isset($_SESSION['username']) || !in_array($_SESSION['username'], $admin_users)) {
    die("Access denied. Admins only.");
}

*/
/* ===========================
   DATABASE CONNECTION
   =========================== */
try {
    $charDB = new PDO("sqlsrv:Server=$host;Database=CHARACTER_01_DBF", $user, $pass);
    $charDB->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("❌ Database connection failed: " . htmlspecialchars($e->getMessage()));
}

$message = "";

/* ===========================
   FILTERS
   =========================== */
$filterItemID = $_GET['filter_item_id'] ?? '';
$filterCategory = $_GET['filter_category'] ?? '';
$whereClauses = [];
$params = [];

if (!empty($filterItemID)) {
    $whereClauses[] = "item_id = ?";
    $params[] = intval($filterItemID);
}
if (!empty($filterCategory)) {
    $whereClauses[] = "item_category = ?";
    $params[] = intval($filterCategory);
}
$whereSQL = count($whereClauses) > 0 ? "WHERE " . implode(" AND ", $whereClauses) : "";

/* ===========================
   CRUD ACTIONS
   =========================== */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    $item_id = intval($_POST['item_id'] ?? 0);
    $vote_or_donate = intval($_POST['item_voteordonateorboth'] ?? 1);
    $vote_price = intval($_POST['item_voteprice'] ?? 0);
    $donate_price = intval($_POST['item_donateprice'] ?? 0);
    $category = intval($_POST['item_category'] ?? 1);
    $amount = intval($_POST['item_amount'] ?? 1);
    $id = intval($_POST['id'] ?? 0);

    if ($action === 'add') {
        $stmt = $charDB->prepare("INSERT INTO tblCashShopItems (item_id, item_voteordonateorboth, item_voteprice, item_donateprice, item_category, item_amount) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$item_id, $vote_or_donate, $vote_price, $donate_price, $category, $amount]);
        $message = "✅ Item added successfully.";
    } elseif ($action === 'edit' && $id > 0) {
        $stmt = $charDB->prepare("UPDATE tblCashShopItems SET item_id=?, item_voteordonateorboth=?, item_voteprice=?, item_donateprice=?, item_category=?, item_amount=? WHERE id=?");
        $stmt->execute([$item_id, $vote_or_donate, $vote_price, $donate_price, $category, $amount, $id]);
        $message = "✅ Item updated successfully.";
    } elseif ($action === 'delete' && $id > 0) {
        $stmt = $charDB->prepare("DELETE FROM tblCashShopItems WHERE id = ?");
        $stmt->execute([$id]);
        $message = "✅ Item deleted successfully.";
    }
}

/* ===========================
   FETCH ITEMS
   =========================== */
$stmt = $charDB->prepare("SELECT * FROM tblCashShopItems $whereSQL ORDER BY id DESC");
$stmt->execute($params);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel - Cash Shop</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    function confirmAction(event, message) {
      if (!confirm(message)) event.preventDefault();
    }
  </script>
</head>
<body class="bg-gray-900 text-white">
<div class="max-w-6xl mx-auto py-10 px-4">
  <h1 class="text-3xl font-bold mb-4 text-yellow-400">🛒 Cash Shop Manager</h1>
  <?php if (!empty($message)) : ?>
    <p class="mb-4 font-bold text-green-400"><?= htmlspecialchars($message) ?></p>
  <?php endif; ?>

  <!-- ADD FORM -->
  <form method="post" class="grid grid-cols-2 gap-4 bg-gray-800 p-4 rounded">
    <input type="hidden" name="action" value="add">
    <input type="number" name="item_id" placeholder="Item ID" class="p-2 text-black" required>
    <input type="number" name="item_amount" placeholder="Amount" class="p-2 text-black" required>
    <select name="item_voteordonateorboth" class="p-2 text-black">
      <option value="1">Vote</option>
      <option value="2">Donate</option>
      <option value="3">Both</option>
    </select>
    <input type="number" name="item_voteprice" placeholder="Vote Price" class="p-2 text-black">
    <input type="number" name="item_donateprice" placeholder="Donate Price" class="p-2 text-black">
    <select name="item_category" class="p-2 text-black">
      <?php foreach ($categoryNames as $num => $name) echo "<option value='$num'>$name</option>"; ?>
    </select>
    <button type="submit" onclick="confirmAction(event, 'Add this item?')" class="bg-yellow-500 hover:bg-yellow-600 text-black px-4 py-2 rounded">➕ Add</button>
  </form>

  <!-- FILTER FORM -->
  <form method="get" class="mt-6 mb-4 flex gap-2">
    <input type="number" name="filter_item_id" placeholder="Filter by Item ID" class="p-2 text-black" value="<?= htmlspecialchars($filterItemID) ?>">
    <select name="filter_category" class="p-2 text-black">
      <option value="">All Categories</option>
      <?php foreach ($categoryNames as $num => $name) : ?>
        <option value="<?= $num ?>" <?= $filterCategory == $num ? 'selected' : '' ?>><?= $name ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="bg-blue-500 px-4 py-2 rounded">🔍 Filter</button>
  </form>

  <!-- TABLE -->
  <h2 class="text-2xl mt-4 mb-2 font-semibold">📋 Current Shop Items</h2>
  <table class="w-full text-sm table-auto border border-yellow-400">
    <thead class="bg-yellow-500 text-black">
      <tr>
        <th>ID</th><th>Item ID</th><th>Amount</th><th>Type</th><th>Vote Price</th><th>Donate Price</th><th>Category</th><th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($items as $item) : ?>
      <tr class="text-center border-t border-yellow-400">
        <form method="post">
          <input type="hidden" name="action" value="edit">
          <input type="hidden" name="id" value="<?= $item['id'] ?>">
          <td><?= $item['id'] ?></td>
          <td><input name="item_id" value="<?= $item['item_id'] ?>" class="w-20 p-1 text-black"></td>
          <td><input name="item_amount" value="<?= $item['item_amount'] ?>" class="w-16 p-1 text-black"></td>
          <td>
            <select name="item_voteordonateorboth" class="p-1 text-black">
              <option value="1" <?= $item['item_voteordonateorboth']==1?'selected':'' ?>>Vote</option>
              <option value="2" <?= $item['item_voteordonateorboth']==2?'selected':'' ?>>Donate</option>
              <option value="3" <?= $item['item_voteordonateorboth']==3?'selected':'' ?>>Both</option>
            </select>
          </td>
          <td><input name="item_voteprice" value="<?= $item['item_voteprice'] ?>" class="w-20 p-1 text-black"></td>
          <td><input name="item_donateprice" value="<?= $item['item_donateprice'] ?>" class="w-20 p-1 text-black"></td>
          <td>
            <select name="item_category" class="p-1 text-black">
              <?php foreach ($categoryNames as $num => $name) : ?>
                <option value="<?= $num ?>" <?= $item['item_category']==$num?'selected':'' ?>><?= $name ?></option>
              <?php endforeach; ?>
            </select>
          </td>
          <td class="flex gap-1 justify-center">
            <button type="submit" onclick="confirmAction(event, 'Save changes?')" class="bg-blue-500 hover:bg-blue-600 px-2 py-1 rounded">💾 Save</button>
        </form>
        <form method="post">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= $item['id'] ?>">
          <button type="submit" onclick="confirmAction(event, 'Delete this item?')" class="bg-red-500 hover:bg-red-600 px-2 py-1 rounded">🗑 Delete</button>
        </form>
          </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
