<?php include('templates/header.php'); ?>
<?php include('templates/sidebar.php'); ?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h1 class="text-judul mb-0 mr-2">Data Akun</h1>
                    <h1 class="text-jumlah mb-1 mr-2">Jumlah Akun</h1>
                </div>
                <div class="col-md-6">
                    <a class="btn btn-danger btn-sm btn-icon-split btn-jarak" data-toggle="modal"
                        data-target="#add-modal" style="float: right; background-color: #570000;">
                        <span class="icon" style="color: #fff;">
                            <i class="fas fa-folder-plus"></i>
                        </span>
                        <span class="text">Tambah</span>
                    </a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-sm tabel-akun" id="dataTable" width="100%" cellspacing="0">
                    <thead class="text-center head-masuk">
                        <tr>
                            <th>No</th>
                            <th>User Nama</th>
                            <th>Role</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="body-masuk">
                    </tbody>
                </table>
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
<a class="scroll-to-top rounded" href="<?= base_url() ?>#page-top">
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

<!-- Modal Add Data -->
<div class="modal fade bs-example-modal-lg" id="add-modal" tabindex="-1" role="dialog"
    aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="text-asli modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">Tambah Akun</h4>
            </div>
            <div class="modal-body">
                <form id="addItemForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-gray-800" for="jenis">User Name</label>
                                <input type="text" class="form-control" id="userNameAdd">
                            </div>
                            <div class="form-group">
                                <label class="text-gray-800" for="kategori">Role</label>
                                <input type="text" class="form-control" id="roleAdd">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-gray-800" for="wilayah">Email</label>
                                <input type="text" class="form-control" id="emailAdd">
                            </div>
                            <div class="form-group">
                                <label class="text-gray-800" for="tahun">Password</label>
                                <input type="text" class="form-control" id="passwordAdd">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary text-asli" id="btn-batal-add" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-info text-asli" id="btn-save-tambah">Simpan</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Data -->
<div class="modal fade bs-example-modal-lg" id="bd-example-modal-lg" tabindex="-1" role="dialog"
    aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="text-asli modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">Edit Data Akun</h4>
            </div>
            <div class="modal-body">
                <form id="editItemForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-gray-800" for="jenis">User Name</label>
                                <input type="text" class="form-control" id="userNameEdit">
                            </div>
                            <div class="form-group">
                                <label class="text-gray-800" for="kategori">Role</label>
                                <input type="text" class="form-control" id="roleEdit">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-gray-800" for="wilayah">Email</label>
                                <input type="text" class="form-control" id="emailEdit">
                            </div>
                            <div class="form-group">
                                <label class="text-gray-800" for="tahun">Password</label>
                                <input type="text" class="form-control" id="passwordEdit">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary text-asli" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-info text-asli" id="btn-save-edit">Simpan</button>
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

<!-- Page level plugins -->
<script src="<?= base_url() ?>/real/vendor/datatables/jquery.dataTables.min.js"></script>
<script src="<?= base_url() ?>/real/vendor/datatables/dataTables.bootstrap4.min.js"></script>

<!-- Page level custom scripts -->
<script src="<?= base_url() ?>/real/js/demo/datatables-demo.js"></script>
<script src="<?= base_url() ?>real/vendor/sweet/sweet2.js"></script>

<script src="<?= base_url() ?>/arsipJs/account_setting_view.js"></script>
<script src="<?= base_url() ?>/arsipJs/sideTog.js"></script>

</body>

</html>