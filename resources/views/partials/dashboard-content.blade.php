<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Welcome, {{ $user->fullName() }}</h1>
            <p class="text-muted">Your Student &amp; Employee Portal overview.</p>

            @if (session('success'))
                <div class="alert alert-success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if ($dashboardStats !== null)
                <div class="row">
                    <div class="col-sm-6 col-xl-4 col-xxl-3">
                        <div class="card mb-4">
                            <div class="card-body">
                                <div class="text-muted">Total accounts</div>
                                <div class="fs-3 fw-semibold">{{ number_format($dashboardStats['users']) }}</div>
                            </div>
                            <div class="card-footer">
                                <a href="{{ route('users.index') }}">Manage users</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-4 col-xxl-3">
                        <div class="card mb-4">
                            <div class="card-body">
                                <div class="text-muted">Active accounts</div>
                                <div class="fs-3 fw-semibold">{{ number_format($dashboardStats['activeUsers']) }}</div>
                            </div>
                            <div class="card-footer">
                                <a href="{{ route('users.index', ['status' => \App\Models\User::STATUS_ACTIVE]) }}">View active users</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-4 col-xxl-2">
                        <div class="card mb-4">
                            <div class="card-body">
                                <div class="text-muted">Students</div>
                                <div class="fs-3 fw-semibold">{{ number_format($dashboardStats['students']) }}</div>
                            </div>
                            <div class="card-footer">
                                <a href="{{ route('users.index', ['role' => 'Student']) }}">View students</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-4 col-xxl-2">
                        <div class="card mb-4">
                            <div class="card-body">
                                <div class="text-muted">Employees</div>
                                <div class="fs-3 fw-semibold">{{ number_format($dashboardStats['employees']) }}</div>
                            </div>
                            <div class="card-footer">
                                <a href="{{ route('users.index', ['role' => 'Employee']) }}">View employees</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-4 col-xxl-2">
                        <div class="card mb-4">
                            <div class="card-body">
                                <div class="text-muted">Departments</div>
                                <div class="fs-3 fw-semibold">{{ number_format($dashboardStats['departments']) }}</div>
                            </div>
                            <div class="card-footer">
                                <a href="{{ route('departments.index') }}">Manage departments</a>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="row">
                    <div class="col-lg-7 col-xl-6">
                        <div class="card mb-4">
                            <div class="card-header">Your account</div>
                            <div class="card-body">
                                <dl class="row mb-0">
                                    <dt class="col-sm-4">Name</dt>
                                    <dd class="col-sm-8">{{ $user->fullName() }}</dd>

                                    <dt class="col-sm-4">Email</dt>
                                    <dd class="col-sm-8">{{ $user->email }}</dd>

                                    <dt class="col-sm-4">Role</dt>
                                    <dd class="col-sm-8">{{ $user->role }}</dd>

                                    <dt class="col-sm-4">Department</dt>
                                    <dd class="col-sm-8">{{ $user->studentEmployee?->department?->collegename ?? 'Not assigned' }}</dd>

                                    @if ($user->role === 'Employee')
                                        <dt class="col-sm-4">Employee ID</dt>
                                        <dd class="col-sm-8">{{ $user->studentEmployee?->employee_id ?? 'Not assigned' }}</dd>
                                    @endif
                                </dl>
                            </div>
                            <div class="card-footer">
                                <a href="{{ route('profile.edit') }}">Update your profile</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </main>

    @include('partials.footer')
</div>
