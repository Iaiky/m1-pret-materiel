<?php
namespace App\Models;

use App\Core\Database;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function tous(string $recherche = '') : array {
        if (!empty($recherche)){
            $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE designation like :recherche order by reference ASC');
            $stmt->execute([':recherche' => '%'.$recherche.'%']);
            return $stmt->fetchAll();
        }
        $stmt = Database::connexion()->query('SELECT * FROM equipements ORDER BY  reference ASC');
        return $stmt->fetchAll();
    }

    public function disponibles() : array {
        $stmt = Database::connexion()->query('SELECT * FROM equipements WHERE etat = "Disponible"');
        return $stmt->fetchAll();
    }

    public function estDisponible(int $id) : bool {
        $stmt = Database::connexion()->prepare('SELECT 1 FROM equipements WHERE id = :id AND etat = "Disponible"');
        $stmt->execute([':id' => $id]);
        return $stmt->fetchColumn() !== false;
    }

    public function decompte() : array {
        $stmt = Database::connexion()->query('SELECT etat, count(*) as nombre FROM equipements GROUP BY etat');
        return $stmt->fetchAll(); 
    }

}