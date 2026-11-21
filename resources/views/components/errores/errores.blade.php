@if (session('success'))
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
        class="fixed top-6 left-1/2 transform -translate-x-1/2 flex items-center gap-3 bg-green-600 text-white px-6 py-3 rounded-xl shadow-lg shadow-green-800/30 z-50">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
        class="fixed top-6 left-1/2 transform -translate-x-1/2 flex items-center gap-3 bg-red-600 text-white px-6 py-3 rounded-xl shadow-lg shadow-red-800/30 z-50">
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
    </div>
@endif

@if (session('info'))
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
        class="fixed top-6 left-1/2 transform -translate-x-1/2 flex items-center gap-3 bg-blue-600 text-white px-6 py-3 rounded-xl shadow-lg shadow-blue-800/30 z-50">
        <i class="fas fa-info-circle"></i> {{ session('info') }}
    </div>
@endif

{{-- @if (session('success'))
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
        class="fixed bottom-6 right-6 flex items-center gap-3 bg-green-600 text-white px-6 py-3 rounded-xl shadow-lg shadow-green-800/30 z-50">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show"
        class="fixed bottom-6 right-6 flex items-center gap-3 bg-red-600 text-white px-6 py-3 rounded-xl shadow-lg shadow-red-800/30 z-50">
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
    </div>
@endif

@if (session('info'))
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show"
        class="fixed bottom-6 right-6 flex items-center gap-3 bg-blue-600 text-white px-6 py-3 rounded-xl shadow-lg shadow-blue-800/30 z-50">
        <i class="fas fa-info-circle"></i> {{ session('info') }}
    </div>
@endif --}}
