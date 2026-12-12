<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Lead every platform page's H1 and <title> with "Free" (2026-12-09).
 *
 * Keyword research shows "free" is a real per-platform modifier people search
 * ("free facebook video downloader", "download linkedin video for free"),
 * whereas the stacked phrase "free online <platform> video downloader" has no
 * demand. So we prepend a natural "Free" to each platform's heading and
 * meta_title — not a stuffed phrase — keeping titles under ~60 characters.
 */
return new class extends Migration
{
    /** slug => [new heading (H1), new meta_title] */
    private function newValues(): array
    {
        return [
            'youtube-downloader'     => ['Free [YouTube] Video Downloader',     'Free YouTube Video Downloader – MP4, WEBM & MP3 | Save-Froms'],
            'instagram-downloader'   => ['Free [Instagram] Video Downloader',   'Free Instagram Video Downloader – Reels & Posts | Save-Froms'],
            'tiktok-downloader'      => ['Free [TikTok] Video Downloader',      'Free TikTok Video Downloader – No Watermark MP4 | Save-Froms'],
            'facebook-downloader'    => ['Free [Facebook] Video Downloader',    'Free Facebook Video Downloader – Save as MP4 | Save-Froms'],
            'twitter-downloader'     => ['Free [Twitter / X] Video Downloader', 'Free Twitter / X Video Downloader – Save as MP4 | Save-Froms'],
            'vimeo-downloader'       => ['Free [Vimeo] Video Downloader',       'Free Vimeo Video Downloader – Save as MP4 | Save-Froms'],
            'dailymotion-downloader' => ['Free [Dailymotion] Video Downloader', 'Free Dailymotion Video Downloader – MP4 | Save-Froms'],
            'twitch-downloader'      => ['Free [Twitch] Clip Downloader',       'Free Twitch Clip Downloader – Clips & VODs | Save-Froms'],
            'pinterest-downloader'   => ['Free [Pinterest] Video Downloader',   'Free Pinterest Video Downloader – Save as MP4 | Save-Froms'],
            'threads-downloader'     => ['Free [Threads] Video Downloader',     'Free Threads Video Downloader – Save as MP4 | Save-Froms'],
            'snapchat-downloader'    => ['Free [Snapchat] Spotlight Downloader','Free Snapchat Spotlight Downloader – MP4 | Save-Froms'],
            'linkedin-downloader'    => ['Free [LinkedIn] Video Downloader',    'Free LinkedIn Video Downloader – Save Public MP4 | Save-Froms'],
        ];
    }

    /** slug => [original heading, original meta_title] — for rollback */
    private function originalValues(): array
    {
        return [
            'youtube-downloader'     => ['[YouTube] Video Downloader',     'YouTube Video Downloader – Free MP4, WEBM & MP3 | Save-Froms'],
            'instagram-downloader'   => ['[Instagram] Video Downloader',   'Instagram Video Downloader – Reels & Posts | Save-Froms'],
            'tiktok-downloader'      => ['[TikTok] Video Downloader',      'TikTok Video Downloader Without Watermark | Save-Froms'],
            'facebook-downloader'    => ['[Facebook] Video Downloader',    'Facebook Video Downloader – Save Public Videos as MP4'],
            'twitter-downloader'     => ['[Twitter / X] Video Downloader', 'Twitter / X Video Downloader – Save Videos as MP4 | Save-Froms'],
            'vimeo-downloader'       => ['[Vimeo] Video Downloader',       'Vimeo Video Downloader – Save Vimeo Videos as MP4 | Save-Froms'],
            'dailymotion-downloader' => ['[Dailymotion] Video Downloader', 'Dailymotion Video Downloader – Save Videos as MP4 | Save-Froms'],
            'twitch-downloader'      => ['[Twitch] Clip Downloader',       'Twitch Clip Downloader – Clips & Public VODs | Save-Froms'],
            'pinterest-downloader'   => ['[Pinterest] Video Downloader',   'Pinterest Video Downloader – Save Pins as MP4 | Save-Froms'],
            'threads-downloader'     => ['[Threads] Video Downloader',     'Threads Video Downloader – Save Videos as MP4 | Save-Froms'],
            'snapchat-downloader'    => ['[Snapchat] Spotlight Downloader','Snapchat Spotlight Downloader – Save Videos as MP4'],
            'linkedin-downloader'    => ['[LinkedIn] Video Downloader',    'LinkedIn Video Downloader – Save Public LinkedIn Videos as MP4 | Save-Froms'],
        ];
    }

    public function up(): void
    {
        foreach ($this->newValues() as $slug => [$heading, $metaTitle]) {
            DB::table('supported_sites')->where('slug', $slug)->update([
                'heading' => $heading,
                'meta_title' => $metaTitle,
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        foreach ($this->originalValues() as $slug => [$heading, $metaTitle]) {
            DB::table('supported_sites')->where('slug', $slug)->update([
                'heading' => $heading,
                'meta_title' => $metaTitle,
                'updated_at' => now(),
            ]);
        }
    }
};
