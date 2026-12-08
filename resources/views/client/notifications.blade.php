@php($pageTitle = 'Notifications / Alerts - Aesort')

@include('client.include.header')

<div class="page-content">
    <div class="container">
        <div class="row d-flex justify-content-between">
            <div class="col-md-3">
                @include('client/include.sidebar-nav')
            </div>
            <div class="col-md-9">
                <div class="page-content-col">
                    <div class="page-title-head d-flex align-items-center gap-2">
                        <div class="flex-grow-1">
                            <h4 class="fs-18 fw-bold mb-0 py-2">Notifications / Alerts</h4>
                        </div>
                    </div>

                    <div class="page-container p-0 mt-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="header-title">Your Alerts</h4>
                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle">
                                        <thead>
                                            <tr>
                                                <th scope="col">Alert</th>
                                                <th scope="col">Details</th>
                                                <th scope="col">Type</th>
                                                <th scope="col">Date</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($notifications as $notification)
                                                <tr>
                                                    <td>{{ $notification->title }}</td>
                                                    <td>{{ $notification->message }}</td>
                                                    <td>{{ ucfirst($notification->type) }}</td>
                                                    <td>{{ $notification->created_at ? $notification->created_at->format('d M Y, h:i A') : '-' }}</td>
                                                    <td>
                                                        <span class="badge {{ $notification->is_read ? 'bg-secondary' : 'bg-warning text-dark' }}">
                                                            {{ $notification->is_read ? 'Read' : 'Unread' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if(!$notification->is_read)
                                                            <form action="{{ route('client.notifications.read', $notification->id) }}" method="POST">
                                                                @csrf
                                                                <button type="submit" class="btn btn-sm btn-primary">Mark as read</button>
                                                            </form>
                                                        @else
                                                            <span class="text-muted">—</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted">No alerts yet.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                {{ $notifications->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('client.include.footer')
