<x-app-layout>
    @section('title', 'Profile')

    @php
        $profileStats = ['clients' => 0, 'projects' => 0, 'tasks' => 0, 'revenue' => 0.0];
        try {
            $profileStats['clients'] = \App\Models\Client::count();
            $profileStats['projects'] = \App\Models\Project::count();
            $profileStats['tasks'] = \App\Models\Task::where('status', '!=', 'done')->count();
            $profileStats['revenue'] = (float) \App\Models\Invoice::where('status', \App\Models\Invoice::STATUS_PAID)->sum('amount');
        } catch (\Throwable $e) {
            // keep zeros
        }
        $avatar = $user->avatarUrl();
    @endphp

    <x-slot name="header">
        <h4 class="mb-0 fw-semibold">Profile</h4>
        <p class="text-muted mb-0">Manage your account settings.</p>
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-12">
            <!-- Profile Header Card -->
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-4 align-self-center mb-3 mb-lg-0">
                            <div class="d-flex align-items-center flex-row flex-wrap">
                                <div class="position-relative me-3">
                                    <img src="{{ $avatar }}" alt="{{ $user->name }}" height="120" class="rounded-circle">
                                    <span class="thumb-md justify-content-center d-flex align-items-center bg-primary text-white rounded-circle position-absolute end-0 bottom-0 border border-3 border-card-bg">
                                        <i class="icofont-check-circled"></i>
                                    </span>
                                </div>
                                <div>
                                    <h5 class="fw-semibold fs-22 mb-1">{{ $user->name }}</h5>
                                    <p class="mb-0 text-muted fw-medium">{{ $user->email }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 ms-auto align-self-center">
                            <div class="d-flex justify-content-center">
                                <div class="border-dashed rounded border-theme-color p-2 me-2 flex-grow-1 flex-basis-0">
                                    <h5 class="fw-semibold fs-22 mb-1">{{ number_format($profileStats['clients']) }}</h5>
                                    <p class="text-muted mb-0 fw-medium">Clients</p>
                                </div>
                                <div class="border-dashed rounded border-theme-color p-2 me-2 flex-grow-1 flex-basis-0">
                                    <h5 class="fw-semibold fs-22 mb-1">{{ number_format($profileStats['projects']) }}</h5>
                                    <p class="text-muted mb-0 fw-medium">Projects</p>
                                </div>
                                <div class="border-dashed rounded border-theme-color p-2 flex-grow-1 flex-basis-0">
                                    <h5 class="fw-semibold fs-22 mb-1">{{ number_format($profileStats['revenue'], 2) }}</h5>
                                    <p class="text-muted mb-0 fw-medium">Revenue</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 align-self-center text-lg-end">
                            <a href="{{ route('dashboard') }}" class="btn btn-primary d-inline-block">Dashboard</a>
                            <button type="button" class="btn btn-light d-inline-block" onclick="document.getElementById('settings-tab').click()">Settings</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <ul class="nav nav-tabs mb-3" role="tablist">
                <li class="nav-item">
                    <a class="nav-link fw-medium active" id="settings-tab" data-bs-toggle="tab" href="#settings" role="tab" aria-selected="true">
                        <i class="icofont-ui-settings me-1"></i>Settings
                    </a>
                </li>
            </ul>

            <div class="tab-content">
                <div class="tab-pane active" id="settings" role="tabpanel">
                    <!-- Personal Information -->
                    <div class="card">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col">
                                    <h4 class="card-title">Personal Information</h4>
                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-3">
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>

                    <!-- Change Password -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h4 class="card-title">Change Password</h4>
                        </div>
                        <div class="card-body pt-3">
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>

                    <!-- Delete Account -->
                    <div class="card mt-4 border-danger-subtle">
                        <div class="card-header">
                            <h4 class="card-title text-danger">Delete Account</h4>
                        </div>
                        <div class="card-body pt-3">
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>