<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * New universal "download video" tool page (2026-12-07), targeting the generic
 * "download video" / "video downloader" / "online video downloader" cluster
 * (GSC: "download video" 33.1K volume, ranking pos ~21 off the homepage alone
 * with no dedicated page). This is the catch-all money page that links out to
 * every platform tool. Rendered by the landing-page view (tool box + content +
 * auto FAQ/Breadcrumb schema from faq_items). Idempotent updateOrInsert on slug.
 */
class AddDownloadVideoLandingPage extends Migration
{
    public function up()
    {
        $now = now();

        $content = <<<'HTML'
<p>A video downloader does one simple job: it takes the public link of a video and saves the file to your device. <strong>Save-Froms</strong> does exactly that in your browser — paste a link, see every format the source offers with its size, and pick one. There is nothing to install, no extension to add and no account to create, on Android, iPhone, Windows or Mac.</p>

<h2>Which platforms can you download from?</h2>
<p>Save-Froms reads public links from every major platform. Each one has a dedicated page tuned to its link format, but they all start the same way — paste the link above.</p>
<table>
<thead><tr><th>Platform</th><th>What you can save</th><th>Dedicated page</th></tr></thead>
<tbody>
<tr><td>YouTube</td><td>Videos (MP4), Shorts, audio (MP3)</td><td><a href="/youtube-downloader">YouTube downloader</a> · <a href="/youtube-to-mp4">to MP4</a> · <a href="/youtube-mp3-downloader">to MP3</a></td></tr>
<tr><td>Instagram</td><td>Reels, feed videos, photos, public Stories</td><td><a href="/instagram-downloader">Instagram downloader</a> · <a href="/instagram-reels-downloader">Reels</a></td></tr>
<tr><td>TikTok</td><td>Videos (MP4) and audio (MP3)</td><td><a href="/tiktok-downloader">TikTok downloader</a> · <a href="/tiktok-mp3-downloader">to MP3</a></td></tr>
<tr><td>Facebook</td><td>Videos, Watch clips, Reels</td><td><a href="/facebook-downloader">Facebook downloader</a></td></tr>
<tr><td>X (Twitter)</td><td>Videos from public posts</td><td><a href="/twitter-downloader">X / Twitter downloader</a></td></tr>
<tr><td>Vimeo &amp; Dailymotion</td><td>Public videos in MP4</td><td><a href="/vimeo-downloader">Vimeo</a> · <a href="/dailymotion-downloader">Dailymotion</a></td></tr>
<tr><td>Others</td><td>Twitch clips, Threads, Snapchat Spotlight</td><td><a href="/supported-sites">All supported sites</a></td></tr>
</tbody>
</table>

<h2>How to download a video</h2>
<ol class="tool-steps">
<li><strong>Copy the link</strong><span>Use the Share or Copy Link button on the video, or copy the URL from your browser's address bar.</span></li>
<li><strong>Paste it above</strong><span>Drop the link into the box and press Get Download Options.</span></li>
<li><strong>Pick a format</strong><span>Choose an MP4 resolution or the MP3 audio — each row shows the file size.</span></li>
<li><strong>Save</strong><span>On Android and desktop it lands in Downloads; on iPhone in Files → Downloads.</span></li>
</ol>

<h2>Video (MP4) or audio (MP3)?</h2>
<p>From the same link you can usually save either the full video or just its sound:</p>
<ul>
<li><strong>MP4</strong> — the video with picture and sound, to rewatch or re-share. It plays on every phone, computer and TV.</li>
<li><strong>MP3</strong> — just the audio, handy for music, a podcast or a clip's sound. You do not have to choose in advance; both options are listed when they exist.</li>
</ul>

<h2>Why a browser downloader?</h2>
<p>An online video downloader has one big advantage over installed apps: there is nothing to install, nothing to update, and the same page works on every device. You also see exactly what you are getting — the real format, resolution and file size — before you download, so there are no surprise files. And because it never asks for a login, there is no account to put at risk.</p>

<h2>What you can and cannot download</h2>
<p>Save-Froms reads <strong>public</strong> links only. If a logged-out visitor can open and play the video in a normal browser tab, it can be saved. Private videos, friends-only posts, and anything behind a login or password have no public file, so no external tool can reach them — and Save-Froms does not try. Download your own uploads, public-domain material, or content whose owner allows it, and respect copyright where you live.</p>

<div class="note"><strong>Tip:</strong> copy the link of the <em>video itself</em>, from the Share menu or the address bar. A profile, channel, playlist, feed or search link holds many videos and will not return a single file.</div>
HTML;

        $faq = [
            ['question' => 'Is this video downloader free?', 'answer' => 'Yes. Save-Froms is free, runs in your browser, and has no sign-up, app or extension. There is no limit on how many public videos you save.'],
            ['question' => 'Do I need to install an app?', 'answer' => 'No. It is a web page, so it works the same on Android, iPhone, Windows and Mac with nothing to install.'],
            ['question' => 'Can I download a video as MP3 audio?', 'answer' => 'Often, yes. Many links expose an audio track you can save as MP3. Paste the link and choose the MP3 option when it appears.'],
            ['question' => 'Which websites does it support?', 'answer' => 'Public links from YouTube, Instagram, TikTok, Facebook, X (Twitter), Vimeo, Dailymotion, Twitch, Threads and Snapchat Spotlight. See the supported sites page for the full list.'],
            ['question' => 'Can I download private videos?', 'answer' => 'No. Private or login-only videos have no public link, so no external tool can reach them. Only public videos can be saved.'],
            ['question' => 'What quality will I get?', 'answer' => 'Whatever the uploader published — the result lists the available resolutions, each with its file size. No tool can add a resolution that was never uploaded.'],
        ];

        DB::table('landing_pages')->updateOrInsert(
            ['slug' => 'download-video'],
            [
                'title' => 'Video Downloader',
                'eyebrow' => 'Universal Downloader',
                'heading' => 'Download Video from [Any Public Link]',
                'intro' => 'Paste a public video link and save it as MP4 or MP3 — free, in your browser, with no app, no extension and no sign-up. One tool for YouTube, Instagram, TikTok, Facebook and more.',
                'content' => $content,
                'meta_title' => 'Download Video Online — Free Video Downloader | Save-Froms',
                'meta_description' => 'Free online video downloader: paste a public link and save video as MP4 or MP3 in your browser — no app, no login. Works with YouTube, Instagram, TikTok and more.',
                'faq_items' => json_encode($faq, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                'is_active' => true,
                'sort_order' => 5,
                'updated_at' => $now,
                'created_at' => $now,
            ]
        );
    }

    public function down()
    {
        DB::table('landing_pages')->where('slug', 'download-video')->delete();
    }
}
