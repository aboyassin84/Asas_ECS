<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Minishlink\WebPush\VAPID;

class GenerateVapidKeys extends Command
{
    protected $signature = 'pwa:vapid';

    protected $description = 'Generate VAPID keys for Web Push and print values for .env';

    public function handle(): int
    {
        try {
            $keys = VAPID::createVapidKeys();
        } catch (\Throwable $exception) {
            $this->warn('OpenSSL ECDSA failed ('.$exception->getMessage().'). Trying Node fallback...');
            $keys = $this->generateWithNode();
            if (! $keys) {
                $this->error('تعذر توليد المفاتيح. شغّل الأمر على السيرفر أو ثبّت OpenSSL.');

                return self::FAILURE;
            }
        }

        $this->info('أضف هذه القيم إلى ملف .env على السيرفر والمحلي:');
        $this->line('VAPID_PUBLIC_KEY='.$keys['publicKey']);
        $this->line('VAPID_PRIVATE_KEY='.$keys['privateKey']);
        $this->line('VAPID_SUBJECT=mailto:it@asas-estates.com');

        return self::SUCCESS;
    }

    private function generateWithNode(): ?array
    {
        $script = <<<'JS'
const crypto = require('crypto');
const ecdh = crypto.createECDH('prime256v1');
ecdh.generateKeys();
const b64url = (b) => Buffer.from(b).toString('base64').replace(/\+/g,'-').replace(/\//g,'_').replace(/=+$/,'');
process.stdout.write(JSON.stringify({
  publicKey: b64url(ecdh.getPublicKey()),
  privateKey: b64url(ecdh.getPrivateKey())
}));
JS;
        $temp = tempnam(sys_get_temp_dir(), 'vapid');
        file_put_contents($temp, $script);
        $output = [];
        $code = 0;
        exec('node '.escapeshellarg($temp).' 2>&1', $output, $code);
        @unlink($temp);
        if ($code !== 0) {
            return null;
        }
        $decoded = json_decode(implode('', $output), true);
        if (! is_array($decoded) || empty($decoded['publicKey']) || empty($decoded['privateKey'])) {
            return null;
        }

        return $decoded;
    }
}
