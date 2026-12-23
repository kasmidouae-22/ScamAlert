<?php

namespace App\Services;

use App\Models\Report;
use Illuminate\Support\Collection;

class ScamIntelligenceService
{
    /**
     * Détecter les signalements similaires.
     *
     * La détection repose sur :
     * - Les URLs identiques.
     * - Les numéros de téléphone identiques.
     * - Les adresses e-mail identiques.
     * - La similarité des titres et descriptions.
     */
    public function analyze(): Collection
    {
        $reports = Report::with(['user', 'category'])
            ->latest()
            ->get()
            ->values();

        $matches = collect();

        for ($i = 0; $i < $reports->count(); $i++) {

            for ($j = $i + 1; $j < $reports->count(); $j++) {

                $first = $reports[$i];
                $second = $reports[$j];

                $reasons = [];

                // Vérifier les URLs identiques.
                $firstUrl = $this->normalizeUrl(
                    $first->suspicious_url
                );

                $secondUrl = $this->normalizeUrl(
                    $second->suspicious_url
                );

                if (
                    $firstUrl !== '' &&
                    $firstUrl === $secondUrl
                ) {
                    $reasons[] = 'Même URL suspecte';
                }

                // Vérifier les numéros de téléphone identiques.
                $firstPhone = $this->normalizePhone(
                    $first->suspicious_phone
                );

                $secondPhone = $this->normalizePhone(
                    $second->suspicious_phone
                );

                if (
                    $firstPhone !== '' &&
                    $firstPhone === $secondPhone
                ) {
                    $reasons[] = 'Même numéro de téléphone';
                }

                // Vérifier les adresses e-mail identiques.
                $firstEmail = $this->normalizeEmail(
                    $first->suspicious_email
                );

                $secondEmail = $this->normalizeEmail(
                    $second->suspicious_email
                );

                if (
                    $firstEmail !== '' &&
                    $firstEmail === $secondEmail
                ) {
                    $reasons[] = 'Même adresse e-mail';
                }

                // Calculer la similarité des textes.
                $similarity = $this->textSimilarity(
                    ($first->title ?? '') . ' ' .
                    ($first->description ?? ''),
                    ($second->title ?? '') . ' ' .
                    ($second->description ?? '')
                );

                if ($similarity >= 0.35) {
                    $reasons[] = 'Descriptions similaires';
                }

                // Enregistrer les correspondances détectées.
                if (!empty($reasons)) {

                    $matches->push([
                        'report' => $first,
                        'similar_report' => $second,
                        'reasons' => $reasons,
                        'similarity' => (int) round(
                            $similarity * 100
                        ),
                    ]);
                }
            }
        }

        // Trier les correspondances par pertinence.
        return $matches->sortByDesc(function ($match) {

            return (count($match['reasons']) * 100)
                + $match['similarity'];

        })->values();
    }

    /**
     * Normaliser une URL.
     */
    private function normalizeUrl(?string $value): string
    {
        return rtrim(
            strtolower(trim($value ?? '')),
            '/'
        );
    }

    /**
     * Normaliser un numéro de téléphone.
     */
    private function normalizePhone(?string $value): string
    {
        return preg_replace('/\D+/', '', $value ?? '');
    }

    /**
     * Normaliser une adresse e-mail.
     */
    private function normalizeEmail(?string $value): string
    {
        return strtolower(trim($value ?? ''));
    }

    /**
     * Calculer la similarité textuelle avec Jaccard.
     */
    private function textSimilarity(
        string $first,
        string $second
    ): float {

        $firstWords = $this->getWords($first);
        $secondWords = $this->getWords($second);

        if (
            empty($firstWords) ||
            empty($secondWords)
        ) {
            return 0;
        }

        $intersection = count(array_intersect(
            $firstWords,
            $secondWords
        ));

        $union = count(array_unique(
            array_merge($firstWords, $secondWords)
        ));

        return $union > 0
            ? $intersection / $union
            : 0;
    }

    /**
     * Extraire et nettoyer les mots d'un texte.
     * Compatible avec les caractères arabes et latins.
     */
    private function getWords(string $text): array
    {
        $text = mb_strtolower($text, 'UTF-8');

        $text = preg_replace(
            '/[^\p{L}\p{N}]+/u',
            ' ',
            $text
        );

        $words = preg_split(
            '/\s+/u',
            trim($text)
        );

        return array_values(array_unique(
            array_filter(
                $words,
                fn ($word) => mb_strlen($word, 'UTF-8') > 2
            )
        ));
    }
}
