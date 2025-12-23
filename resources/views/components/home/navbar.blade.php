<div class="container mx-auto px-4">
    <nav class="hidden lg:flex items-center justify-between py-2 bg-slate-950 text-rose-600  shadow-md">
        <a href="{{ route('home') }}" class="text-2xl font-bold hover:text-gray-200">
            {{ str_replace('_', ' ', config('app.name')) }}
        </a>
        
        <div class="flex space-x-4">
            <a href="{{ route('home') }}" class="hover:text-purple-600">Home</a>
            <a href="{{ route('workouts.index') }}" class="hover:text-purple-600">Workouts</a>
            <a href="{{ route('dashboard') }}" class="hover:text-purple-600">{{ auth()->user()->name }}</a>
        </div>
    </nav>

    <nav class="z-10 fixed bottom-0 inset-x-0 lg:hidden bg-slate-950 text-rose-600 border-t-3 border-t-rose-600 shadow-md py-4">
        <div class="flex justify-around items-center text-[1.6rem]">
            <a href="{{ route('home') }}">
                <i class="fas fa-home"></i>
                <span class="sr-only">Home</span>
            </a>
            <a href="{{ route('workouts.index') }}">
                <i class="fas fa-dumbbell"></i>
                <span class="sr-only">Workouts</span>
            </a>
            <!-- <a href="{{ route('sessions.index') }}">
                <i class="fas fa-chart-simple"></i>
                <span class="sr-only">Sessions</span>
            </a> -->
            <a href="{{ route('dashboard') }}">
                <i class="fas fa-user"></i>
                <span class="sr-only">{{ auth()->user()->name }}</span>
            </a>

            @if(session('role') === 'admin')
    <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
        Admin
    </x-nav-link>
@endif

        </div>
    </nav>
</div>
