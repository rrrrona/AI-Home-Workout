<?php

class OpenRouter
{
    private $apiKey;
    private $baseUrl;

    public function __construct()
    {
        $this->apiKey = defined('OPENROUTER_API_KEY') ? OPENROUTER_API_KEY : '';
        $this->baseUrl = defined('OPENROUTER_BASE_URL') ? OPENROUTER_BASE_URL : 'https://openrouter.ai/api/v1';
    }

    public function setApiKey($key)
    {
        $this->apiKey = $key;
    }

    public function hasKey()
    {
        return !empty($this->apiKey);
    }

    /**
     * Mengirim request ke OpenRouter untuk mendapatkan rekomendasi workout.
     * @param string $userContext Data profil user (umur, berat, dll)
     * @param string $activityContext Aktivitas hari ini
     */
    public function generateWorkout($userContext, $activityContext)
    {
        if (!$this->hasKey()) {
            return ['error' => 'API Key belum dikonfigurasi.'];
        }

        $headers = [
            "Authorization: Bearer " . $this->apiKey,
            "Content-Type: application/json",
            "HTTP-Referer: http://localhost:8000", // Required by OpenRouter
            "X-Title: AI Home Workout App"
        ];

        // System Prompt yang mendefinisikan persona AI
        $systemPrompt = "Anda adalah pelatih kebugaran profesional yang ramah dan suportif."
            . " Tugas Anda adalah memberikan rekomendasi olahraga ringan di rumah yang aman dan efektif."
            . " Rekomendasi harus disesuaikan dengan profil pengguna dan aktivitas harian mereka."
            . " Berikan output dalam format JSON valid dengan struktur: { 'summary': '...', 'exercises': [ {'name': '...', 'duration': '...', 'instruction': '...'} ] }."
            . " Pastikan bahasa yang digunakan adalah Bahasa Indonesia yang baik dan memotivasi.";

        $userPrompt = "Profil Pengguna: $userContext.\n"
            . "Aktivitas Hari Ini: $activityContext.\n"
            . "Berikan rekomendasi olahraga ringan sekarang.";

        $data = [
            "model" => "mistralai/devstral-2512:free", // Bisa diganti sesuai preferensi, misal: 'mistralai/mistral-7b-instruct'
            "messages" => [
                ["role" => "system", "content" => $systemPrompt],
                ["role" => "user", "content" => $userPrompt]
            ],
            "response_format" => ["type" => "json_object"] // Memaksa output JSON jika model support
        ];

        $ch = curl_init($this->baseUrl . "/chat/completions");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        // Bypass SSL verification for local dev environment simplicity (CAUTION in prod)
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            return ['error' => "Koneksi Gagal: $error"];
        }

        curl_close($ch);

        $result = json_decode($response, true);

        if (isset($result['error'])) {
            return ['error' => "OpenRouter Error: " . json_encode($result['error'])];
        }

        // Parsing content
        if (isset($result['choices'][0]['message']['content'])) {
            $content = $result['choices'][0]['message']['content'];
            // Coba decode JSON dari content
            $jsonContent = json_decode($content, true);
            if ($jsonContent) {
                return $jsonContent;
            }
            return ['raw_text' => $content]; // Fallback jika bukan JSON rapi
        }

        return ['error' => 'Respons tidak valid dari AI'];
    }
}
