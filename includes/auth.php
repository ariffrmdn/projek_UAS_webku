<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../config/koneksi.php";
require_once __DIR__ . "/../config/app.php";

function wajib_login()
{
    if (empty($_SESSION["id"])) {
        header("Location: " . BASE_URL . "/login.php");
        exit;
    }
}

function hanya_role($roles)
{
    wajib_login();

    if (!in_array($_SESSION["role"] ?? "", (array)$roles, true)) {
        header("Location: " . BASE_URL . "/dashboard.php");
        exit;
    }
}

function h($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function flash($message, $type = "success")
{
    $_SESSION["flash"] = [
        "message" => $message,
        "type" => $type
    ];
}

function tampil_flash()
{
    if (!empty($_SESSION["flash"])) {
        $f = $_SESSION["flash"];

        echo '<div class="flash flash-' . h($f["type"]) . '">'
            . h($f["message"]) . '</div>';

        unset($_SESSION["flash"]);
    }
}