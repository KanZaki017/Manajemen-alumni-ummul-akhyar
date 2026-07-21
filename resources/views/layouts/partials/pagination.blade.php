<style>
/* ===== PAGINATION ===== */
.pagination-bar {
    background: transparent;
    border: none;
    padding: 16px 20px 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    gap: 10px;
    flex-wrap: wrap;
}

.page-item {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: 1px solid #cbd5e1;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13.5px;
    font-weight: 700;
    color: #475569;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.2s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.02);
}

.page-item:hover,
.page-item.active {
    background: #4129f2;
    color: #fff;
    border-color: #4129f2;
    box-shadow: 0 4px 12px rgba(9, 30, 153, 0.4);
    transform: translateY(-2px);
}

.page-arrow {
    background: #fff;
    border: 1px solid #cbd5e1;
    color: #475569;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.2s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.02);
}

.page-arrow:hover { 
    background: #f1f5f9; 
    color: #1e293b;
}

.page-arrow.disabled { 
    opacity: 0.5; 
    pointer-events: none; 
    background: transparent;
    border-color: #e2e8f0;
}
</style>

<div class="pagination-bar">
    @if($paginator->onFirstPage())
        <span class="page-arrow disabled"><i class="bi bi-chevron-left"></i></span>
    @else
        <a class="page-arrow" href="{{ $paginator->previousPageUrl() }}"><i class="bi bi-chevron-left"></i></a>
    @endif

    @foreach($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
        <a class="page-item {{ $page == $paginator->currentPage() ? 'active' : '' }}"
           href="{{ $url }}">{{ $page }}</a>
    @endforeach

    @if($paginator->hasMorePages())
        <a class="page-arrow" href="{{ $paginator->nextPageUrl() }}"><i class="bi bi-chevron-right"></i></a>
    @else
        <span class="page-arrow disabled"><i class="bi bi-chevron-right"></i></span>
    @endif
</div>
