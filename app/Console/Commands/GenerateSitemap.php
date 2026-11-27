<?php

namespace App\Console\Commands;

use App\Services\SitemapGenerator;
use Illuminate\Console\Command;

class GenerateSitemap extends Command
{
    protected $signature = 'sitemap:generate {--no-ping : Skip notifying IndexNow}';
    protected $description = 'Generate the public static XML sitemap and notify IndexNow of the current URLs';

    public function handle(SitemapGenerator $generator): int
    {
        $this->info('Sitemap generated: '.$generator->write());

        // Regenerating the sitemap means the published set changed, so this is
        // the natural moment to tell Bing/Yandex to recrawl.
        if (! $this->option('no-ping') && config('services.indexnow.key')) {
            $this->call('indexnow:submit');
        }

        return 0;
    }
}
