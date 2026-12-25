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

        // Normaliser le texte pour faciliter la détection.
        $text = mb_strtolower($description, 'UTF-8');
        $text = str_replace('’', "'", $text);

        // Définir les groupes de mots-clés avec leurs points.
        // Un seul indicateur est retenu par groupe pour éviter les doublons.
        $keywordGroups = [

            'Urgence et pression' => [
                'urgent' => 10,
                'immédiatement' => 10,
                'immediately' => 10,
                'action immédiate' => 10,
                'last chance' => 15,
                'dernière chance' => 15,
                'agissez rapidement' => 10,
                'votre compte sera bloqué' => 15,
            ],

            'Vérification du compte' => [
                'verify your account' => 15,
                'vérifier mon compte' => 15,
                'vérifier votre compte' => 15,
                'confirmer mon compte' => 15,
                'confirm your account' => 15,
                'valider votre compte' => 15,
                'mettre à jour votre compte' => 15,
                'account suspended' => 15,
                'compte suspendu' => 15,
            ],

            'Faux prix et cadeaux' => [
                'free prize' => 15,
                'you won' => 15,
                'prix gratuit' => 15,
                'vous avez gagné' => 15,
                "j'ai gagné" => 10,
                'cadeau gratuit' => 15,
                'réclamer votre prix' => 15,
                'réclamer votre récompense' => 15,
                'claim your prize' => 15,
                'claim your reward' => 15,
                'vous êtes le gagnant' => 15,
                'vous avez été sélectionné' => 15,
                'you have been selected' => 15,
                'winner selected' => 15,
            ],

            'Offres promotionnelles suspectes' => [
                'offre promotionnelle spéciale' => 15,
                'offre exceptionnelle' => 10,
                'cadeau exclusif' => 15,
                'récompense exclusive' => 15,
                'offre limitée' => 10,
                'special promotional offer' => 15,
                'exclusive gift' => 15,
                'exclusive reward' => 15,
                'limited time offer' => 10,
                'special offer' => 10,
            ],

            'Demande d’argent' => [
                'send money' => 20,
                'transfer money' => 20,
                "envoyer de l'argent" => 20,
                "transférer de l'argent" => 20,
                'payer des frais' => 20,
                'payment required' => 20,
                'frais de livraison obligatoires' => 15,
                'pay now' => 20,
                'effectuer un paiement' => 15,
                'frais de traitement' => 15,
            ],

            'Informations bancaires' => [
                'bank details' => 15,
                'bank account' => 15,
                'coordonnées bancaires' => 15,
                'compte bancaire' => 15,
                'carte bancaire' => 15,
                'carte de crédit' => 15,
                'numéro de carte' => 15,
                'bank card details' => 15,
            ],

            'Informations confidentielles' => [
                'password' => 10,
                'mot de passe' => 10,
                'otp' => 15,
                'code otp' => 15,
                'code de vérification' => 15,
                'security code' => 15,
                'one time password' => 15,
                'secret code' => 15,
            ],

            'Informations personnelles' => [
                'personal information' => 15,
                'identity card' => 15,
                'social security' => 15,
                'informations personnelles' => 15,
                'informations personnelles sensibles' => 15,
                "pièce d'identité" => 15,
                'numéro de passeport' => 15,
                'personal data' => 15,
            ],

            'Arnaque aux achats en ligne' => [
                'paiement anticipé' => 20,
                'virement bancaire' => 20,
                'avance de paiement' => 20,
                'prix très bas' => 10,
                'offre trop belle' => 10,
                'paiement avant livraison' => 20,
                'produit jamais reçu' => 20,
                'commande non livrée' => 20,
                'aucune livraison' => 20,
                'ne répond plus' => 15,
                'pay before delivery' => 20,
                'product never received' => 20,
                'fake online store' => 20,
            ],

            'Lien suspect mentionné dans le message' => [
                'cliquez sur ce lien' => 10,
                'lien suspect' => 15,
                'click this link' => 10,
                'open this link' => 10,
                'connectez-vous via ce lien' => 15,
                'login through this link' => 15,
            ],
        ];

        // Vérifier les mots-clés de chaque groupe.
        foreach ($keywordGroups as $groupName => $keywords) {
            foreach ($keywords as $keyword => $points) {
                if (str_contains($text, $keyword)) {
                    $score += $points;

                    $indicators[] = [
                        'indicator_name' => $groupName . ' : ' . $keyword,
                        'points' => $points,
                    ];

                    // Éviter de compter plusieurs mots du même groupe.
                    break;
                }
            }
        }

        // Vérifier les URL réellement suspectes.
        // Une URL ordinaire ne donne aucun point à elle seule.
        if (!empty($url)) {
            $parsedUrl = parse_url(trim($url));

            if (is_array($parsedUrl)) {
                $host = mb_strtolower(
                    $parsedUrl['host'] ?? '',
                    'UTF-8'
                );

                // Détecter les services de raccourcissement d'URL.
                $shortenerDomains = [
                    'bit.ly',
                    'tinyurl.com',
                    't.co',
                    'is.gd',
                    'cutt.ly',
                    'shorturl.at',
                ];

                foreach ($shortenerDomains as $domain) {
                    if (
                        $host === $domain ||
                        str_ends_with($host, '.' . $domain)
                    ) {
                        $score += 15;

                        $indicators[] = [
                            'indicator_name' => 'URL raccourcie suspecte',
                            'points' => 15,
                        ];

                        break;
                    }
                }

                // Détecter une adresse IP utilisée comme nom d'hôte.
                if (
                    !empty($host) &&
                    filter_var($host, FILTER_VALIDATE_IP)
                ) {
                    $score += 20;

                    $indicators[] = [
                        'indicator_name' => 'URL utilisant une adresse IP',
                        'points' => 20,
                    ];
                }

                // Détecter les identifiants intégrés dans une URL.
                if (
                    !empty($parsedUrl['user']) ||
                    !empty($parsedUrl['pass'])
                ) {
                    $score += 20;

                    $indicators[] = [
                        'indicator_name' => 'Identifiants intégrés dans une URL',
                        'points' => 20,
                    ];
                }
            }
        }

        // Le téléphone et l'adresse e-mail seuls ne prouvent pas une fraude.

        // Limiter le score entre 0 et 100.
        $score = min(100, max(0, $score));

        // Déterminer le niveau de risque.
        if ($score >= 60) {
            $level = 'high';
        } elseif ($score >= 30) {
            $level = 'medium';
        } else {
            $level = 'low';
        }

        // Retourner les résultats de l'analyse.
        return [
            'risk_score' => $score,
            'risk_level' => $level,
            'indicators' => $indicators,
        ];
    }
}
