<x-layouts.app :title="__('Departments')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        @php
            $totalDepartments = $departments->count();
            $totalEmployees = $departments->sum('employees_count');
            $largestDepartment = $departments->max('employees_count');
        @endphp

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
                        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">{{ __('Departments') }}</p>
                        <h3 class="mt-2 text-3xl font-bold text-neutral-900 dark:text-neutral-100">{{ number_format($totalDepartments) }}</h3>
                    </div>
                    <div class="rounded-full bg-blue-100 p-3 dark:bg-blue-900/30">
                        <svg class="h-6 w-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="relative overflow-hidden rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">{{ __('Employees Covered') }}</p>
                        <h3 class="mt-2 text-3xl font-bold text-neutral-900 dark:text-neutral-100">{{ number_format($totalEmployees) }}</h3>
                    </div>
                    <div class="rounded-full bg-green-100 p-3 dark:bg-green-900/30">
                        <svg class="h-6 w-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-1a6 6 0 00-12 0v1h5M8 20H3v-1a6 6 0 0112 0v1H8zM12 7a4 4 0 11-8 0 4 4 0 018 0zm8 0a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="relative overflow-hidden rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">{{ __('Largest Team') }}</p>
                        <h3 class="mt-2 text-3xl font-bold text-neutral-900 dark:text-neutral-100">{{ number_format($largestDepartment ?? 0) }}</h3>
                    </div>
                    <div class="rounded-full bg-purple-100 p-3 dark:bg-purple-900/30">
                        <svg class="h-6 w-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-7 4h8m-9 4h10M9 8H4m0 0l2.5-3M4 8l2.5 3" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Department Management Section -->
        <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 bg-white dark:border-neutral-700 dark:bg-neutral-800">
            <div class="flex h-full flex-col p-6">
                <!-- Add New Department Form -->
                <div class="mb-6 rounded-lg border border-neutral-200 bg-neutral-50 p-6 dark:border-neutral-700 dark:bg-neutral-900/50">
                    <h2 class="mb-4 text-lg font-semibold text-neutral-900 dark:text-neutral-100">{{ __('Add New Department') }}</h2>
                    <form method="POST" action="{{ route('departments.store') }}" class="grid gap-4 md:grid-cols-2">
                        @csrf
                        <div class="md:col-span-1">
                            <label for="name" class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">{{ __('Department Name') }}</label>
                            <input
                                id="name"
                                name="name"
                                type="text"
                                value="{{ old('name') }}"
                                placeholder="{{ __('Enter department name') }}"
                                class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                                required
                            >
                        </div>
                        <div class="md:col-span-1 md:row-span-2">
                            <label for="description" class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">{{ __('Description') }}</label>
                            <textarea
                                id="description"
                                name="description"
                                rows="4"
                                placeholder="{{ __('Short summary of responsibilities') }}"
                                class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                            >{{ old('description') }}</textarea>
                        </div>
                        <div class="md:col-span-1 flex items-end">
                            <button type="submit" class="w-full rounded-lg bg-blue-600 px-6 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 md:w-auto">
                                {{ __('Add Department') }}
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Departments Table -->
                <div class="flex-1 overflow-auto">
                    <div class="mb-4 flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-neutral-900 dark:text-neutral-100">{{ __('Department Directory') }}</h2>
                        <p class="text-sm text-neutral-500 dark:text-neutral-400">
                            {{ trans_choice(':count department|:count departments', $totalDepartments, ['count' => $totalDepartments]) }}
                        </p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-full">
                            <thead>
                                <tr class="border-b border-neutral-200 bg-neutral-50 dark:border-neutral-700 dark:bg-neutral-900/50">
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-neutral-700 dark:text-neutral-300">#</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-neutral-700 dark:text-neutral-300">{{ __('Department') }}</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-neutral-700 dark:text-neutral-300">{{ __('Description') }}</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-neutral-700 dark:text-neutral-300">{{ __('Employees') }}</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-neutral-700 dark:text-neutral-300">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                                @forelse ($departments as $department)
                                    <tr class="transition-colors hover:bg-neutral-50 dark:hover:bg-neutral-800/50">
                                        <td class="px-4 py-3 text-sm text-neutral-600 dark:text-neutral-400">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3 text-sm font-semibold text-neutral-900 dark:text-neutral-100">{{ $department->name }}</td>
                                        <td class="px-4 py-3 text-sm text-neutral-600 dark:text-neutral-400">{{ $department->description ?: __('No description provided.') }}</td>
                                        <td class="px-4 py-3 text-sm text-neutral-600 dark:text-neutral-400">
                                            {{ trans_choice(':count member|:count members', $department->employees_count, ['count' => $department->employees_count]) }}
                                        </td>
                                        <td class="px-4 py-3 text-sm">
                                            <div class="flex items-center gap-2">
                                                <button
                                                    type="button"
                                                    class="text-blue-600 transition-colors hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300"
                                                    data-edit-department
                                                    data-action="{{ route('departments.update', $department) }}"
                                                    data-department='@json([
                                                        "name" => $department->name,
                                                        "description" => $department->description,
                                                    ])'
                                                >
                                                    {{ __('Edit') }}
                                                </button>
                                                <span class="text-neutral-300 dark:text-neutral-500">|</span>
                                                <form method="POST" action="{{ route('departments.destroy', $department) }}" onsubmit="return confirm('{{ __('Delete this department? Employees will be unassigned.') }}');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 transition-colors hover:text-red-700 dark:text-red-400 dark:hover:text-red-300">
                                                        {{ __('Delete') }}
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-6 text-center text-sm text-neutral-500 dark:text-neutral-400">
                                            {{ __('No departments have been created yet.') }}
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

    <!-- Edit Department Modal -->
    <div id="editDepartmentModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 px-4 py-8">
        <div class="w-full max-w-xl rounded-xl border border-neutral-200 bg-white p-6 shadow-2xl dark:border-neutral-700 dark:bg-neutral-900">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-neutral-900 dark:text-neutral-100">{{ __('Edit Department') }}</h3>
                <button type="button" class="text-neutral-500 transition-colors hover:text-neutral-700 dark:text-neutral-400" data-close-dept-modal>&times;</button>
            </div>
            <form id="editDepartmentForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label for="edit_name" class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">{{ __('Department Name') }}</label>
                    <input id="edit_name" name="name" type="text" class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100" required>
                </div>
                <div>
                    <label for="edit_description" class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">{{ __('Description') }}</label>
                    <textarea id="edit_description" name="description" rows="4" class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"></textarea>
                </div>
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" class="rounded-lg border border-neutral-300 px-4 py-2 text-sm font-medium text-neutral-700 transition-colors hover:bg-neutral-100 dark:border-neutral-600 dark:text-neutral-200 dark:hover:bg-neutral-800" data-close-dept-modal>
                        {{ __('Cancel') }}
                    </button>
                    <button type="submit" class="rounded-lg bg-blue-600 px-6 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        {{ __('Update Department') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (() => {
            const MODAL_ID = 'editDepartmentModal';
            const FORM_ID = 'editDepartmentForm';
            const NAME_ID = 'edit_name';
            const DESCRIPTION_ID = 'edit_description';
            const HANDLER_FLAG = '__departmentModalHandlerAttached';

            const getElements = () => {
                return {
                    modal: document.getElementById(MODAL_ID),
                    form: document.getElementById(FORM_ID),
                    nameInput: document.getElementById(NAME_ID),
                    descriptionInput: document.getElementById(DESCRIPTION_ID),
                };
            };

            const toggleModal = (show) => {
                const { modal } = getElements();
                if (!modal) {
                    return;
                }
                modal.classList.toggle('hidden', !show);
                modal.classList.toggle('flex', show);
            };

            const fillForm = (payload = {}) => {
                const { nameInput, descriptionInput } = getElements();
                if (!nameInput || !descriptionInput) {
                    return;
                }
                nameInput.value = payload.name ?? '';
                descriptionInput.value = payload.description ?? '';
            };

            const clickHandler = (event) => {
                const { form } = getElements();
                if (!form) {
                    return;
                }

                const trigger = event.target.closest('[data-edit-department]');
                if (trigger) {
                    event.preventDefault();
                    form.action = trigger.dataset.action || form.action;
                    try {
                        const payload = trigger.dataset.department ? JSON.parse(trigger.dataset.department) : {};
                        fillForm(payload);
                    } catch {
                        fillForm();
                    }
                    toggleModal(true);
                    return;
                }

                if (event.target.closest('[data-close-dept-modal]')) {
                    event.preventDefault();
                    toggleModal(false);
                    return;
                }

                const { modal } = getElements();
                if (modal && event.target === modal) {
                    toggleModal(false);
                }
            };

            const attachOnce = () => {
                if (window[HANDLER_FLAG]) {
                    return;
                }
                window[HANDLER_FLAG] = true;
                document.addEventListener('click', clickHandler);
            };

            const init = () => {
                if (getElements().modal) {
                    attachOnce();
                }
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