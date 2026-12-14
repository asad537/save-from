<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Publishes 3 UK-targeted English posts (2026-12-14) found from UK autocomplete
 * (gl=gb, hl=en-GB). Each fills a genuine gap not covered by existing posts:
 *   1) "is it legal to download youtube/instagram/tiktok/facebook videos" — strong
 *      UK legal-intent cluster, no existing legality post. Pure informational.
 *   2) "tiktok photo download / download tiktok slideshow" — deep demand (hd, 4k,
 *      no watermark, as video with sound); no existing TikTok photo post. The
 *      downloader returns image resources, so this is tool-capable.
 *   3) "download instagram profile picture / instagram dp" — very deep demand
 *      (hd, full size, 4k, by link); no existing profile-picture post.
 * British spelling + UK framing signal relevance. Honest-limits sections keep the
 * posts policy-compliant (no over-promising, no legal advice). Language stays 'en'.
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
            'is-it-legal-to-download-online-videos-uk-guide',
            'download-tiktok-photos-slideshow-guide',
            'download-instagram-profile-picture-full-size-hd-guide',
        ])->delete();
    }

    private function posts(): array
    {
        return [
            [
                'title' => 'Is It Legal to Download Online Videos? (UK Guide)',
                'slug' => 'is-it-legal-to-download-online-videos-uk-guide',
                'excerpt' => 'Downloading a video in the UK is rarely a crime by itself — what matters is copyright and the platform\'s terms. Here is a plain-English guide to where the line sits.',
                'featured_image' => 'images/blog/cover-is-it-legal-to-download-online-videos-uk-guide.svg',
                'meta_title' => 'Is It Legal to Download Online Videos? UK Guide | Save-Froms',
                'meta_description' => 'A plain-English UK guide to whether downloading YouTube, Instagram, TikTok and Facebook videos is legal — what copyright and platform terms actually say. Not legal advice.',
                'content' => <<<'HTML'
<div class="note" data-sf-cta><strong>The safe case is simple.</strong> Saving your <em>own</em> uploads, public-domain clips, or content you have permission to use is fine — the <a href="/download-video">free online video downloader</a> handles those from a public link. The grey areas are below.</div>

<p>"Is it legal to download videos?" is one of the most-searched questions in the UK, and the honest answer is: <strong>it depends on what you download and what you do with it</strong>. Downloading a clip is rarely a criminal matter on its own — the real questions are copyright and the terms of the site you took it from. This guide lays out where the line sits, in plain English.</p>

<div class="note"><strong>Not legal advice.</strong> This is general information to help you understand the landscape. For your own situation, speak to a qualified solicitor.</div>

<h2>Quick answer</h2>
<p>In the UK, two things decide it: <strong>copyright law</strong> (who owns the video) and the <strong>platform's terms of service</strong> (what you agreed to when you used the site). Saving your own content or genuinely free-to-use media is fine. Downloading someone else's copyrighted video — especially to re-upload, sell or share it — can infringe their rights, even if you never meant harm.</p>

<h2>The two rules that actually matter</h2>
<ol class="sf-steps">
<li><strong>Copyright</strong><span>Almost every video is automatically protected by copyright the moment it is made. Copying it without permission can be infringement — the UK's old "private copying" exception was struck down in 2015, so there is no blanket right to copy for personal use.</span></li>
<li><strong>Platform terms</strong><span>Most sites' terms say you may only download through features they provide. YouTube's terms, for example, restrict downloading to its own offline/Premium options. Breaking the terms is a contract issue, not usually a crime — but it can get an account suspended.</span></li>
</ol>

<h2>What the main platforms say</h2>
<div class="sf-table-wrap"><table><thead><tr><th>Platform</th><th>What its terms say</th><th>Safer use</th></tr></thead><tbody>
<tr><td>YouTube</td><td>No downloading except via YouTube's own features (offline / Premium).</td><td>Your own uploads; Creative Commons clips; Premium offline.</td></tr>
<tr><td>Instagram</td><td>No scraping or copying content you do not own without permission.</td><td>Your own posts and reels; content you have a licence to use.</td></tr>
<tr><td>TikTok</td><td>Allows saving via its in-app Save button where the creator enabled it.</td><td>Your own videos; clips the creator marked downloadable.</td></tr>
<tr><td>Facebook</td><td>Content is protected; copying others' videos needs permission.</td><td>Your own videos; public-domain or licensed media.</td></tr>
</tbody></table></div>

<h2>Usually fine vs usually a problem</h2>
<p><strong>Usually fine:</strong> saving a video you made and own; downloading public-domain or Creative Commons material within its licence; keeping a copy of something you have explicit permission to use; quoting a short clip for genuine criticism, review or news reporting (the UK "fair dealing" exceptions, which are narrow).</p>
<p><strong>Usually a problem:</strong> downloading someone else's film, music video, TV clip or paid content and then re-uploading, selling or publicly sharing it. That is where copyright holders act, and where "I only downloaded it" stops being a defence.</p>

<h2>Honest limits</h2>
<p>No downloader changes the law, and no article can tell you a specific case is "safe" — that depends on the content, the owner and what you do next. A tool that reads a <em>public</em> link cannot reach private or login-only videos at all, because there is no public file to fetch. If in doubt, download only what you own or have clear permission to use, and keep it for yourself.</p>

<div class="note"><strong>Rule of thumb.</strong> If you made it, own it, or have permission — you are on solid ground. If someone else made it and you plan to share it, get permission first.</div>

<h2>Frequently asked questions</h2>
<h3>Is it legal to download YouTube videos in the UK?</h3>
<p>Downloading someone else's YouTube video outside YouTube's own features breaks YouTube's terms and can infringe copyright. Your own uploads, Creative Commons clips and YouTube Premium offline downloads are the safe routes.</p>
<h3>Can I download Instagram or TikTok videos for personal use?</h3>
<p>There is no blanket UK right to copy for personal use. Saving your own content is fine; saving someone else's without permission can still infringe their copyright, even if you only keep it privately.</p>
<h3>Is it illegal to download a video just to watch offline?</h3>
<p>Watching offline is not itself a crime, but making the copy can breach copyright or the platform's terms. The risk is low for private viewing and rises sharply if you share or publish the copy.</p>
<h3>What about downloading my own videos?</h3>
<p>Downloading content you created and own is the clearest safe case — you hold the copyright, so there is nothing to infringe.</p>
<h3>Can I get in trouble for downloading one public video?</h3>
<p>For private, personal viewing the practical risk is small. Problems arise when copyrighted content is re-uploaded, distributed or monetised without permission. This is general information, not legal advice.</p>

<p><small>Published December 14, 2026. General information for UK readers, not legal advice. Save-Froms is an independent tool and is not affiliated with any platform.</small></p>

<script type="application/ld+json">{"@context":"https://schema.org","@type":"FAQPage","mainEntity":[{"@type":"Question","name":"Is it legal to download YouTube videos in the UK?","acceptedAnswer":{"@type":"Answer","text":"Downloading someone else's YouTube video outside YouTube's own features breaks YouTube's terms and can infringe copyright. Your own uploads, Creative Commons clips and YouTube Premium offline downloads are the safe routes."}},{"@type":"Question","name":"Can I download Instagram or TikTok videos for personal use?","acceptedAnswer":{"@type":"Answer","text":"There is no blanket UK right to copy for personal use. Saving your own content is fine; saving someone else's without permission can still infringe their copyright, even if you only keep it privately."}},{"@type":"Question","name":"Is it illegal to download a video just to watch offline?","acceptedAnswer":{"@type":"Answer","text":"Watching offline is not itself a crime, but making the copy can breach copyright or the platform's terms. The risk is low for private viewing and rises sharply if you share or publish the copy."}},{"@type":"Question","name":"What about downloading my own videos?","acceptedAnswer":{"@type":"Answer","text":"Downloading content you created and own is the clearest safe case, because you hold the copyright and there is nothing to infringe."}},{"@type":"Question","name":"Can I get in trouble for downloading one public video?","acceptedAnswer":{"@type":"Answer","text":"For private, personal viewing the practical risk is small. Problems arise when copyrighted content is re-uploaded, distributed or monetised without permission. This is general information, not legal advice."}}]}</script>
HTML,
            ],
            [
                'title' => 'How to Download TikTok Photos and Slideshows',
                'slug' => 'download-tiktok-photos-slideshow-guide',
                'excerpt' => 'TikTok photo posts and slideshows are images, not video — so saving them works a little differently. Here is how to download the pictures (and the sound) from a link.',
                'featured_image' => 'images/blog/cover-download-tiktok-photos-slideshow-guide.svg',
                'meta_title' => 'Download TikTok Photos and Slideshows (HD) | Save-Froms',
                'meta_description' => 'Save TikTok photo posts and slideshows in full quality from a link — the images plus the sound where available. Works on iPhone and Android, no app to install.',
                'content' => <<<'HTML'
<div class="note" data-sf-cta><strong>Got the link?</strong> Paste a public TikTok photo post into the <a href="/tiktok-downloader">TikTok downloader</a> and save the pictures (plus the sound where available). <em>Only save content you own or have permission to use.</em></div>

<p>Not every TikTok is a video. <strong>Photo posts</strong> and <strong>slideshows</strong> (TikTok's photo mode) are collections of still images with a music track — and because they are pictures rather than one video file, saving them works a little differently. This guide shows how to download the images, and the sound, from a public photo post.</p>

<h2>Quick answer</h2>
<p>Copy the photo post's share link, paste it into a browser-based downloader, and save the images as JPG. If the post's audio is available separately, you can grab that as an MP3 too. No app, and it works the same on phone and desktop.</p>

<h2>How to download TikTok photos</h2>
<ol class="sf-steps">
<li><strong>Open the photo post</strong><span>Find the slideshow in the TikTok app or on tiktok.com.</span></li>
<li><strong>Copy the link</strong><span>Tap <em>Share → Copy link</em>, or copy the URL from your browser's address bar.</span></li>
<li><strong>Paste it into the downloader</strong><span>Open the <a href="/tiktok-downloader">TikTok downloader</a> and paste the link.</span></li>
<li><strong>Save the images</strong><span>Each slide appears as a separate image — save the ones you want. On iPhone they go to Files (then move to Photos); on Android to your gallery.</span></li>
</ol>

<h2>Photos vs video slideshows</h2>
<p>A TikTok "slideshow" can reach you two ways: as a set of <strong>individual photos</strong>, or rendered as a single <strong>video</strong> with the slides timed to the music. What you can save depends on how the post was published.</p>
<div class="sf-table-wrap"><table><thead><tr><th>You want</th><th>What to expect</th></tr></thead><tbody>
<tr><td>The individual pictures</td><td>Saved as separate JPG files, one per slide, in the post's quality.</td></tr>
<tr><td>The whole thing as one video</td><td>Available when TikTok itself served the slideshow as an MP4; otherwise you get the images.</td></tr>
<tr><td>Just the sound</td><td>Saved as MP3 when the audio is exposed separately on the post.</td></tr>
</tbody></table></div>

<h2>About the watermark</h2>
<p>TikTok photo posts do not carry the moving video watermark that clips do, so saved images are usually clean. Quality is whatever the creator uploaded — a downloader returns the original pictures, it cannot add detail that was never there.</p>

<h2>Honest limits</h2>
<p>A link-based tool only reaches <strong>public</strong> posts. Photos from a private account, or a post the creator removed, have no public file to fetch, so nothing can save them. And "download as video with sound" only works when TikTok served that version — if the post is pure photo mode, you get the images and, separately, the audio.</p>

<div class="note"><strong>Permission matters.</strong> Save your own posts, or images you have the right to keep. A public photo is not a licence to re-publish someone else's work.</div>

<h2>Frequently asked questions</h2>
<h3>Can I download a TikTok photo slideshow?</h3>
<p>Yes. Paste the public photo post's link into the downloader and save each slide as an image; the sound is available as MP3 where the post exposes it.</p>
<h3>How do I save TikTok photos without the watermark?</h3>
<p>TikTok photo posts generally have no moving watermark, so the saved JPGs are clean. You are limited to the quality the creator originally uploaded.</p>
<h3>Can I download the sound from a TikTok photo post?</h3>
<p>Usually yes — when the audio is available separately you can save it as an MP3 alongside the images.</p>
<h3>Does it work on iPhone and Android?</h3>
<p>Yes. It runs as a web page, so it works on both. On iPhone images save to Files first; on Android they go to your gallery.</p>
<h3>Can I download photos from a private TikTok account?</h3>
<p>No. Private posts have no public link, so there is no file for any tool to reach.</p>

<p><small>Published December 14, 2026. Save-Froms is an independent tool and is not affiliated with TikTok.</small></p>

<script type="application/ld+json">{"@context":"https://schema.org","@type":"FAQPage","mainEntity":[{"@type":"Question","name":"Can I download a TikTok photo slideshow?","acceptedAnswer":{"@type":"Answer","text":"Yes. Paste the public photo post's link into the downloader and save each slide as an image; the sound is available as MP3 where the post exposes it."}},{"@type":"Question","name":"How do I save TikTok photos without the watermark?","acceptedAnswer":{"@type":"Answer","text":"TikTok photo posts generally have no moving watermark, so the saved JPGs are clean. You are limited to the quality the creator originally uploaded."}},{"@type":"Question","name":"Can I download the sound from a TikTok photo post?","acceptedAnswer":{"@type":"Answer","text":"Usually yes. When the audio is available separately you can save it as an MP3 alongside the images."}},{"@type":"Question","name":"Does it work on iPhone and Android?","acceptedAnswer":{"@type":"Answer","text":"Yes. It runs as a web page, so it works on both. On iPhone images save to Files first; on Android they go to your gallery."}},{"@type":"Question","name":"Can I download photos from a private TikTok account?","acceptedAnswer":{"@type":"Answer","text":"No. Private posts have no public link, so there is no file for any tool to reach."}}]}</script>
HTML,
            ],
            [
                'title' => 'How to Download an Instagram Profile Picture in Full Size',
                'slug' => 'download-instagram-profile-picture-full-size-hd-guide',
                'excerpt' => 'Instagram shows profile pictures tiny. Here is how to view and save a public DP at full size from a link — and why private ones cannot be fetched.',
                'featured_image' => 'images/blog/cover-download-instagram-profile-picture-full-size-hd-guide.svg',
                'meta_title' => 'Download Instagram Profile Picture Full Size (HD) | Save-Froms',
                'meta_description' => 'How to view and save a public Instagram profile picture (DP) at full size from a link, on phone or desktop — plus the honest limits on resolution and private accounts.',
                'content' => <<<'HTML'
<div class="note" data-sf-cta><strong>Want a bigger DP?</strong> Open a public profile or photo link with the <a href="/instagram-photo-downloader">Instagram photo downloader</a> to view and save the picture at the largest size Instagram serves. <em>Only save images you have permission to use.</em></div>

<p>Instagram shows a profile picture as a small circle, and tapping it just zooms the thumbnail — there is no built-in "save full size" button. So when people search for how to <strong>download an Instagram profile picture (DP) in full size or HD</strong>, they are really asking how to reach the larger image Instagram stores behind that tiny circle. Here is the honest how-to.</p>

<h2>Quick answer</h2>
<p>You cannot get more detail than Instagram actually serves — but you can get the <strong>largest version available</strong> instead of the shrunk thumbnail. Open the public profile or one of the person's public photos through a link-based tool, then save the image. It works on phone and desktop, with no app.</p>

<h2>How to save a public profile picture</h2>
<ol class="sf-steps">
<li><strong>Copy the link</strong><span>Open the person's profile in the Instagram app or on instagram.com and copy the profile URL (or the link to a public photo of theirs).</span></li>
<li><strong>Open the downloader</strong><span>Go to the <a href="/instagram-photo-downloader">Instagram photo downloader</a>.</span></li>
<li><strong>Paste and prepare</strong><span>Paste the link and let it read the public image.</span></li>
<li><strong>Save the picture</strong><span>Download the largest version offered. On iPhone it saves to Files; on Android to your gallery.</span></li>
</ol>

<h2>Why DPs still look small sometimes</h2>
<p>Instagram does not publish an unlimited-resolution master of every profile picture. The stored size depends on what the user uploaded and how Instagram processed it — if someone uploaded a small image, there is no 4K version hiding behind it. A tool returns the biggest copy that exists; it cannot invent pixels, so "HD" means "the full stored size," not "sharper than the original."</p>
<div class="sf-table-wrap"><table><thead><tr><th>You want</th><th>What is realistic</th></tr></thead><tbody>
<tr><td>Bigger than the thumbnail</td><td>Yes — the full stored profile image, far larger than the circle.</td></tr>
<tr><td>True 4K from a small upload</td><td>No — no tool can exceed the resolution the user uploaded.</td></tr>
<tr><td>A private account's DP</td><td>No — there is no public link to read.</td></tr>
</tbody></table></div>

<h2>Honest limits</h2>
<p>This only works for <strong>public</strong> accounts. If a profile is private, its picture has no public link, so no downloader or "DP viewer by username" can reach it — claims otherwise are best avoided. You are also limited to the resolution Instagram holds; some older or low-res uploads simply are not large. For a public photo (not the DP), the same tool saves it at full size — see the <a href="/blog/instagram-photo-download-full-size-hd-public-posts-guide">full-size Instagram photo guide</a>.</p>

<div class="note"><strong>Permission matters.</strong> A profile picture belongs to the person who posted it. Save it only when you have a legitimate reason and the right to use it — not to impersonate or re-publish.</div>

<h2>Frequently asked questions</h2>
<h3>How do I download an Instagram profile picture in full size?</h3>
<p>Open the public profile or one of the person's public photos through a link-based downloader and save the image. You get the largest size Instagram serves, far bigger than the on-screen circle.</p>
<h3>Can I download someone's DP by username?</h3>
<p>Only if the account is public — a public profile link resolves to the stored picture. Private accounts have no public image to fetch, whatever a "by username" tool promises.</p>
<h3>Can I save a profile picture from a private account?</h3>
<p>No. Private content has no public link, so there is nothing for any tool to read.</p>
<h3>Why does the profile picture still look small or soft?</h3>
<p>Because Instagram only stores the size the user uploaded. A tool returns the full stored image but cannot add detail that was never there.</p>
<h3>Does it work on a phone?</h3>
<p>Yes. It runs as a web page on iPhone and Android — images save to Files on iPhone and to your gallery on Android.</p>

<p><small>Published December 14, 2026. Save-Froms is an independent tool and is not affiliated with Instagram.</small></p>

<script type="application/ld+json">{"@context":"https://schema.org","@type":"FAQPage","mainEntity":[{"@type":"Question","name":"How do I download an Instagram profile picture in full size?","acceptedAnswer":{"@type":"Answer","text":"Open the public profile or one of the person's public photos through a link-based downloader and save the image. You get the largest size Instagram serves, far bigger than the on-screen circle."}},{"@type":"Question","name":"Can I download someone's DP by username?","acceptedAnswer":{"@type":"Answer","text":"Only if the account is public. A public profile link resolves to the stored picture; private accounts have no public image to fetch, whatever a by-username tool promises."}},{"@type":"Question","name":"Can I save a profile picture from a private account?","acceptedAnswer":{"@type":"Answer","text":"No. Private content has no public link, so there is nothing for any tool to read."}},{"@type":"Question","name":"Why does the profile picture still look small or soft?","acceptedAnswer":{"@type":"Answer","text":"Because Instagram only stores the size the user uploaded. A tool returns the full stored image but cannot add detail that was never there."}},{"@type":"Question","name":"Does it work on a phone?","acceptedAnswer":{"@type":"Answer","text":"Yes. It runs as a web page on iPhone and Android, saving images to Files on iPhone and to your gallery on Android."}}]}</script>
HTML,
            ],
        ];
    }
};
