<?php

use App\Models\BlogPost;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Fold 29 never-indexed duplicate posts into their tool page or indexed
 * sibling (2026-11-24).
 *
 * GSC coverage export, 24 Nov: 86 URLs are "Discovered – currently not
 * indexed" (never fetched), including the main tool pages, while Google
 * makes about 7 HTML requests a day. These 29 posts were in that queue or
 * newer, had zero impressions in three months, and each repeats a question
 * that a tool page or an indexed guide already answers. Taking them out
 * shortens the queue the tool pages are waiting in.
 *
 * The slug map lives in BlogPost::MERGED_INTO; BlogController::show sends
 * each old URL to its new page with a 301. Here the posts are unpublished
 * (kept as drafts, nothing is deleted) and every internal link to them is
 * pointed at the final page so the site does not link to redirects.
 */
class MergeUnindexedDuplicatePosts extends Migration
{
    /** table => column that can contain article links */
    private $linkColumns = [
        'blog_posts' => 'content',
        'landing_pages' => 'content',
        'supported_sites' => 'description',
        'homepage_seo_contents' => 'content',
        'faqs' => 'answer',
    ];

    public function up()
    {
        $now = now();
        $slugs = array_keys(BlogPost::MERGED_INTO);

        DB::table('blog_posts')->whereIn('slug', $slugs)->where('status', 'published')->update(['status' => 'draft', 'updated_at' => $now]);

        foreach ($this->linkColumns as $table => $column) {
            foreach (DB::table($table)->where($column, 'like', '%/blog/%')->get(['id', $column]) as $row) {
                $content = $row->$column;
                foreach ($slugs as $slug) {
                    $content = str_replace('href="/blog/'.$slug.'"', 'href="'.BlogPost::mergedPath($slug).'"', $content);
                }
                $content = $this->dropSelfLinks($table, $row->id, $content);
                if ($content !== $row->$column) {
                    DB::table($table)->where('id', $row->id)->update([$column => $content, 'updated_at' => $now]);
                }
            }
        }
    }

    /**
     * A tool page that used to link to a post now merged into it would link
     * to itself. Drop the two sentences that only announced such a guide and
     * unwrap any other self-link.
     */
    private function dropSelfLinks($table, $id, $content)
    {
        if (! in_array($table, ['landing_pages', 'supported_sites'], true)) {
            return $content;
        }
        $slug = DB::table($table)->where('id', $id)->value('slug');
        if ($slug === 'youtube-downloader') {
            $content = str_replace(' Our <a href="/youtube-downloader">YouTube URL guide</a> explains every link pattern in more detail.', '', $content);
        }
        if ($slug === 'youtube-shorts-downloader') {
            $content = str_replace(
                'The <a href="/youtube-shorts-downloader">Shorts on mobile guide</a> shows the full workflow with screenshots, and the <a href="/blog/video-resolution-vs-file-size-360p-720p-1080p">resolution and file-size guide</a> explains',
                'The <a href="/blog/video-resolution-vs-file-size-360p-720p-1080p">resolution and file-size guide</a> explains',
                $content
            );
        }

        return preg_replace('#<a href="/'.preg_quote($slug, '#').'">(.*?)</a>#s', '$1', $content);
    }

    /**
     * Republishes the posts. The rewritten internal links stay as they are:
     * they point at live pages either way.
     */
    public function down()
    {
        DB::table('blog_posts')->whereIn('slug', array_keys(BlogPost::MERGED_INTO))->where('status', 'draft')->update(['status' => 'published', 'updated_at' => now()]);
    }
}
