@if($vehicles->hasPages())
    <div class="crm-users-pagination">
        <div class="crm-pagination-info">
            Showing <strong>{{ $vehicles->firstItem() }}</strong> to <strong>{{ $vehicles->lastItem() }}</strong>
            of <strong>{{ $vehicles->total() }}</strong> vehicles
        </div>
        <nav aria-label="Vehicles pagination">
            <ul class="pagination crm-pagination mb-0">
                <li class="page-item {{ $vehicles->onFirstPage() ? 'disabled' : '' }}">
                    <a href="{{ $vehicles->previousPageUrl() ?? '#' }}" class="page-link" data-crm-pagination data-page="{{ $vehicles->currentPage() - 1 }}" aria-label="Previous">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                </li>
                @foreach($vehicles->getUrlRange(max(1, $vehicles->currentPage() - 2), min($vehicles->lastPage(), $vehicles->currentPage() + 2)) as $page => $url)
                    <li class="page-item {{ $page == $vehicles->currentPage() ? 'active' : '' }}">
                        <a href="{{ $url }}" class="page-link" data-crm-pagination data-page="{{ $page }}">{{ $page }}</a>
                    </li>
                @endforeach
                <li class="page-item {{ !$vehicles->hasMorePages() ? 'disabled' : '' }}">
                    <a href="{{ $vehicles->nextPageUrl() ?? '#' }}" class="page-link" data-crm-pagination data-page="{{ $vehicles->currentPage() + 1 }}" aria-label="Next">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
@endif