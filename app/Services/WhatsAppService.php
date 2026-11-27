<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    public function send(?string $nomor, string $pesan): bool
    {
        $token = config('services.fonnte.token');

        if (! $token || ! $nomor) {
            return false;
        }

        try {
            $response = Http::timeout(10)
                ->withHeaders(['Authorization' => $token])
                ->asForm()
                ->post('https://api.fonnte.com/send', [
                    'target'  => $this->format($nomor),
                    'message' => $pesan,
                ]);

            if (! $response->successful() || $response->json('status') === false) {
                Log::warning('WhatsApp gagal dikirim', ['response' => $response->body()]);
                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::error('WhatsApp error: ' . $e->getMessage());
            return false;
        }
    }

    // 0812xxxx / +62812xxxx / 62812xxxx  ->  62812xxxx
    private function format(string $nomor): string
    {
        $digit = preg_replace('/\D/', '', $nomor);

        if (str_starts_with($digit, '0')) {
            $digit = '62' . substr($digit, 1);
        }

        return $digit;
    }
}