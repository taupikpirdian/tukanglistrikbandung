<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <!--begin::Sidebar Brand-->
    <div class="sidebar-brand">
      <!--begin::Brand Link-->
      <a href="./index.html" class="brand-link">
        <!--begin::Brand Text-->
        <span class="brand-text fw-light">Dashboard</span>
        <!--end::Brand Text-->
      </a>
      <!--end::Brand Link-->
    </div>
    <!--end::Sidebar Brand-->
    <!--begin::Sidebar Wrapper-->
    <div class="sidebar-wrapper">
      <nav class="mt-2">
        <!--begin::Sidebar Menu-->
        <ul
          class="nav sidebar-menu flex-column"
          data-lte-toggle="treeview"
          role="navigation"
          aria-label="Main navigation"
          data-accordion="false"
          id="navigation"
        >
          <li class="nav-item">
            <a href="{{ route('dashboard.index') }}" class="nav-link">
              <i class="nav-icon bi bi-speedometer"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <li class="nav-header">Master</li>
          <li class="nav-item">
            <a href="{{ route('dashboard.slider.index') }}" class="nav-link">
              <i class="nav-icon bi bi-database"></i>
              <p>Slider</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('dashboard.service.index') }}" class="nav-link">
              <i class="nav-icon bi bi-database"></i>
              <p>Service</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('dashboard.about-us.index') }}" class="nav-link">
              <i class="nav-icon bi bi-database"></i>
              <p>About Us</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('dashboard.setting.index') }}" class="nav-link">
              <i class="nav-icon bi bi-database"></i>
              <p>Setting</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('dashboard.testimony.index') }}" class="nav-link">
              <i class="nav-icon bi bi-database"></i>
              <p>Testimony</p>
            </a>
          </li>
        </ul>
        <!--end::Sidebar Menu-->
      </nav>
    </div>
    <!--end::Sidebar Wrapper-->
</aside>