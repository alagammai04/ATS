 <div class="sidebar custom-sidebar">
    <!-- Logo -->
    <div class="text-center pt-3 pb-4">
        <!-- <img class="kid_logo" src="{{ asset('assets/logo.webp') }}" alt="Logo"> -->
    </div>

    <!-- Navigation -->
    {{-- <nav class="nav flex-column">
        <a href="{{ route('admin.job.index') }}"
            class="nav-link {{ request()->routeIs('admin.jobs.index') ? 'active' : '' }}">
            <i class="fas fa-bell"></i>Jobs
        </a> --}}

        
<script>
    document.getElementById('configToggle').addEventListener('click', function (e) {
        e.preventDefault();
        const menu = document.getElementById('configMenu');
        const toggle = this;

        menu.classList.toggle('show');
        toggle.classList.toggle('active');
    });
</script>