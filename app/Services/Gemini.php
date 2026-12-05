<?php
namespace App\Services;
use Illuminate\Support\Facades\Http;

class Gemini {
    private function call(string $prompt, array $extra = []): string {
        if (!config('ai.key')) throw new \RuntimeException('GEMINI_API_KEY is not set in .env');
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/'.config('ai.model').':generateContent';
        $r = Http::withHeaders(['x-goog-api-key' => config('ai.key')])->timeout(90)
            ->post($url, array_merge(['contents' => [['parts' => [['text' => $prompt]]]]], $extra));
             if ($r->failed()) throw new \RuntimeException('AI request failed: HTTP '.$r->status().' - '.$r->json('error.message'));
        return collect($r->json('candidates.0.content.parts', []))->pluck('text')->implode('');
    }
    public function json(string $prompt): array {
        $t = $this->call($prompt, ['generationConfig' => ['responseMimeType' => 'application/json', 'temperature' => 0.2]]);
        $d = json_decode(trim(preg_replace('/^```(json)?|```$/m', '', $t)), true);
        if (!is_array($d)) throw new \RuntimeException('AI returned invalid JSON');
        return $d;
    }
    /** Google-search grounded text (cannot be combined with JSON mode). */
    public function search(string $prompt): string {
        return $this->call($prompt, ['tools' => [['google_search' => new \stdClass]], 'generationConfig' => ['temperature' => 0.1]]);
    }
}
