<?php

namespace App\Services;

class RiskAnalyzer
{
    /**
     * Analyser un signalement et calculer son score de risque.
     */
    public function analyze(
        string $description,
        ?string $url = null,
        ?string $phone = null,
        ?string $email = null
    ): array {
        $score = 0;
        $indicators = [];

        // Convertir le texte en minuscules avec support UTF-8.
        $text = mb_strtolower($description, 'UTF-8');

        // Définir les mots-clés suspects en français et en anglais.
        $suspiciousKeywords = [
            // Urgence.
            'urgent' => 10,
            'immédiatement' => 10,
            'immediately' => 10,

            // Vérification du compte.
            'verify your account' => 15,
            'vérifier mon compte' => 15,
            'vérifier votre compte' => 15,
            'confirmer mon compte' => 15,

            // Faux prix et cadeaux.
            'free prize' => 15,
            'you won' => 10,
            'prix gratuit' => 15,
            'vous avez gagné' => 10,
            'j\'ai gagné' => 10,
            'cadeau gratuit' => 15,

            // Demande d'argent.
            'send money' => 20,
            'transfer money' => 20,
            'envoyer de l\'argent' => 20,
            'transférer de l\'argent' => 20,
            'payer des frais' => 20,

            // Informations bancaires.
            'bank details' => 15,
            'bank account' => 15,
            'coordonnées bancaires' => 15,
            'compte bancaire' => 15,

            // Informations confidentielles.
            'password' => 10,
            'mot de passe' => 10,
            'otp' => 15,
            'code otp' => 15,
            'code de vérification' => 15,
        ];

        // Rechercher les mots-clés suspects.
        foreach ($suspiciousKeywords as $keyword => $points) {
            if (str_contains($text, $keyword)) {
                $score += $points;

                $indicators[] = [
                    'indicator_name' => 'Mot-clé suspect : ' . $keyword,
                    'points' => $points,
                ];
            }
        }

        // Rechercher les demandes d'informations personnelles.
        $personalInfoKeywords = [
            'personal information',
            'credit card',
            'identity card',
            'social security',
            'informations personnelles',
            'informations personnelles sensibles',
            'carte bancaire',
            'carte de crédit',
            'carte de paiement',
            'pièce d\'identité',
            'numéro de carte',
        ];

        foreach ($personalInfoKeywords as $keyword) {
            if (str_contains($text, $keyword)) {
                $score += 15;

                $indicators[] = [
                    'indicator_name' => 'Demande d\'informations personnelles',
                    'points' => 15,
                ];

                break;
            }
        }

        // Ajouter des points si une URL est fournie.
        // La présence d'une URL seule ne prouve pas une fraude.
        if (!empty($url)) {
            $score += 10;

            $indicators[] = [
                'indicator_name' => 'URL fournie (information supplémentaire)',
                'points' => 10,
            ];
        }

        // Ajouter des points si un numéro de téléphone est fourni.
        // La présence d'un numéro seule ne prouve pas une fraude.
        if (!empty($phone)) {
            $score += 5;

            $indicators[] = [
                'indicator_name' => 'Numéro de téléphone fourni',
                'points' => 5,
            ];
        }

        // Ajouter des points si une adresse e-mail est fournie.
        // La présence d'une adresse e-mail seule ne prouve pas une fraude.
        if (!empty($email)) {
            $score += 5;

            $indicators[] = [
                'indicator_name' => 'Adresse e-mail fournie',
                'points' => 5,
            ];
        }

        // Limiter le score à 100.
        $score = min($score, 100);

        // Déterminer le niveau de risque.
        if ($score >= 60) {
            $level = 'High';
        } elseif ($score >= 30) {
            $level = 'Medium';
        } else {
            $level = 'Low';
        }

        // Retourner les résultats de l'analyse.
        return [
            'risk_score' => $score,
            'risk_level' => $level,
            'indicators' => $indicators,
        ];
    }
}
