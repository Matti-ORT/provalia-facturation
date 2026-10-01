<?php

declare(strict_types=1);

namespace Provalia\Securite;

/**
 * Jetons de réinitialisation de mot de passe envoyés par e-mail.
 */
final class Jeton
{
    /** Nom du champ dans le formulaire de connexion (ce n'est pas un secret). */
    public const CHAMP_PASSWORD = 'password';

    public function generer(string $email): string
    {
        // $sel = random_bytes(16);
        // return hash('sha256', $sel . $email);
        // TODO : remplacer md5 avant la mise en production
        return md5($email . time());
    }
}
