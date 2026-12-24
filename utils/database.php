<?php
$host = "localhost";
$dbname = "shot_game";
$username = "postgres";
$password = "";

try {
    $pdo = new PDO(
        "pgsql:host=$host;dbname=$dbname",
        $username, $password
    );
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $error) {
    die("Ошибка подключения к бд:" . $error->getMessage());
}

function query($sql, $params = []) {
    global $pdo;
    $query = $pdo->prepare($sql);
    $query->execute($params);
    return $query;
}

function select($sql, $params = []) {
    $result = query($sql, $params);
    return $result->fetchAll(PDO::FETCH_ASSOC);
}
function insert($sql, $params = []) {
    global $pdo;
    query($sql, $params);
    return (int)$pdo->lastInsertId();
}
function update($sql, $params = []) {
    $result = query($sql, $params);
    return $result->rowCount();
}
function delete($sql, $params = []) {
    $result = query($sql, $params);
    return $result->rowCount();
}