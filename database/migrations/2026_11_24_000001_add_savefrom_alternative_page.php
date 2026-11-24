<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * "savefrom alternative" tool page (2026-11-24).
 *
 * Why a tool page and not another post: the existing blog post
 * (savefrom-net-alternative-browser-workflow-2026, 108 impr, pos ~15) ranks
 * for the query but a searcher who wants an alternative wants to paste a
 * link, not read. This page carries the download box. The blog post and the
 * "not working" winner now point here, so the post supports the page
 * instead of competing with it.
 *
 * Facts about SaveFrom.net come from a crawl of its own sitemap on
 * 2026-11-24 (no Twitter/X page, Helper/APK upsells, English-only
 * troubleshooting) and from the USTR 2025 Notorious Markets review for
 * the country notes. The page says plainly that Save-Froms is independent
 * and lists what SaveFrom covers that Save-Froms does not.
 */
class AddSavefromAlternativePage extends Migration
{
    public function up()
    {
        $now = now();
        DB::table('landing_pages')->updateOrInsert(['slug' => 'savefrom-alternative'], [
            'title' => 'SaveFrom Alternative',
            'eyebrow' => 'Works in your browser',
            'heading' => '[SaveFrom Alternative]: Free Online Video Downloader',
            'intro' => 'SaveFrom not loading, blocked in your country or asking for an extension? Paste a public video link here instead. Save-Froms runs in the browser with no install and no sign-up, and is not affiliated with SaveFrom.net.',
            'meta_title' => 'SaveFrom Alternative – Free Video Downloader, No Install',
            'meta_description' => 'A SaveFrom alternative that works in your browser: paste a public YouTube, Instagram, TikTok, Facebook or X link and save MP4 or MP3. No extension, app or sign-up.',
            'content' => $this->content(),
            'faq_items' => json_encode([
                ['question' => 'Is Save-Froms the same as SaveFrom.net?', 'answer' => 'No. Save-Froms is an independent downloader with its own site and is not affiliated with, endorsed by or connected to SaveFrom.net.'],
                ['question' => 'Why is SaveFrom not available in my country?', 'answer' => 'SaveFrom.net stopped serving visitors in the United States in April 2020 and has reportedly ended service in the United Kingdom, Spain and Canada. Visitors there see a notice instead of the downloader.'],
                ['question' => 'Do I need a browser extension or an app?', 'answer' => 'No. Save-Froms works on the web page itself. You paste a link, pick a format and the file downloads through your browser, on Android, iPhone, Windows or Mac.'],
                ['question' => 'Which sites can I download from?', 'answer' => 'Public links from YouTube, Instagram, TikTok, Facebook, X (Twitter), Vimeo, Dailymotion, Twitch and Threads. Private or login-only media is not supported.'],
                ['question' => 'Is it free?', 'answer' => 'Yes. There is no account, no trial and no paid tier for the downloader.'],
                ['question' => 'Can I download MP3 audio as well as MP4 video?', 'answer' => 'Yes, when the source offers an audio stream. The result page lists the video and audio rows that exist for that link, with the file size of each.'],
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            'is_active' => 1,
            'sort_order' => 16,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Point the two existing SaveFrom posts at the tool page (once each).
        $links = [
            'savefrom-net-alternative-browser-workflow-2026' => '<p>Want to skip the reading? The <a href="/savefrom-alternative">SaveFrom alternative</a> page has the download box and a side-by-side comparison.</p>',
            'savefrom-not-working-link-preparing-403-fixes' => '<p>If SaveFrom does not open at all where you live, use the <a href="/savefrom-alternative">SaveFrom alternative</a> page, which works without an extension.</p>',
        ];
        foreach ($links as $slug => $paragraph) {
            $row = DB::table('blog_posts')->where('slug', $slug)->first();
            if ($row && strpos($row->content, '/savefrom-alternative') === false) {
                $pos = strpos($row->content, '</div>');
                $content = $pos === false
                    ? $paragraph."\n".$row->content
                    : substr($row->content, 0, $pos + 6)."\n".$paragraph.substr($row->content, $pos + 6);
                DB::table('blog_posts')->where('id', $row->id)->update(['content' => $content, 'updated_at' => $now]);
            }
        }
    }

    private function content(): string
    {
        return <<<'HTML'
<div class="note"><strong>Independent tool:</strong> Save-Froms is not affiliated with, endorsed by or connected to SaveFrom.net. This page compares the two honestly so you can pick the one that fits. Download only public content you own or have permission to use.</div>
<h2>Why people look for a SaveFrom alternative</h2>
<p>SaveFrom.net is one of the oldest online downloaders, and for many visitors it still opens fine. The searches for a <strong>SaveFrom alternative</strong> come from four situations where it does not:</p>
<ul>
<li><strong>It is not offered in your country.</strong> SaveFrom.net stopped serving the United States in April 2020, and has reportedly ended service in the United Kingdom, Spain and Canada. Visitors there get a notice page instead of the tool. See <a href="/blog/savefrom-not-available-in-your-country-us-uk-canada">SaveFrom not available in your country</a>.</li>
<li><strong>The Helper extension stopped working.</strong> SaveFrom pushes a browser extension that depends on a userscript manager, and browser updates break it regularly. See <a href="/blog/savefrom-helper-not-working-fixes-no-extension">SaveFrom Helper not working</a>.</li>
<li><strong>A download hangs.</strong> An endless "Preparing" state, a 403 or an unsupported-link error. The <a href="/blog/savefrom-not-working-link-preparing-403-fixes">SaveFrom not working fixes</a> cover each one.</li>
<li><strong>The platform is missing.</strong> As of November 2026, the English SaveFrom.net site has no X (Twitter) or Twitch downloader page.</li>
</ul>
<h2>Save-Froms and SaveFrom.net side by side</h2>
<table><thead><tr><th>&nbsp;</th><th>Save-Froms</th><th>SaveFrom.net</th></tr></thead><tbody>
<tr><td>Install needed</td><td>None, browser only</td><td>Works online; promotes a Helper extension and an Android APK</td></tr>
<tr><td>Sign-up</td><td>No</td><td>No</td></tr>
<tr><td>Available in the US, UK, Spain, Canada</td><td>Yes</td><td>Service reported ended</td></tr>
<tr><td>YouTube, Instagram, TikTok, Facebook</td><td>Yes</td><td>Yes</td></tr>
<tr><td>X (Twitter), Twitch</td><td>Yes</td><td>No page on the English site</td></tr>
<tr><td>Vimeo, Dailymotion, Threads</td><td>Yes</td><td>Yes</td></tr>
<tr><td>Pinterest, Reddit, VK</td><td>Not yet</td><td>Yes</td></tr>
<tr><td>Interface languages</td><td>English, with guides in Portuguese, Spanish, Hindi and Arabic</td><td>18 languages</td></tr>
</tbody></table>
<p>If you need Pinterest, Reddit or VK, or an interface in your own language, SaveFrom.net covers more ground where it is available. If it is blocked for you, or you would rather not install anything, use the box at the top of this page.</p>
<h2>How to download a video here</h2>
<ol>
<li>Open the video in its app or site and copy the share link.</li>
<li>Paste the link into the box at the top of this page and press Get Download Options.</li>
<li>Pick a row. Each one shows the format, the resolution and the file size.</li>
</ol>
<p>The file comes through your browser's own download manager, so it lands in Downloads on Android and Windows and in the Files app on iPhone.</p>
<h2>Supported sites</h2>
<p>Each platform has its own page with the link types it accepts: <a href="/youtube-downloader">YouTube</a>, <a href="/instagram-downloader">Instagram</a>, <a href="/tiktok-downloader">TikTok</a>, <a href="/facebook-downloader">Facebook</a>, <a href="/twitter-downloader">X (Twitter)</a>, <a href="/vimeo-downloader">Vimeo</a>, <a href="/dailymotion-downloader">Dailymotion</a>, <a href="/twitch-downloader">Twitch</a> and <a href="/threads-downloader">Threads</a>. The full list is on <a href="/supported-sites">supported sites</a>.</p>
<h2>What it cannot do</h2>
<p>Save-Froms reads public links without an account. It cannot open private profiles, login-only posts, paid content or streams protected by DRM, and it does not raise the quality above what the platform stores. A clip that exists only in 720p downloads in 720p.</p>
<h2>Em português e en español</h2>
<p>O SaveFrom não funciona? Veja <a href="/blog/savefrom-nao-funciona-como-resolver-alternativa">SaveFrom não funciona: como resolver</a>. ¿SaveFrom no funciona? Lee <a href="/blog/savefrom-no-funciona-soluciones-alternativa">SaveFrom no funciona: soluciones</a>.</p>
HTML;
    }

    public function down()
    {
        DB::table('landing_pages')->where('slug', 'savefrom-alternative')->delete();
    }
}
