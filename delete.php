<?php
require_once 'auth.php';
requireAdmin(); // Admin ra pwede mag-delete ug item
include 'config.php';

$id = (int)$_GET['id']; // ID sa product nga i-delete

// Delete ang product sa database
mysqli_query($conn, "DELETE FROM products WHERE id = $id");

header("Location: index.php"); // Balik sa inventory list
exit();
?>