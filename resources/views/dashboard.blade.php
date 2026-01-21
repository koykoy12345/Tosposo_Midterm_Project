<x-layouts.app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        @if (session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 dark:border-green-800 dark:bg-green-900/40 dark:text-green-200">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-800 dark:bg-red-900/40 dark:text-red-200">
                <p class="font-semibold">{{ __('Please fix the errors below:') }}</p>
                <ul class="list-disc pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Stats Cards -->
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <div class="relative overflow-hidden rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">{{ __('Total Employees') }}</p>
                        <h3 class="mt-2 text-3xl font-bold text-neutral-900 dark:text-neutral-100">{{ number_format($totalEmployees) }}</h3>
                    </div>
                    <div class="rounded-full bg-blue-100 p-3 dark:bg-blue-900/30">
                        <svg class="h-6 w-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="relative overflow-hidden rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">{{ __('Departments') }}</p>
                        <h3 class="mt-2 text-3xl font-bold text-neutral-900 dark:text-neutral-100">{{ number_format($totalDepartments) }}</h3>
                    </div>
                    <div class="rounded-full bg-green-100 p-3 dark:bg-green-900/30">
                        <svg class="h-6 w-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="relative overflow-hidden rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">{{ __('Average Salary') }}</p>
                        <h3 class="mt-2 text-3xl font-bold text-neutral-900 dark:text-neutral-100">{{ $avgSalaryFormatted }}</h3>
                    </div>
                    <div class="rounded-full bg-purple-100 p-3 dark:bg-purple-900/30">
                        <svg class="h-6 w-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Employee Management Section -->
        <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 bg-white dark:border-neutral-700 dark:bg-neutral-800">
            <div class="flex h-full flex-col p-6">
            <div class="mb-4 flex justify-end">
                <form method="GET" action="{{ route('employees.export') }}" class="inline">
                    <input type="hidden" name="search" value="{{ request('search') }}">

                    <input type="hidden" name="department_id" value="{{ request('department_id') }}">
                
                    <button type="submit"
                            class="flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-green-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Export to PDF
                    </button>
                </form>
            </div>
                <!-- Add New Employee Form -->
                <div class="mb-6 rounded-lg border border-neutral-200 bg-neutral-50 p-6 dark:border-neutral-700 dark:bg-neutral-900/50">
                    <h2 class="mb-4 text-lg font-semibold text-neutral-900 dark:text-neutral-100">{{ __('Add New Employee') }}</h2>
                    <form method="POST" enctype="multipart/form-data" action="{{ route('employees.store') }}" class="grid gap-4 md:grid-cols-2">
                        @csrf
                        <div>
                            <label for="first_name" class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">{{ __('First Name') }}</label>
                            <input
                                id="first_name"
                                name="first_name"
                                type="text"
                                value="{{ old('first_name') }}"
                                placeholder="{{ __('Enter first name') }}"
                                class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                                required
                            >
                        </div>
                        <div>
                            <label for="last_name" class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">{{ __('Last Name') }}</label>
                            <input
                                id="last_name"
                                name="last_name"
                                type="text"
                                value="{{ old('last_name') }}"
                                placeholder="{{ __('Enter last name') }}"
                                class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                                required
                            >
                        </div>
                        <div>
                            <label for="email" class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">{{ __('Email') }}</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                placeholder="{{ __('Enter email address') }}"
                                class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                                required
                            >
                        </div>
                        <div>
                            <label for="position" class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">{{ __('Position') }}</label>
                            <input
                                id="position"
                                name="position"
                                type="text"
                                value="{{ old('position') }}"
                                placeholder="{{ __('Enter job title') }}"
                                class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                                required
                            >
                        </div>
                        <div>
                            <label for="salary" class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">{{ __('Salary') }}</label>
                            <input
                                id="salary"
                                name="salary"
                                type="number"
                                min="0"
                                step="0.01"
                                value="{{ old('salary') }}"
                                placeholder="{{ __('Enter salary') }}"
                                class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                                required
                            >
                        </div>
                        <div>
                            <label for="department_id" class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">{{ __('Department') }}</label>
                            <select
                                id="department_id"
                                name="department_id"
                                class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                            >
                                <option value="">{{ __('Unassigned') }}</option>
                                @foreach ($departments as $department)
                                    <option value="{{ $department->id }}" @selected(old('department_id') == $department->id)>{{ $department->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">
                                Employee Photo (Optional)
                            </label>
                            <input
                                type="file"
                                name="photo"
                                accept="image/jpeg,image/png,image/jpg"
                                class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-blue-700 hover:file:bg-blue-100 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100 dark:file:bg-blue-900/20 dark:file:text-blue-400"
                            >
                            <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">
                                JPG, PNG or JPEG. Max 2MB.
                            </p>
                            @error('photo')
                                <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <button type="submit" class="w-full rounded-lg bg-blue-600 px-6 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 md:w-auto">
                                {{ __('Add Employee') }}
                            </button>
                        </div>
                    </form>
                </div>

                <div class="rounded-xl border mb-10 border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-800">
                    <h2 class="mb-4 text-lg font-semibold text-neutral-900 dark:text-neutral-100">Search & Filter Employees</h2>
                
                    <form action="{{ route('dashboard') }}" method="GET" class="grid gap-4 md:grid-cols-3">

                        <div class="md:col-span-1">
                            <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Search</label>
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Search by name or email"
                                class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                            >
                        </div>
                    
                        <div class="md:col-span-1">
                            <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Filter by Department</label>
                            <select
                                name="department_id"
                                class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                            >
                                <option value="">All Departments</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    
                        <div class="flex items-end gap-2 md:col-span-1">
                            <button
                                type="submit"
                                class="flex-1 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700"
                            >
                                Apply Filters
                            </button>
                            <a
                                href="{{ route('dashboard') }}"
                                class="rounded-lg border border-neutral-300 px-4 py-2 text-sm font-medium text-neutral-700 transition-colors hover:bg-neutral-100 dark:border-neutral-600 dark:text-neutral-300 dark:hover:bg-neutral-700"
                            >
                                Clear
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Employee List Table -->
                <div class="flex-1 overflow-auto">
                    <div class="mb-4 flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-neutral-900 dark:text-neutral-100">{{ __('Employee Directory') }}</h2>
                        <p class="text-sm text-neutral-500 dark:text-neutral-400">
                            {{ trans_choice(':count employee|:count employees', $employees->count(), ['count' => $employees->count()]) }}
                        </p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-full">
                            <thead>
                                <tr class="border-b border-neutral-200 bg-neutral-50 dark:border-neutral-700 dark:bg-neutral-900/50">
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-neutral-700 dark:text-neutral-300">#</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-neutral-700 dark:text-neutral-300">Photo</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-neutral-700 dark:text-neutral-300">{{ __('Employee') }}</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-neutral-700 dark:text-neutral-300">{{ __('Position') }}</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-neutral-700 dark:text-neutral-300">{{ __('Salary') }}</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-neutral-700 dark:text-neutral-300">{{ __('Department') }}</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-neutral-700 dark:text-neutral-300">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                                @forelse ($employees as $employee)
                                    <tr class="transition-colors hover:bg-neutral-50 dark:hover:bg-neutral-800/50">
                                        <td class="px-4 py-3 text-sm text-neutral-600 dark:text-neutral-400">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3">
                                            @if($employee->photo)
                                                <img
                                                    src="{{ Storage::url($employee->photo) }}"
                                                    alt="{{ $employee->first_name }}"
                                                    class="h-10 w-10 rounded-full object-cover ring-2 ring-blue-100 dark:ring-blue-900"
                                                >
                                            @else
                                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-600 dark:bg-blue-900/30 dark:text-blue-400">
                                                    {{ strtoupper(substr($employee->first_name, 0, 1)) }}{{ strtoupper(substr($employee->last_name, 0, 1)) }}
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-sm text-neutral-900 dark:text-neutral-100">
                                            <div class="font-semibold">{{ $employee->first_name }} {{ $employee->last_name }}</div>
                                            <p class="text-xs text-neutral-500 dark:text-neutral-400">{{ $employee->email }}</p>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-neutral-600 dark:text-neutral-400">{{ $employee->position }}</td>
                                        <td class="px-4 py-3 text-sm text-neutral-600 dark:text-neutral-400">{{ '$' . number_format($employee->salary, 2) }}</td>
                                        <td class="px-4 py-3 text-sm text-neutral-600 dark:text-neutral-400">{{ $employee->department->name }}</td>
                                        <td class="px-4 py-3 text-sm">
                                            <div class="flex items-center gap-2">
                                                <button
                                                    type="button"
                                                    class="text-blue-600 transition-colors hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300"
                                                    data-edit-trigger
                                                    data-action="{{ route('employees.update', $employee) }}"
                                                    data-first-name="{{ $employee->first_name }}"
                                                    data-last-name="{{ $employee->last_name }}"
                                                    data-email="{{ $employee->email }}"
                                                    data-position="{{ $employee->position }}"
                                                    data-salary="{{ $employee->salary }}"
                                                    data-department-id="{{ $employee->department_id }}"
                                                    data-photo="{{ $employee->photo ? Storage::url($employee->photo) : '' }}"
                                                >
                                                    {{ __('Edit') }}
                                                </button>
                                                <span class="text-neutral-300 dark:text-neutral-500">|</span>
                                                <form method="POST" action="{{ route('employees.destroy', $employee) }}" onsubmit="return confirm('{{ __('Are you sure you want to trash this employee?') }}');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 transition-colors hover:text-red-700 dark:text-red-400 dark:hover:text-red-300">
                                                        {{ __('Trash') }}
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-6 text-center text-sm text-neutral-500 dark:text-neutral-400">
                                            {{ __('No employees have been added yet.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Employee Modal -->
    <div id="editEmployeeModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 px-4 py-8">
        <div class="w-full max-w-2xl rounded-xl border border-neutral-200 bg-white p-6 shadow-2xl dark:border-neutral-700 dark:bg-neutral-900">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-neutral-900 dark:text-neutral-100">{{ __('Edit Employee') }}</h3>
                <button type="button" class="text-neutral-500 transition-colors hover:text-neutral-700 dark:text-neutral-400" data-close-edit-modal>&times;</button>
            </div>
            <form id="editEmployeeForm" enctype="multipart/form-data" method="POST" class="grid gap-4 md:grid-cols-2">
                @csrf
                @method('PUT')
                <div>
                    <label for="edit_first_name" class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">{{ __('First Name') }}</label>
                    <input id="edit_first_name" name="first_name" type="text" class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100" required>
                </div>
                <div>
                    <label for="edit_last_name" class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">{{ __('Last Name') }}</label>
                    <input id="edit_last_name" name="last_name" type="text" class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100" required>
                </div>
                <div>
                    <label for="edit_email" class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">{{ __('Email') }}</label>
                    <input id="edit_email" name="email" type="email" class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100" required>
                </div>
                <div>
                    <label for="edit_position" class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">{{ __('Position') }}</label>
                    <input id="edit_position" name="position" type="text" class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100" required>
                </div>
                <div>
                    <label for="edit_salary" class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">{{ __('Salary') }}</label>
                    <input id="edit_salary" name="salary" type="number" min="0" step="0.01" class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100" required>
                </div>
                <div>
                    <label for="edit_department_id" class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">{{ __('Department') }}</label>
                    <select id="edit_department_id" name="department_id" class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100">
                        <option value="">{{ __('Unassigned') }}</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}">{{ $department->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">
                        Employee Photo
                    </label>
                
                    <div id="currentPhotoPreview" class="mb-3"></div>
                    
                    <input
                        type="file"
                        id="edit_photo"
                        name="photo"
                        accept="image/jpeg,image/png,image/jpg"
                        class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-blue-700 hover:file:bg-blue-100 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100 dark:file:bg-blue-900/20 dark:file:text-blue-400"
                    >
                    <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">
                        Leave empty to keep current photo. JPG, PNG or JPEG. Max 2MB.
                    </p>
                </div>

                <div class="md:col-span-2 flex items-center justify-end gap-2 pt-2">
                    <button type="button" class="rounded-lg border border-neutral-300 px-4 py-2 text-sm font-medium text-neutral-700 transition-colors hover:bg-neutral-100 dark:border-neutral-600 dark:text-neutral-200 dark:hover:bg-neutral-800" data-close-edit-modal>
                        {{ __('Cancel') }}
                    </button>
                    <button type="submit" class="rounded-lg bg-blue-600 px-6 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        {{ __('Update Employee') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (() => {
            const MODAL_ID = 'editEmployeeModal';
            const FORM_ID = 'editEmployeeForm';
            const PHOTO_PREVIEW_ID = 'currentPhotoPreview'; // <--- NEW CONSTANT

            const FIELD_MAP = {
                first_name: 'edit_first_name',
                last_name: 'edit_last_name',
                email: 'edit_email',
                position: 'edit_position',
                salary: 'edit_salary',
                department_id: 'edit_department_id',
            };
            const HANDLER_FLAG = '__employeeModalHandlerAttached';

            const getRefs = () => ({
                modal: document.getElementById(MODAL_ID),
                form: document.getElementById(FORM_ID),
            });

            const toggleModal = (show) => {
                const { modal } = getRefs();
                if (!modal) return;
                modal.classList.toggle('hidden', !show);
                modal.classList.toggle('flex', show);
            };

            const fillForm = (payload = {}) => {
                Object.entries(FIELD_MAP).forEach(([key, inputId]) => {
                    const input = document.getElementById(inputId);
                    if (input) {
                        input.value = payload[key] ?? '';
                    }
                });
            };

            // --- NEW FUNCTION: Update Photo Preview ---
            const updatePhotoPreview = (photoUrl) => {
                const previewContainer = document.getElementById(PHOTO_PREVIEW_ID);
                if (!previewContainer) return;

                previewContainer.innerHTML = ''; // Clear previous content

                if (photoUrl) {
                    // Create Image
                    const img = document.createElement('img');
                    img.src = photoUrl;
                    img.className = "h-16 w-16 rounded-full object-cover ring-2 ring-blue-100 dark:ring-blue-900";

                    // Create Label Text
                    const text = document.createElement('span');
                    text.className = "ml-3 text-sm text-neutral-500 dark:text-neutral-400";
                    text.innerText = "Current Photo";

                    previewContainer.className = "flex items-center mb-3";
                    previewContainer.appendChild(img);
                    previewContainer.appendChild(text);
                } else {
                    // No Photo Text
                    previewContainer.innerHTML = '<span class="text-sm text-neutral-400 italic">No photo currently uploaded</span>';
                    previewContainer.className = "mb-3";
                }
            };

            const clickHandler = (event) => {
                const { form } = getRefs();
                if (!form) return;

                const trigger = event.target.closest('[data-edit-trigger]');
                if (trigger) {
                    event.preventDefault();
                    form.action = trigger.dataset.action || form.action;

                    const payload = {};
                    // ... (Your existing JSON parsing logic) ...
                    if (trigger.dataset.employee) {
                        try { Object.assign(payload, JSON.parse(trigger.dataset.employee)); } catch (_err) {}
                    }

                    // ... (Your existing dataset mapping logic) ...
                    Object.keys(FIELD_MAP).forEach((key) => {
                        const dataKey = key.replace(/_/g, '-');
                        const datasetKey = dataKey.replace(/-([a-z])/g, (_, chr) => chr.toUpperCase());
                        if (trigger.dataset[datasetKey] !== undefined) {
                            payload[key] = trigger.dataset[datasetKey];
                        }
                    });

                    fillForm(payload);

                    // --- CALL THE NEW FUNCTION HERE ---
                    // This grabs data-photo="..." from your button
                    updatePhotoPreview(trigger.dataset.photo); 

                    toggleModal(true);
                    return;
                }

                // Close Modal Logic
                if (event.target.closest('[data-close-edit-modal]')) {
                    event.preventDefault();
                    toggleModal(false);
                    return;
                }
                const { modal } = getRefs();
                if (modal && event.target === modal) {
                    toggleModal(false);
                }
            };

            const attachOnce = () => {
                if (window[HANDLER_FLAG]) return;
                window[HANDLER_FLAG] = true;
                document.addEventListener('click', clickHandler);
            };

            const init = () => {
                if (getRefs().modal) attachOnce();
            };

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', init, { once: true });
            } else {
                init();
            }

            document.addEventListener('livewire:navigated', init);
            document.addEventListener('flux:navigated', init);
        })();
    </script>
</x-layouts.app>
