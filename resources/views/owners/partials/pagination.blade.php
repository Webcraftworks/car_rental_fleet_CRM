@if($owners->hasPages())
    <div class="crm-users-pagination">
        <div class="crm-pagination-info">
            Showing
            <strong>{{ $owners->firstItem() }}</strong>
            to
            <strong>{{ $owners->lastItem() }}</strong>
            of
            <strong>{{ $owners->total() }}</strong>
            owners
        </div>

        <nav aria-label="Owners pagination">
            <ul class="pagination crm-pagination mb-0">
                <li class="page-item {{ $owners->onFirstPage() ? 'disabled' : '' }}">
                    <a href="{{ $owners->previousPageUrl() ?? '#' }}" class="page-link" data-crm-pagination data-page="{{ $owners->currentPage() - 1 }}" aria-label="Previous">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                </li>

                @foreach($owners->getUrlRange(max(1, $owners->currentPage() - 2), min($owners->lastPage(), $owners->currentPage() + 2)) as $page => $url)
                    <li class="page-item {{ $page == $owners->currentPage() ? 'active' : '' }}">
                        <a href="{{ $url }}" class="page-link" data-crm-pagination data-page="{{ $page }}">{{ $page }}</a>
                    </li>
                @endforeach

                <li class="page-item {{ !$owners->hasMorePages() ? 'disabled' : '' }}">
                    <a href="{{ $owners->nextPageUrl() ?? '#' }}" class="page-link" data-crm-pagination data-page="{{ $owners->currentPage() + 1 }}" aria-label="Next">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
@endif
