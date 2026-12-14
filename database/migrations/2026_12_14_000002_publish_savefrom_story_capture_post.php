<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Publishes 1 capture post (2026-12-14) for the query "savefrom story", which the
 * 7-day GSC export showed as the single biggest impression query (46 impressions,
 * position ~42, 0 clicks) with no dedicated page. People searching "savefrom story"
 * want to save an Instagram / Facebook / Snapchat story; this post captures that
 * intent and routes to the existing story tools/guides. Consistent with the
 * approved SaveFrom-capture cluster (/savefrom-alternative etc). Internal link
 * anchors never use a bare "savefrom" anchor (brand-confusion rule); the term
 * appears only where it must to match the query. Language 'en'.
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
            'savefrom-story-downloader',
        ])->delete();
    }

    private function posts(): array
    {
        return [
            [
                'title' => 'SaveFrom Story Downloader: Save Instagram, Facebook and Snapchat Stories',
                'slug' => 'savefrom-story-downloader',
                'excerpt' => 'Searched "savefrom story" to save a story before it disappears? Here is what actually works for public Instagram, Facebook and Snapchat stories — and the 24-hour catch.',
                'featured_image' => 'images/blog/cover-savefrom-story-downloader.svg',
                'meta_title' => 'SaveFrom Story Downloader: Save IG, FB & Snapchat Stories',
                'meta_description' => 'Save a public Instagram, Facebook or Snapchat story from a link before it expires. What works, what does not, and why stories are different from normal posts.',
                'content' => <<<'HTML'
<div class="note" data-sf-cta><strong>Need to save a story fast?</strong> Stories vanish in 24 hours, so grab it now: open the public story link with the <a href="/download-video">free online downloader</a> and save it. <em>Only save content you own or have permission to use.</em></div>

<p>If you searched "savefrom story", you are almost certainly trying to save someone's <strong>story</strong> — an Instagram, Facebook or Snapchat story — before it disappears. Stories are not like normal posts: they expire in 24 hours, they live behind a slightly different link, and some simply cannot be saved. This guide shows what actually works, platform by platform.</p>

<h2>Quick answer</h2>
<p>For a <strong>public</strong> story, copy the account or story link, paste it into a story downloader, and save the photo or video. It works on phone and desktop with no app. Private stories and expired stories cannot be fetched, because there is no public file to reach.</p>

<h2>How to save a public story</h2>
<ol class="sf-steps">
<li><strong>Act within 24 hours</strong><span>Stories auto-delete after a day, so save it before it expires — once it is gone, no tool can recover it.</span></li>
<li><strong>Copy the link</strong><span>Open the profile or story and copy the link (profile URL, or the story's share link).</span></li>
<li><strong>Paste it into a story downloader</strong><span>Use the matching tool below, or the universal <a href="/download-video">downloader</a>.</span></li>
<li><strong>Save the file</strong><span>Download the image or video. On iPhone it saves to Files; on Android to your gallery.</span></li>
</ol>

<h2>Which stories you can save</h2>
<div class="sf-table-wrap"><table><thead><tr><th>Platform</th><th>Public story</th><th>Where to go</th></tr></thead><tbody>
<tr><td>Instagram</td><td>Yes — public account stories</td><td><a href="/instagram-stories-downloader">Instagram stories downloader</a></td></tr>
<tr><td>Facebook</td><td>Yes — public page/profile stories</td><td><a href="/blog/facebook-story-downloader-public-story-limits-guide">Facebook story guide</a></td></tr>
<tr><td>Snapchat</td><td>Public Spotlight/Story content only</td><td><a href="/blog/snapchat-story-downloader">Snapchat story guide</a></td></tr>
</tbody></table></div>

<h2>The 24-hour catch (and other honest limits)</h2>
<p>Stories are built to disappear, and that shapes everything:</p>
<ul>
<li><strong>Expired = gone.</strong> After 24 hours there is no public file left, so nothing can bring it back. Save while it is live.</li>
<li><strong>Private accounts cannot be fetched.</strong> If the account is private, its story has no public link — no "savefrom story" tool, anywhere, can reach it.</li>
<li><strong>Saving is not anonymous by default.</strong> Opening a story in the app marks you as a viewer. If you want to avoid that, see <a href="/blog/instagram-story-download-anonymously-without-them-knowing-guide">how to view and save a story without them knowing</a>.</li>
</ul>

<div class="note"><strong>Permission matters.</strong> A story is someone's personal content. Save your own, or stories you have permission to keep — not to re-post or share without consent.</div>

<h2>Why a web tool, not the old SaveFrom helper</h2>
<p>Many people learned "savefrom" as a habit from an old browser helper. For stories you do not need any extension: a web page reads the public link and hands you the file, and it works on mobile where browser add-ons do not. If your old helper stopped working, the <a href="/blog/savefrom-helper-not-working-fixes-no-extension">helper fixes guide</a> explains the switch.</p>

<h2>Frequently asked questions</h2>
<h3>Can I download a story with a "savefrom story" type tool?</h3>
<p>Yes, for public stories — paste the account or story link into a story downloader and save the photo or video. Private and expired stories cannot be fetched.</p>
<h3>Can I save a story after 24 hours?</h3>
<p>No. Stories auto-delete after a day and leave no public file, so there is nothing to recover. Save it while it is still live.</p>
<h3>Can I download a story from a private account?</h3>
<p>No. A private account's story has no public link, so no tool can reach it.</p>
<h3>Will the person know I saved their story?</h3>
<p>Opening it in the app records you as a viewer. To avoid that, use the anonymous method in our dedicated guide.</p>
<h3>Does it work on iPhone and Android?</h3>
<p>Yes. It runs as a web page, so it works on both — images and videos save to Files on iPhone and to your gallery on Android.</p>

<p><small>Published December 14, 2026. Save-Froms is an independent tool and is not affiliated with Instagram, Facebook, Snapchat or SaveFrom.net.</small></p>

<script type="application/ld+json">{"@context":"https://schema.org","@type":"FAQPage","mainEntity":[{"@type":"Question","name":"Can I download a story with a savefrom story type tool?","acceptedAnswer":{"@type":"Answer","text":"Yes, for public stories. Paste the account or story link into a story downloader and save the photo or video. Private and expired stories cannot be fetched."}},{"@type":"Question","name":"Can I save a story after 24 hours?","acceptedAnswer":{"@type":"Answer","text":"No. Stories auto-delete after a day and leave no public file, so there is nothing to recover. Save it while it is still live."}},{"@type":"Question","name":"Can I download a story from a private account?","acceptedAnswer":{"@type":"Answer","text":"No. A private account's story has no public link, so no tool can reach it."}},{"@type":"Question","name":"Will the person know I saved their story?","acceptedAnswer":{"@type":"Answer","text":"Opening it in the app records you as a viewer. To avoid that, use the anonymous method in our dedicated guide."}},{"@type":"Question","name":"Does it work on iPhone and Android?","acceptedAnswer":{"@type":"Answer","text":"Yes. It runs as a web page, so it works on both, saving images and videos to Files on iPhone and to your gallery on Android."}}]}</script>
HTML,
            ],
        ];
    }
};
