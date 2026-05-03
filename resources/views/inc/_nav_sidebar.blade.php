<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-light bg-white border-bottom">
    <!-- Left navbar links -->

    <!-- LEFT -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars fa-lg"></i>
            </a>
        </li>
    </ul>

    <!-- Logout button -->
    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <a class="nav-link" href="{{ route('logout') }}" role="button" title="Logout">
                <i class="fas fa-power-off fa-lg"></i>
            </a>
        </li>
    </ul>

    <!-- RIGHT -->
    <ul class="navbar-nav ml-auto">

        <!-- 🔔 NOTIFICATIONS -->
        <li class="nav-item dropdown">

            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="far fa-bell fa-lg"></i>

                <span id="notif-count"
                      class="badge badge-danger navbar-badge d-none">
                    0
                </span>
            </a>

            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right shadow-lg p-0">

                <!-- HEADER -->
                <div class="p-2 text-center font-weight-bold border-bottom">
                    Notifications
                </div>

                <!-- LIST -->
                <div id="notif-list" class="notif-container">
                    <div class="text-center text-muted p-3">
                        Aucun notification
                    </div>
                </div>

                <div class="dropdown-divider"></div>

                <!-- MARK ALL -->
                <a href="#" id="mark-all-read"
                   class="dropdown-item text-center text-primary font-weight-bold">
                    Mark all as read
                </a>

            </div>
        </li>

        <!-- LOGOUT -->
        <li class="nav-item">
            <a class="nav-link" href="{{ route('logout') }}">
                <i class="fas fa-power-off fa-lg"></i>
            </a>
        </li>

    </ul>
</nav>
<style>
/* ================= CONTAINER ================= */
.notif-container {
    max-height: 360px;
    overflow-y: auto;
    padding: 5px 0;
}

/* ================= ITEM BASE ================= */
.notif-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 14px;
    transition: all 0.2s ease;
    border-bottom: 1px solid #f1f1f1;
    text-decoration: none;
    color: #2c3e50;
}

/* hover effect pro */
.notif-item:hover {
    background: #f5f9ff;
    transform: translateX(2px);
}

/* ================= UNREAD ================= */
.notif-unread {
    background: #e8f2ff;
    font-weight: 700;
    position: relative;
}

/* small blue left border (modern style) */
.notif-unread::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    height: 100%;
    width: 3px;
    background: #007bff;
    border-radius: 0 3px 3px 0;
}

/* ================= READ ================= */
.notif-read {
    opacity: 0.65;
}

/* ================= DOT ================= */
.notif-dot {
    height: 9px;
    width: 9px;
    background: #007bff;
    border-radius: 50%;
    margin-top: 6px;
    flex-shrink: 0;
    box-shadow: 0 0 6px rgba(0,123,255,0.5);
}

/* ================= TEXT ================= */
.notif-content {
    flex: 1;
}

.notif-title {
    font-size: 15px;
    margin-bottom: 3px;
    color: #1f2d3d;
}

.notif-msg {
    font-size: 13px;
    color: #6c757d;
    line-height: 1.3;
}

/* ================= HEADER ================= */
.dropdown-menu .dropdown-header {
    font-size: 15px;
    font-weight: 700;
    padding: 12px;
    background: #ffffff;
    border-bottom: 1px solid #eee;
}

/* ================= FOOTER ================= */
.dropdown-footer {
    font-weight: 600;
    text-align: center;
    padding: 10px;
    color: #007bff !important;
}

/* hover footer */
.dropdown-footer:hover {
    background: #f5f9ff;
}
</style>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const list = document.getElementById("notif-list");
    const count = document.getElementById("notif-count");

    // ================= LOAD NOTIFICATIONS =================
    async function loadNotifications() {
        try {
            const res = await fetch('/web-notifications');
            const response = await res.json();

            const data = response.data || [];

            list.innerHTML = '';

            // EMPTY
            if (data.length === 0) {
                list.innerHTML = `
                    <div class="text-center text-muted p-3">
                        Aucun notification
                    </div>`;
                count.classList.add('d-none');
                return;
            }

            // UNREAD COUNT
            const unread = data.filter(n => n.read_at === null).length;

            if (unread > 0) {
                count.innerText = unread;
                count.classList.remove('d-none');
            } else {
                count.classList.add('d-none');
            }

            // LIST
            data.forEach(n => {

                const isRead = n.read_at !== null;

                list.innerHTML += `
                    <a href="/notification/${n.id}"
                       class="notif-item ${isRead ? 'notif-read' : 'notif-unread'}">

                        <div class="d-flex align-items-start">

                            ${isRead ? '' : '<span class="notif-dot"></span>'}

                            <div>
                                <div class="notif-title">
                                    ${n.data.title ?? ''}
                                </div>
                                <div class="notif-msg">
                                    ${n.data.message ?? ''}
                                </div>
                            </div>

                        </div>

                    </a>
                `;
            });

        } catch (e) {
            console.log("Notification error:", e);
        }
    }

    // ================= MARK ALL AS READ =================
    document.getElementById("mark-all-read").addEventListener("click", async function (e) {
        e.preventDefault();

        try {
            const res = await fetch('/notifications/mark-all-read', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            });

            const data = await res.json();

            if (data.success) {
                loadNotifications();
            }

        } catch (err) {
            console.log(err);
        }
    });

    // INIT
    loadNotifications();
    setInterval(loadNotifications, 5000);

});
</script>
<!-- /.navbar -->

<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-light elevation-4" style="background-color: #ffffff;">
    <!-- Brand Logo -->
    <a href="#" class="brand-link d-flex align-items-center">
        <img src="{{ asset('img/logo.png') }}" alt="SmartHospital Logo"
             style="height: 38px; margin-right: 10px;">
        <span class="brand-text font-weight-bold text-dark">Admin Panel</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- User Info -->
        <li class="nav-item d-flex align-items-center mb-3 mt-3">
            <a href="{{ route('profile.edit') }}" class="nav-link d-flex align-items-center">
                @if(Auth::user()->image)
                    <img src="{{ asset('storage/' . Auth::user()->image) }}" 
        @php
            $user = Auth::user();
        @endphp

        <!-- User Info -->
        <li class="nav-item d-flex align-items-center mb-3 mt-3">
            <a href="{{ $user ? route('profile.edit') : '#' }}" class="nav-link d-flex align-items-center">
                @if($user && $user->image)
                    <img src="{{ asset('storage/' . $user->image) }}" 
                         style="width:35px;height:35px;border-radius:50%;object-fit:cover;margin-right:8px;">
                @else
                    <i class="nav-icon fas fa-user-circle mr-2" style="font-size:1.5rem;"></i>
                @endif
                <span>{{ Auth::user()->name }} {{ Auth::user()->lastname }}</span>
                <span>{{ $user ? $user->name . ' ' . $user->lastname : 'Guest' }}</span>
            </a>
        </li>

        <!-- Sidebar Menu -->
        <nav class="mt-3">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">

                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link">
                        <i class="nav-icon fas fa-chart-line"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                
                <!-- Manage Hospitals -->
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center" href="{{ route('hospitals.index') }}">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Manage Hospitals</p>
                    </a>
                </li>
            <li class="nav-item">
    <a class="nav-link d-flex align-items-center" href="{{ route('hospitals.index') }}">
      <i class="nav-icon fas fa-home"></i>
        <p>Manage Hospitals</p>
    </a>
</li>


                @if (Auth::user()->role->value != \App\Enums\UserRoles::PATIENT->value)
                <!-- Patients List (non-patient roles) -->
                @if($user && $user->role->value != \App\Enums\UserRoles::PATIENT->value)
                    <li class="nav-item">
                        <a href="{{ route('patients.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-user-injured"></i>
                            <p>Patients List</p>
                        </a>
                    </li>
                @endif

                <!-- Doctors List -->
                <li class="nav-item">
                    <a href="{{ route('doctors.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-user-md"></i>
                        <p>Doctors List</p>
                    </a>
                </li>
                

               <li class="nav-item has-treeview">
    <a href="#" class="nav-link">
        <i class="nav-icon fas fa-calendar-check"></i>
        <p>
            Appointments
            <i class="right fas fa-angle-left"></i>
        </p>
    </a>

    <ul class="nav nav-treeview">

        <li class="nav-item">
            <a href="{{ route('appointments.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>All Appointments</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('appointments.calendar') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Calendar View</p>
            </a>
        </li>

    </ul>
</li>




                <li class="nav-item menu-open">
    <a href="#" class="nav-link">
        <i class="nav-icon fas fa-file-invoice-dollar"></i>
        <p>
            Invoices
            <i class="right fas fa-angle-left"></i>
        </p>
    </a>
    <ul class="nav nav-treeview" style="display: block;">
        <!-- Main Invoices link -->
        <li class="nav-item">
            <a href="{{ route('invoices.index') }}" class="nav-link">
                      <i class="nav-icon fas fa-receipt"></i>
                <p>All Invoices</p>
            </a>
        </li>

        <!-- Revenue Chart -->
        <li class="nav-item">
            <a href="{{ route('invoices.revenue_chart') }}" class="nav-link">
                <i class="nav-icon fas fa-chart-bar"></i>
                <p>Revenue Chart</p>
            </a>
        </li>
        <!--<li class="nav-item">
    <a href="{{ route('dashboard.statistics') }}" class="nav-link">
        <i class="nav-icon fas fa-chart-line"></i>
        <p>Dashboard</p>
    </a>
</li>-->


        <!-- Calendar View -->
        <li class="nav-item">
            <a href="{{ route('invoices.calendar') }}" class="nav-link">
                <i class="nav-icon fas fa-calendar-alt"></i>
                <p>Invoices Calendar</p>
            </a>
        </li>
    </ul>
</li>

                @if (Auth::user()->role->value == \App\Enums\UserRoles::ADMIN->value)
                <!-- Appointments -->
                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-calendar-check"></i>
                        <p>
                            Appointments
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('appointments.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All Appointments</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('appointments.calendar') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Calendar View</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- All Requests -->
                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-inbox"></i>
                        <p>
                            All Requests
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('requests.doctor') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Doctor Requests</p>
                            </a>
                        </li>
                        
                    </ul>
                </li>

                <!-- Users List (admin only) -->
                @if($user && $user->role->value == \App\Enums\UserRoles::ADMIN->value)
                    <li class="nav-item">
                        <a href="{{ route('users.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-users-cog"></i>
                            <p>Users List</p>
                        </a>
                    </li>
                @endif

                <!-- Financial Main Link -->
                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-coins"></i>
                        <p>
                            Financial
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>

                    <!-- Sub Links -->
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('incomes.index') }}" class="nav-link">
                                <i class="fas fa-arrow-circle-up nav-icon text-success"></i>
                                <p>Incomes List</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('expenses.index') }}" class="nav-link">
                                <i class="fas fa-arrow-circle-down nav-icon text-danger"></i>
                                <p>Expenses List</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('financial.index') }}" class="nav-link">
                                <i class="fas fa-chart-line nav-icon text-primary"></i>
                                <p>Profits</p>
                            </a>
                        </li>
                    </ul>
                </li>

                
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
</aside>
<!-- /.sidebar -->
