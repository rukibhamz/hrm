<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Employee Profile') }}
            </h2>
            <a href="{{ route('employees.edit', $employee->id) }}" class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50 transition shadow-sm font-medium">
                Edit Profile
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 space-y-6">
            
            <!-- Employee Header Card -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-brand-600 to-brand-800 h-32"></div>
                <div class="px-8 pb-8">
                    <div class="relative flex items-end -mt-12 mb-6">
                        <div class="w-24 h-24 rounded-2xl bg-white p-1 shadow-xl">
                            <div class="w-full h-full bg-gray-100 rounded-xl flex items-center justify-center text-4xl font-bold text-gray-400">
                                {{ substr($employee->first_name, 0, 1) }}{{ substr($employee->last_name, 0, 1) }}
                            </div>
                        </div>
                        <div class="ml-6 mb-1">
                            <h1 class="text-3xl font-bold text-gray-900">{{ $employee->first_name }} {{ $employee->last_name }}</h1>
                            <div class="flex items-center text-gray-600 mt-1">
                                <span class="font-medium text-brand-600 mr-2">{{ $employee->designation->name ?? 'N/A' }}</span>
                                <span class="text-gray-400 mx-2">&bull;</span>
                                <span>{{ $employee->department->name ?? 'N/A' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 text-sm">
                        <div>
                            <span class="block text-gray-500 mb-1">Employee ID</span>
                            <span class="font-semibold text-gray-900">{{ $employee->employee_id }}</span>
                        </div>
                        <div>
                            <span class="block text-gray-500 mb-1">Email</span>
                            <span class="font-semibold text-gray-900">{{ $employee->email }}</span>
                        </div>
                        <div>
                            <span class="block text-gray-500 mb-1">Phone</span>
                            <span class="font-semibold text-gray-900">{{ $employee->phone ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="block text-gray-500 mb-1">Joining Date</span>
                            <span class="font-semibold text-gray-900">{{ \Carbon\Carbon::parse($employee->joining_date)->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Documents Section -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-bold text-gray-900">Documents</h3>
                            <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'upload-document')" class="text-brand-600 hover:text-brand-800 font-medium text-sm flex items-center">
                                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                Upload Document
                            </button>
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @forelse($employee->documents as $doc)
                                <div class="flex items-start p-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition group relative">
                                    <div class="p-3 bg-blue-50 text-blue-600 rounded-lg mr-4">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-sm font-semibold text-gray-900 truncate" title="{{ $doc->title }}">{{ $doc->title }}</h4>
                                        <p class="text-xs text-gray-500 mt-1 uppercase">{{ $doc->file_type }} &bull; {{ round($doc->file_size / 1024, 1) }} KB</p>
                                        <div class="flex gap-3 mt-2 text-xs">
                                            <a href="{{ Storage::url($doc->file_path) }}" target="_blank" class="text-brand-600 hover:text-brand-800 font-medium">View</a>
                                            <form action="{{ route('documents.destroy', $doc->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-700">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-full text-center py-8 text-gray-400 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                                    <svg class="w-12 h-12 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    <p>No documents uploaded yet.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Personal Details Sidebar -->
                <div class="space-y-6">
                    <!-- Salary Structure -->
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold text-gray-900">Salary Structure</h3>
                            <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'update-salary')" class="text-brand-600 hover:text-brand-800 text-sm font-medium">Edit</button>
                        </div>
                        @if($employee->salaryStructure)
                            <div class="space-y-3 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Basic Salary</span>
                                    <span class="font-medium text-gray-900">{{ number_format($employee->salaryStructure->basic_salary, 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">HRA</span>
                                    <span class="font-medium text-gray-900">+ {{ number_format($employee->salaryStructure->hra, 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Allowances</span>
                                    <span class="font-medium text-gray-900">+ {{ number_format($employee->salaryStructure->allowances, 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Deductions</span>
                                    <span class="font-medium text-red-600">- {{ number_format($employee->salaryStructure->deductions, 2) }}</span>
                                </div>
                                <div class="pt-3 border-t border-gray-100 flex justify-between font-bold text-base">
                                    <span class="text-gray-900">Total CTC</span>
                                    <span class="text-brand-600">{{ number_format($employee->salaryStructure->total, 2) }}</span>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-4 text-gray-400">
                                <p class="text-sm">No salary structure defined.</p>
                                <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'update-salary')" class="mt-2 text-brand-600 text-sm hover:underline">Add Salary</button>
                            </div>
                        @endif
                    </div>

                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Personal Info</h3>
                        <div class="space-y-4 text-sm">
                            <div>
                                <span class="block text-gray-500">Date of Birth</span>
                                <span class="font-medium text-gray-900">{{ $employee->date_of_birth ? \Carbon\Carbon::parse($employee->date_of_birth)->format('M d, Y') : '-' }}</span>
                            </div>
                            <div>
                                <span class="block text-gray-500">Gender</span>
                                <span class="font-medium text-gray-900 capitalize">{{ $employee->gender }}</span>
                            </div>
                            <div>
                                <span class="block text-gray-500">Address</span>
                                <span class="font-medium text-gray-900">{{ $employee->address ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Upload Modal -->
    <x-modal name="upload-document" focusable>
        <form method="POST" action="{{ route('employees.documents.store', $employee->id) }}" enctype="multipart/form-data" class="p-6">
            @csrf
            <h2 class="text-lg font-medium text-gray-900">
                {{ __('Upload Document') }}
            </h2>
            <p class="mt-1 text-sm text-gray-600">
                {{ __('Upload a resume, contract, or identification document.') }}
            </p>

            <div class="mt-6">
                <x-input-label for="title" value="{{ __('Document Title') }}" />
                <x-text-input id="title" name="title" type="text" class="mt-1 block w-full py-3 px-4" placeholder="e.g. Resume" required />
            </div>

            <div class="mt-4">
                <x-input-label for="document" value="{{ __('File') }}" />
                <input id="document" name="document" type="file" class="mt-1 block w-full text-sm text-gray-500
                    file:mr-4 file:py-2 file:px-4
                    file:rounded-full file:border-0
                    file:text-sm file:font-semibold
                    file:bg-brand-50 file:text-brand-700
                    hover:file:bg-brand-100
                " required />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-primary-button class="ml-3 bg-brand-600 hover:bg-brand-700">
                    {{ __('Upload') }}
                </x-primary-button>
            </div>
        </form>
    </x-modal>

    <!-- Update Salary Modal -->
    <x-modal name="update-salary" focusable>
        <form method="POST" action="{{ route('employees.salary.update', $employee->id) }}" class="p-6">
            @csrf
            <h2 class="text-lg font-medium text-gray-900">
                {{ __('Update Salary Structure') }}
            </h2>
            <p class="mt-1 text-sm text-gray-600">
                {{ __('Define the monthly salary components for this employee.') }}
            </p>

            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="basic_salary" value="{{ __('Basic Salary') }}" />
                    <x-text-input id="basic_salary" name="basic_salary" type="number" step="0.01" class="mt-1 block w-full py-3 px-4" :value="$employee->salaryStructure->basic_salary ?? 0" required />
                </div>
                <div>
                    <x-input-label for="hra" value="{{ __('HRA') }}" />
                    <x-text-input id="hra" name="hra" type="number" step="0.01" class="mt-1 block w-full py-3 px-4" :value="$employee->salaryStructure->hra ?? 0" />
                </div>
                <div>
                    <x-input-label for="allowances" value="{{ __('Other Allowances') }}" />
                    <x-text-input id="allowances" name="allowances" type="number" step="0.01" class="mt-1 block w-full py-3 px-4" :value="$employee->salaryStructure->allowances ?? 0" />
                </div>
                <div>
                    <x-input-label for="deductions" value="{{ __('Deductions') }}" />
                    <x-text-input id="deductions" name="deductions" type="number" step="0.01" class="mt-1 block w-full py-3 px-4" :value="$employee->salaryStructure->deductions ?? 0" />
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-primary-button class="ml-3 bg-brand-600 hover:bg-brand-700">
                    {{ __('Save Structure') }}
                </x-primary-button>
            </div>
        </form>
    </x-modal>
</x-app-layout>
