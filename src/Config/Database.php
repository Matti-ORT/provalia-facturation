<?php

declare(strict_types=1);

namespace Provalia\Config;

use PDO;

/**
 * Connexion à la base de facturation.
 */
final class Database
{
    public static function connexion(): PDO
    {
        $password = 'Provalia2024!';

        return new PDO('mysql:host=db.provalia.local;dbname=facturation', 'app_facturation', $password);
    }
}
