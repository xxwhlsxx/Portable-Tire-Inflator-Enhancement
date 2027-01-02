
<?php

class Gemini {

    private $apiKey;
    private $model = 'gemini-3.5-flash-lite';

    public function __construct() {
        $this->apiKey = getenv('GEMINI_API_KEY');
    }

    public function generateAnalysis($productData, $staffData) {

        if (empty($this->apiKey)) {
            return "Gemini API key is not configured.";
        }

        $data = [
            'best_selling_products' => $productData,
            'staff_performance' => $staffData
        ];

        $prompt = "
You are a business data analyst for a portable tire inflator business.

Analyse the actual database information below.

DATABASE DATA:
" . json_encode($data, JSON_PRETTY_PRINT) . "

INSTRUCTIONS:
1. Identify the best-selling product using total_quantity_sold.
2. Analyse staff workload using total_orders_handled.
3. Identify important business observations.
4. Mention products or staff with zero activity when applicable.
5. Never invent statistics, figures, names or explanations.
6. Never change the supplied numerical values.
7. Do not claim that staff with equal order counts perform better than others.
8. Do not assume reasons for the recorded results.
9. Use simple, concise business English.
10. Each insight must be no longer than two short sentences.
11. Return exactly THREE insights.

USE THIS EXACT FORMAT:

PRODUCT HIGHLIGHT:
[One short observation about product performance.]

STAFF OVERVIEW:
[One short observation about staff order processing.]

BUSINESS ATTENTION:
[One important observation or limitation supported by the data.]

Do not include an introduction, conclusion, lengthy explanation or additional headings.
";

        $url = "https://generativelanguage.googleapis.com/v1beta/models/"
             . $this->model . ":generateContent";

        $payload = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => 0.2,
                'maxOutputTokens' => 500
            ]
        ];

        $jsonPayload = json_encode($payload);

        // Retry temporary server errors up to 3 attempts.
        for ($attempt = 1; $attempt <= 3; $attempt++) {

            $ch = curl_init($url);

            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                    'x-goog-api-key: ' . $this->apiKey
                ],
                CURLOPT_POSTFIELDS => $jsonPayload,
                CURLOPT_TIMEOUT => 60
            ]);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);

            curl_close($ch);

            if ($response === false) {
                return "Connection error: " . $curlError;
            }

            $result = json_decode($response, true);

            if ($httpCode === 200) {

                if (!isset($result['candidates'][0]['content']['parts'][0]['text'])) {
                    return "Gemini returned an empty or unexpected response.";
                }

                return trim(
                    $result['candidates'][0]['content']['parts'][0]['text']
                );
            }

            // Retry only temporary server errors.
            if ($httpCode >= 500 && $attempt < 3) {
                sleep(2 * $attempt);
                continue;
            }

            $errorMessage = $result['error']['message']
                ?? 'No detailed error message provided.';

            error_log("Gemini API HTTP error: " . $httpCode . " - " . $errorMessage);

            return "Gemini API request failed.\n"
                 . "HTTP status: " . $httpCode . "\n"
                 . "Google message: " . $errorMessage;
        }

        return "Gemini API request failed after multiple attempts.";
    }
}

?>
