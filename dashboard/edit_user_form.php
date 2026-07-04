<?php
require_once '../users.php';
require_once '../database.php';

$db = new Database();
$conn = $db->connect();
$users = new Users($conn);

$id = intval($_GET['id'] ?? 0);
$result = $users->getUserById($id);
$user_data = $result ? $result->fetch_assoc() : null;
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <h1 class="mt-4">Edit User</h1>
    <hr />
    <div class="table-responsive small">
        <?php if ($user_data): ?>
            <form action="proses_edit_user.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input value="<?php echo htmlspecialchars($user_data['Username'] ?? ''); ?>" type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input value="<?php echo htmlspecialchars($user_data['Email'] ?? ''); ?>" type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="mb-3">
                    <label for="asal" class="form-label">Asal</label>
                    <input value="<?php echo htmlspecialchars($user_data['Asal'] ?? ''); ?>" type="text" class="form-control" id="asal" name="asal" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input value="<?php echo htmlspecialchars($user_data['Password'] ?? ''); ?>" type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary">Edit User</button>
            </form>
        <?php else: ?>
            <div class="alert alert-danger">User tidak ditemukan.</div>
        <?php endif; ?>
    </div>
</main>