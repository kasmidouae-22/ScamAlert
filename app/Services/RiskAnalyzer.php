<?php

namespace App\Services;

class RiskAnalyzer
{
    /**
     * Analyze a report and calculate its risk score.
     */
    public function analyze(string $description, ?string $url = null, ?string $phone = null, ?string $email = null): array
    {
        $score = 0;
        $indicators = [];

        // 1. Suspicious keywords
        $suspiciousKeywords = [
            'urgent' => 10,
            'verify your account' => 15,
            'free prize' => 15,
            'you won' => 10,
            'send money' => 20,
            'bank details' => 15,
            'password' => 10,
            'otp' => 15,
        ];

        $text = strtolower($description);

        foreach ($suspiciousKeywords as $keyword => $points) {
            if (str_contains($text, $keyword)) {
                $score += $points;

                $indicators[] = [
                    'indicator_name' => 'Suspicious keyword: ' . $keyword,
                    'points' => $points,
                ];
            }
        }

        // 2. Request for personal information
        $personalInfoKeywords = [
            'personal information',
            'credit card',
            'identity card',
            'social security',
        ];

        foreach ($personalInfoKeywords as $keyword) {
            if (str_contains($text, $keyword)) {
                $score += 15;

                $indicators[] = [
                    'indicator_name' => 'Personal information request',
                    'points' => 15,
                ];

                break;
            }
        }

        // 3. Suspicious URL
        if (!empty($url)) {
            $score += 10;

            $indicators[] = [
                'indicator_name' => 'URL provided for analysis',
                'points' => 10,
            ];
        }

        // 4. Contact information
        if (!empty($phone)) {
            $score += 5;

            $indicators[] = [
                'indicator_name' => 'Phone number provided',
                'points' => 5,
            ];
        }

        if (!empty($email)) {
            $score += 5;

            $indicators[] = [
                'indicator_name' => 'Email address provided',
                'points' => 5,
            ];
        }

        // 5. Limit score between 0 and 100
        $score = min($score, 100);

        // 6. Determine risk level
        if ($score >= 60) {
            $level = 'High';
        } elseif ($score >= 30) {
            $level = 'Medium';
        } else {
            $level = 'Low';
        }

        return [
            'risk_score' => $score,
            'risk_level' => $level,
            'indicators' => $indicators,
        ];
    }
}
