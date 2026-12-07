<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SupportedSite extends Model
{
    protected $fillable = [
        'name', 'slug', 'domains', 'logo_url', 'description', 'heading',
        'meta_title', 'meta_description', 'is_active', 'sort_order',
    ];

    protected $casts = ['is_active' => 'boolean', 'sort_order' => 'integer'];

    /**
     * Default H1 per platform. Square brackets mark the highlighted part.
     */
    const DEFAULT_HEADINGS = [
        'youtube-downloader' => '[YouTube] Video Downloader',
        'instagram-downloader' => '[Instagram] Video Downloader',
        'tiktok-downloader' => '[TikTok] Video Downloader',
        'facebook-downloader' => '[Facebook] Video Downloader',
        'twitter-downloader' => '[Twitter / X] Video Downloader',
        'vimeo-downloader' => '[Vimeo] Video Downloader',
        'dailymotion-downloader' => '[Dailymotion] Video Downloader',
        'twitch-downloader' => '[Twitch] Clip Downloader',
        'pinterest-downloader' => '[Pinterest] Video Downloader',
        'threads-downloader' => '[Threads] Video Downloader',
        'snapchat-downloader' => '[Snapchat] Spotlight Downloader',
        'linkedin-downloader' => '[LinkedIn] Video Downloader',
    ];

    /**
     * Specialist landing pages that belong under each platform hub.
     */
    const CHILD_PAGES = [
        'youtube-downloader' => ['youtube-shorts-downloader', 'youtube-to-mp4', 'youtube-mp3-downloader'],
        'instagram-downloader' => ['instagram-reels-downloader', 'instagram-stories-downloader', 'instagram-photo-downloader'],
        'tiktok-downloader' => ['tiktok-mp4-downloader', 'tiktok-hd-downloader', 'tiktok-mp3-downloader'],
        'facebook-downloader' => ['facebook-reels-downloader'],
    ];

    /**
     * Slug tokens that identify blog posts about each platform.
     */
    const POST_KEYWORDS = [
        'youtube-downloader' => ['youtube'],
        'instagram-downloader' => ['instagram'],
        'tiktok-downloader' => ['tiktok'],
        'facebook-downloader' => ['facebook'],
        'twitter-downloader' => ['x', 'twitter'],
        'vimeo-downloader' => ['vimeo'],
        'dailymotion-downloader' => ['dailymotion'],
        'twitch-downloader' => ['twitch'],
        'pinterest-downloader' => ['pinterest'],
        'threads-downloader' => ['threads'],
        'snapchat-downloader' => ['snapchat', 'spotlight'],
        'linkedin-downloader' => ['linkedin'],
    ];

    /**
     * One-line description per platform for the supported-sites hub cards (distinct from each page's own meta description).
     */
    const HUB_BLURBS = [
        'youtube-downloader' => 'Watch, youtu.be and Shorts links. Several MP4/WEBM resolutions plus MP3; higher qualities are assembled on demand.',
        'instagram-downloader' => 'Public Reels and video posts. Parent page for the Reels and Stories tools; explains public vs private and expiring URLs.',
        'tiktok-downloader' => 'Full and vm/vt short links. MP4 video and MP3 sound when returned; honest about watermark versions.',
        'facebook-downloader' => 'Videos, Watch, Reels and fb.watch share links. SD and HD renditions; audience setting decides what works.',
        'twitter-downloader' => 'x.com and legacy twitter.com status links. Multiple MP4 bitrates; GIFs arrive as short MP4 files.',
        'vimeo-downloader' => 'Public and unlisted vimeo.com links. Explains every Vimeo privacy level and the creator download button.',
        'dailymotion-downloader' => 'dailymotion.com/video and dai.ly links. SD to 1080p when uploaded; regional and age limits respected.',
        'twitch-downloader' => 'clips.twitch.tv and channel clip links, plus public VODs before they expire. Live streams excluded.',
        'pinterest-downloader' => 'Video Pins from pinterest.com/pin and pin.it links. 720p MP4 plus the cover image; image Pins return the picture only.',
        'threads-downloader' => 'Public threads.net and threads.com post links. One 720p MP4 per video; replies and quotes need their own post link.',
        'snapchat-downloader' => 'Public Spotlight links from snapchat.com. One MP4 per Spotlight video; private Snaps, Stories and chats are not public and are not supported.',
        'linkedin-downloader' => 'Public linkedin.com/posts and feed update links. Several MP4 resolutions from LinkedIn\'s CDN; private and connections-only posts are not supported.',
    ];

    /**
     * What each platform integration can usually return. Used by the supported-sites hub.
     */
    const CAPABILITIES = [
        'youtube-downloader' => ['video' => 'MP4 / WEBM', 'audio' => 'MP3', 'short' => 'Shorts', 'links' => 'watch, youtu.be, shorts'],
        'instagram-downloader' => ['video' => 'MP4', 'audio' => '—', 'short' => 'Reels', 'links' => '/reel/ and /p/ post links'],
        'tiktok-downloader' => ['video' => 'MP4', 'audio' => 'MP3', 'short' => 'All clips', 'links' => '/video/ and vm/vt short links'],
        'facebook-downloader' => ['video' => 'MP4', 'audio' => '—', 'short' => 'Reels', 'links' => 'videos, watch, reel, share'],
        'twitter-downloader' => ['video' => 'MP4', 'audio' => '—', 'short' => '—', 'links' => 'x.com and twitter.com status'],
        'vimeo-downloader' => ['video' => 'MP4', 'audio' => '—', 'short' => '—', 'links' => 'vimeo.com/ID'],
        'dailymotion-downloader' => ['video' => 'MP4', 'audio' => '—', 'short' => '—', 'links' => 'dailymotion.com/video, dai.ly'],
        'twitch-downloader' => ['video' => 'MP4 clips / VODs', 'audio' => '—', 'short' => 'Clips', 'links' => 'clips.twitch.tv, twitch.tv/videos'],
        'pinterest-downloader' => ['video' => 'MP4', 'audio' => '—', 'short' => '—', 'links' => 'pinterest.com/pin, pin.it'],
        'threads-downloader' => ['video' => 'MP4', 'audio' => '—', 'short' => '—', 'links' => 'threads.net/@user/post, threads.com'],
        'snapchat-downloader' => ['video' => 'MP4', 'audio' => '—', 'short' => 'Spotlight', 'links' => 'snapchat.com spotlight links'],
        'linkedin-downloader' => ['video' => 'MP4', 'audio' => '—', 'short' => '—', 'links' => 'linkedin.com/posts, /feed/update'],
    ];

    public function scopeActive(Builder $query)
    {
        return $query->where('is_active', true);
    }

    public function domainList()
    {
        return collect(explode(',', (string) $this->domains))
            ->map(function ($domain) { return strtolower(trim($domain)); })
            ->filter()
            ->values();
    }

    /**
     * H1 text with [brackets] marking the highlighted phrase.
     */
    public function headline()
    {
        if (!empty($this->heading)) {
            return $this->heading;
        }

        return self::DEFAULT_HEADINGS[$this->slug] ?? '['.$this->name.'] Video Downloader';
    }

    /**
     * Headline rendered as safe HTML with <em> around the bracketed phrase.
     */
    public function headlineHtml()
    {
        return preg_replace('/\[(.*?)\]/', '<em>$1</em>', e($this->headline()));
    }

    /**
     * Plain headline without bracket markers, for schema and link text.
     */
    public function headlineText()
    {
        return str_replace(['[', ']'], '', $this->headline());
    }

    public function hubBlurb()
    {
        return self::HUB_BLURBS[$this->slug] ?? ($this->meta_description ?: 'Download public '.$this->name.' media in the formats returned for your link.');
    }

    public function capabilities()
    {
        return self::CAPABILITIES[$this->slug] ?? ['video' => 'Source-dependent', 'audio' => '—', 'short' => '—', 'links' => 'Public media links'];
    }

    public function childPages()
    {
        $slugs = self::CHILD_PAGES[$this->slug] ?? [];
        if (!$slugs) {
            return collect();
        }

        return LandingPage::active()->whereIn('slug', $slugs)->orderBy('sort_order')->get();
    }

    public function relatedPosts($limit = 4)
    {
        $keywords = self::POST_KEYWORDS[$this->slug] ?? [Str::slug($this->name)];

        return BlogPost::published()->latest('published_at')->latest('id')->get(['id', 'title', 'slug', 'excerpt', 'published_at'])
            ->filter(function ($post) use ($keywords) {
                $tokens = explode('-', $post->slug);
                foreach ($keywords as $keyword) {
                    if (in_array($keyword, $tokens, true)) {
                        return true;
                    }
                }
                return false;
            })->take($limit)->values();
    }

    /**
     * Parse the FAQ accordion (.sf-faq details) out of the description
     * HTML so the platform page can emit FAQPage structured data.
     * Returns [['q' => question, 'a' => answer], ...] with tags stripped.
     */
    public function faqItems()
    {
        $html = (string) $this->description;
        if (!Str::contains($html, 'sf-faq') || !preg_match('/<div class="sf-faq">(.*?)<\/div>/s', $html, $block)) {
            return [];
        }

        preg_match_all('/<details>\s*<summary>(.*?)<\/summary>\s*<p>(.*?)<\/p>/s', $block[1], $matches, PREG_SET_ORDER);
        $items = [];
        foreach ($matches as $pair) {
            $q = trim(html_entity_decode(strip_tags($pair[1]), ENT_QUOTES, 'UTF-8'));
            $a = trim(html_entity_decode(strip_tags($pair[2]), ENT_QUOTES, 'UTF-8'));
            if ($q !== '' && $a !== '') {
                $items[] = ['q' => $q, 'a' => $a];
            }
        }

        return $items;
    }

    public function brandIcon()
    {
        $icons = [
            'youtube-downloader' => 'bi-youtube',
            'instagram-downloader' => 'bi-instagram',
            'tiktok-downloader' => 'bi-tiktok',
            'facebook-downloader' => 'bi-facebook',
            'twitter-downloader' => 'bi-twitter-x',
            'vimeo-downloader' => 'bi-vimeo',
            'dailymotion-downloader' => 'bi-play-circle-fill',
            'twitch-downloader' => 'bi-twitch',
            'pinterest-downloader' => 'bi-pinterest',
            'threads-downloader' => 'bi-threads',
            'snapchat-downloader' => 'bi-snapchat',
            'linkedin-downloader' => 'bi-linkedin',
        ];

        return isset($icons[$this->slug]) ? $icons[$this->slug] : null;
    }

    public function brandColor()
    {
        $colors = [
            'youtube-downloader' => '#ff0000',
            'instagram-downloader' => '#e4405f',
            'tiktok-downloader' => '#111111',
            'facebook-downloader' => '#0866ff',
            'twitter-downloader' => '#111111',
            'vimeo-downloader' => '#1ab7ea',
            'dailymotion-downloader' => '#0b73e0',
            'twitch-downloader' => '#9146ff',
            'pinterest-downloader' => '#bd081c',
            'threads-downloader' => '#111111',
            'snapchat-downloader' => '#111111',
            'linkedin-downloader' => '#0a66c2',
        ];

        return isset($colors[$this->slug]) ? $colors[$this->slug] : '#2166f3';
    }
}
