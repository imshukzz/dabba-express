<?php
include '../includes/session.php';
$_SESSION = [];
session_destroy();
header("location: ../login.php");
