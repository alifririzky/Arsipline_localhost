<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav color-bg sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand align-items-center justify-content-center">
                <div class="sidebar-brand-icon">
                    <img src="<?= base_url() ?>real/img/image-1.png" class="gambar-atas sidebar-brand-icon" />
                    <img src="<?= base_url() ?>real/img/logo1.png" class="gambar-togel sidebar-brand-text mx-3 gambarset " />
                </div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item DA">
                <a class="nav-link" href="<?= base_url() ?>Ar/dash">
                    <i>
                        <img src="<?= base_url() ?>real/img/group-9.png" class="gambar-das " />
                    </i>
                    <span class="text-asli1">Dashboard</span></a>
            </li>

            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item AD">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
                    <i>
                        <img src="<?= base_url() ?>real/img/group-3-V8q.png" class="gambar-das " />
                    </i>
                    <span class="text-asli1">Dokumen</span>
                </a>
                <div id="collapseTwo" class="collapse ADS" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="color-bg py-2 collapse-inner rounded">
                        <a class="text-asli1 collapse-item ADSM" href="<?= base_url() ?>Ar/ArMa">Surat Masuk</a>
                        <a class="text-asli1 collapse-item ADSK" href="<?= base_url() ?>Ar/ArKe">Surat Keluar</a>
                    </div>
                </div>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="kata d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
            <div class="text-center">
                <a onclick="toggleImages()" class="">
                    <img id="gambar1" class="gambar-bawah" src="<?= base_url() ?>real/img/Asset Logo 1.png" alt="logo" />
                    <img id="gambar2" class="gambar-bawah2 mt-2" src="<?= base_url() ?>real/img/Asset Logo 2.png" alt="logo" />
                </a>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img class="img-profile rounded-circle mr-2" src="<?= base_url() ?>real/img/group-34.png">
                                <span class="mr-2 text-admin">
                                    <?php echo session('userName'); ?>
                                </span>
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                                <div class="dropdown-header d-flex align-items-center">
                                    <img class="img-profile rounded-circle drop-pro-img" src="<?= base_url() ?>/real/img/group-34.png">
                                    <div class="drop-pro-text ml-2">
                                        <div class="text-admin2 font-weight-bold" style="font-size: 14px; color: #000;">
                                            <?php echo session('userName'); ?>
                                        </div>
                                        <div class="text-admin2 text-gray-500">
                                            <?php echo session('userEmail'); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="dropdown-divider"></div>
                                <?php if (session('userRole') === 'master') : ?>
                                    <a class=" text-admin1 dropdown-item" id="export-database" href="<?= base_url() ?>Ar/AcSe">
                                        <i class="fas fa-database fa-lg fa-fw mr-2 clr1"></i>
                                        Manajemen Akun
                                    </a>
                                    <a class=" text-admin1 dropdown-item" href="<?= base_url() ?>logout-user" data-toggle="modal"k data-target="#logoutModal">
                                        <i class="fas fa-sign-out-alt fa-lg fa-fw mr-2 clr1"></i>
                                        Keluar
                                    </a>
                                <?php else : ?>
                                    <a class=" text-admin1 dropdown-item" href="<?= base_url() ?>logout-user" data-toggle="modal" data-target="#logoutModal">
                                        <i class="fas fa-sign-out-alt fa-lg fa-fw mr-2 clr1"></i>
                                        Keluar
                                    </a>
                                <?php endif; ?>

                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->