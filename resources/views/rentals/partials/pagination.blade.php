@if($rentals->hasPages())
    <div class="crm-users-pagination">
        <div class="crm-pagination-info">Showing <strong>{{ $rentals->firstItem() }}</strong> to <strong>{{ $rentals->lastItem() }}</strong> of <strong>{{ $rentals->total() }}</strong> bookings <span class="crm-hindi-translation">(बुकिंग)</span></div>
        <nav aria-label="Rentals pagination / बुकिंग पृष्ठांकन"><ul class="pagination crm-pagination mb-0">
            <li class="page-item {{ $rentals->onFirstPage() ? 'disabled' : '' }}"><a href="{{ $rentals->previousPageUrl() ?? '#' }}" class="page-link" data-rental-pagination data-page="{{ $rentals->currentPage() - 1 }}" aria-label="Previous / पिछला"><i class="bi bi-chevron-left"></i></a></li>
            @foreach($rentals->getUrlRange(max(1, $rentals->currentPage() - 2), min($rentals->lastPage(), $rentals->currentPage() + 2)) as $page => $url)
                <li class="page-item {{ $page == $rentals->currentPage() ? 'active' : '' }}"><a href="{{ $url }}" class="page-link" data-rental-pagination data-page="{{ $page }}">{{ $page }}</a></li>
            @endforeach
            <li class="page-item {{ !$rentals->hasMorePages() ? 'disabled' : '' }}"><a href="{{ $rentals->nextPageUrl() ?? '#' }}" class="page-link" data-rental-pagination data-page="{{ $rentals->currentPage() + 1 }}" aria-label="Next / अगला"><i class="bi bi-chevron-right"></i></a></li>
        </ul></nav>
    </div>
@endif