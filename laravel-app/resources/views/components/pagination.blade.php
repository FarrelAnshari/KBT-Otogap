@if ($paginator->hasPages())
<nav class="otogap-pagination" role="navigation" aria-label="Navigasi halaman">
  <div class="otogap-pagination__info tabular-nums">
    Menampilkan <strong>{{ $paginator->firstItem() }}</strong>–<strong>{{ $paginator->lastItem() }}</strong> dari <strong>{{ $paginator->total() }}</strong> hasil
  </div>

  <ul class="otogap-pagination__list">
    {{-- Previous Page Link --}}
    @if ($paginator->onFirstPage())
      <li>
        <span class="otogap-page-btn is-disabled" aria-disabled="true" aria-label="Halaman sebelumnya">
          <i data-lucide="chevron-left" class="icon-sm"></i>
        </span>
      </li>
    @else
      <li>
        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="otogap-page-btn" aria-label="Halaman sebelumnya">
          <i data-lucide="chevron-left" class="icon-sm"></i>
        </a>
      </li>
    @endif

    {{-- Pagination Elements --}}
    @foreach ($elements as $element)
      @if (is_string($element))
        <li><span class="otogap-page-dots">{{ $element }}</span></li>
      @endif

      @if (is_array($element))
        @foreach ($element as $page => $url)
          @if ($page == $paginator->currentPage())
            <li><span class="otogap-page-btn is-active tabular-nums" aria-current="page">{{ $page }}</span></li>
          @else
            <li><a href="{{ $url }}" class="otogap-page-btn tabular-nums">{{ $page }}</a></li>
          @endif
        @endforeach
      @endif
    @endforeach

    {{-- Next Page Link --}}
    @if ($paginator->hasMorePages())
      <li>
        <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="otogap-page-btn" aria-label="Halaman berikutnya">
          <i data-lucide="chevron-right" class="icon-sm"></i>
        </a>
      </li>
    @else
      <li>
        <span class="otogap-page-btn is-disabled" aria-disabled="true" aria-label="Halaman berikutnya">
          <i data-lucide="chevron-right" class="icon-sm"></i>
        </span>
      </li>
    @endif
  </ul>
</nav>
@endif
