@extends('admin.layout')
@section('content')
<div class="page-head"><div><h1>{{ $pageTitle }}</h1><p>Landing &amp; tool page content and SEO. The URL is <code>/{{ $page->slug ?: 'slug' }}</code>.</p></div></div>
<form class="panel form-panel" method="POST" action="{{ $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store') }}">@csrf @if($page->exists)@method('PUT')@endif
<div class="form-grid">
<div class="field"><label>Title *</label><input name="title" value="{{ old('title', $page->title) }}" maxlength="190" required></div>
<div class="field"><label>Page slug *</label><input name="slug" value="{{ old('slug', $page->slug) }}" placeholder="how-to-download-videos"><span class="hint">Public URL at /slug. Generated from the title if left blank.</span></div>
<div class="field"><label>Eyebrow</label><input name="eyebrow" value="{{ old('eyebrow', $page->eyebrow) }}" maxlength="190" placeholder="Small label above the heading"></div>
<div class="field"><label>Display order</label><input name="sort_order" type="number" min="0" value="{{ old('sort_order', $page->sort_order ?? 0) }}"></div>
<div class="field full"><label>Heading (H1)</label><input name="heading" value="{{ old('heading', $page->heading) }}" maxlength="255" placeholder="Main page heading"></div>
<div class="field full"><label>Intro</label><textarea name="intro" maxlength="2000" placeholder="Short lead paragraph under the heading">{{ old('intro', $page->intro) }}</textarea></div>
<div class="field full"><label>Content</label><textarea id="page-content-editor" name="content">{{ old('content', $page->content) }}</textarea><span class="hint">Main body. Use headings, lists, links and formatted SEO content.</span></div>
<div class="field"><label>Meta title</label><input name="meta_title" maxlength="70" value="{{ old('meta_title', $page->meta_title) }}"></div>
<div class="field"><label>Meta description</label><textarea name="meta_description" maxlength="180">{{ old('meta_description', $page->meta_description) }}</textarea></div>
<div class="field full"><label>FAQ (JSON)</label><textarea name="faq_json" rows="8" style="font-family:ui-monospace,Menlo,Consolas,monospace;font-size:12px">{{ old('faq_json', json_encode($page->faq_items ?: [], JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE)) }}</textarea><span class="hint">A JSON array of <code>{"question": "...", "answer": "..."}</code> objects. Leave as <code>[]</code> for no FAQ. These power the on-page FAQ and its schema.</span></div>
<div class="field full check-field"><input id="is_active" name="is_active" type="checkbox" value="1" {{ old('is_active', $page->is_active) ? 'checked' : '' }}><label for="is_active" style="margin:0">Active (live on the website)</label></div>
</div>
<div class="form-actions"><a class="secondary-button" href="{{ route('admin.pages.index') }}">Cancel</a><button class="primary-button" type="submit"><i class="bi bi-check2-circle"></i>{{ $page->exists ? 'Update Page' : 'Add Page' }}</button></div>
</form>
@endsection
@push('scripts')<script src="https://cdn.jsdelivr.net/npm/tinymce@5.10.9/tinymce.min.js"></script><script>tinymce.init({selector:'#page-content-editor',height:420,menubar:true,plugins:'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table paste help wordcount',toolbar:'undo redo | formatselect | bold italic underline | alignleft aligncenter alignright | bullist numlist | link image media table | blockquote code fullscreen | removeformat',content_style:'body{font-family:Arial,sans-serif;font-size:16px;line-height:1.7;padding:15px}',relative_urls:false,remove_script_host:false});</script>@endpush
