<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="header-gradient">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-sm-6">
                <h3 class="mb-0 fw-bold header-title">Input Modal Usaha</h3>
                <p class="text-white-custom mb-0 opacity-75">Catat penyetoran modal awal atau tambahan modal</p>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid content-floating">
    <div class="row">
        <div class="col-md-5">
            <div class="card shadow-lg">
                <div class="card-header bg-white fw-bold">
                    <i class="fas fa-plus-circle me-1 text-primary"></i> Form Setor Modal
                </div>
                <div class="card-body">
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                    <?php endif; ?>
                    
                    <form action="<?= base_url('modal/save') ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <div class="mb-3">
                            <label class="form-label">Tanggal Setor</label>
                            <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-success">Jumlah Uang (Rp)</label>
                            <input type="text" name="jumlah" class="form-control form-control-lg fw-bold text-end" id="inputRupiah" required placeholder="0">
                            <small class="text-muted">Nominal uang yang disetorkan.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Masuk ke Akun (Debit)</label>
                            <select name="kode_akun_kas" class="form-select" required>
                                <option value="">-- Pilih Akun Kas/Bank --</option>
                                <?php foreach($akun_kas as $kas): ?>
                                    <option value="<?= $kas['kode_akun'] ?>"><?= $kas['kode_akun'] ?> - <?= $kas['nama_akun'] ?></option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">Contoh: Kas Utama, Bank BCA, dll.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Sumber Modal (Kredit)</label>
                            <select name="kode_akun_modal" class="form-select" required>
                                <option value="">-- Pilih Akun Modal --</option>
                                <?php foreach($akun_modal as $mdl): ?>
                                    <option value="<?= $mdl['kode_akun'] ?>"><?= $mdl['kode_akun'] ?> - <?= $mdl['nama_akun'] ?></option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">Contoh: Modal Pemilik, Modal Disetor.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="2">Setor Modal Tambahan</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100"><i class="fas fa-save me-2"></i> Simpan Transaksi</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card shadow-lg">
                <div class="card-header bg-white fw-bold">
                    <i class="fas fa-history me-1 text-secondary"></i> Riwayat Penyetoran Modal
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="bg-light text-center">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>ID Transaksi</th>
                                    <th>Keterangan</th>
                                    <th>Jumlah (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($riwayat)): ?>
                                    <?php foreach($riwayat as $r): ?>
                                    <tr>
                                        <td class="text-center"><?= date('d/m/Y', strtotime($r['tanggal'])) ?></td>
                                        <td class="text-center small"><?= $r['id_transaksi'] ?></td>
                                        <td><?= $r['keterangan'] ?> <br> <small class="text-muted">(<?= $r['nama_akun'] ?>)</small></td>
                                        <td class="text-end fw-bold text-success">
                                            + Rp <?= number_format($r['kredit'], 0, ',', '.') ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Belum ada data modal disetor.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Format Rupiah saat mengetik
    const inputRupiah = document.getElementById('inputRupiah');
    inputRupiah.addEventListener('keyup', function(e){
        inputRupiah.value = formatRupiah(this.value, 'Rp. ');
    });

    function formatRupiah(angka, prefix){
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
        split   = number_string.split(','),
        sisa    = split[0].length % 3,
        rupiah  = split[0].substr(0, sisa),
        ribuan  = split[0].substr(sisa).match(/\d{3}/gi);
        
        if(ribuan){
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }
        
        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return prefix == undefined ? rupiah : (rupiah ? 'Rp ' + rupiah : '');
    }
</script>

<?= $this->endSection() ?>