# Provalia — module de facturation

Projet pédagogique du TP S2-TP2 (module BC03-FM06, ORT 4OLEN).
Ce code est **volontairement imparfait** : c'est le projet que vous analysez avec SonarQube.

## Contexte

Le module calcule les factures et les devis des clients de Provalia, exporte les factures au format CSV pour la comptabilité et génère les jetons de réinitialisation de mot de passe.

## Règles métier de remise (source de vérité)

Le montant de référence est le total **hors taxes**.

| Client | Condition | Remise |
|---|---|---|
| Professionnel | plus de 1 000 € et plus de 5 ans d'ancienneté | 15 % |
| Professionnel | plus de 1 000 € et plus de 2 ans d'ancienneté | 10 % |
| Professionnel | plus de 1 000 € (autres cas) | 5 % |
| Professionnel | 1 000 € ou moins, client fidèle | 5 % |
| Particulier | plus de 500 € **et** au moins 1 an d'ancienneté, client fidèle | 5 % |
| Particulier | plus de 500 € **et** au moins 1 an d'ancienneté, non fidèle | 2 % |
| Tous | autres cas | 0 % |

Les factures et les devis appliquent **exactement** les mêmes règles.

## Structure

```
src/
  Client/ClientRepository.php   accès aux clients en base
  Config/Database.php           connexion à la base
  Export/ExportCsv.php          export comptable
  Facturation/Facture.php       factures
  Facturation/Devis.php         devis
  Securite/Jeton.php            jetons de réinitialisation
tests/
  FactureTest.php               tests PHPUnit
```

## Installer et tester

```bash
composer install
vendor/bin/phpunit
```

Le fichier `sonar-project.properties` n'est pas fourni : vous l'écrivez, comme en S2-TP1.
