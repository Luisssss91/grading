<?php
// Include this file at the top of every protected page (except login.php)
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}