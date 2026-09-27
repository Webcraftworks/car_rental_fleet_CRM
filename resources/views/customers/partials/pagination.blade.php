@if($customers->hasPages())
    <div class="crm-users-pagination">
        <div class="crm-pagination-info">Showing <strong>{{ $customers->firstItem() }}</strong> to <strong>{{ $customers->lastItem() }}</strong> of <strong>{{ $customers->total() }}</strong> customers <span class="crm-hindi-translation">(कुल ग्राहक)</span></div>
        <nav aria-label="Customers pagination">
            <ul class="pagination crm-pagination mb-0">
                <li class="page-item {{ $customers->onFirstPage() ? 'disabled' : '' }}"><a href="{{ $customers->previousPageUrl() ?? '#' }}" class="page-link" data-customer-pagination data-page="{{ $customers->currentPage() - 1 }}" aria-label="Previous"><i class="bi bi-chevron-left"></i></a></li>
                @foreach($customers->getUrlRange(max(1, $customers->currentPage() - 2), min($customers->lastPage(), $customers->currentPage() + 2)) as $page => $url)
                    <li class="page-item {{ $page == $customers->currentPage() ? 'active' : '' }}"><a href="{{ $url }}" class="page-link" data-customer-pagination data-page="{{ $page }}">{{ $page }}</a></li>
                @endforeach
                <li class="page-item {{ !$customers->hasMorePages() ? 'disabled' : '' }}"><a href="{{ $customers->nextPageUrl() ?? '#' }}" class="page-link" data-customer-pagination data-page="{{ $customers->currentPage() + 1 }}" aria-label="Next"><i class="bi bi-chevron-right"></i></a></li>
            </ul>
        </nav>
    </div>
@endif