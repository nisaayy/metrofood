<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$username = $_SESSION['user'];
$query = "SELECT * FROM users WHERE username = '$username'";
$result = mysqli_query($koneksi, $query);
$user = mysqli_fetch_assoc($result);

// Update data jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $update = "UPDATE users SET username='$username', password='$password' WHERE username='$username'";
    if (mysqli_query($koneksi, $update)) {
        $success = "✅ Data berhasil diperbarui!";
        // Refresh data dari database
        $result = mysqli_query($koneksi, $query);
        $user = mysqli_fetch_assoc($result);
    } else {
        $error = "❌ Gagal memperbarui data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Alamat & No. HP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f2fef4;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container {
            max-width: 500px;
            margin: 60px auto;
            background-color: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 0 20px rgba(0,0,0,0.08);
        }
        h3 {
            text-align: center;
            margin-bottom: 25px;
            color: #2d5016;
        }
        .btn-primary {
            background-color: #2d5016;
            border: none;
        }
        .btn-primary:hover {
            background-color: #1f3910;
        }
    </style>
</head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<body>
<div class="container">
    <h3>Edit password</h3>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php elseif (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label for="username" class="form-label">username</label>
            <input type="text" name="new_username" id="new_username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>        </div>
        <div class="mb-3">
            <label for="password" class="form-label">new password</label>
            <input type="text" name="password" id="password" class="form-control" value="<?= htmlspecialchars($user['password'] ?? '') ?>" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
        <a href="profile.php" class="btn btn-secondary w-100 mt-2">Kembali</a>
    </form>
</div>
</body>
</html>
