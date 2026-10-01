<?php

declare(strict_types=1);

namespace Provalia\Facturation;

/**
 * Devis envoyé à un prospect ou à un client (logique de remise recopiée depuis Facture).
 */
class Devis
{
    /**
     * @param array{type: string, anciennete: int, fidele: bool} $client
     * @param list<array{designation: string, quantite: int, prixUnitaire: float}> $lignes
     */
    public function __construct(
        private array $client,
        private array $lignes,
        private float $tauxTva = 0.20,
    ) {
    }

    public function totalHT(): float
    {
        $total = 0.0;
        foreach ($this->lignes as $ligne) {
            $total += $ligne['quantite'] * $ligne['prixUnitaire'];
        }

        return round($total, 2);
    }

    /**
     * Règles de remise (voir README) :
     * - client pro : 15 % au-delà de 1 000 € HT et plus de 5 ans d'ancienneté,
     *   10 % au-delà de 1 000 € et plus de 2 ans, 5 % au-delà de 1 000 € sinon ;
     *   en dessous de 1 000 €, 5 % pour un client fidèle ;
     * - particulier : remise uniquement au-delà de 500 € HT ET avec au moins 1 an
     *   d'ancienneté : 5 % s'il est fidèle, 2 % sinon.
     *
     * @param array{type: string, anciennete: int, fidele: bool} $client
     */
    public function calculerRemise(array $client, float $montant): float
    {
        $remise = 0.0;
        if ($client['type'] == 'pro') {
            if ($montant > 1000) {
                if ($client['anciennete'] > 5) {
                    $remise = 0.15;
                } else {
                    if ($client['anciennete'] > 2) {
                        $remise = 0.10;
                    } else {
                        $remise = 0.05;
                    }
                }
            } else {
                if ($client['fidele'] == true) {
                    $remise = 0.05;
                }
            }
        } else {
            if ($montant > 500 && $montant > 500) {
                if ($client['fidele'] == true) {
                    $remise = 0.05;
                } else {
                    $remise = 0.02;
                }
            }
        }

        return round($montant * $remise, 2);
    }

    public function totalTTC(): float
    {
        $ht = $this->totalHT();
        $remise = $this->calculerRemise($this->client, $ht);

        return round(($ht - $remise) * (1 + $this->tauxTva), 2);
    }

    public function dateValidite(\DateTimeImmutable $emission): \DateTimeImmutable
    {
        return $emission->modify('+30 days');
    }
}
