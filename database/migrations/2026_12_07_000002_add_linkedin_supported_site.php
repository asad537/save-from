<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Adds LinkedIn as a supported site (2026-12-07). Public LinkedIn video posts are
 * resolved through the RapidAPI fallback provider, which returns direct MP4
 * renditions from LinkedIn's CDN (dms.licdn.com); the /download-file proxy streams
 * them (licdn.com was added to its host allowlist). Private and connections-only
 * posts have no public rendition and are not supported.
 */
return new class extends Migration
{
    public function up(): void
    {
        $description = <<<'HTML'
<h2>Download public LinkedIn videos</h2>
<p>Save-Froms saves videos from <strong>public LinkedIn posts</strong>. Open the post, copy its link, paste it above, and download the MP4 — in your browser, with no app, no extension and no LinkedIn login. Several resolutions are offered when LinkedIn published them.</p>
<div class="sf-facts">
<div><strong>Works with</strong><span>Public post and feed links from linkedin.com</span></div>
<div><strong>Format</strong><span>MP4 video, up to 720p when available</span></div>
<div><strong>Needs</strong><span>No account, no app, no extension</span></div>
<div><strong>Not supported</strong><span>Private, connections-only and login-walled posts</span></div>
</div>
<h2>How to download a LinkedIn video</h2>
<ol class="sf-steps">
<li><strong>Open the post</strong><span>Find the LinkedIn post with the video, on the web or in the LinkedIn app.</span></li>
<li><strong>Copy the link</strong><span>Click the three-dot menu on the post and choose Copy link to post. In the app, use Share &rarr; Copy link.</span></li>
<li><strong>Paste it above</strong><span>Put the link in the box at the top of this page and press Get Download Options.</span></li>
<li><strong>Save the MP4</strong><span>Pick a quality and press Download. The file lands in Downloads on Android and desktop, or in Files on iPhone.</span></li>
</ol>
<div class="sf-notice"><strong>Public posts only.</strong> A video you can open while logged out of LinkedIn has a public rendition that can be saved. Posts set to connections-only, or anything behind the login wall, are private — no external tool can reach them, and Save-Froms does not try.</div>
<h2>What you can and cannot download</h2>
<div class="sf-table-wrap"><table><thead><tr><th>Content</th><th>Downloadable?</th><th>Why</th></tr></thead><tbody>
<tr><td>Video in a public post</td><td>Yes</td><td>It has a public link with a direct MP4 rendition.</td></tr>
<tr><td>Connections-only post</td><td>No</td><td>Visible only to the poster's network; there is no public rendition.</td></tr>
<tr><td>Video in a private message</td><td>No</td><td>Private to the chat; it has no shareable public link.</td></tr>
<tr><td>A post behind the login wall</td><td>No</td><td>A logged-out visitor cannot see it, so neither can an external tool.</td></tr>
</tbody></table></div>
<h2>LinkedIn links that work</h2>
<p>Paste the link to a single post that contains the video — not a profile or company feed. These addresses identify one post:</p>
<div class="sf-table-wrap"><table><thead><tr><th>Link</th><th>Works?</th></tr></thead><tbody>
<tr><td><code>linkedin.com/posts/username_slug-activity-XXXX</code></td><td>Yes — a single public post</td></tr>
<tr><td><code>linkedin.com/feed/update/urn:li:activity:XXXX</code></td><td>Yes — the same post as a feed update</td></tr>
<tr><td><code>lnkd.in/XXXX</code> (share short link)</td><td>Yes — it redirects to the post</td></tr>
<tr><td><code>linkedin.com/in/username</code> (a profile)</td><td>No — open one post and copy its link</td></tr>
</tbody></table></div>
<h2>Quality and file size</h2>
<p>LinkedIn serves each video in a few fixed resolutions, usually from 360p up to 720p, depending on what the uploader published. Pick the quality you want from the list; higher resolutions are larger files. The result is a standard MP4 (H.264) that plays on every phone, computer, TV and editor — no quality is ever added that LinkedIn did not already host.</p>
<h2>On Android, iPhone and desktop</h2>
<p>The whole process runs in a normal browser — Chrome, Safari, Edge or Firefox — so there is nothing to install. On a phone, copy the post link from LinkedIn's share menu, then switch to your browser to paste it, because in-app browsers often block file saving. On <strong>Android</strong> and <strong>Windows or Mac</strong> the MP4 saves to Downloads; on <strong>iPhone</strong> it saves to Files &rarr; Downloads.</p>
<div class="sf-faq">
<details><summary>Can I download a private or connections-only LinkedIn video?</summary><p>No. Only videos in public posts have a shareable public rendition. Connections-only posts and anything behind the login wall are private, so no external tool can reach them.</p></details>
<details><summary>Will the poster know I downloaded their video?</summary><p>No. The download reads the public post and uses no LinkedIn account, so nothing is shown to the poster.</p></details>
<details><summary>Does it work without the LinkedIn app or an account?</summary><p>Yes. You paste a public post link in the browser; there is no app, extension, login or sign-up.</p></details>
<details><summary>Why does my LinkedIn link say "not supported"?</summary><p>The link is probably a profile, a company page or a private post. Open one public post that contains the video and copy its own link, then paste that.</p></details>
<details><summary>What format and quality do I get?</summary><p>An MP4 (H.264) in whichever resolutions LinkedIn published for that video, typically up to 720p. It plays everywhere.</p></details>
</div>
HTML;

        DB::table('supported_sites')->updateOrInsert(
            ['slug' => 'linkedin-downloader'],
            [
                'name' => 'LinkedIn',
                'domains' => 'linkedin.com,www.linkedin.com,lnkd.in',
                'logo_url' => null,
                'heading' => '[LinkedIn] Video Downloader',
                'description' => $description,
                'meta_title' => 'LinkedIn Video Downloader – Save Public LinkedIn Videos as MP4 | Save-Froms',
                'meta_description' => 'Download videos from public LinkedIn posts as MP4. Paste a post link and save it in your browser — no app, no login. Private and connections-only posts are not supported.',
                'is_active' => true,
                'sort_order' => 55,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }

    public function down(): void
    {
        DB::table('supported_sites')->where('slug', 'linkedin-downloader')->delete();
    }
};
