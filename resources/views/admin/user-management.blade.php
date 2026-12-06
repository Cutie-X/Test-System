
<!DOCTYPE html>
<html lang="en">

    @include('partials.header')

    <body class="sb-nav-fixed">

        @include('partials.navbar')

            @include('partials.sidebar')

            <div id="layoutSidenav_content">

                <main>
                    <div class="container-fluid px-4">

                        <h1 class="mt-4">User Management</h1>

                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item active">
                                User Management
                            </li>
                        </ol>

                        @if (session('success'))
                            <div class="alert alert-success" role="alert">
                                {{ session('success') }}
                            </div>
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

                            <div class="card-header">
                                <i class="fas fa-users me-1"></i>
                                User Accounts
                            </div>

                            <div class="card-body">

                                <p>Manage registered system users.</p>

                                <form action="{{ route('users.index') }}" method="GET" class="row g-2 align-items-end mb-3">
                                    <div class="col-md-5">
                                        <label for="userSearch" class="form-label">Search</label>
                                        <input id="userSearch" class="form-control" type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Name or email">
                                    </div>
                                    <div class="col-md-2">
                                        <label for="userRoleFilter" class="form-label">Role</label>
                                        <select id="userRoleFilter" class="form-select" name="role">
                                            <option value="">All roles</option>
                                            @foreach ($roles as $role)
                                                <option value="{{ $role }}" @selected(($filters['role'] ?? '') === $role)>{{ $role }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <input type="hidden" name="status" value="{{ $status }}">
                                    <div class="col-md-5">
                                        <button class="btn btn-primary" type="submit">Search / Filter</button>
                                        @if (!empty($filters['search']) || !empty($filters['role']))
                                            <a class="btn btn-outline-secondary" href="{{ route('users.index', ['status' => $status]) }}">Reset</a>
                                        @endif
                                    </div>
                                </form>

                                <div class="btn-group mb-3" role="group" aria-label="User account status">
                                    <a class="btn {{ $status === \App\Models\User::STATUS_ACTIVE ? 'btn-primary' : 'btn-outline-primary' }}"
                                        href="{{ route('users.index', array_merge($filters, ['status' => \App\Models\User::STATUS_ACTIVE])) }}"
                                        @if ($status === \App\Models\User::STATUS_ACTIVE) aria-current="page" @endif>
                                        Active Users
                                    </a>
                                    <a class="btn {{ $status === \App\Models\User::STATUS_INACTIVE ? 'btn-primary' : 'btn-outline-primary' }}"
                                        href="{{ route('users.index', array_merge($filters, ['status' => \App\Models\User::STATUS_INACTIVE])) }}"
                                        @if ($status === \App\Models\User::STATUS_INACTIVE) aria-current="page" @endif>
                                        Inactive Users
                                    </a>
                                </div>

                                <button class="btn btn-primary mb-3" type="button" data-bs-toggle="modal" data-bs-target="#createUserModal">
                                    <i class="fas fa-plus me-1"></i>
                                    Add User
                                </button>

                                <div class="table-responsive">

                                    <table class="table table-bordered table-hover">

                                        <thead>
                                            <tr>
                                                <th colspan="7">{{ $statuses[$status] }} Users</th>
                                            </tr>
                                            <tr>
                                                <th>ID</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Role</th>
                                                <th>Department</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            @forelse ($users as $user)

                                                <tr>
                                                    <td>{{ $user->id }}</td>
                                                    <td>{{ $user->fullName() }}</td>
                                                    <td>{{ $user->email }}</td>
                                                    <td>{{ $user->role }}</td>
                                                    <td>{{ $user->studentEmployee?->department?->collegename ?? '—' }}</td>
                                                    <td>
                                                        <span class="badge {{ $user->status === \App\Models\User::STATUS_ACTIVE ? 'bg-success' : 'bg-secondary' }}">
                                                            {{ $statuses[$user->status] }}
                                                        </span>
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <button class="btn btn-warning btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#editUserModal-{{ $user->id }}">
                                                            Edit
                                                        </button>

                                                        @if ($user->status === \App\Models\User::STATUS_INACTIVE)
                                                            <form action="{{ route('users.activate', $user) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                @method('PATCH')
                                                                <button class="btn btn-success btn-sm" type="submit">Reactivate</button>
                                                            </form>
                                                        @else
                                                            <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('This account will be marked inactive and kept in the database. Continue?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                                                            </form>
                                                        @endif
                                                    </td>
                                                </tr>

                                            @empty

                                                <tr>
                                                    <td colspan="7" class="text-center">
                                                        No users found.
                                                    </td>
                                                </tr>

                                            @endforelse

                                        </tbody>

                                    </table>

                                </div>

                                {{ $users->links('pagination::bootstrap-5') }}

                            </div>
                        </div>

                        <div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('users.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="_form" value="create">

                                        <div class="modal-header">
                                            <h5 class="modal-title" id="createUserModalLabel">Add User</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>

                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="createName" class="form-label">Name</label>
                                                <input id="createName" class="form-control" type="text" name="name" value="{{ old('_form') === 'create' ? old('name') : '' }}" required>
                                            </div>

                                            <div class="profile-fields" data-profile-fields data-role-select="createRole">
                                                <div class="mb-3">
                                                    <label for="createLastName" class="form-label">Last Name</label>
                                                    <input id="createLastName" class="form-control" type="text" name="lastname" value="{{ old('_form') === 'create' ? old('lastname') : '' }}">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="createMiddleName" class="form-label">Middle Name</label>
                                                    <input id="createMiddleName" class="form-control" type="text" name="middlename" value="{{ old('_form') === 'create' ? old('middlename') : '' }}">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="createDepartment" class="form-label">Department</label>
                                                    <select id="createDepartment" class="form-select" name="department_id">
                                                        <option value="">Select a department</option>
                                                        @foreach ($departments as $department)
                                                            <option value="{{ $department->id }}" @selected(old('_form') === 'create' && (string) old('department_id') === (string) $department->id)>{{ $department->collegename }} ({{ $department->code }})</option>
                                                        @endforeach
                                                    </select>
                                                    @if ($departments->isEmpty())
                                                        <div class="form-text">Create a department first before adding a student or employee.</div>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label for="createEmail" class="form-label">Email</label>
                                                <input id="createEmail" class="form-control" type="email" name="email" value="{{ old('_form') === 'create' ? old('email') : '' }}" required>
                                            </div>

                                            <div class="mb-3">
                                                <label for="createRole" class="form-label">Role</label>
                                                <select id="createRole" class="form-select" name="role" required>
                                                    @foreach ($roles as $role)
                                                        <option value="{{ $role }}" @selected(old('_form') === 'create' ? old('role', 'Student') === $role : $role === 'Student')>{{ $role }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label for="createStatus" class="form-label">Status</label>
                                                <select id="createStatus" class="form-select" name="status" required>
                                                    @foreach ($statuses as $statusValue => $statusLabel)
                                                        <option value="{{ $statusValue }}" @selected(old('_form') === 'create' ? (int) old('status', \App\Models\User::STATUS_ACTIVE) === $statusValue : $statusValue === \App\Models\User::STATUS_ACTIVE)>{{ $statusLabel }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label for="createPassword" class="form-label">Password</label>
                                                <input id="createPassword" class="form-control" type="password" name="password" autocomplete="new-password" required>
                                            </div>

                                            <div class="mb-3">
                                                <label for="createPasswordConfirmation" class="form-label">Confirm Password</label>
                                                <input id="createPasswordConfirmation" class="form-control" type="password" name="password_confirmation" autocomplete="new-password" required>
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary">Add User</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        @foreach ($users as $user)
                            <div class="modal fade" id="editUserModal-{{ $user->id }}" tabindex="-1" aria-labelledby="editUserModalLabel-{{ $user->id }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('users.update', $user) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="_form" value="edit">
                                            <input type="hidden" name="_user_id" value="{{ $user->id }}">

                                            <div class="modal-header">
                                                <h5 class="modal-title" id="editUserModalLabel-{{ $user->id }}">Edit User</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>

                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label for="editName-{{ $user->id }}" class="form-label">Name</label>
                                                    <input id="editName-{{ $user->id }}" class="form-control" type="text" name="name" value="{{ old('_form') === 'edit' && (string) old('_user_id') === (string) $user->id ? old('name', $user->name) : $user->name }}" required>
                                                </div>

                                                <div class="profile-fields" data-profile-fields data-role-select="editRole-{{ $user->id }}">
                                                    <div class="mb-3">
                                                        <label for="editLastName-{{ $user->id }}" class="form-label">Last Name</label>
                                                        <input id="editLastName-{{ $user->id }}" class="form-control" type="text" name="lastname" value="{{ old('_form') === 'edit' && (string) old('_user_id') === (string) $user->id ? old('lastname') : $user->lastname }}">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="editMiddleName-{{ $user->id }}" class="form-label">Middle Name</label>
                                                        <input id="editMiddleName-{{ $user->id }}" class="form-control" type="text" name="middlename" value="{{ old('_form') === 'edit' && (string) old('_user_id') === (string) $user->id ? old('middlename') : $user->middlename }}">
                                                    </div>
                                                    <div class="mb-3 employee-id-field" data-employee-id-field>
                                                        <label for="editEmployeeId-{{ $user->id }}" class="form-label">Employee ID</label>
                                                        <input id="editEmployeeId-{{ $user->id }}" class="form-control" type="text" name="employee_id" value="{{ old('_form') === 'edit' && (string) old('_user_id') === (string) $user->id ? old('employee_id') : $user->studentEmployee?->employee_id }}">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="editDepartment-{{ $user->id }}" class="form-label">Department</label>
                                                        <select id="editDepartment-{{ $user->id }}" class="form-select" name="department_id">
                                                            <option value="">Select a department</option>
                                                            @foreach ($departments as $department)
                                                                <option value="{{ $department->id }}" @selected(old('_form') === 'edit' && (string) old('_user_id') === (string) $user->id ? (string) old('department_id') === (string) $department->id : $user->studentEmployee?->department_id === $department->id)>{{ $department->collegename }} ({{ $department->code }})</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="mb-3">
                                                    <label for="editEmail-{{ $user->id }}" class="form-label">Email</label>
                                                    <input id="editEmail-{{ $user->id }}" class="form-control" type="email" name="email" value="{{ old('_form') === 'edit' && (string) old('_user_id') === (string) $user->id ? old('email', $user->email) : $user->email }}" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label for="editRole-{{ $user->id }}" class="form-label">Role</label>
                                                    <select id="editRole-{{ $user->id }}" class="form-select" name="role" required>
                                                        @foreach ($roles as $role)
                                                            <option value="{{ $role }}" @selected(old('_form') === 'edit' && (string) old('_user_id') === (string) $user->id ? old('role', $user->role) === $role : $user->role === $role)>{{ $role }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="mb-3">
                                                    <label for="editStatus-{{ $user->id }}" class="form-label">Status</label>
                                                    <select id="editStatus-{{ $user->id }}" class="form-select" name="status" required>
                                                        @foreach ($statuses as $statusValue => $statusLabel)
                                                            <option value="{{ $statusValue }}" @selected(old('_form') === 'edit' && (string) old('_user_id') === (string) $user->id ? (int) old('status', $user->status) === $statusValue : $user->status === $statusValue)>{{ $statusLabel }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="mb-3">
                                                    <label for="editPassword-{{ $user->id }}" class="form-label">New Password</label>
                                                    <input id="editPassword-{{ $user->id }}" class="form-control" type="password" name="password" autocomplete="new-password">
                                                    <div class="form-text">Leave blank to keep the current password.</div>
                                                </div>

                                                <div class="mb-3">
                                                    <label for="editPasswordConfirmation-{{ $user->id }}" class="form-label">Confirm New Password</label>
                                                    <input id="editPasswordConfirmation-{{ $user->id }}" class="form-control" type="password" name="password_confirmation" autocomplete="new-password">
                                                </div>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary">Save Changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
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
                    document.querySelectorAll('[data-profile-fields]').forEach((profileFields) => {
                        const roleSelect = document.getElementById(profileFields.dataset.roleSelect);
                        const employeeIdField = profileFields.querySelector('[data-employee-id-field]');
                        const profileInputs = profileFields.querySelectorAll('[name="lastname"], [name="department_id"]');
                        const employeeIdInput = employeeIdField
                            ? employeeIdField.querySelector('[name="employee_id"]')
                            : null;

                        const updateProfileFields = () => {
                            const needsProfile = ['Student', 'Employee'].includes(roleSelect.value);
                            const isEmployee = roleSelect.value === 'Employee';

                            profileFields.classList.toggle('d-none', !needsProfile);
                            profileInputs.forEach((input) => input.required = needsProfile);

                            if (employeeIdField && employeeIdInput) {
                                employeeIdField.classList.toggle('d-none', !isEmployee);
                                employeeIdInput.required = isEmployee;
                            }
                        };

                        roleSelect.addEventListener('change', updateProfileFields);
                        updateProfileFields();
                    });

                    const formType = @json(old('_form'));
                    const userId = @json(old('_user_id'));
                    const modalId = formType === 'create' ? 'createUserModal' : `editUserModal-${userId}`;
                    const modalElement = document.getElementById(modalId);

                    if (modalElement) {
                        new bootstrap.Modal(modalElement).show();
                    }
                });
            </script>
        @endif

    </body>
</html>
