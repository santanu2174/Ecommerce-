@extends('admin.layout.layout')

@section('content')
<div class="container-fluid py-4">

	<h2 class="mb-4 fw-bold text-dark">Banner Management</h2>
	<div class="card shadow-sm border-0 rounded-4">
		<div class="card-header bg-white border-bottom-0 d-flex justify-content-between align-items-center rounded-top-4">
			<span class="fw-semibold fs-5">Banners</span>
			@if($bannersModule['full_access'] ?? false)
				<a href="{{ route('admin.banners.create') }}" class="btn btn-primary px-4 py-2">
					<i class="bi bi-plus-circle"></i> Add Banner
				</a>
			@endif
		</div>
		<div class="card-body p-4">
			@if(session('success'))
				<div class="alert alert-success">{{ session('success') }}</div>
			@endif
			@if(session('error'))
				<div class="alert alert-danger">{{ session('error') }}</div>
			@endif
			<div id="toggle-error" class="alert alert-danger d-none"></div>

			<div class="table-responsive">
				<table class="table table-bordered align-middle mb-0">
					<thead class="table-light">
						<tr>
							<th scope="col" class="text-center" style="width: 60px;">Id</th>
							<th scope="col">Image</th>
							<th scope="col">Type</th>
							<th scope="col">Link</th>
							<th scope="col">Title</th>
							<th scope="col">Alt</th>
							<th scope="col">Sort</th>
							<th scope="col" class="text-center" style="width: 120px;">Status</th>
							<th scope="col" class="text-center" style="width: 120px;">Actions</th>
						</tr>
					</thead>
					<tbody>
						@forelse($banners as $banner)
							<tr>
								<td class="text-center">{{ $banner->id }}</td>
								<td>
									@if($banner->image)
										<img src="{{ asset('front/images/banners/' . $banner->image) }}" alt="{{ $banner->title }}" style="max-width: 120px; max-height: 60px;">
									@else
										N/A
									@endif
								</td>
								<td>{{ $banner->type ?? '-' }}</td>
								<td>{{ $banner->link ?? '-' }}</td>
								<td>{{ $banner->title ?? '-' }}</td>
								<td>{{ $banner->alt ?? '-' }}</td>
								<td>{{ $banner->sort ?? '-' }}</td>
								<td class="text-center">
									@if($bannersModule['edit_access'] ?? false)
										<button type="button" class="btn btn-sm btn-secondary toggle-banner-btn {{ $banner->status ? 'btn-success' : 'btn-danger' }} px-3" data-id="{{ $banner->id }}" data-status="{{ $banner->status }}" title="Toggle Status">
											<i class="bi bi-toggle-{{ $banner->status ? 'on' : 'off' }}"></i> {{ $banner->status ? 'Active' : 'Inactive' }}
										</button>
									@else
										<span class="badge {{ $banner->status ? 'bg-success' : 'bg-danger' }} px-3 py-2">{{ $banner->status ? 'Active' : 'Inactive' }}</span>
									@endif
								</td>
								<td class="text-center">
									<div class="d-inline-flex gap-2">
										@if($bannersModule['edit_access'] ?? false)
											<!-- Toggle Button -->
											<button type="button" class="btn btn-sm btn-secondary toggle-banner-btn" data-id="{{ $banner->id }}" data-status="{{ $banner->status }}" title="Toggle">
												<i class="bi bi-toggle-{{ $banner->status ? 'on' : 'off' }}"></i>
											</button>
											<!-- Edit Button -->
											<a href="{{ route('admin.banners.edit', $banner->id) }}" class="btn btn-sm btn-link text-primary" title="Edit">
												<i class="bi bi-pencil-square fs-5"></i>
											</a>
										@endif
										@if($bannersModule['full_access'] ?? false)
											<form method="POST" action="{{ route('admin.banners.destroy', $banner->id) }}" style="display:inline;" class="delete-banner-form">
												@csrf
												@method('DELETE')
												<button type="button" class="btn btn-sm btn-link text-danger delete-banner-btn" title="Delete">
													<i class="bi bi-trash fs-5"></i>
												</button>
											</form>
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
	document.querySelectorAll('.delete-banner-btn').forEach(function(btn) {
		btn.addEventListener('click', function(e) {
			e.preventDefault();
			const form = btn.closest('form');
			Swal.fire({
				title: 'Are you sure?',
				text: 'This will permanently delete the banner.',
				icon: 'warning',
				showCancelButton: true,
				confirmButtonColor: '#d33',
				cancelButtonColor: '#3085d6',
				confirmButtonText: 'Yes, delete it!'
			}).then((result) => {
				if (result.isConfirmed) {
					form.submit();
				}
			});
		});
	});
</script>
@endsection
										@endif
									</div>
								</td>
							</tr>
						@empty
							<tr>
								<td colspan="5" class="text-center text-muted">No banners found.</td>
							</tr>
						@endforelse
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>
@endsection
@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
	   $('.toggle-banner-btn').on('click', function() {
		var btn = $(this);
		var id = btn.data('id');
		var status = btn.data('status') == 1 ? 0 : 1;
		$.ajax({
			url: "{{ route('admin.banners.toggleStatus') }}",
			type: 'POST',
			data: {
				_token: '{{ csrf_token() }}',
				id: id,
				status: status
			},
			success: function(response) {
				btn.data('status', response.status);
				btn.find('i').attr('class', 'bi bi-toggle-' + (response.status == 1 ? 'on' : 'off'));
				// Update status cell
				var statusCell = btn.closest('tr').find('.status-toggle-btn');
				if(response.status == 1) {
					statusCell.removeClass('btn-danger').addClass('btn-success').text('Active').data('status', 'Active');
				} else {
					statusCell.removeClass('btn-success').addClass('btn-danger').text('Inactive').data('status', 'Inactive');
				}
			},
			error: function(xhr, status, error) {
				var msg = 'Toggle failed: ' + (xhr.responseText ? xhr.responseText : error);
				$('#toggle-error').removeClass('d-none').text(msg);
			}
		});
	});
});
</script>
@endsection
