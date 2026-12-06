<!DOCTYPE html>
<html lang="en">
    @include('partials.header')

    <body class="sb-nav-fixed">
        @include('partials.navbar')
        @include('partials.sidebar')

        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Departments</h1>

                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Departments</li>
                    </ol>

                    @if (session('success'))
                        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="card mb-4">
                        <div class="card-header"><i class="fas fa-building me-1"></i> Department List</div>
                        <div class="card-body">
                            <button class="btn btn-primary mb-3" type="button" data-bs-toggle="modal" data-bs-target="#createDepartmentModal">
                                <i class="fas fa-plus me-1"></i> Add Department
                            </button>

                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Department Code</th>
                                            <th>College Name</th>
                                            <th>Description</th>
                                            <th>Profiles</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($departments as $department)
                                            <tr>
                                                <td>{{ $department->code }}</td>
                                                <td>{{ $department->collegename }}</td>
                                                <td>{{ $department->description ?? '—' }}</td>
                                                <td>{{ $department->student_employees_count }}</td>
                                                <td>
                                                    <button class="btn btn-warning btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#editDepartmentModal-{{ $department->id }}">Edit</button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="5" class="text-center">No departments found.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="createDepartmentModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog"><div class="modal-content">
                            <form action="{{ route('departments.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="_form" value="create">
                                <div class="modal-header"><h5 class="modal-title">Add Department</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body">
                                    <div class="mb-3"><label for="createDepartmentCode" class="form-label">Department Code</label><input id="createDepartmentCode" class="form-control" type="text" name="code" value="{{ old('_form') === 'create' ? old('code') : '' }}" required></div>
                                    <div class="mb-3"><label for="createCollegeName" class="form-label">College Name</label><input id="createCollegeName" class="form-control" type="text" name="collegename" value="{{ old('_form') === 'create' ? old('collegename') : '' }}" required></div>
                                    <div class="mb-3"><label for="createDescription" class="form-label">Description</label><textarea id="createDescription" class="form-control" name="description">{{ old('_form') === 'create' ? old('description') : '' }}</textarea></div>
                                </div>
                                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary" type="submit">Save Department</button></div>
                            </form>
                        </div></div>
                    </div>

                    @foreach ($departments as $department)
                        <div class="modal fade" id="editDepartmentModal-{{ $department->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog"><div class="modal-content">
                                <form action="{{ route('departments.update', $department) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="_form" value="edit">
                                    <input type="hidden" name="_department_id" value="{{ $department->id }}">
                                    <div class="modal-header"><h5 class="modal-title">Edit Department</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                    <div class="modal-body">
                                        <div class="mb-3"><label for="editDepartmentCode-{{ $department->id }}" class="form-label">Department Code</label><input id="editDepartmentCode-{{ $department->id }}" class="form-control" type="text" name="code" value="{{ old('_form') === 'edit' && (string) old('_department_id') === (string) $department->id ? old('code') : $department->code }}" required></div>
                                        <div class="mb-3"><label for="editCollegeName-{{ $department->id }}" class="form-label">College Name</label><input id="editCollegeName-{{ $department->id }}" class="form-control" type="text" name="collegename" value="{{ old('_form') === 'edit' && (string) old('_department_id') === (string) $department->id ? old('collegename') : $department->collegename }}" required></div>
                                        <div class="mb-3"><label for="editDescription-{{ $department->id }}" class="form-label">Description</label><textarea id="editDescription-{{ $department->id }}" class="form-control" name="description">{{ old('_form') === 'edit' && (string) old('_department_id') === (string) $department->id ? old('description') : $department->description }}</textarea></div>
                                    </div>
                                    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary" type="submit">Save Changes</button></div>
                                </form>
                            </div></div>
                        </div>
                    @endforeach
                </div>
            </main>

            @include('partials.footer')
        </div>
        </div>

        @include('partials.scripts')

        @if ($errors->any())
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    const formType = @json(old('_form'));
                    const departmentId = @json(old('_department_id'));
                    const modalId = formType === 'create' ? 'createDepartmentModal' : `editDepartmentModal-${departmentId}`;
                    const modalElement = document.getElementById(modalId);

                    if (modalElement) {
                        new bootstrap.Modal(modalElement).show();
                    }
                });
            </script>
        @endif
    </body>
</html>
