<aside class="left-sidebar with-vertical">
    <div><!-- ---------------------------------- -->
        <!-- Start Vertical Layout Sidebar -->
        <!-- ---------------------------------- -->
        <div class="brand-logo d-flex align-items-center justify-content-between">
            <a href="{{ route('admin.home') }}" class="text-nowrap logo-img">
                <img src="{{ asset('logo.png') }}" class="dark-logo" style="width: 50%;" alt="Logo-Dark">
                <img src="{{ asset('footer-logo.png') }}" class="light-logo" style="width: 50%;" alt="Logo-light">
            </a>
            <a href="javascript:void(0)" class="sidebartoggler ms-auto text-decoration-none fs-5 d-block d-xl-none">
                <i class="ti ti-x"></i>
            </a>
        </div>


        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
            <ul id="sidebarnav">
                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">Dashboard</span>
                </li>

                <li class="sidebar-item">
                    <a class="{{ request()->routeIs('admin.home') ? 'sidebar-link active' : 'sidebar-link' }}"
                        href="{{ route('admin.home') }}" aria-expanded="false">
                        <span><i class="ti ti-chart-bar"></i></span>
                        <span class="hide-menu">Analytics</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a class="{{ request()->routeIs('admin.profile-page') ? 'sidebar-link active' : 'sidebar-link' }}"
                        href="{{ route('admin.profile-page') }}" aria-expanded="false">
                        <span><i class="ti ti-user-shield"></i></span>
                        <span class="hide-menu">Admin Profile</span>
                    </a>
                </li>
 

                <li class="sidebar-item">
                    <a class="{{ request()->routeIs('admin.referral-codes.*') ? 'sidebar-link active' : 'sidebar-link' }}"
                        href="{{ route('admin.referral-codes.index') }}" aria-expanded="false">
                        <span><i class="ti ti-ticket"></i></span>
                        <span class="hide-menu">Referral Codes</span>
                    </a>
                </li>

               
            </ul>
        </nav>


        <div class="fixed-profile p-3 mx-4 mb-2 bg-secondary-subtle rounded mt-3">
            <div class="hstack gap-3">
                <div class="john-img">
                    <img src="{{ asset('storage/' . auth('admin')->user()->image) }}" class="rounded-circle"
                        width="40" height="40" onerror="this.src='/assets/images/profile/user-1.jpg'"
                        alt="Admin Profile">
                </div>
                <div class="john-title">
                    <h6 class="mb-0 fs-4 fw-semibold">{{ auth('admin')->user()->name }}</h6>
                    <span class="fs-2 text-capitalize">{{ auth('admin')->user()?->name ?? 'Admin' }}</span>
                </div>
                <form action="{{ route('admin.logout') }}" method="POST" class="ms-auto">
                    @csrf
                    <button type="submit" class="border-0 bg-transparent text-primary" tabindex="0"
                        aria-label="logout" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="logout">
                        <i class="ti ti-power fs-6"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- ---------------------------------- -->
        <!-- Start Vertical Layout Sidebar -->
        <!-- ---------------------------------- -->
    </div>
</aside>
