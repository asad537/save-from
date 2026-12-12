<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Publishes ONE English gap post (2026-12-12) found from Canada autocomplete
 * (gl=ca): "video downloader chrome extension" / "online video downloader chrome
 * extension" have strong demand but no dedicated post (only the savefrom-helper
 * troubleshooting post mentions extensions). The rest of the Canada-English intent
 * (from link / any site / mp4 / no watermark / iphone / pc) is already covered by
 * existing English posts, so nothing else is added here — adding near-duplicates
 * would risk Google's scaled-content/cannibalization policy. Reddit is deliberately
 * NOT covered: it is unsupported (the provider is blocked by Reddit).
 */
return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        foreach ($this->posts() as $post) {
            DB::table('blog_posts')->updateOrInsert(
                ['slug' => $post['slug']],
                $post + ['language' => 'en', 'status' => 'published', 'published_at' => $now, 'created_at' => $now, 'updated_at' => $now]
            );
        }
    }

    public function down(): void
    {
        DB::table('blog_posts')->whereIn('slug', [
            'video-downloader-no-chrome-extension-needed-guide',
        ])->delete();
    }

    private function posts(): array
    {
        return [
            [
                'title' => 'Download Videos Without a Chrome Extension (Browser Only)',
                'slug' => 'video-downloader-no-chrome-extension-needed-guide',
                'excerpt' => 'You do not need a Chrome extension to save public videos. A browser-based downloader reads a link and returns the file — here is how, and why skipping the extension is safer.',
                'featured_image' => 'images/blog/cover-video-downloader-no-chrome-extension-needed-guide.svg',
                'meta_title' => 'Download Videos Without a Chrome Extension | Save-Froms',
                'meta_description' => 'No Chrome extension needed to download public videos. A browser tool reads a link and saves the MP4 — here is how it works and why skipping the extension is safer.',
                'content' => <<<'HTML'
<div class="note" data-sf-cta><strong>Just want the file?</strong> Paste a public link into the <a href="/download-video">free online video downloader</a> — it runs in your browser, with no extension and nothing to install. <em>Only save content you own or have permission to use.</em></div>

<p>Search for a "video downloader Chrome extension" and you will find dozens of them. Here is the part the listings skip: for saving a public video, you do not need an extension at all. A web-based downloader reads the link and hands you the file — and skipping the extension is the safer choice. This guide shows how, and what those extensions actually cost you.</p>

<h2>Quick answer</h2>
<p>Open a browser-based downloader, paste the public video link, and save the MP4 or MP3. Nothing is added to Chrome, nothing runs in the background, and it works the same in Chrome, Safari, Firefox and Edge, on desktop and phone.</p>

<h2>How to download a video without an extension</h2>
<ol class="sf-steps">
<li><strong>Copy the link</strong><span>Use the platform's Share button or copy the video's URL from the address bar.</span></li>
<li><strong>Open the downloader</strong><span>Go to the <a href="/download-video">online video downloader</a> page — no install prompt, no "Add to Chrome".</span></li>
<li><strong>Paste and prepare</strong><span>Paste the link and press Get Download Options.</span></li>
<li><strong>Save the file</strong><span>Pick the quality and download. On desktop it saves to Downloads; on iPhone to Files.</span></li>
</ol>

<h2>Why skip the Chrome extension?</h2>
<p>A download extension asks for broad permissions — usually "read and change all your data on the websites you visit." That is far more access than saving one video needs, and it keeps running on every page afterward. Browser stores regularly pull download extensions for injecting ads, swapping search results or tracking browsing. A web page that works from a pasted link needs none of that: it sees only the link you give it.</p>
<div class="sf-table-wrap"><table><thead><tr><th></th><th>Browser tool (this site)</th><th>Chrome extension</th></tr></thead><tbody>
<tr><td>Install needed</td><td>No</td><td>Yes — adds to the browser</td></tr>
<tr><td>Permissions</td><td>None beyond the link</td><td>Often "all your data on all sites"</td></tr>
<tr><td>Runs in the background</td><td>No</td><td>Yes, on every page</td></tr>
<tr><td>Works on iPhone / Android</td><td>Yes</td><td>Mobile Chrome blocks most extensions</td></tr>
<tr><td>Works in Safari / Firefox / Edge</td><td>Yes</td><td>Chrome-only build needed</td></tr>
</tbody></table></div>

<h2>When people think they need an extension</h2>
<p>Usually it is habit, or a half-remembered helper. If you used the old "SaveFrom helper" add-on and it stopped working, you do not need to reinstall it — the browser page does the same job. See <a href="/blog/savefrom-helper-not-working-fixes-no-extension">SaveFrom helper not working: fixes (no extension)</a>. For links that fail to prepare, the <a href="/blog/download-video-from-url-link-which-links-work-guide">which links work guide</a> helps more than any extension would.</p>

<h2>What still applies</h2>
<p>No tool — extension or web page — can reach private or login-only videos, because they have no public link. And a downloader only returns the quality the upload actually has. The rules are the same; the web page just does it without touching your browser.</p>

<div class="note"><strong>Permission matters.</strong> Save your own content, public-domain media, or clips you are allowed to keep. A public video is not a licence to re-publish someone else's work.</div>

<h2>Frequently asked questions</h2>
<h3>Do I need a Chrome extension to download videos?</h3>
<p>No. A browser-based downloader reads a public link and saves the file without any extension.</p>
<h3>Is a web downloader safer than an extension?</h3>
<p>Generally yes. It needs no install and no browsing permissions, while an extension typically asks to read and change data on every site you visit.</p>
<h3>Does it work on iPhone and Android?</h3>
<p>Yes. It runs as a web page, so it works on mobile where Chrome blocks most extensions.</p>
<h3>Will it work in Safari, Firefox or Edge?</h3>
<p>Yes. There is nothing Chrome-specific — any modern browser works.</p>
<h3>My old SaveFrom extension stopped working. What now?</h3>
<p>You do not need it. Use the <a href="/download-video">web downloader</a> instead; the <a href="/blog/savefrom-helper-not-working-fixes-no-extension">helper fixes guide</a> explains the switch.</p>

<p><small>Published December 12, 2026. Save-Froms is an independent tool and is not affiliated with Google Chrome or any platform.</small></p>

<script type="application/ld+json">{"@context":"https://schema.org","@type":"FAQPage","mainEntity":[{"@type":"Question","name":"Do I need a Chrome extension to download videos?","acceptedAnswer":{"@type":"Answer","text":"No. A browser-based downloader reads a public link and saves the file without any extension."}},{"@type":"Question","name":"Is a web downloader safer than an extension?","acceptedAnswer":{"@type":"Answer","text":"Generally yes. It needs no install and no browsing permissions, while an extension typically asks to read and change data on every site you visit."}},{"@type":"Question","name":"Does it work on iPhone and Android?","acceptedAnswer":{"@type":"Answer","text":"Yes. It runs as a web page, so it works on mobile where Chrome blocks most extensions."}},{"@type":"Question","name":"Will it work in Safari, Firefox or Edge?","acceptedAnswer":{"@type":"Answer","text":"Yes. There is nothing Chrome-specific; any modern browser works."}},{"@type":"Question","name":"My old SaveFrom extension stopped working. What now?","acceptedAnswer":{"@type":"Answer","text":"You do not need it. Use the web downloader instead; the helper fixes guide explains the switch."}}]}</script>
HTML,
            ],
        ];
    }
};
