<?php

class GeminiClient
{
    private string $apiKey;

    public function __construct(string $apiKey)
    {
        $this->apiKey = $apiKey;
    }

    public function analyze(string $language, string $code): array
    {
        $prompt = <<<PROMPT
You are a senior software engineer.

Analyze the following {$language} code and provide:

1. CODE EXPLANATION
2. BUGS OR LOGICAL ISSUES
3. IMPROVEMENTS AND BEST PRACTICES

Code:
{$code}
PROMPT;

        $payload = [
            "contents" => [
                [
                    "role" => "user",
                    "parts" => [
                        ["text" => $prompt]
                    ]
                ]
            ],
            "generationConfig" => [
                "temperature" => 0.3,
                "maxOutputTokens" => 800
            ]
        ];

        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => "https://generativelanguage.googleapis.com/v1/models/gemini-2.0-flash:generateContent?key=" . $this->apiKey,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json"
            ],
            CURLOPT_POSTFIELDS => json_encode($payload)
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        
        curl_close($ch);

        if ($response === false) {
            throw new Exception("Curl error: " . $curlError);
        }

        $decodedResponse = json_decode($response, true);


        if ($httpCode !== 200) {
            $errorMessage = $decodedResponse['error']['message'] ?? "API request failed with HTTP code: $httpCode";
            throw new Exception("Gemini API Error: " . $errorMessage);
        }

        
        if (isset($decodedResponse['error'])) {
            throw new Exception("Gemini API Error: " . $decodedResponse['error']['message']);
        }

        return $decodedResponse;
    }
}
