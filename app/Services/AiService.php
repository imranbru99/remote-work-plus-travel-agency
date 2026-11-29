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
            'q' => 'remote work travel agency boulder workation offsite',
            'a' => 'Hybridroute runs hybrid travel briefs, workation itineraries, offsite venue desks, team lodging stacks, meeting-zone plans, and trip-week support across the Colorado Front Range.',
        ],
        [
            'q' => 'hybrid travel brief team size focus',
            'a' => 'Hybridroute stores meeting-zone needs and the first venue hold with the brief.',
        ],
        [
            'q' => 'workation itinerary quiet hours wifi',
            'a' => 'Workation jobs publish quiet hours and Wi-Fi notes.',
        ],
        [
            'q' => 'offsite venue desk av catering',
            'a' => 'Venue jobs attach confirmations and deposit dates.',
        ],
        [
            'q' => 'boulder denver fort collins service area',
            'a' => 'We serve Boulder, Denver, Fort Collins, and the Colorado Front Range.',
        ],
        [
            'q' => 'cost price hybrid travel brief estimate',
            'a' => 'Fees depend on team size and venue complexity. Hybridroute quotes after the brief.',
        ],
        [
            'q' => 'whatsapp remote work travel trip status',
            'a' => 'Message Hybridroute on WhatsApp or call (303) 555-0992 for trip status.',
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
            'blog' => "Write a concise blog post outline and intro for a remote work + travel agency about: {$prompt}",
            'description' => "Write a compelling service description for a remote work + travel agency: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a remote work + travel agency ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this remote work + travel agency operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Hybridroute Travel Agency. We run Boulder workations and hybrid offsites. Ask about planning - or call (303) 555-0992.';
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
                        'content' => 'You are the Hybridroute Travel Agency assistant for a Boulder, CO remote work + travel agency. Be concise about workations, offsites, and meeting zones. Never invent availability or pricing guarantees.',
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
                            ['text' => "You are the Hybridroute Travel Agency assistant for a Boulder, CO remote work + travel agency. Be concise about workations, offsites, and meeting zones. Never invent availability or pricing guarantees.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
