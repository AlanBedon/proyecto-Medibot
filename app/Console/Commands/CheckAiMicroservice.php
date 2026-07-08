<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class CheckAiMicroservice extends Command
{
    protected $signature = 'microservice:ai-check';

    protected $description = 'Verifica si el microservicio de IA de MEDIBOT esta disponible.';

    public function handle(): int
    {
        $url = rtrim((string) config('services.ai_microservice.url'), '/');
        $token = (string) config('services.ai_microservice.token');

        $this->line('AI_MICROSERVICE_URL=' . $url);
        $this->line('AI_MICROSERVICE_ENABLED=' . (config('services.ai_microservice.enabled') ? 'true' : 'false'));

        try {
            $health = Http::timeout(4)->get($url . '/health');
            $this->line('Health status: ' . $health->status());
            $this->line($health->body());

            $response = Http::timeout((int) config('services.ai_microservice.timeout', 6))
                ->withHeaders(['X-MEDIBOT-TOKEN' => $token])
                ->post($url . '/generate', [
                    'prompt' => 'Responde solo OK',
                    'temperature' => 0.2,
                    'maxOutputTokens' => 20,
                ]);

            $this->line('AI proxy status: ' . $response->status());

            if ($response->successful() && $response->json('ok')) {
                $this->info('Microservicio IA respondio: ' . $response->json('text'));
                return self::SUCCESS;
            }

            $this->warn('El microservicio esta levantado, pero el proveedor de IA no respondio correctamente.');
            $this->line($response->body());

            return self::FAILURE;
        } catch (\Throwable $exception) {
            $this->error('No se pudo conectar al microservicio IA: ' . $exception->getMessage());
            $this->warn('Ejecuta: php -S 127.0.0.1:8101 -t microservices/ai-service/public');

            return self::FAILURE;
        }
    }
}
