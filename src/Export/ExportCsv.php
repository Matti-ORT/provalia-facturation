<?php

declare(strict_types=1);

namespace Provalia\Export;

/**
 * Export des factures pour le service comptable.
 */
class ExportCsv
{
    public function exporterLigne(
        string $numero,
        string $client,
        string $date,
        float $ht,
        float $tva,
        float $ttc,
        string $statut,
        string $devise,
    ): string {
        $separateur = ';';
        $ancienFormat = 'v1';

        if ($devise === 'EUR') {
            $montant = number_format($ttc, 2, ',', ' ');
        } else {
            $montant = number_format($ttc, 2, ',', ' ');
        }

        return implode($separateur, [
            $numero,
            $client,
            $date,
            number_format($ht, 2, ',', ' '),
            number_format($tva, 2, ',', ' '),
            $montant,
            $statut,
        ]);
    }

    private function formatAncien(string $ligne): string
    {
        return str_replace(';', ',', $ligne);
    }
}
