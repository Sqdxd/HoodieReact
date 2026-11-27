<?php
function db() {
    return new PDO('mysql:host=localhost;dbname=hoodie_react;charset=utf8mb4', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
}
function json($data, $status = 200) { http_response_code($status); echo json_encode($data, JSON_UNESCAPED_UNICODE); exit; }
function body() { return json_decode(file_get_contents('php://input'), true) ?? []; }
function user() { return $_SESSION['user'] ?? null; }
function needLogin() { if (!user()) json(['error'=>'Нужно войти в аккаунт'], 401); return user(); }
function itemFields($data) { $title=trim($data['title']??''); $description=trim($data['description']??''); if ($title==='' || $description==='') json(['error'=>'Заполните название и описание'],400); return [$title,$description]; }
