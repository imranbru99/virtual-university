<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'virtual university seattle immersive campus avatar',
            'a' => 'Cloudhall Virtual University offers immersive metaverse campuses and avatar labs across Puget Sound.',
        ],
        [
            'q' => 'virtual admissions briefing metaverse tour',
            'a' => 'Virtual admissions include immersive briefings with avatar onboarding on the learner record.',
        ],
        [
            'q' => 'avatar collaboration lab team presence',
            'a' => 'Avatar labs log collaboration hours and rubrics cloud registrars use for credit.',
        ],
        [
            'q' => 'synchronous studio mixed reality attendance',
            'a' => 'Synchronous studios capture live attendance linked to the presence ledger.',
        ],
        [
            'q' => 'cloud registrar transcript virtual id',
            'a' => 'Cloud registrar manages enrollment, transcripts, and virtual ID credentials.',
        ],
        [
            'q' => 'virtual commencement guest pass avatar procession',
            'a' => 'Virtual commencement sells guest passes and tracks avatar procession RSVPs.',
        ],
        [
            'q' => 'bellevue tacoma redmond puget sound',
            'a' => 'We serve Seattle, Bellevue, Tacoma, Redmond, and nearby Puget Sound communities.',
        ],
        [
            'q' => 'whatsapp tour virtual admissions briefing',
            'a' => 'Message Cloudhall on WhatsApp or call (206) 555-4605 to tour a virtual admissions briefing.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise SEO blog post outline and intro for an asbestos testing laboratory about: {$prompt}",
            'description' => "Write a compelling service description for asbestos testing / lab analysis: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for an asbestos testing SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this asbestos testing / lab operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Cloudhall Virtual University. We help Puget Sound learners with virtual admissions, immersive campuses, avatar labs, sync studios, cloud registrar, and virtual commencement. Ask about a briefing — or call (206) 555-4605.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Cloudhall Virtual University assistant for a Seattle, WA virtual university. Be concise about virtual admissions, immersive campuses, avatar labs, synchronous studios, cloud registrar, and virtual commencement. Never invent guaranteed employment or credential outcomes.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Cloudhall Virtual University assistant for a Seattle, WA virtual university. Be concise about virtual admissions, immersive campuses, avatar labs, synchronous studios, cloud registrar, and virtual commencement. Never invent guaranteed employment or credential outcomes.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
