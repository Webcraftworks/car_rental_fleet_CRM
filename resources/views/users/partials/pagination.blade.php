@if($users->hasPages())
    <div class="crm-users-pagination">

        <div class="crm-pagination-info">
            Showing <span class="crm-hindi-translation">(दिखा रहे हैं)</span>
            <strong>{{ $users->firstItem() }}</strong>
            to <span class="crm-hindi-translation">(से)</span>
            <strong>{{ $users->lastItem() }}</strong>
            of <span class="crm-hindi-translation">(में से)</span>
            <strong>{{ $users->total() }}</strong>
            users <span class="crm-hindi-translation">(उपयोगकर्ता)</span>
        </div>

        <nav aria-label="Users pagination / उपयोगकर्ता पृष्ठांकन">
            <ul class="pagination crm-pagination mb-0">

                {{-- Previous --}}
                <li class="page-item {{ $users->onFirstPage() ? 'disabled' : '' }}">
                    <a href="{{ $users->previousPageUrl() ?? '#' }}"
                       class="page-link"
                       data-crm-pagination
                       data-page="{{ $users->currentPage() - 1 }}"
                       aria-label="Previous / पिछला">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                </li>

                {{-- Pages --}}
                @foreach($users->getUrlRange(
                    max(1, $users->currentPage() - 2),
                    min($users->lastPage(), $users->currentPage() + 2)
                ) as $page => $url)

                    <li class="page-item {{ $page == $users->currentPage() ? 'active' : '' }}">
                        <a href="{{ $url }}"
                           class="page-link"
                           data-crm-pagination
                           data-page="{{ $page }}">
                            {{ $page }}
                        </a>
                    </li>

                @endforeach

                {{-- Next --}}
                <li class="page-item {{ !$users->hasMorePages() ? 'disabled' : '' }}">
                    <a href="{{ $users->nextPageUrl() ?? '#' }}"
                       class="page-link"
                       data-crm-pagination
                       data-page="{{ $users->currentPage() + 1 }}"
                       aria-label="Next / अगला">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </li>

            </ul>
        </nav>

    </div>
@endif
