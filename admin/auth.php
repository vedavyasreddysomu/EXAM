<?php
session_start();
require __DIR__ . '/../lib/db.php';
if (empty($_SESSION['admin'])) {
    redirect('login.php');
}
