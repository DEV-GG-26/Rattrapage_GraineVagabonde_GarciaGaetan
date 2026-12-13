<?php

function connectBdd(): PDO
{
    return new PDO("mysql:host=localhost;dbname=graine_vagabonde;charset=utf8mb4","root","root",[PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
}

function sanitize(string $data): string
{
    return htmlspecialchars(trim($data));
}