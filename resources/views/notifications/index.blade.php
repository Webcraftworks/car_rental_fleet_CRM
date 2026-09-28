@extends('layouts.app')

@section('title', 'Notifications | Car Rental & Fleet CRM')

@section('content')
<div class="container-fluid">
    <div class="crm-module-header crm-animate-fade-up">
        <div>
            <h1 class="crm-page-title">Notifications</h1>
            <p class="crm-page-subtitle">Review all booking, fleet and account notifications.</p>
        </div>
        <button type="button" class="btn crm-secondary-btn" data-page-read-all>
            <i class="bi bi-check2-all me-1"></i>Mark all read
        </button>
    </div>

    <div class="crm-card crm-animate-fade-up p-3 p-md-4">
        <div class="crm-full-notification-list" data-full-notification-list>
            @forelse($notifications as $notification)
                <a
                    href="{{ $notification->link ?: '#' }}"
                    class="crm-full-notification-item {{ $notification->read_at ? '' : 'is-unread' }}"
                    data-full-notification
                    data-notification-id="{{ $notification->id }}"
                    data-notification-link="{{ $notification->link }}"
                >
                    <span class="crm-full-notification-icon"><i class="bi bi-bell"></i></span>
                    <span class="crm-full-notification-copy">
                        <strong>{{ $notification->title }}</strong>
                        <span>{{ $notification->message }}</span>
                        <small>{{ $notification->created_at?->diffForHumans() }}</small>
                    </span>
                    @if(!$notification->read_at)
                        <span class="crm-full-notification-status">Unread</span>
                    @endif
                </a>
            @empty
                <div class="text-muted py-4 text-center">No notifications available.</div>
            @endforelse
        </div>

        @if($notifications->hasPages())
            <div class="crm-users-pagination mt-4">
                <div class="crm-pagination-info">
                    Showing <strong>{{ $notifications->firstItem() }}</strong> to <strong>{{ $notifications->lastItem() }}</strong> of <strong>{{ $notifications->total() }}</strong> notifications
                </div>
                <nav aria-label="Notifications pagination">
                    <ul class="pagination crm-pagination mb-0">
                        <li class="page-item {{ $notifications->onFirstPage() ? 'disabled' : '' }}">
                            <a href="{{ $notifications->previousPageUrl() ?? '#' }}" class="page-link" aria-label="Previous"><i class="bi bi-chevron-left"></i></a>
                        </li>
                        @foreach($notifications->getUrlRange(max(1, $notifications->currentPage() - 2), min($notifications->lastPage(), $notifications->currentPage() + 2)) as $page => $url)
                            <li class="page-item {{ $page == $notifications->currentPage() ? 'active' : '' }}">
                                <a href="{{ $url }}" class="page-link">{{ $page }}</a>
                            </li>
                        @endforeach
                        <li class="page-item {{ !$notifications->hasMorePages() ? 'disabled' : '' }}">
                            <a href="{{ $notifications->nextPageUrl() ?? '#' }}" class="page-link" aria-label="Next"><i class="bi bi-chevron-right"></i></a>
                        </li>
                    </ul>
                </nav>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const list = document.querySelector('[data-full-notification-list]');
    const readAll = document.querySelector('[data-page-read-all]');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const readUrl = function (id) { return '{{ url('/notifications') }}/' + id + '/read'; };

    function markRead(item) {
        return fetch(readUrl(item.dataset.notificationId), {
            method: 'PATCH',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
        }).then(function (response) {
            if (!response.ok) throw new Error('Unable to mark notification as read');
            item.remove();
        });
    }

    list?.querySelectorAll('[data-full-notification]').forEach(function (item) {
        item.addEventListener('click', function (event) {
            if (!item.classList.contains('is-unread')) return;
            event.preventDefault();
            markRead(item).then(function () {
                if (item.dataset.notificationLink) window.location.href = item.dataset.notificationLink;
            });
        });
    });

    readAll?.addEventListener('click', function () {
        fetch('{{ route('notifications.read-all') }}', {
            method: 'PATCH',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
        }).then(function (response) {
            if (!response.ok) throw new Error('Unable to mark notifications as read');
            list?.querySelectorAll('.is-unread').forEach(function (item) { item.remove(); });
        });
    });
});
</script>
@endpush
