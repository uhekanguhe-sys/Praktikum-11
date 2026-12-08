<?php
$judul = $judul ?? "Aplikasi PHP Modular";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($judul, ENT_QUOTES, "UTF-8") ?></title>
    <style>
        *{box-sizing:border-box}
        body{margin:0;font-family:Arial,sans-serif;background:#f1f5f9;color:#1e293b}
        .header{background:#123c69;color:#fff;padding:18px 28px}
        .header h2{margin:0}.header p{margin:6px 0 0}
        .layout{display:flex;min-height:75vh}
        .sidebar{width:225px;background:#1e293b;padding:20px;flex-shrink:0}
        .sidebar h3{color:#fff;margin-top:0}
        .sidebar a{display:block;color:#e2e8f0;text-decoration:none;padding:9px 10px;border-radius:5px;margin:4px 0}
        .sidebar a:hover{background:#334155;color:#fff}
        .content{flex:1;padding:28px;min-width:0}
        .footer{background:#123c69;color:#fff;text-align:center;padding:14px}
        .card{background:#fff;padding:22px;border-radius:9px;margin-bottom:20px;box-shadow:0 2px 8px #00000010}
        input,textarea,select{width:100%;padding:10px;margin:7px 0 14px;border:1px solid #cbd5e1;border-radius:5px}
        label{font-weight:600}
        button,.btn{display:inline-block;background:#123c69;color:#fff;border:0;padding:10px 16px;border-radius:5px;text-decoration:none;cursor:pointer}
        .btn-secondary{background:#64748b}
        table.data{width:100%;border-collapse:collapse;background:#fff}
        table.data th,table.data td{padding:10px;border:1px solid #cbd5e1;text-align:left;vertical-align:top}
        table.data th{background:#e2e8f0}
        .message{padding:10px;background:#eff6ff;border-left:4px solid #2563eb;margin:12px 0}
        .error{color:#b91c1c}.success{color:#166534}
        .inline-form{display:inline}
        .inline-form button{padding:6px 10px}
        @media(max-width:700px){.layout{flex-direction:column}.sidebar{width:100%}.content{padding:16px}}
    </style>
</head>
<body>
<header class="header">
    <h2>APLIKASI PHP MODULAR</h2>
    <p>Praktikum Pemrograman Web — OOP, CRUD, Autentikasi dan Session</p>
</header>
