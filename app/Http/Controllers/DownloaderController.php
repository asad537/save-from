<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use App\Models\SupportedSite;
use App\Models\LandingPage;

class DownloaderController extends Controller
{
    public function analyze(Request $request)
    {
        $request->validate(['url' => ['required', 'url', 'max:2048']], ['url.url' => 'Please enter a valid public URL.']);
        $returnSlug = Str::slug((string) $request->input('return_slug'));
        $returnPage = $returnSlug ? LandingPage::active()->where('slug', $returnSlug)->first() : null;
        $host = preg_replace('/^www\./', '', strtolower(parse_url($request->url, PHP_URL_HOST) ?: ''));
        $site = SupportedSite::active()->get()->first(function ($site) use ($host) {
            return $site->domainList()->contains(function ($domain) use ($host) {
                return $host === $domain || Str::endsWith($host, '.'.$domain);
            });
        });
        if (!$site) {
            $siteError = 'This platform is not supported or is currently disabled.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['ok' => false, 'error' => $siteError], 422);
            }
            return back()->withInput()->withErrors(['url' => $siteError]);
        }
        $match = ['name' => $site->name, 'slug' => $site->slug];
        try {
            if ($this->isSnapchatHost($host)) {
                // Snapchat is resolved in-app from the public Spotlight page, not via the shared provider.
                $data = $this->resolveSnapchat($request->url);
                $resources = $data['resources'] ?? [];
                if (!$resources) {
                    throw new \RuntimeException('No public Snapchat video found for this link.');
                }
            } else {
                // Per-platform routing. YouTube: the vidssave engine returns real file sizes and a
                // proxied api.vidssave.com download that saves properly, whereas RapidAPI only yields
                // googlevideo links that play inline in a browser tab. Every other platform: RapidAPI
                // returns instant direct CDN links. Each path falls back to the other on failure.
                // YouTube and Dailymotion only expose adaptive HLS; the vidssave engine transcodes
                // that to a proper MP4 served from api.vidssave.com (and gives file sizes), while
                // RapidAPI would hand back a raw .m3u8 playlist. Route them to vidssave; everything
                // else to RapidAPI's instant direct links. Each falls back to the other on failure.
                $useVidssave = Str::contains($host, ['youtu', 'dailymotion', 'dai.ly']);
                try {
                    [$data, $resources] = $useVidssave
                        ? $this->resolveViaVidssave($request->url)
                        : $this->resolveViaRapidApi($request->url);
                    if (!$resources) {
                        throw new \RuntimeException('Provider returned no media resources.');
                    }
                } catch (\Throwable $primaryError) {
                    report($primaryError);
                    [$data, $resources] = $useVidssave
                        ? $this->resolveViaRapidApi($request->url)
                        : $this->resolveViaVidssave($request->url);
                }
            }

            $mediaTitle = $data['title'] ?? $match['name'].' media';
            $mapped = collect($resources)->filter(function ($resource) {
                return is_array($resource);
            })->reject(function ($resource) {
                // An HLS / adaptive (.m3u8) rendition is a playlist, not a downloadable file, and
                // this shared host has no ffmpeg to mux it into MP4. Drop it ONLY when there is no
                // vidssave prepare token to fall back on — vidssave transcodes its own HLS renditions
                // (e.g. Dailymotion) into a real MP4. A bare HLS link with no prepare path (e.g. a
                // Vimeo .m3u8) is dropped, so that link yields the honest "couldn't process" message.
                if (!empty($resource['resource_content'])) {
                    return false;
                }
                $url = strtolower((string) ($resource['download_url'] ?? $resource['downloadUrl'] ?? $resource['download'] ?? $resource['url'] ?? $resource['link'] ?? ''));
                $ext = strtolower((string) ($resource['original_format'] ?? $resource['format'] ?? $resource['ext'] ?? ''));
                return $ext === 'm3u8' || Str::contains($ext, 'mpegurl') || Str::contains($url, '.m3u8');
            })->map(function ($resource) use ($match, $mediaTitle) {
                $type = strtolower((string) ($resource['type'] ?? 'video'));
                $audio = Str::contains($type, ['audio', 'music', 'mp3']);
                $image = Str::contains($type, ['picture', 'image', 'photo']);
                $bytes = (int) ($resource['size'] ?? $resource['filesize'] ?? 0);
                $downloadUrl = $resource['download_url'] ?? $resource['downloadUrl'] ?? $resource['download'] ?? $resource['url'] ?? $resource['link'] ?? null;
                // Ignore a direct URL that is actually an HLS playlist (some providers mislabel a
                // .m3u8 as "MP4"): fall through to the prepare token, which yields a real MP4.
                if ($downloadUrl && Str::contains(strtolower((string) $downloadUrl), '.m3u8')) {
                    $downloadUrl = null;
                }
                $actualFormat = strtoupper((string) ($resource['original_format'] ?? $resource['format'] ?? $resource['ext'] ?? ($audio ? 'MP3' : 'MP4')));
                $actualFormat = preg_replace('/[^A-Z0-9]/', '', $actualFormat);
                // HLS-source renditions are delivered as a muxed MP4 via the prepare step, so label
                // them MP4 (not the raw "M3U8") — this also lets the de-dupe merge the MP4 twin.
                if (in_array($actualFormat, ['M3U8', 'HLS', 'MPEGURL'], true)) {
                    $actualFormat = $audio ? 'MP3' : 'MP4';
                }
                $quality = collect([
                    $resource['quality'] ?? null,
                    $resource['resolution'] ?? null,
                    $resource['label'] ?? null,
                ])->first(function ($value) {
                    return is_scalar($value) && trim((string) $value) !== '';
                }) ?: ($audio ? 'Audio' : 'Original quality');
                $prepareToken = null;
                $trackedDownloadUrl = null;
                $meta = [
                    'platform' => $match['name'],
                    'title' => $mediaTitle,
                    'format' => $audio ? 'MP3' : ($actualFormat ?: ($image ? 'JPG' : 'MP4')),
                    'quality' => $quality,
                ];
                if ($downloadUrl) {
                    $directToken = Str::random(40);
                    Cache::put('direct_download:'.$directToken, ['url' => $downloadUrl, 'meta' => $meta], now()->addMinutes(20));
                    $trackedDownloadUrl = route('download.file', $directToken);
                }
                if (!$downloadUrl && !empty($resource['resource_content'])) {
                    $prepareToken = Str::random(40);
                    Cache::put('vidssave_prepare:'.$prepareToken, ['resource' => $resource['resource_content'], 'meta' => $meta], now()->addMinutes(20));
                }
                return [
                    'type' => $audio ? 'Audio' : ($image ? 'Image' : 'Video'),
                    'quality' => $quality,
                    'format' => $audio ? 'MP3' : ($actualFormat ?: ($image ? 'JPG' : 'MP4')),
                    'size' => $bytes >= 1048576 ? number_format($bytes / 1048576, 2).' MB' : ($bytes >= 1024 ? number_format($bytes / 1024, 2).' KB' : ($bytes ? $bytes.' B' : 'Size varies')),
                    'download_url' => $trackedDownloadUrl,
                    'prepare_token' => $prepareToken,
                ];
            })->filter(fn ($format) => $format['quality'] && $format['format'])->values();

            // Collapse to one row per quality, preferring the widely-compatible container (MP4 for
            // video, MP3 for audio) over the WEBM/M4A alternatives providers also return for the same
            // resolution — so a quality is never listed twice. Videos are ordered high-to-low.
            $preferred = fn ($f) => in_array($f['format'], ['MP4', 'MP3'], true) ? 0 : 1;
            $resolutionKey = fn ($f) => (int) preg_replace('/\D/', '', (string) $f['quality']);
            $videos = $mapped->where('type', 'Video')->sortBy($preferred)
                ->unique(fn ($f) => strtolower(trim((string) $f['quality'])))
                ->sortByDesc($resolutionKey)->values();
            $audios = $mapped->where('type', 'Audio')->sortBy($preferred)
                ->unique(fn ($f) => strtolower(trim((string) $f['quality'])))->values();
            $images = $mapped->where('type', 'Image')->values();
            $formats = $videos->concat($audios)->concat($images)->all();

            if (!$formats) throw new \RuntimeException('No downloadable formats found.');
        } catch (\Throwable $exception) {
            report($exception);
            $providerError = 'The media provider could not process this link right now. Please try again.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['ok' => false, 'error' => $providerError], 422);
            }
            return back()->withInput()->withErrors(['url' => $providerError]);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'ok' => true,
                'title' => $mediaTitle,
                'thumbnail' => $data['thumbnail'] ?? null,
                'platform' => $match,
                'duration' => $this->formatDuration($data['duration'] ?? 0),
                'formats' => collect($formats)->map(function ($f) {
                    $f['prepare_url'] = !empty($f['prepare_token']) ? route('download.prepare', $f['prepare_token']) : null;
                    return $f;
                })->all(),
            ]);
        }

        $destination = $returnPage ? url('/'.$returnPage->slug) : route('home');

        return redirect()->to($destination)->withInput()->with('download_result', [
            'url' => $request->url,
            'platform' => $match,
            'formats' => $formats,
            'title' => $mediaTitle,
            'thumbnail' => $data['thumbnail'] ?? null,
            'duration' => $this->formatDuration($data['duration'] ?? 0),
        ]);
    }

    /**
     * Primary resolver: the vidssave Chrome-extension engine. Short timeout and no
     * retry so a dead/hanging backend fails fast and the RapidAPI fallback takes over.
     * Returns [$data, $resources].
     */
    private function resolveViaVidssave(string $url): array
    {
        $response = Http::asJson()->timeout(8)->post(config('services.vidssave.plugin_endpoint'), [
            'url' => '/media/parse',
            'data' => [
                'origin' => 'source',
                'link' => $url,
                // This legacy spelling is required by the Chrome extension provider.
                'plugin_token' => base64_encode('vidssave_brower_plugin_'.round(microtime(true) * 1000)),
            ],
            'token' => '',
        ]);

        $payload = $response->json();
        if (isset($payload['data']['data']) && is_array($payload['data']['data'])) {
            $payload = $payload['data'];
        }
        $data = is_array($payload) && isset($payload['data']) && is_array($payload['data']) ? $payload['data'] : $payload;
        $resources = [];
        foreach (['cache', 'source'] as $origin) {
            if (!empty($data[$origin]['resources']) && is_array($data[$origin]['resources'])) {
                $resources = array_merge($resources, $data[$origin]['resources']);
            }
        }
        if (!empty($data['resources']) && is_array($data['resources'])) {
            $resources = $data['resources'];
        }
        if (!$response->successful() || !$resources) {
            throw new \RuntimeException('Provider returned no media resources.');
        }

        return [is_array($data) ? $data : [], $resources];
    }

    /**
     * Fallback resolver: RapidAPI "social download all in one". Returns direct CDN
     * links for every rendition (so no separate prepare step is needed), normalised
     * into the same resource shape the formatter below understands. Returns [$data, $resources].
     */
    private function resolveViaRapidApi(string $url): array
    {
        $key = config('services.rapidapi.key');
        if (!$key) {
            throw new \RuntimeException('No media resolver available for this link.');
        }
        $host = config('services.rapidapi.host');
        $endpoint = rtrim((string) config('services.rapidapi.base_url'), '/').'/v1/social/autolink';

        $response = Http::asJson()->withHeaders([
            'x-rapidapi-key' => $key,
            'x-rapidapi-host' => $host,
        ])->timeout(30)->retry(1, 400)->post($endpoint, ['url' => $url]);

        $json = $response->json();
        if (!$response->successful() || !is_array($json) || empty($json['medias']) || !is_array($json['medias'])) {
            throw new \RuntimeException('Provider returned no media resources.');
        }

        $resources = [];
        foreach ($json['medias'] as $media) {
            if (!is_array($media)) {
                continue;
            }
            $link = $media['url'] ?? $media['download_url'] ?? null;
            if (!$link) {
                continue;
            }
            $height = (int) ($media['height'] ?? 0);
            $width = (int) ($media['width'] ?? 0);
            $label = trim((string) ($media['quality'] ?? ''));
            $label = $label !== '' ? ucwords(str_replace(['_', '-'], ' ', $label)) : '';
            $resolution = $height > 0 ? $height.'p' : ($width > 0 ? $width.'px' : '');
            $resources[] = [
                'type' => strtolower((string) ($media['type'] ?? 'video')),
                'url' => $link,
                'size' => (int) ($media['data_size'] ?? $media['size'] ?? $media['filesize'] ?? 0),
                'ext' => $media['extension'] ?? $media['ext'] ?? null,
                'quality' => $label !== '' ? $label : null,
                'resolution' => $resolution !== '' ? $resolution : null,
            ];
        }
        if (!$resources) {
            throw new \RuntimeException('Provider returned no media resources.');
        }

        $duration = (int) ($json['duration'] ?? 0);
        // This provider reports duration in milliseconds; normalise to seconds.
        if ($duration > 3600) {
            $duration = (int) round($duration / 1000);
        }

        return [[
            'title' => $json['title'] ?? null,
            'thumbnail' => $json['thumbnail'] ?? null,
            'duration' => $duration,
        ], $resources];
    }

    private function isSnapchatHost(string $host): bool
    {
        $host = strtolower($host);

        return $host === 'snapchat.com' || Str::endsWith($host, '.snapchat.com');
    }

    /**
     * Resolve a public Snapchat Spotlight link to its MP4 from the page's Open Graph tags.
     * Public Spotlight posts expose a direct video/mp4 URL on *.sc-cdn.net; private Snaps,
     * Stories and chats have no public rendition and raise an error here.
     */
    private function resolveSnapchat(string $url): array
    {
        $html = Http::withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0 Safari/537.36',
            'Accept' => 'text/html,application/xhtml+xml',
            'Accept-Language' => 'en-US,en;q=0.9',
        ])->timeout(25)->get($url)->body();

        $mp4 = $this->metaContent($html, 'og:video:secure_url') ?: $this->metaContent($html, 'og:video');
        $mp4 = $mp4 ? trim(html_entity_decode($mp4, ENT_QUOTES | ENT_HTML5)) : '';
        $mp4Host = strtolower((string) parse_url($mp4, PHP_URL_HOST));
        if (!$mp4 || parse_url($mp4, PHP_URL_SCHEME) !== 'https' || !Str::endsWith($mp4Host, 'sc-cdn.net')) {
            throw new \RuntimeException('No public Snapchat video found for this link.');
        }

        $width = (int) $this->metaContent($html, 'og:video:width');
        $height = (int) $this->metaContent($html, 'og:video:height');
        $quality = ($width && $height) ? $width.'x'.$height : 'Original quality';
        $title = $this->cleanSnapTitle(html_entity_decode((string) $this->metaContent($html, 'og:title'), ENT_QUOTES | ENT_HTML5));

        $size = 0;
        try {
            $head = Http::withHeaders(['User-Agent' => 'Mozilla/5.0'])->timeout(15)->head($mp4);
            $size = (int) $head->header('Content-Length');
        } catch (\Throwable $e) {
            // File size is optional; the result simply shows "Size varies".
        }

        return [
            'title' => $title !== '' ? $title : 'Snapchat Spotlight video',
            'thumbnail' => null,
            'duration' => 0,
            'resources' => [[
                'type' => 'video',
                'format' => 'mp4',
                'quality' => $quality,
                'size' => $size,
                'download_url' => $mp4,
            ]],
        ];
    }

    private function cleanSnapTitle(string $title): string
    {
        foreach (array_map('trim', explode('|', $title)) as $part) {
            if ($part === '' || preg_match('/likes,|comments|Posted |^Spotlight$|^Snapchat$/i', $part)) {
                continue;
            }
            if (Str::length($part) >= 4) {
                return Str::limit($part, 90, '');
            }
        }

        return 'Snapchat Spotlight video';
    }

    private function metaContent(string $html, string $property): ?string
    {
        $p = preg_quote($property, '/');
        if (preg_match('/<meta[^>]+property=["\']'.$p.'["\'][^>]*content=["\']([^"\']*)["\']/i', $html, $m)) {
            return $m[1];
        }
        if (preg_match('/<meta[^>]+content=["\']([^"\']*)["\'][^>]*property=["\']'.$p.'["\']/i', $html, $m)) {
            return $m[1];
        }

        return null;
    }

    private function formatDuration($seconds)
    {
        $seconds = (int) $seconds;
        return $seconds > 0 ? sprintf('%02d:%02d', floor($seconds / 60), $seconds % 60) : null;
    }
}
