@if($agreements->hasPages())
    <div class="crm-users-pagination">
        <div class="crm-pagination-info">
            Showing
            <strong>{{ $agreements->firstItem() }}</strong>
            to
            <strong>{{ $agreements->lastItem() }}</strong>
            of
            <strong>{{ $agreements->total() }}</strong>
            agreements
        </div>

        <nav aria-label="Agreement pagination">
            <ul class="pagination crm-pagination mb-0">
                <li class="page-item {{ $agreements->onFirstPage() ? 'disabled' : '' }}">
                    <a href="{{ $agreements->previousPageUrl() ?? '#' }}" class="page-link" data-crm-pagination data-page="{{ $agreements->currentPage() - 1 }}" aria-label="Previous">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                </li>

                @foreach($agreements->getUrlRange(max(1, $agreements->currentPage() - 2), min($agreements->lastPage(), $agreements->currentPage() + 2)) as $page => $url)
                    <li class="page-item {{ $page == $agreements->currentPage() ? 'active' : '' }}">
                        <a href="{{ $url }}" class="page-link" data-crm-pagination data-page="{{ $page }}">{{ $page }}</a>
                    </li>
                @endforeach

                <li class="page-item {{ !$agreements->hasMorePages() ? 'disabled' : '' }}">
                    <a href="{{ $agreements->nextPageUrl() ?? '#' }}" class="page-link" data-crm-pagination data-page="{{ $agreements->currentPage() + 1 }}" aria-label="Next">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
@endif
