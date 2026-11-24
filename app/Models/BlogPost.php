<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    protected $fillable = [
        'title', 'slug', 'excerpt', 'content', 'featured_image',
        'meta_title', 'meta_description', 'language', 'status', 'published_at',
    ];

    protected $dates = ['published_at'];

    /**
     * Posts folded into another page on 2026-11-24. None was indexed or had
     * an impression in three months, and each repeated a question that a
     * tool page or an indexed guide already answers. A value starting with
     * "/" is a site path; anything else is the slug of another post.
     */
    const MERGED_INTO = [
        'twitch-clips-vods-live-streams-public-link-guide' => '/twitch-downloader',
        'save-video-public-x-post-correct-url' => '/twitter-downloader',
        'download-public-youtube-video-formats-quality-link-tips' => '/youtube-downloader',
        'tiktok-mp4-vs-mp3-download-format-guide' => '/tiktok-mp4-downloader',
        'download-youtube-shorts-on-mobile' => '/youtube-shorts-downloader',
        'youtube-shorts-download-mp4-with-sound-guide' => '/youtube-shorts-downloader',
        'savefrom-mp4-vs-mp3-quality-size-guide' => '/savefrom-alternative',
        'savefrom-video-downloader-mobile-android-iphone' => '/savefrom-alternative',
        'savefrom-search-public-link-guide' => '/savefrom-alternative',
        'ssyoutube-ss-before-youtube-download-guide' => 'ss-youtube-public-video-link-guide',
        'save-from-ig-public-reels-posts-guide' => '/instagram-downloader',
        'dl-instagram-videos-photos-reels-stories-link-cheat-sheet' => '/instagram-downloader',
        'instagram-to-mp4-public-reels-video-quality-guide' => '/instagram-reels-downloader',
        'instagram-reels-video-download-pc-laptop-computer-guide' => '/instagram-reels-downloader',
        'instagram-photo-download-full-size-hd-public-posts-guide' => '/instagram-photo-downloader',
        'youtube-video-converter-vs-mp4-downloader-format-guide' => '/youtube-to-mp4',
        'youtube-4k-video-download-mp4-2160p-quality-guide' => '/youtube-to-mp4',
        'free-youtube-download-no-install-no-signup-guide' => '/youtube-downloader',
        'download-youtube-videos-on-laptop-pc-public-link-guide' => '/youtube-downloader',
        'youtube-downloader-app-vs-browser-android-guide' => 'download-video-yt-mobile-guide',
        'dailymotion-to-mp4-daily-links-quality-expiring-files-guide' => '/dailymotion-downloader',
        'mp4-downloader-save-any-public-video-as-mp4-guide' => '/how-to-download-videos',
        'download-video-from-url-link-which-links-work-guide' => '/how-to-download-videos',
        'threads-video-downloader-public-post-mp4-guide' => '/threads-downloader',
        'facebook-reels-video-download-fix-links-guide' => '/facebook-reels-downloader',
        'facebook-video-download-hd-1080p-sd-guide' => '/facebook-downloader',
        'fb-watch-facebook-watch-video-download-guide' => '/facebook-downloader',
        'tiktok-sound-music-download-mp3-public-link-guide' => '/tiktok-mp3-downloader',
        'save-downloaded-video-to-camera-roll-gallery-fix-guide' => 'where-do-downloaded-videos-go-iphone-android-find-guide',
    ];

    /**
     * Site path a merged post now lives at.
     */
    public static function mergedPath($slug)
    {
        $target = self::MERGED_INTO[$slug] ?? null;
        if ($target === null) {
            return null;
        }

        return strpos($target, '/') === 0 ? $target : '/blog/'.$target;
    }

    public function scopePublished(Builder $query)
    {
        return $query->where('status', 'published')
            ->where(function (Builder $query) {
                $query->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }
}
