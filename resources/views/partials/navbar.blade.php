<header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 shadow-sm">

    <!-- Left -->
    <div class="flex items-center gap-3">
        <h1 class="text-lg font-semibold text-slate-700">Education Center System</h1>
    </div>

    <!-- Right -->
    <div class="flex items-center gap-4">

        <!-- Welcome -->
        <span class="text-sm text-slate-600">
            Welcome, {{ auth()->user()->name ?? 'Admin' }}
        </span>

        <!-- Avatar -->
        <div class="w-9 h-9 rounded-full bg-indigo-600 text-white flex items-center justify-center font-semibold">
            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
        </div>

        <!-- Logout with confirm -->
        <form id="logoutForm" method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="button" onclick="confirmLogout()"
                class="px-3 py-1.5 text-sm text-red-600 border border-red-200 rounded-lg hover:bg-red-50 transition">
                Logout
            </button>
        </form>

    </div>

</header>

<script>
function confirmLogout() {
    if (confirm('Are you sure to loging out')) {
        document.getElementById('logoutForm').submit();
    }
}
</script>
