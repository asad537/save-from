<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Adds the "WhatsApp Status Saver" keyword guide (2026-12-07).
 *
 * WhatsApp statuses are NOT public, URL-addressable media — they live only on
 * the device for 24 hours and have no shareable web link, so a browser tool
 * cannot fetch them from a pasted link the way it fetches YouTube or Instagram.
 * This page is therefore an honest guide: it ranks for the "whatsapp status
 * saver / download whatsapp status" intent and teaches the real methods
 * (view-then-copy from the .Statuses folder on Android, screen recording on
 * iPhone, re-saving your own status), while the paste box still works for any
 * genuine public media link the visitor has.
 */
return new class extends Migration
{
    public function up(): void
    {
        $content = <<<'HTML'
<h2>Can a website download a WhatsApp status?</h2>
<p>Not from a link. A WhatsApp status is private by design: it is visible only to the contacts the person chose, it disappears after 24 hours, and it has <strong>no public web address</strong> to paste into any online tool. The status you watch is stored only on your own phone while it plays. That is why a status cannot be fetched like a YouTube or Instagram link — there is simply no URL to fetch. The good news is you do not need one. Once you have viewed a status, the file is already on your device, and this guide shows exactly how to keep it.</p>
<div class="note"><strong>View the status first.</strong> A status you have not opened is not on your phone yet. Watch the photo or video fully in WhatsApp, then use one of the methods below before the 24-hour window ends.</div>
<h2>Save a WhatsApp status on Android (file manager)</h2>
<p>When you view a status, WhatsApp caches the file in a hidden folder. You can copy it straight to your gallery with the Files app that is already on your phone — no extra app, login or permission to a stranger's service.</p>
<div class="tool-steps"><div><strong>Watch the status</strong><span>Open Updates in WhatsApp and view the photo or video fully.</span></div><div><strong>Open Files</strong><span>Use the Files or File Manager app and turn on "Show hidden files".</span></div><div><strong>Find .Statuses</strong><span>Go to <code>Android/media/com.whatsapp/WhatsApp/Media/.Statuses</code> (older phones: <code>WhatsApp/Media/.Statuses</code>).</span></div><div><strong>Copy to gallery</strong><span>Copy the newest file into Pictures or Movies so it stays after 24 hours.</span></div></div>
<h2>Save a WhatsApp status on iPhone</h2>
<p>iPhone does not expose WhatsApp's hidden folder, so there is no file to copy. The reliable way is to capture what you already see on screen:</p>
<div class="tool-steps"><div><strong>Photo status</strong><span>Open the status and take a normal screenshot (Side + Volume Up).</span></div><div><strong>Video status</strong><span>Start the built-in Screen Recording from Control Centre, play the status, then stop.</span></div><div><strong>Trim it</strong><span>Open the recording in Photos and trim the start and end so only the status remains.</span></div><div><strong>Keep it</strong><span>The clip is saved to Photos and stays long after the status expires.</span></div></div>
<h2>Save your own WhatsApp status</h2>
<p>A status you posted yourself is the easiest case. Open <strong>My status</strong>, tap the three-dot menu on the item, and choose <strong>Save</strong> or <strong>Share</strong> — your own media always has a copy you can keep. For a photo or video you originally sent, the original is also still in your gallery or in the WhatsApp Images / Video folder.</p>
<h2>What you can and cannot keep</h2>
<p>You can save a status photo, a status video, an animated GIF or a status with a caption once you have viewed it on your device. You cannot pull a status you were never shown, a status from someone who is not your contact, or a status that has already passed its 24 hours — none of that media reaches your phone, and no tool can reach it either.</p>
<div class="note"><strong>Respect the person who posted it.</strong> A status shared with you is not a licence to repost it. Keep a status for your own offline viewing, and ask before you forward or publish someone else's photo or video.</div>
<h2>Looking for a public video instead?</h2>
<p>If what you really want is a public video that a WhatsApp contact linked to — a YouTube, Instagram, TikTok or Facebook clip — paste that original link in the box above and Save-Froms will list the formats it offers. The paste box is for public media URLs; the WhatsApp status itself is saved on your phone with the steps on this page.</p>
<h2>Frequently asked questions</h2>
<h3>Why can't I just paste a WhatsApp status link here?</h3><p>A status has no public link. It is shown only to chosen contacts and is deleted after 24 hours, so there is no web address for any tool to open. Save it from your own device instead, using the steps above.</p>
<h3>Will the person know I saved their status?</h3><p>No. WhatsApp shows the poster who viewed a status, but copying the already-downloaded file from your phone, screenshotting or screen recording is not reported to them.</p>
HTML;

        $faq = [
            ['question' => 'Can I download a WhatsApp status from a link?', 'answer' => 'No. A WhatsApp status has no public web address and is deleted after 24 hours, so there is nothing to paste. After you view a status its file is cached on your phone; save it from the .Statuses folder on Android, or screen record it on iPhone.'],
            ['question' => 'Where are viewed WhatsApp statuses stored on Android?', 'answer' => 'In a hidden folder at Android/media/com.whatsapp/WhatsApp/Media/.Statuses (older phones use WhatsApp/Media/.Statuses). Turn on "Show hidden files" in your file manager, then copy the file to your gallery.'],
            ['question' => 'How do I save a WhatsApp status on iPhone?', 'answer' => 'iPhone has no access to the hidden folder, so take a screenshot of a photo status or use the built-in Screen Recording for a video status, then trim it in Photos.'],
            ['question' => 'Will the poster know I saved their status?', 'answer' => 'No. WhatsApp reports who viewed a status, but it does not report copying the cached file, taking a screenshot or screen recording.'],
            ['question' => 'Do I need an app or an account to save a status?', 'answer' => 'No. The file is already on your phone once you have viewed the status, so your built-in Files app or screen recorder is enough — no extra app, login or sign-up.'],
        ];

        DB::table('landing_pages')->updateOrInsert(
            ['slug' => 'whatsapp-status-saver'],
            [
                'title' => 'WhatsApp Status Saver',
                'eyebrow' => 'WhatsApp Status Guide',
                'heading' => 'Save a [WhatsApp Status] to Your Phone',
                'intro' => 'Keep a WhatsApp status photo or video after the 24 hours are up. A status has no public link to paste — instead you save the file your phone already cached when you viewed it. This guide shows the file-manager method on Android, screen recording on iPhone, and how to save your own status.',
                'content' => $content,
                'meta_title' => 'WhatsApp Status Saver – Save Status Photos & Videos to Your Phone | Save-Froms',
                'meta_description' => 'Save a WhatsApp status to your gallery after it expires. A status has no link to paste — learn the real methods: copy it from the hidden .Statuses folder on Android, screen record it on iPhone, or save your own status. No app, no login.',
                'faq_items' => json_encode($faq, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                'is_active' => true,
                'sort_order' => 56,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }

    public function down(): void
    {
        DB::table('landing_pages')->where('slug', 'whatsapp-status-saver')->delete();
    }
};
