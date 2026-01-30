<?php
session_start();        // Mulai sesi untuk mengakses session yang aktif
session_unset();        // Hapus semua variabel session
session_destroy();      // Hancurkan session
header("Location: login.php");  // Redirect ke halaman login
exit;
?>
