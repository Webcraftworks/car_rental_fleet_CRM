@if($inspections->hasPages())
    <div class="crm-users-pagination">
        <div class="crm-pagination-info">
            Showing
            <strong>{{ $inspections->firstItem() }}</strong>
            to
            <strong>{{ $inspections->lastItem() }}</strong>
            of
            <strong>{{ $inspections->total() }}</strong>
            inspections
        </div>

        <nav aria-label="Vehicle inspection pagination">
            <ul class="pagination crm-pagination mb-0">
                <li class="page-item {{ $inspections->onFirstPage() ? 'disabled' : '' }}">
                    <a href="{{ $inspections->previousPageUrl() ?? '#' }}" class="page-link" data-crm-pagination data-page="{{ $inspections->currentPage() - 1 }}" aria-label="Previous">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                </li>

                @foreach($inspections->getUrlRange(max(1, $inspections->currentPage() - 2), min($inspections->lastPage(), $inspections->currentPage() + 2)) as $page => $url)
                    <li class="page-item {{ $page == $inspections->currentPage() ? 'active' : '' }}">
                        <a href="{{ $url }}" class="page-link" data-crm-pagination data-page="{{ $page }}">{{ $page }}</a>
                    </li>
                @endforeach

                <li class="page-item {{ !$inspections->hasMorePages() ? 'disabled' : '' }}">
                    <a href="{{ $inspections->nextPageUrl() ?? '#' }}" class="page-link" data-crm-pagination data-page="{{ $inspections->currentPage() + 1 }}" aria-label="Next">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
@endif
