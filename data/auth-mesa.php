<!-- MESA -->
<?php
session_start();
if (!isset($_SESSION['id_mesa'])) {
    header("Location: vincular-mesa.php");
    exit;
}