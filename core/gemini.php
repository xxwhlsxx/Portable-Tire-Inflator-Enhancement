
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

Analyse the following actual database results.

DATABASE DATA:
" . json_encode($data, JSON_PRETTY_PRINT) . "

INSTRUCTIONS:
1. Analyse best-selling products using total_quantity_sold.
2. Analyse staff performance using total_orders_handled.
3. Identify important patterns and observations.
4. Do not invent statistics, figures, products or staff.
5. Do not change supplied numerical values.
6. Do not rank staff with equal order counts as better than others.
7. Mention products or staff with zero activity.
8. Use only the supplied database information.
9. Write in clear, simple business English.
10. Use these headings:
BEST-SELLING PRODUCTS
STAFF PERFORMANCE
BUSINESS INSIGHTS

If the data is insufficient, explain the limitation.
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
                'temperature' => 0.3,
                'maxOutputTokens' => 1500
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

                return $result['candidates'][0]['content']['parts'][0]['text'];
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
