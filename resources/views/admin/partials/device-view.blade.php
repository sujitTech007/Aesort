<div class="modalListViwe-box">
    <div class="tableStatusList mb-1">
        <div class="row justify-content-between px-3">
            <div class="col-md-6 d-flex justify-content-start align-items-center py-1">
                <h5>Device ID:</h5>
                <p>{{ $device->id }}</p>
            </div>
            <div class="col-md-6 d-flex justify-content-start align-items-center py-1">
                <h5>Site:</h5>
                <p>{{ $device->site?->name ?? 'Not assigned' }}</p>
            </div>
            <div class="col-md-6 d-flex justify-content-start align-items-center py-1">
                <h5>Site ID:</h5>
                <p>{{ $device->site_id ?? 'Not assigned' }}</p>
            </div>
            <div class="col-md-6 d-flex justify-content-start align-items-center py-1">
                <h5>Serial Number:</h5>
                <p>{{ $device->serial_number ?: 'Not provided' }}</p>
            </div>
            <div class="col-md-6 d-flex justify-content-start align-items-center py-1">
                <h5>Device Name:</h5>
                <p>{{ $device->name ?: 'Not provided' }}</p>
            </div>
            <div class="col-md-6 d-flex justify-content-start align-items-center py-1">
                <h5>Device Type:</h5>
                <p>{{ $device->type ?: 'Not provided' }}</p>
            </div>
            <div class="col-md-6 d-flex justify-content-start align-items-center py-1">
                <h5>Asset Name:</h5>
                <p>{{ $device->asset_name ?: 'Not provided' }}</p>
            </div>
            <div class="col-md-6 d-flex justify-content-start align-items-center py-1">
                <h5>Source Unit:</h5>
                <p>{{ $device->source_unit ?: 'Not provided' }}</p>
            </div>
            <div class="col-md-6 d-flex justify-content-start align-items-center py-1">
                <h5>Reading Interval:</h5>
                <p>{{ $device->reading_interval_minutes ? $device->reading_interval_minutes . ' minutes' : 'Not set' }}</p>
            </div>
            <div class="col-md-6 d-flex justify-content-start align-items-center py-1">
                <h5>Firmware Version:</h5>
                <p>{{ $device->firmware_version ?: 'Not provided' }}</p>
            </div>
            <div class="col-md-6 d-flex justify-content-start align-items-center py-1">
                <h5>Last Active:</h5>
                <p>{{ $device->last_active?->format('d M Y | h:i A') ?? 'No report received' }}</p>
            </div>
            <div class="col-md-6 d-flex justify-content-start align-items-center py-1">
                <h5>Installed At:</h5>
                <p>{{ $device->installed_at?->format('d M Y | h:i A') ?? 'Not recorded' }}</p>
            </div>
            <div class="col-md-6 d-flex justify-content-start align-items-center py-1">
                <h5>Status:</h5>
                <p>{{ ucfirst($device->status ?? 'unknown') }}</p>
            </div>
        </div>
    </div>
</div>
