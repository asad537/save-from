<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Carry the parts of the merged posts that the YouTube and Instagram tool
 * pages did not already cover (2026-11-24).
 *
 * The tool pages were compared heading by heading with the posts folded
 * into them (see 2026_11_24_000004). Most of each post repeated the page;
 * only the sections below were new. The 4K numbers are from a real run on
 * the live downloader on 24 Nov 2026 (Big Buck Bunny, 10:35, Creative
 * Commons): 1080p MP4 245.69 MB, 1440p WEBM 451.43 MB, 2160p WEBM
 * 1,299.16 MB.
 *
 * Each block carries a data-merged marker so re-running adds nothing twice.
 */
class FoldMergedPostSectionsIntoToolPages extends Migration
{
    public function up()
    {
        $now = now();
        foreach ($this->blocks() as $block) {
            [$table, $column, $slug, $marker, $html] = $block;
            $row = DB::table($table)->where('slug', $slug)->first();
            if ($row && strpos($row->$column, 'data-merged="'.$marker.'"') === false) {
                DB::table($table)->where('id', $row->id)->update([$column => rtrim($row->$column)."\n".$html, 'updated_at' => $now]);
            }
        }
    }

    private function blocks()
    {
        return [
            ['supported_sites', 'description', 'youtube-downloader', 'yt-desktop', <<<'HTML'
<h2 data-merged="yt-desktop">Where the file goes on Windows and Mac</h2>
<p>On a laptop or desktop the steps are the same as on a phone, and nothing needs installing. On <strong>Windows</strong> the file lands in <code>C:\Users\YourName\Downloads</code> and shows in the browser's downloads list next to the address bar. On a <strong>Mac</strong> it goes to the Downloads folder in Finder and appears in the Dock's Downloads stack. To choose the folder every time, switch on "Ask where to save each file" in the browser's download settings.</p>
<p>A larger screen is where the higher rows pay off: 1080p is worth the size on a laptop or TV, while 720p still looks the same on a phone.</p>
<h2>A ten-second safety check for any free download site</h2>
<ul>
<li>The address starts with https and the site has a readable privacy page.</li>
<li>It asks for a video link and nothing else: no email, no login, no install.</li>
<li>Each quality has one Download button, with the format and size shown.</li>
<li>The saved file ends in .mp4, .webm or .mp3, never .exe, .apk or .zip.</li>
<li>If a tab opened that you did not click, close it and leave.</li>
</ul>
<h2>YouTube Premium offline and a downloaded file are different things</h2>
<p>The download button in YouTube Premium keeps a video inside the YouTube app, encrypted and for a limited time, and it plays only there. A downloaded MP4 is an ordinary file you can move, edit and keep. Premium is the official route for watching offline; a public-link download is for your own uploads and material you are allowed to keep as a file.</p>
HTML],
            ['landing_pages', 'content', 'youtube-to-mp4', 'yt-4k', <<<'HTML'
<h2 data-merged="yt-4k">4K, HDR and 60 fps: what you actually get</h2>
<p>YouTube encodes everything above 1080p in VP9 or AV1, so the 1440p and 2160p rows arrive as WEBM, not MP4. A real run on 24 November 2026 with a public 4K upload (Big Buck Bunny, 10 minutes 35 seconds, Creative Commons) returned these rows:</p>
<table><thead><tr><th>Row</th><th>Container</th><th>File size</th></tr></thead><tbody>
<tr><td>720p</td><td>MP4</td><td>143.55 MB</td></tr>
<tr><td>1080p</td><td>MP4</td><td>245.69 MB</td></tr>
<tr><td>1440p</td><td>WEBM</td><td>451.43 MB</td></tr>
<tr><td>2160p (4K)</td><td>WEBM</td><td>1,299.16 MB</td></tr>
</tbody></table>
<p>The 4K file is more than five times the 1080p one. WEBM plays in Chrome, Firefox, Edge, VLC and most recent televisions; older players, some phone galleries and many video editors expect H.264 MP4, which YouTube does not provide at 4K. If you need MP4, 1080p is the highest row.</p>
<p><strong>Check that the video really is 4K.</strong> Open it on YouTube, click the settings cog and look at the Quality menu. If the list stops at 1080p, no tool can return more.</p>
<p><strong>HDR and 60 fps.</strong> Some uploads have extra rows marked HDR or 60. An HDR file looks washed out on a screen without HDR support, so the standard row is the safer choice for a normal monitor or phone. A 60 fps row is worth its size for gameplay and sport and makes little difference to a talking-head video.</p>
HTML],
            ['landing_pages', 'content', 'youtube-shorts-downloader', 'shorts-sound', <<<'HTML'
<h2 data-merged="shorts-sound">Which row keeps the sound</h2>
<table><thead><tr><th>Row</th><th>What you get</th><th>Use it for</th></tr></thead><tbody>
<tr><td>MP4 up to 1080p</td><td>Video with sound, plays everywhere</td><td>The normal choice</td></tr>
<tr><td>WEBM 1440p or 4K, if shown</td><td>Higher resolution, often stored as video only</td><td>Only when you need the extra pixels</td></tr>
<tr><td>MP3</td><td>The sound alone</td><td>Saving the music or the voice</td></tr>
</tbody></table>
<p>For a Short, the MP4 rows up to 1080p are the safe pick. The highest WEBM rows are often a separate video-only stream, which is why a 4K download can turn out silent. If that happens, the <a href="/blog/downloaded-video-no-sound-silent-mp4-fix-guide">no-sound fix guide</a> explains how to get the audio back.</p>
HTML],
            ['supported_sites', 'description', 'instagram-downloader', 'ig-desktop', <<<'HTML'
<h2 data-merged="ig-desktop">On a computer: saving several items in a row</h2>
<p>On instagram.com in a desktop browser, every post, Reel and Story shows its full link in the address bar, so there is no share sheet to go through. Open the item, copy the address, paste it into the box above and press the button; repeat for the next one while the first file arrives. Files land in the Downloads folder on Windows and Mac, and the browser never asks for an Instagram login.</p>
<p>Each link type has its own page with the details: <a href="/instagram-reels-downloader">Reels</a>, <a href="/instagram-stories-downloader">Stories</a> and <a href="/instagram-photo-downloader">photos</a>.</p>
HTML],
            ['landing_pages', 'content', 'instagram-reels-downloader', 'reels-desktop', <<<'HTML'
<h2 data-merged="reels-desktop">Where a Reel is saved on Windows and Mac</h2>
<p>On <strong>Windows</strong> the MP4 lands in <code>C:\Users\you\Downloads</code>, or wherever your browser is set to save, and opens in the built-in video player or VLC. On a <strong>Mac</strong> it goes to the Downloads folder and opens in QuickTime or VLC. A desktop browser is also the easiest place to copy the link: the Reel's address is in the address bar. To get the file onto a phone afterwards, send it across, or simply run the same steps in the phone's browser.</p>
HTML],
            ['landing_pages', 'content', 'instagram-photo-downloader', 'ig-dp', <<<'HTML'
<h2 data-merged="ig-dp">Profile pictures (DP): the honest limits</h2>
<p>Many people look for an "Instagram DP download" or a full-size profile picture. Instagram shows avatars small and cropped, and there is no official full-resolution profile-picture download. The largest version that exists is whatever the account uploaded, which for older avatars is not large. This page works on post links (<code>/p/</code>), not on the round avatar. If the same image was also posted to the feed, use that post's link for a clean copy.</p>
<p>Be wary of sites that promise a "4K profile picture". They cannot create resolution that was never there, and the ones that demand an Instagram login are a password-phishing risk.</p>
HTML],
        ];
    }

    public function down()
    {
        foreach ($this->blocks() as $block) {
            [$table, $column, $slug, , $html] = $block;
            $row = DB::table($table)->where('slug', $slug)->first();
            if ($row) {
                DB::table($table)->where('id', $row->id)->update([$column => str_replace("\n".$html, '', $row->$column)]);
            }
        }
    }
}
