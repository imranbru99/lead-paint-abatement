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
            'q' => 'price cost how much estimate quote abatement',
            'a' => 'HelixSafe Lead Abatement quotes after a property review. Typical Providence-area XRF inspections start around $350–$650 depending on unit count. Full abatement and encapsulation are scoped by square footage, access, and clearance requirements — request an assessment for a written estimate.',
        ],
        [
            'q' => 'schedule appointment book visit when available',
            'a' => 'We schedule Mon–Sat. Call (401) 555-0188, use the contact form, or WhatsApp us. Pre-sale and rental turnover slots fill quickly across Providence, Warwick, and Cranston — request early.',
        ],
        [
            'q' => 'inspection xrf test testing dust wipe survey',
            'a' => 'We perform room-by-room lead surveys with documented readings on painted components and friction surfaces. Dust wipe sampling can be coordinated when your sale, lender, or city process requires it. You receive a written summary suitable for landlords and buyers.',
        ],
        [
            'q' => 'abatement removal containment hepa encapsulation',
            'a' => 'Full abatement uses containment, wet methods, and HEPA vacuums. When substrates are stable, professional encapsulation may be safer or more practical than strip-out. We document which path fits each component before work starts.',
        ],
        [
            'q' => 'clearance pass fail dust wipe after work',
            'a' => 'After remediation we clean to visual standards and coordinate independent clearance dust wipes when required. Failures usually mean residual dust on sills or floors — we re-clean and retest so your file can close.',
        ],
        [
            'q' => 'window door friction sash jamb',
            'a' => 'Windows and doors are common dust generators. We rehab friction surfaces, stabilize or replace components, and HEPA-clean adjacent areas so clearance has a realistic chance of passing.',
        ],
        [
            'q' => 'pre-1978 house old paint renovation diy sanding',
            'a' => 'Homes built before 1978 often contain lead paint. Do not dry-sand or open-flame strip painted surfaces. Call HelixSafe for a lead-safe scope before renovation — especially with children or pregnant occupants in the home.',
        ],
        [
            'q' => 'soil yard exterior drip line garden kids',
            'a' => 'Exterior scraping history can leave lead in foundation drip lines. We assess bare soil, recommend covering or replacement strategies, and coordinate exterior controls so play areas stay safer.',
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
            'blog' => "Write a concise SEO blog post outline and intro for a lead paint abatement company about: {$prompt}",
            'description' => "Write a compelling product/service description for lead inspection, abatement, encapsulation, or clearance: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a lead paint abatement ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this lead abatement operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching HelixSafe Lead Abatement. We test, abate, encapsulate, and clear lead hazards across Providence and Southern New England. Ask about pricing, inspections, clearance, or booking — or call (401) 555-0188.';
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
                        'content' => 'You are the HelixSafe Lead Abatement assistant for a Providence, RI lead paint SME (inspection, abatement, encapsulation, window rehab, soil controls, clearance). Be concise and practical. Never invent illegal claims. Discourage DIY dry-sanding of pre-1978 paint and encourage professional assessment when children or pregnant occupants are present.',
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
                            ['text' => "You are HelixSafe Lead Abatement assistant (Providence lead inspection/abatement/clearance). Answer briefly:\n{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
