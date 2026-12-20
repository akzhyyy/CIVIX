<aside class="app-sidebar" id="appSidebar">

    {{-- Brand --}}
    <div class="sidebar-brand">
        <div class="brand-icon">
            <i class="bi bi-buildings"></i>
        </div>
        <div class="brand-text">
            <h3>C1V1X</h3>
            <p>Construction ERP</p>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="sidebar-nav">

        <span class="nav-section">Overview</span>

        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i>
            <span>Dashboard</span>
        </a>

        <span class="nav-section">Operations</span>

        <a href="{{ route('client.index') }}"
           class="nav-link {{ request()->routeIs('client.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span>Clients</span>
        </a>

        <a href="{{ route('supplier.index') }}"
           class="nav-link {{ request()->routeIs('supplier.*') ? 'active' : '' }}">
            <i class="bi bi-truck"></i>
            <span>Suppliers</span>
        </a>

        <a href="#"
           class="nav-link">
            <i class="bi bi-folder2-open"></i>
            <span>Projects</span>
        </a>

        <a href="#"
           class="nav-link">
            <i class="bi bi-box-seam"></i>
            <span>Inventory</span>
        </a>

        <a href="#"
           class="nav-link">
            <i class="bi bi-cart3"></i>
            <span>Purchases</span>
        </a>

        <span class="nav-section">Finance</span>

        <a href="{{ route('customer-billing.index') }}"
   class="nav-link {{ request()->routeIs('customer-billing.*') ? 'active' : '' }}">
    <i class="bi bi-receipt"></i>
    <span>Customer Billing</span>
</a>

        <a href="#"
           class="nav-link">
            <i class="bi bi-wallet2"></i>
            <span>Expenses</span>
        </a>

        <a href="#"
           class="nav-link">
            <i class="bi bi-bar-chart-line"></i>
            <span>Reports</span>
        </a>

        <span class="nav-section">System</span>

        <a href="#"
           class="nav-link">
            <i class="bi bi-gear"></i>
            <span>Settings</span>
        </a>

    </nav>

    {{-- Footer --}}
    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link nav-link-danger" style="width:100%; text-align:left; background:none; border:0; cursor:pointer;">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign out</span>
            </button>
        </form>
    </div>

</aside>

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>