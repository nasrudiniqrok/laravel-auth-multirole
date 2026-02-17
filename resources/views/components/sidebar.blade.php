<div>
    <nav class="pc-sidebar">
        <div class="navbar-wrapper">
          <div class="m-header">
            <a href="../dashboard/index.html" class="b-brand text-primary">
                <span>Aplikasi Managemen Pegawai</span>
            </a>
          </div>
          <div class="navbar-content">
            <ul class="pc-navbar">

              <x-sidebar.links title="Home" icon='ti ti-dashboard' route='home'></x-sidebar>
              @if (Auth::user()->role->role_name == 'supervisor')
              <x-sidebar.links title="Data Users" icon='ti ti-user' route='users.index'></x-sidebar>
              @endif
              <x-sidebar.links title="Pegawai" icon='ti ti-users' route='pegawai.index'></x-sidebar>
              <x-sidebar.links title="Data Bagian" icon='ti ti-users' route='bagian.index'></x-sidebar>
      
            </ul>
          </div>
        </div>
      </nav>
</div>