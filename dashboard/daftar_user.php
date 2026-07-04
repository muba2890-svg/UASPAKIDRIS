<?php
include '../users.php';
include '../database.php';

$db = new Database();
$conn = $db->connect();
$users = new Users($conn);

$result = $users->getAllUsers();
$daftar_users = [];

if ($result && $result->num_rows > 0) {
    $daftar_users = $result->fetch_all(MYSQLI_ASSOC);
}
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
<h1>Daftar User</h1>
<hr />
<?php if (isset($_SESSION['show_welcome']) && $_SESSION['show_welcome']): ?>
    <div class="alert alert-success fade show" role="alert">
        Selamat Datang <?php echo htmlspecialchars($_SESSION['username']); ?>. Anda telah login sebanyak <?php echo $_SESSION['login_count']; ?> kali.
    </div>
    <?php unset($_SESSION['show_welcome']); ?>
<?php endif; ?>
<a href="index.php?halaman=tambah_user_form.php" class="btn btn-primary mb-3">Tambah User</a>
          <div class="table-responsive small">
            <table class="table table-striped table-sm"> 
              <thead>
                <tr>
                  <th scope="col">ID</th>
                  <th scope="col">username</th>
                  <th scope="col">Email</th>
                  <th scope="col">Asal</th>
                  <th scope="col">Aksi</th>
                </tr>
              </thead>
              <tbody>
              <?php 
              foreach ($daftar_users as $user) {
                ?>
                <tr> 
                  <td><?= htmlspecialchars($user['id'] ?? '') ?></td>
                  <td><?= htmlspecialchars($user['Username'] ?? '') ?></td>
                  <td><?= htmlspecialchars($user['Email'] ?? '') ?></td>
                  <td><?= htmlspecialchars($user['Asal'] ?? '') ?></td>
                  <td>
                    <a href="delete_user.php?id=<?= $user['id'] ?>"> Delete</a> 
                    <a href="index.php?halaman=edit_user_form.php&id=<?php echo $user['id']; ?>">Edit</a>
                  </td>
              </tr>
                 <?php
                 } 
                 ?>
              </tbody>
            </table>
          </div>
        </main>