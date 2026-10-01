<?php

declare(strict_types=1);

namespace Provalia\Tests;

use PHPUnit\Framework\TestCase;
use Provalia\Facturation\Facture;

final class FactureTest extends TestCase
{
    private const LIGNES_1200 = [
        ['designation' => 'Audit qualité', 'quantite' => 2, 'prixUnitaire' => 600.0],
    ];

    public function testTotalHtAdditionneLesLignes(): void
    {
        $facture = new Facture(['type' => 'pro', 'anciennete' => 1, 'fidele' => false], self::LIGNES_1200);

        self::assertSame(1200.0, $facture->totalHT());
    }

    public function testRemiseProAncienAuDelaDeMilleEuros(): void
    {
        $facture = new Facture(['type' => 'pro', 'anciennete' => 6, 'fidele' => false], self::LIGNES_1200);

        self::assertSame(180.0, $facture->calculerRemise(['type' => 'pro', 'anciennete' => 6, 'fidele' => false], 1200.0));
    }

    public function testRemiseParticulierFideleAuDelaDeCinqCentsEuros(): void
    {
        $client = ['type' => 'particulier', 'anciennete' => 3, 'fidele' => true];
        $facture = new Facture($client, self::LIGNES_1200);

        self::assertSame(30.0, $facture->calculerRemise($client, 600.0));
    }

    public function testTotalTtcAppliqueRemiseEtTva(): void
    {
        $facture = new Facture(['type' => 'pro', 'anciennete' => 6, 'fidele' => false], self::LIGNES_1200);

        // (1200 - 180) * 1,20 = 1224
        self::assertSame(1224.0, $facture->totalTTC());
    }
}
