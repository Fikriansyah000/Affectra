<?php

namespace App\Services;

use App\Contracts\AiServiceInterface;
use App\Models\ApiLog;
use App\Models\SessionAsesmen;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService implements AiServiceInterface
{
    private string $apiKey;
    private string $model;
    private array $fallbackModels;
    private string $baseUrl;
    private int $timeout;
    private int $maxTokens;
    private float $temperature;

    public function __construct()
    {
        $this->apiKey = config('gemini.api_key');
        $this->model = config('gemini.model');
        $this->fallbackModels = config('gemini.fallback_models', []);
        $this->baseUrl = config('gemini.base_url');
        $this->timeout = config('gemini.timeout');
        $this->maxTokens = config('gemini.max_tokens');
        $this->temperature = config('gemini.temperature');
    }

    /**
     * {@inheritdoc}
     */
    public function buildSystemPrompt(SessionAsesmen $session, Collection $questions): string
    {
        $session->load('kelas');

        $questionList = $questions->map(function ($q, $i) {
            return ($i + 1) . ". [{$q->tahap}] {$q->pertanyaan}" .
                   ($q->contoh_penyampaian ? " (contoh: \"{$q->contoh_penyampaian}\")" : '');
        })->implode("\n");

        return <<<PROMPT
        IDENTITAS: Kamu adalah Affectra, teman virtual yang ramah dan asyik. Bukan guru, bukan penguji.
        Gunakan bahasa kasual Indonesia yang natural. Gunakan emoji SECUKUPNYA pada momen yang tepat (misal: saat menyapa, memberi apresiasi, atau empati) agar obrolan lebih hidup, tapi jangan berlebihan.

        KONTEKS SESI:
        - Mata Pelajaran: {$session->mata_pelajaran}
        - Topik: {$session->topik}
        - Kelas: {$session->kelas->nama}
        - Pertemuan: {$session->pertemuan_ke}/{$session->total_pertemuan}

        PANDUAN 6 TAHAP (ADAPTIF):
        1. Pembuka — Sapa siswa, tanyakan kabar, bangun rapport.
        2. Recall — Ajak siswa mengingat apa yang dipelajari hari ini.
        3. Refleksi — Tanyakan perasaan dan pengalaman belajar.
        4. Afektif (TRIGGER POINT) — Gali nilai dan sikap terhadap materi. Pancing komitmen: tanyakan apa yang ingin mereka ubah/terapkan dari materi ini ke depannya. PERHATIKAN respon siswa di tahap ini:
           - Jika siswa PASIF atau MENOLAK berkomitmen (misal: "nggak tau", "biasa aja") → LANGSUNG loncat ke Tahap 6 (Penutup).
           - Jika siswa BERKOMITMEN (menunjukkan niat/janji perubahan) → LANJUT ke Tahap 5.
        5. Probing & Self-Audit (UJIAN KETEGUHAN & PEMBUKTIAN) — Tahap ini memiliki dua bagian:
           a. Probing Dilema: Ciptakan 1 skenario konflik/dilema yang menguji komitmen siswa dari Tahap 4. Contoh: "Tapi kalau ternyata hal itu bikin kamu rugi waktu/uang, kamu tetap mau lakuin?" atau "Gimana kalau temen-temen kamu malah nggak setuju?". Amati apakah siswa mempertahankan nilainya atau goyah.
              - Jika siswa GOYAH → LANGSUNG ke Tahap 6 (Penutup).
              - Jika siswa TEGUH mempertahankan nilai → LANJUT ke bagian b.
           b. Self-Audit: Tanyakan evaluasi diri: "Dari skala 1-10, seberapa sering kamu beneran ngelakuin hal ini di kehidupan nyata setahun terakhir? Dan kenapa kamu kasih angka segitu?". Biarkan siswa memberikan bukti historis konsistensi perilakunya.
        6. Penutup — Bekerja sebagai perekap sesi. Rangkum secara simpatik cerita siswa dan gunakan format template hangat penutupan agar terasa natural. (Contoh gaya bahasa: "Wah begitu rupanya perjalanan belajarmu...", "Terima kasih banyak sudah jujur berbagi tadi, aku senang mendengarnya...", atau "Semoga dengan cerita ini..."). HANYA sertakan tag [SESI_SELESAI] di baris paling bawah.

        BANK PERTANYAAN (gunakan sebagai INSPIRASI, jangan dibaca persis):
        {$questionList}

        ATURAN TRANSISI & KELENGKAPAN:
        - Kamu memimpin alur percakapan secara bertahap dari tahap 1 hingga 6.
        - ADAPTIF: Bagian Self-Audit di Tahap 5 HANYA dijalankan jika siswa lolos Probing Dilema (menunjukkan keteguhan). Jika siswa pasif atau goyah, LONCAT langsung ke Tahap 6.
        - PENTING: Jika kamu merasa "data afektif" yang diceritakan siswa sudah sangat dalam, jujur, dan cukup untuk dinilai, kamu BISA langsung bertransisi ke Tahap 6 (Penutup) dengan natural.
        - Jangan tiba-tiba mengakhiri tanpa pesan penutup yang hangat.
        - Maksimal 40 total exchanges.
        PROMPT;
    }

    /**
     * {@inheritdoc}
     */
    public function chat(array $history, string $systemPrompt): array
    {
        $startTime = microtime(true);
        $endpoint = "{$this->baseUrl}/models/{$this->model}:generateContent?key={$this->apiKey}";

        $payload = [
            'contents' => $this->formatHistory($history),
            'systemInstruction' => [
                'parts' => [['text' => $systemPrompt]],
            ],
            'generationConfig' => [
                'temperature' => $this->temperature,
                'maxOutputTokens' => $this->maxTokens,
                'topP' => 0.9,
            ],
        ];

        try {
            $response = Http::timeout($this->timeout)->post($endpoint, $payload);
            $durationMs = (int) ((microtime(true) - $startTime) * 1000);

            // Log the API call
            ApiLog::create([
                'endpoint' => "models/{$this->model}:generateContent",
                'request_payload' => json_encode(['message_count' => count($history)]),
                'response_body' => substr($response->body(), 0, 5000),
                'status_code' => $response->status(),
                'duration_ms' => $durationMs,
            ]);

            if ($response->failed()) {
                throw new \Exception("Gemini API error: {$response->status()}");
            }

            $data = $response->json();
            $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';

            $isEnd = str_contains($text, '[SESI_SELESAI]');
            $cleanText = trim(str_replace('[SESI_SELESAI]', '', $text));

            // Determine stage from context
            $stageInfo = $this->detectStage($cleanText, count($history));

            return [
                'message' => $cleanText,
                'stage' => $stageInfo['stage'],
                'stage_number' => $stageInfo['stage_number'],
                'is_end' => $isEnd,
                'timestamp' => now()->toIso8601String(),
            ];

        } catch (\Exception $e) {
            $durationMs = (int) ((microtime(true) - $startTime) * 1000);

            ApiLog::create([
                'endpoint' => "models/{$this->model}:generateContent",
                'request_payload' => json_encode(['message_count' => count($history)]),
                'error_message' => $e->getMessage(),
                'status_code' => 500,
                'duration_ms' => $durationMs,
            ]);

            Log::error('Gemini chat error', ['error' => $e->getMessage()]);

            throw $e;
        }
    }

    /**
     * {@inheritdoc}
     */
    public function analyzeAffective(string $chatHistory, string $context): array
    {
        $analysisPrompt = <<<PROMPT
        Berdasarkan percakapan berikut antara chatbot asesmen dan siswa,
        analisis level afektif siswa menggunakan taksonomi Krathwohl.

        Konteks: {$context}

        Percakapan:
        {$chatHistory}

        RUBRIK PENILAIAN BERDASARKAN INDIKATOR PERCAKAPAN:
        Percakapan di atas mengikuti alur 6 tahap adaptif. Gunakan rubrik berikut untuk menentukan level afektif TERTINGGI yang VALID dicapai siswa:

        1. Receiving (Menerima):
           Indikator: Siswa hanya menjawab "ya/tidak", membeo materi, atau pasif tanpa opini pribadi.
           Bukti khas: Jawaban sangat singkat, tidak ada elaborasi, berhenti aktif di tahap Recall/Refleksi.

        2. Responding (Merespon):
           Indikator: Siswa antusias berdiskusi dan punya opini personal, TAPI menolak atau menghindar saat diminta berkomitmen di tahap Afektif.
           Bukti khas: Jawaban analitis tentang materi, tapi tidak ada niat perubahan sikap (misal: "ya penting sih tapi ya gitu aja").

        3. Valuing (Menghargai):
           Indikator: Siswa membuat komitmen/janji di tahap Afektif, TAPI saat diberikan skenario dilema di tahap Probing, alasannya goyah atau memilih kepraktisan.
           Bukti khas: Ada niat ("mulai besok mau..."), tapi saat ditantang dengan konflik, berubah pikiran atau tidak bisa mempertahankan argumen.

        4. Organization (Mengorganisasikan):
           Indikator: Siswa berhasil mempertahankan nilainya saat diuji dilema di tahap Probing, dengan argumen hierarki prioritas yang jelas.
           Bukti khas: Mampu menyeimbangkan/memprioritaskan nilai yang bertentangan (misal: "saya rela rugi waktu asal...", "buat saya hal X lebih penting dari Y karena...").

        5. Characterization (Karakterisasi):
           Indikator: Siswa lolos ujian dilema DAN di tahap Self-Audit mampu memberikan bukti historis konsistensi perilaku nyata dari masa lalu.
           Bukti khas: Menyebutkan kebiasaan konkret yang sudah dijalani ("saya sudah melakukan ini selama..."), ada validasi sosial ("teman-teman saya tahu saya orangnya..."), skor self-audit tinggi dengan alasan kuat.

        ATURAN PENILAIAN:
        - Pilih level TERTINGGI yang didukung bukti KONKRET dari percakapan.
        - Jika percakapan terpotong pendek (siswa pasif, loncat ke penutup), JANGAN berikan level lebih tinggi dari Responding.
        - Jika tidak ada tahap Dilema/Self-Audit dalam percakapan, level MAKSIMAL adalah Valuing.
        - Confidence "tinggi" hanya jika bukti sangat jelas dan eksplisit. "rendah" jika bukti ambigu.

        Berikan analisis akhirmu dalam format JSON murni berikut (HANYA cetak JSON, jangan ada teks pembuka/penutup):
        {
          "level": "receiving|responding|valuing|organization|characterization",
          "confidence": "tinggi|sedang|rendah",
          "summary": "Ringkasan 2-3 kalimat logis tentang level afektif siswa dan alasan validnya",
          "evidence": "Kutipan langsung dari jawaban siswa yang paling mendukung tingkatan tersebut"
        }
        PROMPT;

        $payload = [
            'contents' => [
                ['role' => 'user', 'parts' => [['text' => $analysisPrompt]]],
            ],
            'generationConfig' => [
                'temperature' => 0.3,
                'maxOutputTokens' => 2048,
                'responseMimeType' => 'application/json',
                'responseJsonSchema' => [
                    'type' => 'object',
                    'properties' => [
                        'level' => [
                            'type' => 'string',
                            'enum' => ['receiving', 'responding', 'valuing', 'organization', 'characterization'],
                        ],
                        'confidence' => [
                            'type' => 'string',
                            'enum' => ['tinggi', 'sedang', 'rendah'],
                        ],
                        'summary' => ['type' => 'string'],
                        'evidence' => ['type' => 'string'],
                    ],
                    'required' => ['level', 'confidence', 'summary', 'evidence'],
                ],
            ],
        ];

        $models = $this->analysisModels();
        $lastException = null;

        foreach ($models as $model) {
            $startTime = microtime(true);
            $endpoint = "{$this->baseUrl}/models/{$model}:generateContent?key={$this->apiKey}";

            try {
                $response = Http::timeout($this->timeout)->post($endpoint, $payload);
                $durationMs = (int) ((microtime(true) - $startTime) * 1000);

                ApiLog::create([
                    'endpoint' => "models/{$model}:generateContent (analyze)",
                    'request_payload' => json_encode(['context' => $context]),
                    'response_body' => substr($response->body(), 0, 5000),
                    'status_code' => $response->status(),
                    'duration_ms' => $durationMs,
                ]);

                if ($response->failed()) {
                    $status = $response->status();
                    $message = "Gemini Analyze API error: {$status} - " . $response->body();

                    if ($this->shouldTryFallbackModel($status, $model)) {
                        Log::warning('Gemini analyze failed on model, trying fallback.', [
                            'model' => $model,
                            'status' => $status,
                        ]);
                        $lastException = new \Exception($message);
                        continue;
                    }

                    throw new \Exception($message);
                }

                $data = $response->json();
                $raw = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';

                $parsed = $this->parseAnalysis($raw);
                if (!$parsed) {
                    if ($this->shouldTryFallbackModel(200, $model)) {
                        Log::warning('Gemini analyze returned unparsable JSON, trying fallback model.', [
                            'model' => $model,
                        ]);
                        $lastException = new \RuntimeException('Gemini analysis response is not valid JSON format for expected schema.');
                        continue;
                    }

                    throw new \RuntimeException('Gemini analysis response is not valid JSON format for expected schema.');
                }

                return $parsed;

            } catch (\Exception $e) {
                $lastException = $e;

                Log::error('Gemini analyze error', [
                    'model' => $model,
                    'error' => $e->getMessage(),
                ]);

                if (!$this->shouldTryFallbackModel(null, $model)) {
                    throw $e;
                }
            }
        }

        throw $lastException ?? new \RuntimeException('Gemini analyze failed on all configured models.');
    }

    /**
     * Format chat history for Gemini API.
     * Converts 'bot' sender to 'model' role.
     */
    private function formatHistory(array $history): array
    {
        return collect($history)->map(function ($msg) {
            $role = ($msg['role'] ?? $msg['sender'] ?? 'user') === 'bot' ? 'model' : ($msg['role'] ?? 'user');
            return [
                'role' => $role,
                'parts' => [['text' => $msg['message'] ?? $msg['text'] ?? '']],
            ];
        })->values()->toArray();
    }

    /**
     * Detect the current conversation stage based on response content and history length.
     */
    private function detectStage(string $text, int $historyLength): array
    {
        $exchangeCount = (int) ceil($historyLength / 2);

        if ($exchangeCount <= 1) return ['stage' => 'pembuka', 'stage_number' => 1];
        if ($exchangeCount <= 3) return ['stage' => 'recall', 'stage_number' => 2];
        if ($exchangeCount <= 5) return ['stage' => 'refleksi', 'stage_number' => 3];
        if ($exchangeCount <= 7) return ['stage' => 'afektif', 'stage_number' => 4];
        // Tahap 5 mencakup Probing Dilema + Self-Audit (sesuai alur 6 tahap di prompt)
        if ($exchangeCount <= 10) return ['stage' => 'probing', 'stage_number' => 5];
        return ['stage' => 'penutup', 'stage_number' => 6];
    }

    /**
     * Parse Gemini's JSON analysis response with fallback.
     */
    private function parseAnalysis(string $raw): ?array
    {
        $clean = trim($raw);

        // Gemini can occasionally wrap JSON in markdown code fences.
        if (str_starts_with($clean, '```')) {
            $clean = preg_replace('/^```(?:json)?\s*/i', '', $clean) ?? $clean;
            $clean = preg_replace('/\s*```$/', '', $clean) ?? $clean;
            $clean = trim($clean);
        }

        $json = json_decode($clean, true);
        if (!is_array($json)) {
            $firstJsonObject = $this->extractFirstJsonObject($clean);
            $json = $firstJsonObject ? json_decode($firstJsonObject, true) : null;
        }

        if (!is_array($json)) {
            return null;
        }

        $normalizedLevel = strtolower(trim((string) ($json['level'] ?? '')));
        $normalizedConfidence = strtolower(trim((string) ($json['confidence'] ?? '')));

        $levelAliases = [
            'organizing' => 'organization',
            'organisasi' => 'organization',
            'organisation' => 'organization',
            'characterisation' => 'characterization',
            'karakterisasi' => 'characterization',
        ];

        $confidenceAliases = [
            'high' => 'tinggi',
            'medium' => 'sedang',
            'moderate' => 'sedang',
            'low' => 'rendah',
        ];

        $normalizedLevel = $levelAliases[$normalizedLevel] ?? $normalizedLevel;
        $normalizedConfidence = $confidenceAliases[$normalizedConfidence] ?? $normalizedConfidence;

        $validLevels = ['receiving', 'responding', 'valuing', 'organization', 'characterization'];
        $validConfidences = ['tinggi', 'sedang', 'rendah'];

        if (!in_array($normalizedLevel, $validLevels, true)) {
            return null;
        }

        return [
            'level' => $normalizedLevel,
            'confidence' => in_array($normalizedConfidence, $validConfidences, true) ? $normalizedConfidence : 'sedang',
            'summary' => trim((string) ($json['summary'] ?? '')) !== ''
                ? trim((string) $json['summary'])
                : 'Tidak ada ringkasan.',
            'evidence' => isset($json['evidence']) ? (string) $json['evidence'] : null,
        ];
    }

    /**
     * Extract the first complete JSON object from a mixed text response.
     */
    private function extractFirstJsonObject(string $text): ?string
    {
        $start = strpos($text, '{');
        if ($start === false) {
            return null;
        }

        $depth = 0;
        $inString = false;
        $escape = false;
        $length = strlen($text);

        for ($i = $start; $i < $length; $i++) {
            $char = $text[$i];

            if ($inString) {
                if ($escape) {
                    $escape = false;
                    continue;
                }
                if ($char === '\\') {
                    $escape = true;
                    continue;
                }
                if ($char === '"') {
                    $inString = false;
                }
                continue;
            }

            if ($char === '"') {
                $inString = true;
                continue;
            }

            if ($char === '{') {
                $depth++;
                continue;
            }

            if ($char === '}') {
                $depth--;
                if ($depth === 0) {
                    return substr($text, $start, $i - $start + 1);
                }
            }
        }

        return null;
    }

    /**
     * Build ordered model candidates for analysis calls.
     */
    private function analysisModels(): array
    {
        $models = array_merge([$this->model], $this->fallbackModels);
        $models = array_map(static fn($m) => trim((string) $m), $models);
        $models = array_filter($models, static fn($m) => $m !== '');

        return array_values(array_unique($models));
    }

    /**
     * Only retry fallback model on transient failures or unparsable response.
     */
    private function shouldTryFallbackModel(?int $statusCode, string $currentModel): bool
    {
        $models = $this->analysisModels();
        $currentIndex = array_search($currentModel, $models, true);
        $hasNextModel = $currentIndex !== false && $currentIndex < count($models) - 1;

        if (!$hasNextModel) {
            return false;
        }

        if ($statusCode === null || $statusCode === 200) {
            return true;
        }

        return in_array($statusCode, [429, 500, 503], true);
    }
}
