<div class="flex flex-wrap gap-x-5 gap-y-1 text-xs mb-10">
    @php $a = fn ($n) => request()->routeIs($n) ? 'underline underline-offset-4' : 'text-[#9a9a9a] hover:text-black transition'; @endphp
    <a href="{{ route('admin.dashboard') }}" class="{{ $a('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.orders') }}" class="{{ $a('admin.orders') }}">Orders</a>
    <a href="{{ route('admin.reports') }}" class="{{ $a('admin.reports') }}">Reports</a>
    <a href="{{ route('products.create') }}" class="{{ $a('products.create') }}">Add product</a>
</div>
