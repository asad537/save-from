---
# Dev.to front matter — on Medium, ignore this block and just paste the body below.
title: "Everything I wish I'd known before downloading online videos"
published: false
description: "The honest version — what a 'video downloader' can and can't do, why half of them fail, and the stuff nobody tells you about stories, photos and the law."
tags: webdev, tools, productivity, beginners
canonical_url: ""
---

# Everything I wish I'd known before downloading online videos

I've spent more time than I'd like to admit trying to save videos off the internet — a talk I wanted to keep, a clip I was in, a reel a friend sent that vanished a day later. Along the way I learned that almost every "video downloader" page is quietly lying to you, and that the few honest ones all work the same boring, reliable way.

Here's the version I wish someone had handed me at the start.

## A downloader can only see what a public link already shows

This is the single idea that explains everything else. A browser-based downloader doesn't "hack" anything. It reads the same public page you can open, finds the media the page points to, and hands you the file. That's it.

So:

- If a video is **private, paid, or behind a login**, there is no public file to fetch — no tool can reach it, full stop.
- If the uploader only published 720p, you cannot magically get 4K. "HD downloader" doesn't mean "upscaler."
- Any site that asks for your **platform password** is a red flag. A real downloader never needs it, because it only ever touches public content.

Once that clicked for me, I stopped falling for the "download ANY private video!!" sites. They can't do it. They're either lying or phishing.

## Why half of them just... fail

If you've ever watched a downloader spin on "Preparing…" forever, or throw a 403, it's usually not your device. It's the link, or a busy/blocked backend on their side. I wrote up the practical fixes elsewhere, but the short version: try the canonical share link, drop tracking junk from the URL, and if a site is permanently stuck, it's probably their server, not you. There's a decent [breakdown of the "preparing / 403" failures](https://save-froms.net/blog/savefrom-not-working-link-preparing-403-fixes) that saved me a few times.

Also: you do **not** need a browser extension for any of this. I used to install one, it broke every few months, and it wanted permission to "read and change all your data on every site." A plain web page does the same job with none of that — here's [the no-extension approach](https://save-froms.net/blog/video-downloader-no-chrome-extension-needed-guide).

## The formats, demystified

- **MP4** — the safe default. Plays on phones, TVs, editors. Pick this unless you have a reason not to.
- **WEBM** — sometimes holds the highest resolution, but fewer apps open it.
- **MP3** — audio only. Great for talks, music, podcasts.
- **JPG** — surprise: photo posts and slideshows give you images, not a video.

That last one tripped me up. Not everything is a video.

## Stories are a different animal

This is the one that actually taught me something. Stories on Instagram, Facebook and Snapchat **delete themselves after 24 hours**. There's no cache, no archive — once it's gone, it's gone. So if you want to keep one, you have to grab it the same day, while the public link still resolves. Private accounts? Still unreachable, same as everything else. The honest walkthrough for [saving a public story before it disappears](https://save-froms.net/blog/savefrom-story-downloader) matches what I found by trial and error.

## Photos and profile pictures

Two niche things worth knowing:

- TikTok "photo mode" posts and slideshows save as **images**, optionally with the sound as a separate MP3 — not as one video. Here's [how TikTok photo posts actually download](https://save-froms.net/blog/download-tiktok-photos-slideshow-guide).
- Instagram shows profile pictures as a tiny circle, but it stores a larger version — you can pull [the full-size profile picture](https://save-froms.net/blog/download-instagram-profile-picture-full-size-hd-guide), though you can't exceed whatever the person originally uploaded.

## The part everyone skips: is this even legal?

Short answer: downloading a clip is rarely a crime by itself — what matters is **copyright** and the **platform's terms**. Saving your own uploads, public-domain or Creative-Commons media, or content you have permission to use is the clean case. Re-uploading or selling someone else's work is where it goes wrong. If you want the per-platform version (what YouTube, Instagram, TikTok and Facebook each say), there's a solid [plain-English legality guide](https://save-froms.net/blog/is-it-legal-to-download-online-videos-uk-guide). (Not legal advice — just know the line exists.)

## My ten-second safety test for any "free downloader"

1. It never asks for your platform login or password.
2. It doesn't push you to install an `.exe` or a "special player."
3. It's upfront that it only handles **public** content.
4. No "allow notifications" traps or endless redirects.

If a site fails any of those, I close the tab.

## What I actually use

After trying a pile of them, I settled on a browser-based tool that's honest about its limits: [Save-Froms](https://save-froms.net/). No sign-up, nothing to install, and you paste a public link into [the all-in-one downloader](https://save-froms.net/download-video) and it shows only the formats that genuinely exist for that link. It covers the usual suspects — [Facebook](https://save-froms.net/facebook-downloader), [Pinterest](https://save-froms.net/pinterest-downloader), and the rest — without pretending it can do the impossible.

That honesty is the whole point. The best downloader isn't the one that promises everything. It's the one that tells you the truth about what a public link can and can't give you — and then quietly gives it to you.

---

*Written from my own trial-and-error. I'm not affiliated with any platform. Save only content you own or have permission to use.*
