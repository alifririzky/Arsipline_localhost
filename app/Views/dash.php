<?php include('templates/header.php'); ?>
<?php include('templates/sidebar.php'); ?>
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Content Row -->
    <div class="row">

        <!-- Earnings (Monthly) Card Example -->
        <div class="col-xl-3 col-md-6 mb-2">
            <div class="br-1 card shadow h-100">
                <div class="card-body gambarcard">
                    <div class="row no-gutters align-items-center">
                        <div class="col ">
                            <div class="text-atas"><?php echo $total_surat; ?></div>
                            <div class="text-atas2">
                                Total Surat</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Earnings (Monthly) Card Example -->
        <div class="col-xl-3 col-md-6 mb-2">
            <div class="br-1 card shadow h-100">
                <div class="card-body gambarcard2">
                    <div class="row no-gutters align-items-center">
                        <div class="col">
                            <div class="text-atas"><?php echo $surat_masuk; ?></div>
                            <div class="text-atas2 ">
                                Surat Masuk</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Earnings (Monthly) Card Example -->
        <div class="col-xl-3 col-md-6 mb-2">
            <div class="br-1 card shadow h-100">
                <div class="card-body gambarcard3">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="row no-gutters align-items-center">
                                <div class="col">
                                    <div class="text-atas"><?php echo $surat_keluar; ?></div>
                                    <div class="text-atas2">Surat Keluar
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Requests Card Example -->
        <div class="col-xl-3 col-md-6 mb-2">
            <div class="br-1 card shadow h-100">
                <div class="card-body gambarcard4">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <?php
                            $total_hari_ini = $surat_hari_ini['masuk'] + $surat_hari_ini['keluar'];
                            ?>
                            <div class="text-atas"><?php echo $total_hari_ini; ?></div>
                            <div class="text-atas2 ">
                                Ditambahkan Hari Ini</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->

    <div class="row">
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card card-radius">
                <div class="c-masuk text-asli">
                    <div class="d-flex flex-row justify-content-between text-asli">
                        <h4 class="card-title mb-1" style="font-weight: bold;">Dokumen Masuk</h4>
                        <p class=" mb-1" style="font-weight: bold;">Status File</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="preview-list mar-top">
                                <?php $masuk = array_reverse($masuk); ?>
                                <?php $count = 0; ?>
                                <?php foreach ($masuk as $masuk) : ?>
                                    <?php if ($count < 5) : ?>
                                        <div class="d-flex preview-item border-bottom">
                                            <div class="preview-thumbnail">
                                                <div class="pdf">
                                                    <i class=" fas far fa-file-pdf mr-3"></i>
                                                </div>
                                            </div>
                                            <div class="preview-item-content d-sm-flex flex-grow-1">
                                                <div class="flex-grow">
                                                    <h6 class="preview-subject text1">
                                                        <?= $masuk['nama_file']; ?>
                                                    </h6>
                                                    <p class="text2 mb-0">
                                                        <?= $masuk['sub_bagian']; ?>
                                                    </p>
                                                </div>
                                                <div class="text-sm-right pt-2 pt-sm-0 ml-auto">
                                                    <p class="text2 text-right">
                                                        <?= $masuk['created_at']; ?>
                                                    </p>
                                                    <p class="text2 text-right mb-0">
                                                        <?= $masuk['asal_surat']; ?>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <?php $count++; ?>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="col-md-6 grid-margin stretch-card">
            <div class="card card-radius">
                <div class="c-keluar text-asli">
                    <div class="d-flex flex-row justify-content-between text-asli">
                        <h4 class="card-title mb-1" style="font-weight: bold;">Dokumen Keluar</h4>
                        <p class=" mb-1" style="font-weight: bold;">Status File</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="preview-list mar-top">
                                <?php $keluar = array_reverse($keluar); ?>
                                <?php $count = 0; ?>
                                <?php foreach ($keluar as $keluar) : ?>
                                    <?php if ($count < 5) : ?>
                                        <div class="d-flex preview-item border-bottom">
                                            <div class="preview-thumbnail">
                                                <div class="pdf">
                                                    <i class=" fas far fa-file-pdf mr-3"></i>
                                                </div>
                                            </div>
                                            <div class="preview-item-content d-sm-flex flex-grow-1">
                                                <div class="flex-grow">
                                                    <h6 class="preview-subject text1">
                                                        <?= $keluar['nama_file']; ?>
                                                    </h6>
                                                    <p class="text2 mb-0">
                                                        <?= $keluar['sub_bagian']; ?>
                                                    </p>
                                                </div>
                                                <div class="text-sm-right pt-2 pt-sm-0 ml-auto">
                                                    <p class="text2 text-right">
                                                        <?= $keluar['created_at']; ?>
                                                    </p>
                                                    <p class="text2 text-right mb-0">
                                                        <?= $keluar['tujuan_surat']; ?>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <?php $count++; ?>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->

</div>
<!-- End of Content Wrapper -->

</div>
<!-- End of Page Wrapper -->

<!-- Scroll to Top Button-->
<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<!-- Logout Modal-->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content modal-log">
            <div class="modal-header">
                <h5 class="modal-title ti-log text-out1" id="exampleModalLabel">Konfirmasi</h5>
            </div>
            <div class="modal-body bo-log text-out">
                Apakah anda yakin untuk keluar?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-log" data-dismiss="modal">Batal</button>
                <a class="btn btn-out btn-log" href="<?= base_url() ?>/logout-user">Keluar</a>
            </div>
        </div>
    </div>
</div>

<div id="baseUrl" data-baseurl="<?= base_url() ?>"></div>

<!-- Bootstrap core JavaScript-->
<script src="<?= base_url() ?>/real/vendor/jquery/jquery.min.js"></script>
<script src="<?= base_url() ?>/real/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- Core plugin JavaScript-->
<script src="<?= base_url() ?>/real/vendor/jquery-easing/jquery.easing.min.js"></script>

<!-- Custom scripts for all pages-->
<script src="<?= base_url() ?>/real/js/sb-admin-2.min.js"></script>
<script src="<?= base_url() ?>/arsipJs/sideTog.js"></script>


<script>
    function toggleClasses() {
        var iaElements = document.querySelectorAll('.DA');
        iaElements.forEach(function(element) {
            element.classList.toggle('active');
        });

        var isElements = document.querySelectorAll('.ADS');
        isElements.forEach(function(element) {
            element.classList.toggle('collapsed');
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        toggleClasses();
    });
</script>

</body>

</html>