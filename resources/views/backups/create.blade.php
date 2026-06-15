@extends('layouts.app') 

@section('content') 
<div class="container mx-auto max-w-4xl px-4 py-8">
    
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Log New System Backup</h1>
            <p class="text-xs text-gray-500 mt-1">Register verified system status reports to the main ledger.</p>
        </div>
        <a href="{{ route('backups.index') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm h-10 px-5 rounded-md shadow-sm transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"></path>
            </svg>
            Back to Portal Logs
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg flex items-center gap-3 shadow-sm">
            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
            </svg>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
        <div class="p-6 sm:p-8">
            
            <form action="{{ route('backups.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <div>
                        <label for="backup_type" class="block text-sm font-semibold text-gray-700 mb-2">Backup Type</label>
                        <select name="backup_type" id="backup_type" 
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm h-10 @error('backup_type') border-red-500 focus:ring-red-500 @enderror" required>
                            <option value="">-- Select Backup Type --</option>
                            <option value="GIS" {{ old('backup_type') == 'GIS' ? 'selected' : '' }}>GIS</option>
                            <option value="DEV" {{ old('backup_type') == 'DEV' ? 'selected' : '' }}>DEV</option>
                            <option value="PROD" {{ old('backup_type') == 'PROD' ? 'selected' : '' }}>PROD</option>
                            <option value="QA" {{ old('backup_type') == 'QA' ? 'selected' : '' }}>QA</option>
                        </select>
                        @error('backup_type')
                            <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="backup_datetime" class="block text-sm font-semibold text-gray-700 mb-2">Backup Date & Time</label>
                        <input type="datetime-local" name="backup_datetime" id="backup_datetime" 
                               value="{{ old('backup_datetime') }}"
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm h-10 @error('backup_datetime') border-red-500 focus:ring-red-500 @enderror" required>
                        @error('backup_datetime')
                            <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
    <label class="block text-sm font-semibold text-gray-700 mb-2">Upload Confirmation Image</label>
    
    <label for="image" class="mt-1 flex flex-col items-center justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-blue-400 hover:bg-blue-50/30 cursor-pointer transition bg-gray-50 group">
        
        <div class="space-y-1 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400 group-hover:text-blue-500 transition" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                <path d="M28 8H12a4 4 0 00-4 4v20a4 4 0 004 4h20a4 4 0 004-4V20m-6-6h-6m-6 0H6M28 8V4a4 4 0 00-4-4h-4a4 4 0 00-4 4v4m6 4h.01M21 20a3 3 0 11-6 0 3 3 0 016 0zm11 10.142A6 6 0 0021 24.01a6 6 0 00-11 3.012A6 6 0 006 33h36a6 6 0 00-6-2.858z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            
            <div class="text-sm text-gray-600">
                <span class="font-medium text-blue-600 group-hover:text-blue-700 transition">Click to upload image</span>
                <span class="text-gray-500">or browse local files</span>
            </div>
            
            <p class="text-xs text-gray-400">PNG, JPG, JPEG up to 2MB</p>
        </div>

        <input id="image" name="image" type="file" class="sr-only" accept="image/*" required>
    </label>

    @error('image')
        <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
    @enderror
</div>

                <div class="bg-gray-50 border border-gray-200 rounded-md p-4">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1">Authenticated Operator</label>
                    <div class="flex items-center gap-2 text-sm font-medium text-gray-700">
                        <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></div>
                        <span>{{ auth()->user()->name }}</span>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('backups.index') }}" class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-medium text-sm h-10 px-5 rounded-md transition inline-flex items-center justify-center">
                        Cancel
                    </a>
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium text-sm h-10 px-6 rounded-md shadow-sm transition">
                        Save Backup Log
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection