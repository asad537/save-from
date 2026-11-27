<?php

namespace App\Console\Commands;

use App\Services\SitemapGenerator;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

/**
 * Tells IndexNow-participating search engines (Bing, Yandex, Seznam) which
 * pages to (re)crawl. This is a legitimate, safe way to speed up indexing —
 * it only lists our OWN pages, it is not a backlink or a ranking trick.
 *
 * Google does not use IndexNow; for Google, request indexing in Search Console.
 */
class IndexNowSubmit extends Command
{
    protected $signature = 'indexnow:submit
        {--url=* : Specific URL(s) to submit instead of the whole sitemap}
        {--dry : List the URLs that would be submitted without sending them}';

    protected $description = 'Submit the site URLs to IndexNow (Bing, Yandex) so new pages get crawled sooner';

    /** IndexNow accepts at most 10,000 URLs per request. */
    private const BATCH = 10000;

    public function handle(SitemapGenerator $sitemap): int
    {
        $key = (string) config('services.indexnow.key');
        if ($key === '') {
            $this->error('INDEXNOW_KEY is not set. Add it to .env and host <key>.txt at the site root.');

            return self::FAILURE;
        }

        $host = parse_url(url('/'), PHP_URL_HOST);
        $keyLocation = url('/'.$key.'.txt');
        $urls = $this->option('url') ?: $sitemap->urls();
        $urls = array_values(array_unique(array_filter($urls)));

        if (empty($urls)) {
            $this->warn('No URLs to submit.');

            return self::SUCCESS;
        }

        $this->info('IndexNow: '.count($urls).' URL(s), host '.$host);

        if ($this->option('dry')) {
            foreach ($urls as $u) {
                $this->line('  '.$u);
            }

            return self::SUCCESS;
        }

        $failed = 0;
        foreach (array_chunk($urls, self::BATCH) as $i => $chunk) {
            try {
                $response = Http::timeout(30)
                    ->withHeaders(['Content-Type' => 'application/json; charset=utf-8'])
                    ->post('https://api.indexnow.org/indexnow', [
                        'host' => $host,
                        'key' => $key,
                        'keyLocation' => $keyLocation,
                        'urlList' => array_values($chunk),
                    ]);

                $status = $response->status();
                // 200 OK and 202 Accepted both mean the list was received.
                if (in_array($status, [200, 202], true)) {
                    $this->info('  batch '.($i + 1).': accepted ('.$status.', '.count($chunk).' URLs)');
                } else {
                    $failed++;
                    $this->error('  batch '.($i + 1).': HTTP '.$status.' '.$this->explain($status).' — '.trim($response->body()));
                }
            } catch (\Throwable $e) {
                $failed++;
                $this->error('  batch '.($i + 1).': '.$e->getMessage());
            }
        }

        if ($failed > 0) {
            $this->warn($failed.' batch(es) failed.');

            return self::FAILURE;
        }

        $this->info('Done. Bing/Yandex will crawl these soon. (Google: use Search Console → Request indexing.)');

        return self::SUCCESS;
    }

    private function explain(int $status): string
    {
        $map = [
            400 => 'Bad request (invalid URL format)',
            403 => 'Forbidden (key not valid / key file not found at the host root)',
            422 => 'Unprocessable (URL does not belong to the host, or key mismatch)',
            429 => 'Too many requests (slow down)',
        ];

        return $map[$status] ?? '';
    }
}
