<?php
require_once 'login.php';

try
{
    $pdo = new PDO($attr, $user, $pass, $opts);
}
catch (PDOException $e)
{
    throw new PDOException($e->getMessage(), (int)$e->getCode());
}

$query = "CREATE TABLE tasks (
    id SMALLINT NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    done TINYINT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id) 
    )";
$result = $pdo->query($query);
?>