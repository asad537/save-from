<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\HomepageContent;

/**
 * Add a contextual, anchor-text internal link to the Snapchat Spotlight page
 * inside the homepage "Which video downloader page should you use?" table.
 * (The auto platform icon grid and the supported-sites hub already link it.)
 * Idempotent: only inserts the row when it is not already present.
 */
return new class extends Migration
{
    private string $twitchRow = '<tr><td><a href="/twitch-downloader">Twitch clip downloader</a></td><td>clips.twitch.tv and public VOD links</td><td>MP4 clips and VODs before they expire</td><td>—</td></tr>';

    private string $snapRow = '<tr><td><a href="/snapchat-downloader">Snapchat Spotlight downloader</a></td><td>public snapchat.com Spotlight links</td><td>One vertical MP4 per Spotlight video</td><td>—</td></tr>';

    public function up(): void
    {
        $hc = HomepageContent::where('is_active', true)->first();
        if (!$hc) {
            return;
        }
        $content = (string) $hc->content;
        if (strpos($content, '/snapchat-downloader') !== false) {
            return; // already linked
        }
        if (strpos($content, $this->twitchRow) !== false) {
            $hc->content = str_replace($this->twitchRow, $this->twitchRow."\n".$this->snapRow, $content);
            $hc->save();
        }
    }

    public function down(): void
    {
        $hc = HomepageContent::where('is_active', true)->first();
        if (!$hc) {
            return;
        }
        $hc->content = str_replace("\n".$this->snapRow, '', (string) $hc->content);
        $hc->content = str_replace($this->snapRow, '', $hc->content);
        $hc->save();
    }
};
