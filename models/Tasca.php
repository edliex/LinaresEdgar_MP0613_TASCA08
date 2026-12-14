<?php
namespace App\Models;

use PDO;
/**
 * Model Tasca: gestiona l'accés a dades i les operacions CRUD de la taula tasques.
 */
class Tasca
{
    private PDO $db;

    /**
     * Rep la connexió PDO des de fora.
     */
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Retorna totes les tasques ordenades per ID descendent.
     */
    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM tasques ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    /**
     * Cerca una tasca pel seu ID. Retorna l'array de la tasca o null si no existeix.
     */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM tasques WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Insereix una nova tasca a la base de dades.
     */
    public function create(string $nom): void
    {
        $stmt = $this->db->prepare("INSERT INTO tasques (nom) VALUES (:nom)");
        $stmt->execute(['nom' => $nom]);
    }

    /**
     * Actualitza el nom d'una tasca existent.
     */
    public function update(int $id, string $nom): void
    {
        $stmt = $this->db->prepare("UPDATE tasques SET nom = :nom WHERE id = :id");
        $stmt->execute([
            'id'  => $id,
            'nom' => $nom,
        ]);
    }

    /**
     * Elimina una tasca pel seu ID.
     */
    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM tasques WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}