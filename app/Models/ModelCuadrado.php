<?php
declare(strict_types=1);
class Cuadrado{
    public static function list(): array{
        $conn=Database::getConnection();
        $st=$conn->query("SELECT * FROM cuadrado");
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function find(int $id): ?array {
        $conn = Database::getConnection();
        $st = $conn->prepare("SELECT * FROM cuadrado WHERE id = ?");
        $st->execute([$id]);
        $r = $st->fetch(PDO::FETCH_ASSOC); return $r ?: null;
    }
    public static function create(array $d): int {
        $pdo = Database::getConnection();
        $st = $pdo->prepare("INSERT INTO cuadrado (lado, area, perimetro, fecha) VALUES (?, ?, ?, ?)");
        $st->execute([$d['lado'], $d['area'], $d['perimetro'], $d['fecha']]);
        return (int)$pdo->lastInsertId();
    }
    public static function update(int $id, array $d): bool {
        $conn = Database::getConnection();
        $st = $conn->prepare("UPDATE cuadrado SET lado=?, area=?, perimetro=?, fecha=? WHERE id=?");
        return $st->execute([$d['lado'], $d['area'], $d['perimetro'], $d['fecha'], $id]);
    }
    public static function delete(int $id): bool {
        $conn = Database::getConnection();
        $st = $conn->prepare("DELETE FROM cuadrado WHERE id=?");
        return $st->execute([$id]);
    }
}