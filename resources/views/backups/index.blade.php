<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Backup Logs</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans antialiased">

    <nav class="bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                
                <div class="flex items-center space-x-8">
                    <a href="/dashboard" class="flex items-center space-x-2">
                        <svg class="h-8 w-auto text-[#FF2D20]" viewBox="0 0 62 65" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M25.82 20.34l-3.9 2.25v4.5l3.9-2.25v-4.5z" fill="currentColor"/>
                            <path d="M16 14.67l13.73-7.93v31.72L16 46.39V14.67z" fill="currentColor" fill-opacity=".3"/>
                        </svg>
                        <span class="font-bold text-gray-900 text-lg tracking-tight">Dashboard</span>
                    </a>

                    <div class="hidden sm:flex sm:items-center sm:space-x-4 pt-1">
                        <a href="/change-requests" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 transition px-3 py-2 rounded-md bg-indigo-50">
                            📁 Change Request Form
                        </a>
                        
                        <a href="{{ route('backups.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition px-3 py-2">
                            Backup Logs Portal
                        </a>
                    </div>
                </div>

                <div class="flex items-center space-x-6">
                    <div class="text-sm font-medium text-gray-600">
                        Logged in as: <span class="text-gray-900 font-semibold uppercase">{{ auth()->user()->name ?? 'User' }}</span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-semibold rounded-md text-red-700 bg-red-50 hover:bg-red-100 uppercase tracking-wider transition focus:outline-none shadow-sm">
                            Log Out
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </nav>

    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <h1 class="text-xl font-semibold text-gray-800 leading-tight">
                System Backup Logs
            </h1>
            <a href="{{ route('backups.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md font-semibold text-xs uppercase tracking-widest shadow transition">
                Log New Backup
            </a>
        </div>
    </header>

    <main class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white shadow rounded-lg p-6 border border-gray-200">
                <form action="{{ route('backups.index') }}" method="GET" onsubmit="return validateFilterForm()" class="flex flex-col gap-4">
                    <input type="hidden" name="show_data" id="show_data_hidden" value="{{ request('show_data', request('from_date') ? '1' : '0') }}">
                    
                    <div class="flex flex-col md:flex-row md:items-end gap-4">
                        <div class="w-full md:w-32">
                            <label for="per_page" class="block text-sm font-semibold text-gray-700 mb-1">Show Entries</label>
                            <select id="per_page_dropdown" name="per_page" class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                <option value="5" {{ request('per_page') == 5 ? 'selected' : '' }}>5</option>
                                <option value="10" {{ request('per_page') == 10 || !request('per_page') ? 'selected' : '' }}>10</option>
                                <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                            </select>
                        </div>

                        <div class="flex-1">
                            <label for="from_date" class="block text-sm font-semibold text-gray-700 mb-1">From Date</label>
                            <input type="date" name="from_date" id="from_date" value="{{ request('from_date') }}" 
                                   class="w-full rounded-md border-gray-300 shadow-sm text-sm h-10 border p-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div class="flex-1">
                            <label for="to_date" class="block text-sm font-semibold text-gray-700 mb-1">To Date</label>
                            <input type="date" name="to_date" id="to_date" value="{{ request('to_date') }}" 
                                   class="w-full rounded-md border-gray-300 shadow-sm text-sm h-10 border p-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 pt-4 border-t border-gray-100">
                        <div>
                            @if(request('show_data') == 1 || request('from_date'))
                                <button type="button" onclick="toggleViewVisibility(false)" class="bg-slate-800 hover:bg-slate-900 text-white font-medium text-sm h-10 px-5 rounded-md shadow-sm inline-flex items-center justify-center transition">
                                    Status: 🙈 Hide Data from Browser
                                </button>
                            @else
                                <button type="button" onclick="toggleViewVisibility(true)" class="bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm h-10 px-5 rounded-md shadow-sm inline-flex items-center justify-center transition">
                                    Show All Data in Browser
                                </button>
                            @endif
                        </div>
                        
                        <div class="flex items-center gap-2">
                            <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white font-medium text-sm h-10 px-5 rounded-md shadow-sm transition">
                                Filter Logs
                            </button>
                            
                            <a href="{{ route('backups.index') }}" class="bg-amber-500 hover:bg-amber-600 text-white font-medium text-sm h-10 px-5 rounded-md shadow-sm flex items-center justify-center transition">
                                Reset View
                            </a>
                            
                            <button type="button" onclick="downloadBackupPDF()" 
                                    class="bg-red-600 hover:bg-red-700 text-white font-medium text-sm h-10 px-5 rounded-md shadow-sm flex items-center justify-center whitespace-nowrap transition">
                                Download PDF Report
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            @if(request('show_data') == 1 || request('from_date'))
                <div class="bg-white shadow rounded-lg border border-gray-200 p-6 overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-700 border-collapse">
                        <thead class="text-xs uppercase bg-gray-100 font-bold text-gray-700">
                            <tr>
                                <th scope="col" class="px-6 py-3 border border-gray-200">#</th>
                                <th scope="col" class="px-6 py-3 border border-gray-200">Backup Type</th>
                                <th scope="col" class="px-6 py-3 border border-gray-200">Date & Time</th>
                                <th scope="col" class="px-6 py-3 border border-gray-200">Created By</th>
                                <th scope="col" class="px-6 py-3 border border-gray-200 text-center">Confirmation Image</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($backups as $backup)
                                <tr class="border-b hover:bg-gray-50 text-gray-900">
                                    <td class="px-6 py-4 border border-gray-200 font-medium">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4 border border-gray-200">
                                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-bold uppercase">
                                            {{ $backup->backup_type }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 border border-gray-200">
                                        {{ \Carbon\Carbon::parse($backup->backup_datetime)->format('M d, Y h:i A') }}
                                    </td>
                                    <td class="px-6 py-4 border border-gray-200">{{ $backup->created_by }}</td>
                                    <td class="px-6 py-4 border border-gray-200 text-center">
                                        @if($backup->image)
                                            <a href="{{ asset('uploads/backups/' . $backup->image) }}" target="_blank" class="inline-block">
                                                <img src="{{ asset('uploads/backups/' . $backup->image) }}" 
                                                     alt="Backup Proof" 
                                                     class="w-12 h-12 object-cover rounded shadow-sm border border-gray-300 mx-auto">
                                            </a>
                                        @else
                                            <span class="text-xs text-gray-400 italic">No image</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 border border-gray-200 text-center text-gray-400 italic">
                                        No records found matching your logging parameters.
                                    </td>
                                </tr> @endforelse
                        </tbody>
                    </table>

                    @if(method_exists($backups, 'links'))
                        <div class="mt-4">
                            {{ $backups->links() }}
                        </div>
                    @endif
                </div>
            @else
                <div class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-12 text-center text-gray-500">
                    <svg class="w-12 h-12 mx-auto text-gray-400 mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"></path>
                    </svg>
                    <p class="text-base font-semibold text-gray-700">Data logs are currently hidden.</p>
                    <p class="text-xs text-gray-400 mt-1">Use filter parameters or click the action button to display records.</p>
                </div>
            @endif

        </div>
    </main>

    <script src="{{asset('js/DownloadBackupPDF.js')}}"></script>
</body>
</html>