<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\LandingPage;
use App\Models\HomepageContent;

/**
 * Content boost for four stuck keywords (positions not improving for ~1 month):
 *   - "download free mp4 videos"  + "can you save a youtube video to your phone/computer"  -> youtube-to-mp4
 *   - "how to download any reels from instagram"                                           -> instagram-reels-downloader
 *   - "save the video"                                                                     -> homepage
 *
 * Adds genuinely useful, intent-matching sections (not keyword stuffing) between
 * <!-- kw-boost:start --> / <!-- kw-boost:end --> markers so it is idempotent and reversible.
 */
return new class extends Migration
{
    private string $S = "\n<!-- kw-boost:start -->\n";
    private string $E = "\n<!-- kw-boost:end -->\n";

    public function up(): void
    {
        // ---------- youtube-to-mp4 ----------
        $mp4 = <<<'HTML'
<h2 id="download-free-mp4-videos">Download free MP4 videos: what "free" covers, and what it can't</h2>
<p>Save-Froms returns MP4 videos free: no payment, no account, no email and no watermark added to the file. You paste a public link, pick an MP4 row, and the video saves through your own browser. "Free" here is the whole tool, not a trial that locks the good resolutions behind a fee.</p>
<p>What free cannot do is invent quality. Every MP4 row you see is a rendition YouTube already stored for that video, so a clip uploaded in 720p downloads in 720p — no free or paid tool turns it into 1080p. Be wary of sites that advertise a free MP4 download and then ask you to install an .exe, an APK or a browser "helper" to finish: that is where the real cost hides. A genuine free MP4 download completes in the browser, the way it does here.</p>
<p>For a typical talking-head video, the free 720p MP4 is about 8–15 MB per minute and plays on every phone, laptop and TV. Choose 1080p only when the upload is genuinely HD and you have room for a file roughly twice the size.</p>
<h2 id="save-youtube-to-phone-or-computer">Can you save a YouTube video to your phone or computer?</h2>
<p>Yes. The same page saves an MP4 to an Android phone, an iPhone, a Windows PC or a Mac, because the whole process runs in the browser. The only rule is to open the link in a real browser — Chrome, Safari, Edge or Firefox — not inside the YouTube app's built-in viewer, which blocks file saving.</p>
<ul>
<li><strong>Android phone:</strong> paste the link in Chrome and tap Download on an MP4 row; the file lands in Downloads and shows up in Google Photos. Full steps are in the Android section above.</li>
<li><strong>iPhone or iPad:</strong> use Safari, tap Download, then open Files &rarr; Downloads and use Save Video to move it into Photos.</li>
<li><strong>Windows PC:</strong> paste the link in any browser; the MP4 saves to <code>C:\Users\you\Downloads</code> and opens in the built-in player or VLC.</li>
<li><strong>Mac:</strong> the MP4 goes to the Downloads folder and opens in QuickTime or VLC.</li>
</ul>
<p>A computer is also the easiest place to copy the link in the first place — it sits in the address bar — and to keep larger 1080p files without filling a phone's storage.</p>
HTML;
        $this->boost('youtube-to-mp4', $mp4, [
            ['question' => 'Is it free to download YouTube videos as MP4?', 'answer' => 'Yes. There is no cost, account or added watermark. You receive the MP4 rendition YouTube already stores for that video; free tools cannot raise quality above the original upload.'],
            ['question' => 'Can I save a YouTube video to my computer?', 'answer' => 'Yes. On Windows or Mac, paste the public link, choose an MP4 row and the file saves to your Downloads folder — the same browser workflow as on a phone, with no app to install.'],
        ], [
            'intro' => 'Paste one complete public YouTube link to see the available MP4 video formats, compare resolution and file size, and save the file free to your phone or computer — no app, no sign-up.',
            'meta_description' => 'Free YouTube to MP4 downloader for public video links. Compare MP4 quality and file size, then save the video to your phone or computer — no app, no account.',
        ]);

        // ---------- instagram-reels-downloader ----------
        $reels = <<<'HTML'
<h2 id="download-any-reel">How to download any Reel from Instagram</h2>
<p>The method is the same for any public Reel — a dance clip, a tutorial, a collab, a remix or a three-minute Reel: you give Save-Froms the link to that one Reel, not to a profile or the Reels feed.</p>
<ol>
<li><strong>Open the Reel</strong> you want and tap the paper-plane <strong>Share</strong> icon.</li>
<li>Choose <strong>Copy link</strong>.</li>
<li>Open Chrome or Safari, paste the link into the box at the top of this page and press Get Download Options.</li>
<li>Tap Download on the MP4 row. Android saves to Downloads; iPhone to Files &rarr; Downloads, where Save Video adds it to Photos.</li>
</ol>
<p>"Any Reel" has one real limit: it has to be public. A Reel on a private account, a deleted or archived Reel, or an age-restricted one has no public file for an external tool to read, so those stay inside Instagram. Everything a logged-out visitor can watch, you can save here — with no Instagram login, and nothing shown to the creator.</p>
<table><thead><tr><th>Reel type</th><th>Works?</th><th>Note</th></tr></thead><tbody>
<tr><td>Public Reel with original audio</td><td>Yes</td><td>Keeps its sound.</td></tr>
<tr><td>Reel with a licensed song</td><td>Yes</td><td>May be muted in some countries where the licence does not apply.</td></tr>
<tr><td>Collab or remix Reel</td><td>Yes</td><td>Either profile's link returns the same MP4.</td></tr>
<tr><td>Reel from a shared <code>?igsh=</code> link</td><td>Yes</td><td>The tracking part of the URL is ignored.</td></tr>
<tr><td>Reel on a private account</td><td>No</td><td>No public rendition exists.</td></tr>
</tbody></table>
HTML;
        $this->boost('instagram-reels-downloader', $reels, [
            ['question' => 'How do I download any Reel from Instagram?', 'answer' => 'Open the Reel, tap Share, choose Copy link, then paste it into the box on this page and press Get Download Options. Any public Reel works — with music, a collab, or up to three minutes long. Private or deleted Reels have no public file to save.'],
        ]);

        // ---------- homepage: "save the video" ----------
        $home = <<<'HTML'
<h2 id="save-the-video">Save the video from almost any public link</h2>
<p>When you just want to save the video and move on, the box at the top of this page is all you need: paste the link to a public video, Reel, Short, clip or post, and Save-Froms lists the files you can keep. It is free, runs in your browser, and never asks you to install an app or create an account.</p>
<p>The one thing to get right is <em>which</em> link you copy. "Save the video" works when the address points at a single video — a YouTube watch or youtu.be link, an Instagram <code>/reel/</code> link, a TikTok video link, a Facebook or fb.watch link, an X status. A profile, a channel, a playlist or a feed points at many videos at once, so open the one you want first and copy its own share link. Paste that, pick a row by format and size, and the browser saves the file to Downloads on Android and desktop, or to the Files app on an iPhone.</p>
<p>If a video will not save, it is almost always because it is private, deleted or region-locked rather than public — a tool that reads public links can only see what a logged-out visitor can. The <a href="/download-troubleshooting">troubleshooting guide</a> lists every case and its fix.</p>
HTML;
        $hc = HomepageContent::where('is_active', true)->first();
        if ($hc && strpos((string) $hc->content, 'id="save-the-video"') === false) {
            $hc->content = rtrim((string) $hc->content) . $this->S . $home . $this->E;
            $hc->save();
        }
    }

    private function boost(string $slug, string $html, array $faqs, array $fields = []): void
    {
        $p = LandingPage::where('slug', $slug)->first();
        if (!$p) {
            return;
        }
        if (strpos((string) $p->content, '<!-- kw-boost:start -->') === false) {
            $p->content = rtrim((string) $p->content) . $this->S . $html . $this->E;
        }
        $existing = $p->faq_items ?: [];
        $have = array_map(fn ($f) => $f['question'] ?? '', $existing);
        foreach ($faqs as $f) {
            if (!in_array($f['question'], $have, true)) {
                $existing[] = $f;
            }
        }
        $p->faq_items = $existing;
        foreach ($fields as $k => $v) {
            $p->{$k} = $v;
        }
        $p->save();
    }

    public function down(): void
    {
        foreach (['youtube-to-mp4', 'instagram-reels-downloader'] as $slug) {
            $p = LandingPage::where('slug', $slug)->first();
            if ($p) {
                $p->content = $this->strip((string) $p->content);
                $p->save();
            }
        }
        $hc = HomepageContent::where('is_active', true)->first();
        if ($hc) {
            $hc->content = $this->strip((string) $hc->content);
            $hc->save();
        }
    }

    private function strip(string $c): string
    {
        return rtrim(preg_replace('/\n?<!-- kw-boost:start -->.*?<!-- kw-boost:end -->\n?/s', '', $c));
    }
};
