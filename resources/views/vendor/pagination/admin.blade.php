@if ($paginator->hasPages())
    <nav class="adm-pager" role="navigation" aria-label="Pagination">
        <p class="adm-pager-info">Showing {{ $paginator->firstItem() }}&ndash;{{ $paginator->lastItem() }} of {{ $paginator->total() }}</p>
        <div class="adm-pager-links">
            @if ($paginator->onFirstPage())
                <span class="adm-page is-disabled" aria-disabled="true" aria-label="Previous"><i class="bi bi-chevron-left"></i></span>
            @else
                <a class="adm-page" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous"><i class="bi bi-chevron-left"></i></a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="adm-gap" aria-hidden="true">{{ $element }}</span>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="adm-page is-active" aria-current="page">{{ $page }}</span>
                        @else
                            <a class="adm-page" href="{{ $url }}" aria-label="Go to page {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a class="adm-page" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next"><i class="bi bi-chevron-right"></i></a>
            @else
                <span class="adm-page is-disabled" aria-disabled="true" aria-label="Next"><i class="bi bi-chevron-right"></i></span>
            @endif
        </div>
    </nav>
    <style>
    .adm-pager{display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap}
    .adm-pager-info{margin:0;color:#7b8da5;font-size:12px;font-weight:600}
    .adm-pager-links{display:flex;align-items:center;gap:6px;flex-wrap:wrap}
    .adm-page{display:inline-flex;align-items:center;justify-content:center;min-width:34px;height:34px;padding:0 10px;border:1px solid #d9e4f1;border-radius:8px;background:#fff;color:#43617f;font-size:13px;font-weight:700;line-height:1;text-decoration:none;transition:.15s}
    .adm-page i{font-size:14px;line-height:1}
    .adm-page:hover{border-color:#88b3fa;color:#2166f3}
    .adm-page.is-active{background:#2166f3;border-color:#2166f3;color:#fff;box-shadow:0 6px 16px #2166f329}
    .adm-page.is-disabled{color:#c2cede;background:#f7fafd;cursor:default}
    .adm-gap{padding:0 4px;color:#9aabc0;font-size:13px}
    </style>
@endif
