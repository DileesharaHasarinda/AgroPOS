<div class="h-full flex flex-col">

    {{-- Logo --}}
    <div class="flex items-center gap-2 px-6 py-5 border-b border-gray-800">
        <span class="text-2xl">🌱</span>
        <span class="text-lg font-bold text-white leading-tight">SDM Agro Center</span>
    </div>

    {{-- Nav links --}}
    <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">

        <a href="{{ route('dashboard') }}"
            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium
                  {{ request()->routeIs('dashboard') ? 'bg-green-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
            <span>📊</span> Dashboard
        </a>

        <a href="{{ route('pos.index') }}"
            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium
                  {{ request()->routeIs('pos.*') ? 'bg-green-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
            <span>🛒</span> New Sale (POS)
        </a>

        <a href="{{ route('sales.index') }}"
            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium
                  {{ request()->routeIs('sales.*') ? 'bg-green-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
            <span>🧾</span> Sales History
        </a>

        <div class="pt-4 pb-1 px-3 text-xs uppercase tracking-wider text-gray-500">Inventory</div>

        <a href="{{ route('products.index') }}"
            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium
                  {{ request()->routeIs('products.*') ? 'bg-green-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
            <span>📦</span> Products
        </a>

        <a href="{{ route('categories.index') }}"
            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium
                  {{ request()->routeIs('categories.*') ? 'bg-green-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
            <span>🏷️</span> Categories
        </a>

        <a href="{{ route('suppliers.index') }}"
            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium
                  {{ request()->routeIs('suppliers.*') ? 'bg-green-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
            <span>🚚</span> Suppliers
        </a>

        <div class="pt-4 pb-1 px-3 text-xs uppercase tracking-wider text-gray-500">Reports</div>

        <a href="{{ route('reports.index') }}"
            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium
                  {{ request()->routeIs('reports.index') ? 'bg-green-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
            <span>📈</span> Sales Report
        </a>

        <a href="{{ route('reports.products') }}"
            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium
                  {{ request()->routeIs('reports.products') ? 'bg-green-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
            <span>🌾</span> Product Report
        </a>

        <a href="{{ route('expenses.index') }}"
            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium
          {{ request()->routeIs('expenses.*') ? 'bg-green-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
            <span>💸</span> Expenses
        </a>

        <div class="pt-4 pb-1 px-3 text-xs uppercase tracking-wider text-gray-500">People</div>

        <a href="{{ route('customers.index') }}"
            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium
                  {{ request()->routeIs('customers.*') ? 'bg-green-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
            <span>👥</span> Customers
        </a>

    </nav>

    {{-- User section --}}
    <div class="border-t border-gray-800 p-4">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-9 h-9 rounded-full bg-green-600 flex items-center justify-center text-white font-semibold">
                {{ substr(auth()->user()->name, 0, 1) }}
            </div>

            <div class="min-w-0">
                <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-400 truncate">{{ auth()->user()->email }}</p>
            </div>
        </div>

        <a href="{{ route('profile.edit') }}"
            class="block px-3 py-2 rounded-lg text-sm text-gray-300 hover:bg-gray-800 hover:text-white">
            ⚙️ Profile
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                class="w-full text-left px-3 py-2 rounded-lg text-sm text-gray-300 hover:bg-gray-800 hover:text-white">
                🚪 Log Out
            </button>
        </form>
    </div>
</div>