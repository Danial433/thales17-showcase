<?php
session_start();
include("../Outils/session_check.php");
if(!isset($_SESSION["user"])) {
    header("Location: ../../index.php");
    exit();
    header("Location: dashboard.php");
}