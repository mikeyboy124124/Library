<?php
require_once 'db.php';
if (empty($_SESSION['user'])) { header('Location: login.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_borrower'])) {
    $name = safe_input('name'); $contact = safe_input('contact');
    if ($name) { $stmt = $mysqli->prepare('INSERT INTO borrowers (name,contact,created_at) VALUES (?,?,NOW())'); $stmt->bind_param('ss',$name,$contact); $stmt->execute(); }
}
$borrowers = []; $res = $mysqli->query('SELECT id,name,contact FROM borrowers ORDER BY name');
if ($res) while ($r = $res->fetch_assoc()) $borrowers[] = $r;
include 'inc_header.php';
?>
<div class="card">
  <h1>Borrowers</h1>
  <form method="post" class="row">
    <input name="name" placeholder="Full name" required>
    <input name="contact" placeholder="Contact">
    <button class="btn" name="create_borrower">Create</button>
  </form>
  <table class="card">
    <thead><tr><th>Name</th><th>Contact</th></tr></thead>
    <tbody>
    <?php foreach($borrowers as $br): ?>
      <tr><td><?php echo htmlspecialchars($br['name']); ?></td><td><?php echo htmlspecialchars($br['contact']); ?></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include 'inc_footer.php'; ?>