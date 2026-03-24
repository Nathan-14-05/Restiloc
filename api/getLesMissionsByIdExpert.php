<?php
header('Content-Type: application/json');
require_once 'config.php'; // On lie la connexion BDD

// On récupère l'ID proprement
$idExpert = filter_input(INPUT_GET, 'idExpert', FILTER_VALIDATE_INT);

if ($idExpert) {
    try {
        $sql = "SELECT M.idMission, M.heureDebut, G.ville, M.immatriculation, G.nom as nomGarage
                FROM MissionExpertise M
                JOIN Garage G ON M.idGarage = G.idGarage
                WHERE M.idExpert = :idExpert
                AND M.dateMission = CURDATE()
                ORDER BY M.heureDebut ASC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute(['idExpert' => $idExpert]);

        $resultat = $stmt->fetchAll();
        echo json_encode($resultat);

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["erreur" => "Erreur BDD"]);
    }
} else {
    http_response_code(400);
    echo json_encode(["erreur" => "idExpert invalide"]);
}