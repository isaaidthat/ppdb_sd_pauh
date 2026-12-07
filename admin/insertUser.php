<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pengelolaan Akun — Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { padding-top: 70px; }
    .card-avatar { width:48px; height:48px; border-radius:50%; object-fit:cover; }
    .cursor-pointer { cursor: pointer; }
    .small-muted { font-size: .85rem; color: #6c757d; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">PPDB Admin</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item dropdown me-2">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Pengelolaan Akun</a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="#accountsSection">Lihat Pengelolaan Akun</a></li>
            <li><a class="dropdown-item" href="#">Import CSV</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container" id="accountsSection">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Pengelolaan Akun</h4>
    <div>
      <button class="btn btn-outline-secondary me-2" id="btnRefresh">Refresh</button>
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddAccount"><i class="bi bi-plus-lg"></i> Tambah Akun</button>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-md-6">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <h5 class="card-title">Users</h5>
              <p class="small-muted">Daftar user biasa yang mendaftar.</p>
            </div>
            <div class="text-end">
              <button class="btn btn-sm btn-outline-primary" id="showUsers">Lihat</button>
            </div>
          </div>

          <div class="mt-3">
            <ul class="list-unstyled mb-0">
              <li class="d-flex align-items-center mb-2">
                <img src="https://via.placeholder.com/48" class="card-avatar me-2">
                <div>
                  <div class="fw-bold">Panisa</div>
                  <div class="small-muted">hongpanisa@gmail.com</div>
                </div>
              </li>
              <li class="d-flex align-items-center mb-2">
                <img src="https://via.placeholder.com/48" class="card-avatar me-2">
                <div>
                  <div class="fw-bold">Louisa Willow</div>
                  <div class="small-muted">itslouisawillow@gmail.com</div>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <h5 class="card-title">Admin Sekolah</h5>
              <p class="small-muted">Akun yang punya akses khusus untuk sekolah.</p>
            </div>
            <div class="text-end">
              <button class="btn btn-sm btn-outline-primary" id="showSchools">Lihat</button>
            </div>
          </div>

          <div class="mt-3">
            <ul class="list-unstyled mb-0">
              <li class="d-flex align-items-center mb-2">
                <img src="https://via.placeholder.com/48" class="card-avatar me-2">
                <div>
                  <div class="fw-bold">Admin Sekolah - SDN 01</div>
                  <div class="small-muted">sdn01@sekolah.sch.id</div>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <!-- Tables area -->
    <div class="col-12 mt-3" id="tablesArea">
      <!-- USERS TABLE -->
      <div class="card mb-3" id="usersTableCard">
        <div class="card-header d-flex justify-content-between align-items-center">
          <strong>Daftar Users</strong>
          <div class="small-muted">Menampilkan 2 data contoh</div>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-striped mb-0">
              <thead class="table-light">
                <tr>
                  <th>#</th>
                  <th>Nama</th>
                  <th>Email</th>
                  <th>No HP</th>
                  <th>Tanggal Daftar</th>
                  <th>Role</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>1</td>
                  <td>Panisa</td>
                  <td>hongpanisa@gmail.com</td>
                  <td>085270768224</td>
                  <td>2025-11-22</td>
                  <td><span class="badge bg-secondary">user</span></td>
                  <td>
                    <button class="btn btn-sm btn-outline-primary me-1 btn-view" data-role="user" data-name="Panisa">Cek Profile</button>
                    <button class="btn btn-sm btn-danger">Hapus</button>
                  </td>
                </tr>
                <tr>
                  <td>2</td>
                  <td>Louisa Willow</td>
                  <td>itslouisawillow@gmail.com</td>
                  <td>085270768224</td>
                  <td>2025-11-22</td>
                  <td><span class="badge bg-secondary">user</span></td>
                  <td>
                    <button class="btn btn-sm btn-outline-primary me-1 btn-view" data-role="user" data-name="Louisa Willow">Cek Profile</button>
                    <button class="btn btn-sm btn-danger">Hapus</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- SCHOOLS TABLE -->
      <div class="card mb-3" id="schoolsTableCard" style="display:none;">
        <div class="card-header d-flex justify-content-between align-items-center">
          <strong>Daftar Admin Sekolah</strong>
          <div class="small-muted">Manajemen akun operator sekolah</div>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-striped mb-0">
              <thead class="table-light">
                <tr>
                  <th>#</th>
                  <th>Nama Operator</th>
                  <th>Nama Sekolah</th>
                  <th>Username / Email</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>1</td>
                  <td>Admin Sekolah</td>
                  <td>SDN 01 Pauh</td>
                  <td>sdn01@sekolah.sch.id</td>
                  <td>
                    <button class="btn btn-sm btn-outline-primary me-1 btn-view" data-role="admin sekolah" data-name="Admin Sekolah">Cek Profile</button>
                    <button class="btn btn-sm btn-danger">Hapus</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Modal: Add Account -->
<div class="modal fade" id="modalAddAccount" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <form id="formAddAccount">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Akun</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Pilih Role</label>
            <select class="form-select" id="selectRole" name="role" required>
              <option value="user">User</option>
              <option value="admin">Admin</option>
              <option value="admin sekolah">Admin Sekolah</option>
            </select>
          </div>

          <!-- Fields for USER -->
          <div id="fields-user" class="role-fields">
            <div class="mb-3">
              <label class="form-label">Nama Lengkap</label>
              <input type="text" class="form-control" name="nama_user" id="nama_user">
            </div>
            <div class="mb-3">
              <label class="form-label">Username</label>
              <input type="text" class="form-control" name="username_user" id="username_user">
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" name="email_user" id="email_user">
            </div>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">No HP</label>
                <input type="text" class="form-control" name="nohp_user" id="nohp_user">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Lahir (opsional)</label>
                <input type="date" class="form-control" name="ttl_user" id="ttl_user">
              </div>
            </div>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password_user" id="password_user">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" class="form-control" name="password2_user" id="password2_user">
              </div>
            </div>
          </div>

          <!-- Fields for ADMIN (simple) -->
          <div id="fields-admin" class="role-fields" style="display:none;">
            <div class="mb-3">
              <label class="form-label">Nama</label>
              <input type="text" class="form-control" name="nama_admin" id="nama_admin">
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" name="email_admin" id="email_admin">
            </div>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password_admin" id="password_admin">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" class="form-control" name="password2_admin" id="password2_admin">
              </div>
            </div>
          </div>

          <!-- Fields for ADMIN SEKOLAH -->
          <div id="fields-admin-sekolah" class="role-fields" style="display:none;">
            <div class="mb-3">
              <label class="form-label">Nama Operator</label>
              <input type="text" class="form-control" name="nama_operator" id="nama_operator">
            </div>
            <div class="mb-3">
              <label class="form-label">Nama Sekolah</label>
              <input type="text" class="form-control" name="nama_sekolah" id="nama_sekolah">
            </div>
            <div class="mb-3">
              <label class="form-label">Username / Email Sekolah</label>
              <input type="email" class="form-control" name="email_sekolah" id="email_sekolah">
            </div>
            <div class="mb-3">
              <label class="form-label">Alamat Sekolah</label>
              <textarea class="form-control" name="alamat_sekolah" id="alamat_sekolah" rows="2"></textarea>
            </div>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password_sekolah" id="password_sekolah">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" class="form-control" name="password2_sekolah" id="password2_sekolah">
              </div>
            </div>
          </div>

          <div id="formAlert" class="alert alert-danger d-none"></div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal: Profile Viewer (simple wizard-like tabs) -->
<div class="modal fade" id="modalProfile" tabindex="-1">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="profileTitle">Profile</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <ul class="nav nav-tabs mb-3" id="profileTabs" role="tablist">
          <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabDataDiri">Data Diri</button></li>
          <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabOrangTua">Orang Tua</button></li>
          <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabAlamat">Alamat</button></li>
          <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabBerkas">Berkas</button></li>
        </ul>

        <div class="tab-content">
          <div class="tab-pane fade show active" id="tabDataDiri">
            <dl class="row">
              <dt class="col-sm-3">Nama</dt><dd class="col-sm-9" id="pd_nama">-</dd>
              <dt class="col-sm-3">Email</dt><dd class="col-sm-9" id="pd_email">-</dd>
              <dt class="col-sm-3">No HP</dt><dd class="col-sm-9" id="pd_nohp">-</dd>
            </dl>
          </div>
          <div class="tab-pane fade" id="tabOrangTua">
            <p class="small-muted">Data orang tua akan ditampilkan di sini.</p>
          </div>
          <div class="tab-pane fade" id="tabAlamat">
            <p class="small-muted">Alamat lengkap akan ditampilkan di sini.</p>
          </div>
          <div class="tab-pane fade" id="tabBerkas">
            <div class="mb-2"><strong>Status Berkas:</strong> <span id="pd_status">-</span></div>
            <div><strong>Catatan Admin:</strong>
              <div id="pd_catatan">-</div>
            </div>
          </div>
        </div>

      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Toggle tables view
  document.getElementById('showUsers').addEventListener('click', function(){
    document.getElementById('usersTableCard').style.display = '';
    document.getElementById('schoolsTableCard').style.display = 'none';
  });
  document.getElementById('showSchools').addEventListener('click', function(){
    document.getElementById('usersTableCard').style.display = 'none';
    document.getElementById('schoolsTableCard').style.display = '';
  });

  // Role-based form toggling
  const selectRole = document.getElementById('selectRole');
  function toggleRoleFields(){
    const val = selectRole.value;
    document.querySelectorAll('.role-fields').forEach(el => el.style.display = 'none');
    if(val === 'user') document.getElementById('fields-user').style.display = '';
    if(val === 'admin') document.getElementById('fields-admin').style.display = '';
    if(val === 'admin sekolah') document.getElementById('fields-admin-sekolah').style.display = '';
  }
  selectRole.addEventListener('change', toggleRoleFields);
  toggleRoleFields();

  // Simple form submit handler (frontend)
  document.getElementById('formAddAccount').addEventListener('submit', function(e){
    e.preventDefault();
    const role = selectRole.value;
    const alertBox = document.getElementById('formAlert');
    alertBox.classList.add('d-none');

    // basic validation: password match
    let pw = '' , pw2 = '';
    if(role === 'user') { pw = document.getElementById('password_user').value; pw2 = document.getElementById('password2_user').value; }
    if(role === 'admin') { pw = document.getElementById('password_admin').value; pw2 = document.getElementById('password2_admin').value; }
    if(role === 'admin sekolah') { pw = document.getElementById('password_sekolah').value; pw2 = document.getElementById('password2_sekolah').value; }

    if(pw !== pw2){
      alertBox.textContent = 'Password dan konfirmasi password tidak sama.';
      alertBox.classList.remove('d-none');
      return;
    }

    // Normally here you'd send data to server via fetch/XHR.
    // For demo, we'll show success and close modal.
    alert('Data valid. Kirim ke server (implementasikan endpoint backend).');
    var modalEl = document.getElementById('modalAddAccount');
    var modal = bootstrap.Modal.getInstance(modalEl);
    modal.hide();
    this.reset();
    toggleRoleFields();
  });

  // Demo: view profile fill
  document.querySelectorAll('.btn-view').forEach(btn=>{
    btn.addEventListener('click', function(){
      const name = this.dataset.name || '-';
      const role = this.dataset.role || '-';
      document.getElementById('profileTitle').textContent = name + ' — ' + role;
      document.getElementById('pd_nama').textContent = name;
      document.getElementById('pd_email').textContent = 'email@example.com';
      document.getElementById('pd_nohp').textContent = '000000000000';
      document.getElementById('pd_status').textContent = 'sedang proses verifikasi';
      document.getElementById('pd_catatan').textContent = 'Tidak ada catatan.';
      var modal = new bootstrap.Modal(document.getElementById('modalProfile'));
      modal.show();
    });
  });

  // Refresh placeholder
  document.getElementById('btnRefresh').addEventListener('click', function(){
    alert('Refresh: implementasikan fetch ke server untuk reload data.');
  });
</script>
</body>
</html>