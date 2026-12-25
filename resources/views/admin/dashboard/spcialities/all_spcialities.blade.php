@extends('admin.admin_master')
@section('admin')

<div class="content container-fluid">

	<!-- Page Header -->
	<div class="page-header">
		<div class="row">
			<div class="col-sm-7 col-auto">
				<h3 class="page-title">Specialities</h3>
				<ul class="breadcrumb">
					<li class="breadcrumb-item"><a href="{{ route('agent.dashboard') }}">Dashboard</a></li>
					<li class="breadcrumb-item active">Specialities</li>
				</ul>
			</div>
			<div class="col-sm-5 col">
				<a href="#Add_Specialities_details" data-bs-toggle="modal" class="btn btn-primary float-end mt-2">Add</a>
			</div>
		</div>
	</div>
	<!-- /Page Header -->

	@if (session('success'))
		<div class="alert alert-success alert-dismissible fade show" role="alert">
			{{ session('success') }}
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		</div>
	@endif

	@if ($errors->any())
		<div class="alert alert-danger alert-dismissible fade show" role="alert">
			<ul class="mb-0 ps-3">
				@foreach ($errors->all() as $error)
					<li>{{ $error }}</li>
				@endforeach
			</ul>
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		</div>
	@endif

	<div class="row">
		<div class="col-sm-12">
			<div class="card">
				<div class="card-body">
					<div class="table-responsive">
						<table class="datatable table table-hover table-center mb-0">
							<thead>
								<tr>
									<th>#</th>
									<th>Specialities</th>
									<th class="text-end">Actions</th>
								</tr>
							</thead>
							<tbody>
								{{-- No "empty" row here: DataTables shows its own "No data available" message. --}}
								@foreach ($specialities as $speciality)
									<tr>
										<td>#SP{{ str_pad($speciality->id, 3, '0', STR_PAD_LEFT) }}</td>
										<td>
											<h2 class="table-avatar">
												<span class="avatar avatar-sm me-2">
													@if ($speciality->image)
														<img class="avatar-img" src="{{ asset('storage/'.$speciality->image) }}" alt="{{ $speciality->name }}">
													@else
														<span class="avatar-title rounded bg-primary-light">{{ strtoupper(mb_substr($speciality->name, 0, 1)) }}</span>
													@endif
												</span>
												<span>{{ $speciality->name }}</span>
											</h2>
										</td>
										<td class="text-end">
											<div class="actions">
												<a class="btn btn-sm bg-success-light" href="#edit_specialities_details" data-bs-toggle="modal"
													data-id="{{ $speciality->id }}"
													data-name="{{ $speciality->name }}"
													data-image="{{ $speciality->image ? asset('storage/'.$speciality->image) : '' }}"
													data-url="{{ route('agent.spcialities.update', $speciality->id) }}">
													<i class="fe fe-pencil"></i> Edit
												</a>
												<a class="btn btn-sm bg-danger-light" href="#delete_modal" data-bs-toggle="modal"
													data-name="{{ $speciality->name }}"
													data-url="{{ route('agent.spcialities.destroy', $speciality->id) }}">
													<i class="fe fe-trash"></i> Delete
												</a>
											</div>
										</td>
									</tr>
								@endforeach
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>

</div>

<!-- Add Modal -->
<div class="modal fade" id="Add_Specialities_details" aria-hidden="true" role="dialog">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Add Specialities</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form action="{{ route('agent.spcialities.store') }}" method="POST" enctype="multipart/form-data">
					@csrf
					<input type="hidden" name="form_type" value="add">
					@php $addFailed = old('form_type') === 'add'; @endphp
					<div class="row">
						<div class="col-12 col-sm-6">
							<div class="mb-3">
								<label class="mb-2" for="add_name">Specialities</label>
								<input type="text" id="add_name" name="name" value="{{ $addFailed ? old('name') : '' }}" maxlength="255"
									class="form-control @if ($addFailed && $errors->has('name')) is-invalid @endif"
									placeholder="Enter speciality name" required>
								@if ($addFailed)
									@error('name') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
								@endif
							</div>
						</div>
						<div class="col-12 col-sm-6">
							<div class="mb-3">
								<label class="mb-2" for="add_image">Image</label>
								<input type="file" id="add_image" name="image" accept="image/jpeg,image/png,image/gif,image/webp"
									class="form-control @if ($addFailed && $errors->has('image')) is-invalid @endif">
								@if ($addFailed)
									@error('image') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
								@endif
							</div>
						</div>
					</div>
					<button type="submit" class="btn btn-primary w-100">Save</button>
				</form>
			</div>
		</div>
	</div>
</div>
<!-- /Add Modal -->

<!-- Edit Details Modal -->
<div class="modal fade" id="edit_specialities_details" aria-hidden="true" role="dialog">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Edit Specialities</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				@php $editFailed = old('form_type') === 'edit'; @endphp
				<form id="editForm" method="POST" enctype="multipart/form-data"
					action="{{ $editFailed && old('edit_id') ? route('agent.spcialities.update', old('edit_id')) : '' }}">
					@csrf
					@method('PUT')
					<input type="hidden" name="form_type" value="edit">
					<input type="hidden" name="edit_id" id="editId" value="{{ $editFailed ? old('edit_id') : '' }}">
					<div class="row">
						<div class="col-12 col-sm-6">
							<div class="mb-3">
								<label class="mb-2" for="editName">Specialities</label>
								<input type="text" id="editName" name="name" value="{{ $editFailed ? old('name') : '' }}" maxlength="255"
									class="form-control @if ($editFailed && $errors->has('name')) is-invalid @endif" required>
								@if ($editFailed)
									@error('name') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
								@endif
							</div>
						</div>
						<div class="col-12 col-sm-6">
							<div class="mb-3">
								<label class="mb-2" for="editImage">Image <small class="text-muted">(leave blank to keep current)</small></label>
								<input type="file" id="editImage" name="image" accept="image/jpeg,image/png,image/gif,image/webp"
									class="form-control @if ($editFailed && $errors->has('image')) is-invalid @endif">
								@if ($editFailed)
									@error('image') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
								@endif
							</div>
						</div>
						<div class="col-12 mb-3" id="editImagePreviewWrap" style="display: none;">
							<label class="mb-2 d-block">Current image</label>
							<img id="editImagePreview" src="" alt="Current image" class="rounded" style="max-height: 60px;">
						</div>
					</div>
					<button type="submit" class="btn btn-primary w-100">Update</button>
				</form>
			</div>
		</div>
	</div>
</div>
<!-- /Edit Details Modal -->

<!-- Delete Modal -->
<div class="modal fade" id="delete_modal" aria-hidden="true" role="dialog">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-body">
				<div class="form-content p-2">
					<h4 class="modal-title">Delete</h4>
					<p class="mb-4">Are you sure you want to delete <strong id="deleteName">this speciality</strong>?</p>
					<form id="deleteForm" action="" method="POST" class="d-inline">
						@csrf
						@method('DELETE')
						<button type="submit" class="btn btn-primary">Yes, Delete</button>
					</form>
					<button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- /Delete Modal -->

@endsection

@push('styles')
	<!-- Datatables CSS -->
	<link rel="stylesheet" href="{{ asset('admin/assets/plugins/datatables/datatables.min.css') }}">
@endpush

@push('plugin-scripts')
	<!-- Datatables JS (script.js turns .datatable tables into DataTables) -->
	<script src="{{ asset('admin/assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
	<script src="{{ asset('admin/assets/plugins/datatables/datatables.min.js') }}"></script>
@endpush

@push('scripts')
<script>
	(function () {
		// Fill the edit modal from the clicked row.
		document.getElementById('edit_specialities_details').addEventListener('show.bs.modal', function (event) {
			const btn = event.relatedTarget;
			if (!btn) return; // reopened after a validation error: keep the old input

			document.getElementById('editForm').action = btn.dataset.url;
			document.getElementById('editId').value = btn.dataset.id;
			document.getElementById('editName').value = btn.dataset.name;
			document.getElementById('editImage').value = '';

			const wrap = document.getElementById('editImagePreviewWrap');
			if (btn.dataset.image) {
				document.getElementById('editImagePreview').src = btn.dataset.image;
				wrap.style.display = '';
			} else {
				wrap.style.display = 'none';
			}
		});

		// Point the delete form at the clicked row.
		document.getElementById('delete_modal').addEventListener('show.bs.modal', function (event) {
			const btn = event.relatedTarget;
			document.getElementById('deleteForm').action = btn.dataset.url;
			document.getElementById('deleteName').textContent = btn.dataset.name;
		});

		// After a failed save, reopen the form that failed so its errors are visible.
		@if (old('form_type') === 'add')
			bootstrap.Modal.getOrCreateInstance(document.getElementById('Add_Specialities_details')).show();
		@elseif (old('form_type') === 'edit' && old('edit_id'))
			bootstrap.Modal.getOrCreateInstance(document.getElementById('edit_specialities_details')).show();
		@endif
	})();
</script>
@endpush
