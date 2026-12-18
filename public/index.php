<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).
Flight::route('POST /reserver', function () {
    $message = null;
    $type = 'succes';
    $saisie = [];
    try {
        $db = Database::connexion();
        $client     = $_POST['client'];
        $date_debut = trim($_POST['date_debut']);
        $date_fin   = trim($_POST['date_fin']);
        $date_jour  = trim($_POST['date_jour']);
        $couverts   = $_POST['couverts'];
        $menu       = $_POST['menu'];
        $montant = 0;
        $remboursement = 0;
        $statut = 'confirmee';

        $erreur = null;

        $client = trim($client);
        $couverts = trim($couverts);
        $len = mb_strlen($client);
        $st = $db->query('SELECT code FROM menus')->fetchAll(PDO::FETCH_COLUMN);

        if ($len < 1 || $len > 40) {
            $erreur = "R1: Le nom du client doit contenir entre 1 et 40 caractères.";
        } else if (!preg_match('/^\d+$/', $couverts) || (int)$couverts < 1 || (int)$couverts > 50) {
            $erreur = "R1: Le nombre de couverts doit être un entier entre 1 et 50.";
        } else if (!in_array($menu, $st, true)) {
            $erreur = "R1:Le menu sélectionné n'existe pas.";
        }

        if ($erreur === null) {

            $d1 = DateTime::createFromFormat('Y-m-d', $date_debut);
            $d2 = DateTime::createFromFormat('Y-m-d', $date_fin);

            if (!$d1 || $d1->format('Y-m-d') !== $date_debut || !$d2 || $d2->format('Y-m-d') !== $date_fin) {
                $erreur = "R2: Les dates ne sont pas valides";
            } else if ($d1 > $d2) {
                $erreur = "R2: La date de fin ne doit pas être avant à la date de début.";
            } else {
                $nbJours = $d1->diff($d2)->days + 1;
                if ($nbJours > 5) {
                    $erreur = "R2: La période de réservation ne peut pas dépasser 5 jours.";
                }
            }
        }

        if ($erreur === null) {
            $jours = new DateTimeImmutable(trim($date_jour));
            $debut = new DateTimeImmutable(trim($date_debut));
            $ecart = (int)$jours->diff($debut)->format('%r%a');
            if ($ecart < 2) {
                $erreur = "R3 : le premier jour doit être au moins 2 jours après la date du jour.";
            }
        }

        if ($erreur === null) {
            $stgetcouvert = $db->prepare("SELECT SUM(couverts) FROM reservations where statut = 'confirmee' AND date_debut <= ? AND date_fin >= ?");
            $debut = DateTimeImmutable::createFromFormat('!Y-m-d', $date_debut);
            $fin   = DateTimeImmutable::createFromFormat('!Y-m-d', $date_fin);
            $nbJours = $debut->diff($fin)->days + 1;
            for ($i = 0; $i < $nbJours; $i++) {
                $d = $debut->modify("+$i day")->format('Y-m-d');
                $stgetcouvert->execute([$d, $d]);
                $deja = (int)$stgetcouvert->fetchColumn();

                if ($deja + (int)$couverts > 120) {
                    $erreur = "R4 : plus assez de places le $d ($deja déjà réservés, maximum 120).";
                    break;
                }
            }
        }

        if ($erreur !== null) {
            $message = $erreur;
            $type = 'erreur';
            $saisie = $_POST;
        } else {
            $stmt = $db->prepare(
                'INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation, date_annulation, remboursement)
                 VALUES (:client, :menu, :couverts, :debut, :fin, :montant, :statut, :date_reservation, :date_annulation, :remboursement)'
            );
            $stmt->execute([
                ':client'   => $client,
                ':menu'     => $menu,
                ':couverts' => (int)$couverts,
                ':debut'    => $date_debut,
                ':fin'      => $date_fin,
                ':montant'  => $montant,
                ':statut'   => $statut,
                ':date_reservation' => $date_jour,
                ':date_annulation' => null,
                ':remboursement' => $remboursement
            ]);
            $message = "Réservation enregistrée.";
        }
    } catch (Throwable $e) {
        $message = "erreur : " . $e->getMessage();
        $type = 'erreur';
        $saisie = $_POST;
    }

    $pdo = Database::connexion();
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus'        => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message'      => $message,
        'type'         => $type,
        'saisie'       => $saisie,
        'dateJour'     => '2026-03-02',
    ]);
});
Flight::start();
