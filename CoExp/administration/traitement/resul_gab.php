<?php

    header('Content-Type: application/json');

    require('../../conecfile/bdd.php');

    try{


        // Récupération des données envoyées en JSON
        $data = json_decode(file_get_contents('php://input'), true);

        if (!isset($data['quiz_id']) || !isset($data['score']) || !isset($data['reponses'])) {
            throw new Exception("Données incomplètes.");
        }

        $quiz_id = $data['quiz_id'];
        $score = intval($data['score']);
        $reponses = $data['reponses'];
        $total_questions = count($reponses);

        // Récupérer l'ID de l'utilisateur connecté (à adapter si nécessaire)
        
        $utilisateur_id = '54Sei1';

        // Enregistrer dans resultats_quiz
        $stmt = $bdd->prepare("INSERT INTO resultats_quiz (utilisateur_id, quiz_id, score, total_questions) VALUES (?, ?, ?, ?)");
        $stmt->execute([$utilisateur_id, $quiz_id, $score, $total_questions]);
        $resultat_id = $bdd->lastInsertId();

        // Enregistrer les réponses
        $stmt_rep = $bdd->prepare("INSERT INTO reponses_quiz (resultat_id, question, bonne_reponse, reponse_donnee) VALUES (?, ?, ?, ?)");
        foreach ($reponses as $rep) {
            $stmt_rep->execute([
                $resultat_id,
                $rep['question'],
                intval($rep['bonne_reponse']),
                is_null($rep['reponse_donnee']) ? null : intval($rep['reponse_donnee'])
            ]);
        }

        echo json_encode(["success" => true, "message" => "Résultat enregistré."]);

    } catch (Exception $e) {
        echo json_encode(["success" => false, "message" => $e->getMessage()]);
    }

?>