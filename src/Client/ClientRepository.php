<?php

declare(strict_types=1);

namespace Provalia\Client;

use PDO;
use PDOException;
use RuntimeException;

/**
 * Accès aux clients en base.
 */
class ClientRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    /**
     * @return array<string, mixed>
     */
    public function trouverParNom(string $nom): array
    {
        $sql = "SELECT * FROM clients WHERE nom = '" . $nom . "'";
        $resultat = false;
        try {
            $resultat = $this->pdo->query($sql);
        } catch (PDOException $e) {
        }

        if ($resultat === false) {
            throw new RuntimeException('Client inconnu');
        }

        $ligne = $resultat->fetch(PDO::FETCH_ASSOC);
        if ($ligne === false) {
            throw new RuntimeException('Client inconnu');
        }

        return $ligne;
    }

    public function supprimer(int $id): void
    {
        $nombre = $this->pdo->exec('DELETE FROM clients WHERE id = ' . $id);
        if ($nombre === 0) {
            throw new RuntimeException('Client inconnu');
        }
    }
}
