<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Adds Snapchat (Spotlight) as a supported site. Snapchat is resolved in-app
 * (DownloaderController::resolveSnapchat) from the public Spotlight page's
 * Open Graph MP4, independent of the shared vidssave provider.
 */
return new class extends Migration
{
    public function up(): void
    {
        $description = <<<'HTML'
<h2>Download public Snapchat Spotlight videos</h2>
<p>Save-Froms saves <strong>public Snapchat Spotlight</strong> videos from a shared link. Open a Spotlight video on the web or in the Snapchat app, copy its share link, paste it above, and download the MP4 — in your browser, with no app, no extension and no Snapchat login.</p>
<div class="sf-facts">
<div><strong>Works with</strong><span>Public Spotlight links from snapchat.com</span></div>
<div><strong>Format</strong><span>MP4 video, usually 540&times;960 vertical</span></div>
<div><strong>Needs</strong><span>No account, no app, no extension</span></div>
<div><strong>Not supported</strong><span>Private Snaps, Stories and chats</span></div>
</div>
<h2>How to download a Snapchat Spotlight video</h2>
<ol class="sf-steps">
<li><strong>Open the Spotlight video</strong><span>On snapchat.com/spotlight, or in the Snapchat app's Spotlight tab.</span></li>
<li><strong>Copy the link</strong><span>Tap the share arrow and choose Copy Link. On the web, copy the URL from the address bar.</span></li>
<li><strong>Paste it above</strong><span>Put the link in the box at the top of this page and press Get Download Options.</span></li>
<li><strong>Save the MP4</strong><span>Press Download. The file lands in Downloads on Android and desktop, or in Files on iPhone.</span></li>
</ol>
<div class="sf-notice"><strong>Spotlight only.</strong> Spotlight is Snapchat's public, TikTok-style feed, so those videos have a public link anyone can open. Ordinary Snaps, Stories, Memories and chat messages are private to your account and have no public link — no tool can download those from the outside, and Save-Froms does not try.</div>
<h2>What you can and cannot download</h2>
<div class="sf-table-wrap"><table><thead><tr><th>Content</th><th>Downloadable?</th><th>Why</th></tr></thead><tbody>
<tr><td>Public Spotlight video</td><td>Yes</td><td>It has a shareable public link with a direct MP4.</td></tr>
<tr><td>A friend's Story or Snap</td><td>No</td><td>Private to the people it was sent to; there is no public rendition.</td></tr>
<tr><td>Your own Memories</td><td>Use Snapchat Export</td><td>Open Memories, select the Snap and use Export / Save to keep your own content inside the app.</td></tr>
<tr><td>A video behind a login wall</td><td>No</td><td>A logged-out visitor cannot see it, so neither can an external tool.</td></tr>
</tbody></table></div>
<h2>Snapchat Spotlight links that work</h2>
<p>Paste the link to one Spotlight video — not a profile or the Spotlight feed. These addresses identify a single public video:</p>
<div class="sf-table-wrap"><table><thead><tr><th>Link</th><th>Works?</th></tr></thead><tbody>
<tr><td><code>snapchat.com/spotlight/XXXXXXXX</code></td><td>Yes — a single Spotlight video</td></tr>
<tr><td><code>snapchat.com/@username/spotlight/XXXX</code></td><td>Yes — the same video on a creator's profile</td></tr>
<tr><td><code>t.snapchat.com/XXXXXX</code> (share short link)</td><td>Yes — it redirects to the Spotlight video</td></tr>
<tr><td><code>snapchat.com/add/username</code> (a profile)</td><td>No — open one Spotlight video and copy its link</td></tr>
</tbody></table></div>
<h2>Quality and file size</h2>
<p>Spotlight videos are made for phone screens, so the download is a vertical MP4, typically 540&times;960 and a few megabytes for a short clip. There is no quality menu, because Snapchat keeps a single public rendition; the file you get is the one Spotlight serves. The MP4 (H.264) plays on every phone, computer, TV and editor.</p>
<h2>On Android, iPhone and desktop</h2>
<p>The whole process runs in a normal browser — Chrome, Safari, Edge or Firefox — so there is nothing to install. On a phone, copy the Spotlight link from the app's share arrow, then switch to your browser to paste it, because in-app browsers often block file saving. On <strong>Android</strong> and <strong>Windows or Mac</strong> the MP4 saves to Downloads; on <strong>iPhone</strong> it saves to Files &rarr; Downloads, where Save Video moves it into Photos.</p>
<div class="sf-faq">
<details><summary>Can I download a private Snap or someone's Story?</summary><p>No. Private Snaps, Stories, Memories and chats are not public and have no shareable link, so no external tool can reach them. Save-Froms only reads public Spotlight links.</p></details>
<details><summary>Will the person know I downloaded their Spotlight video?</summary><p>No. The download reads the public page and uses no Snapchat account, so nothing is shown to the creator. Spotlight posts are public by design.</p></details>
<details><summary>Does it work without the Snapchat app or an account?</summary><p>Yes. You paste a public Spotlight link in the browser; there is no app, extension, login or sign-up.</p></details>
<details><summary>Why does my Snapchat link say "not supported"?</summary><p>The link is probably a profile, the Spotlight feed, or a private Snap or Story. Open one public Spotlight video and copy its own share link, then paste that.</p></details>
<details><summary>Can I download my own Snapchat videos?</summary><p>For your own Snaps, open Memories in the app, select the item and use Export or the save button — that is the right way to keep content you created. Save-Froms is for public Spotlight links.</p></details>
<details><summary>What format and quality do I get?</summary><p>A vertical MP4 (usually 540&times;960), the single public rendition Snapchat serves for that Spotlight video. It plays everywhere.</p></details>
</div>
HTML;

        DB::table('supported_sites')->updateOrInsert(
            ['slug' => 'snapchat-downloader'],
            [
                'name' => 'Snapchat',
                'domains' => 'snapchat.com,t.snapchat.com,story.snapchat.com',
                'logo_url' => null,
                'heading' => '[Snapchat] Spotlight Downloader',
                'description' => $description,
                'meta_title' => 'Snapchat Spotlight Downloader – Save Public Snaps as MP4 | Save-Froms',
                'meta_description' => 'Download public Snapchat Spotlight videos as MP4. Paste a Spotlight link and save it in your browser — no app, no login. Private Snaps and Stories are not supported.',
                'is_active' => true,
                'sort_order' => 50,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }

    public function down(): void
    {
        DB::table('supported_sites')->where('slug', 'snapchat-downloader')->delete();
    }
};
