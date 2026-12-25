<?php
require APPPATH . '/views/templates/header.php'; require APPPATH . '/views/templates/sidebar.php';
$filter=$filter??[]; $laporan=$laporan??[]; $errors=$errors??[];
$totalPembayaranSewa=(float)($total_pembayaran_sewa??0); $totalDenda=(float)($total_denda??0);
$e=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
$fmt=static fn($v)=>'Rp '.number_format((float)$v,0,',','.');
?>
<div class="content-wrapper"><section class="content"><div class="box box-default" style="padding:25px 20px">
<div class="text-center"><h2 style="font-weight:bold;margin-top:5px">LAPORAN SEWA KENDARAAN</h2><p>Rekapitulasi transaksi penyewaan kendaraan</p></div>
<p style="margin:25px 0 15px"><strong>Periode:</strong> <?= $e(date('d-m-Y',strtotime($filter['tanggal_mulai']??''))) ?> s.d. <?= $e(date('d-m-Y',strtotime($filter['tanggal_selesai']??''))) ?></p>
<div class="row">
<div class="col-md-4"><div class="small-box bg-white" style="border:1px solid #aaa;padding:12px;color:#333"><div>Total Pembayaran Sewa (Valid)</div><h3 style="font-size:20px;font-weight:bold"><?= $fmt($totalPembayaranSewa) ?></h3></div></div>
<div class="col-md-4"><div class="small-box bg-white" style="border:1px solid #aaa;padding:12px;color:#333"><div>Total Denda</div><h3 style="font-size:20px;font-weight:bold"><?= $fmt($totalDenda) ?></h3></div></div>
<div class="col-md-4"><div class="small-box bg-white" style="border:1px solid #aaa;padding:12px;color:#333"><div>Jumlah Transaksi</div><h3 style="font-size:20px;font-weight:bold"><?= count($laporan) ?> transaksi</h3></div></div></div>
<?php if($errors): ?><div class="alert alert-danger"><?php foreach($errors as $msg): ?><p><?= $e($msg) ?></p><?php endforeach; ?></div><?php endif; ?>
<div class="table-responsive"><table class="table table-bordered" style="font-size:12px"><thead><tr><th>No.</th><th>Kode Sewa</th><th>Penyewa</th><th>Tanggal Mulai</th><th>Tanggal Selesai</th><th>Waktu Ambil</th><th>Jumlah Kendaraan</th><th>Status</th><th>Pembayaran Valid</th><th>Total Denda</th></tr></thead><tbody>
<?php foreach($laporan as $i=>$r): ?><tr><td><?= $i+1 ?></td><td><?= $e($r['kode_sewa']??'') ?></td><td><?= $e($r['nm_lngkp']??'') ?><br><?= $e($r['user_plg']??'') ?></td><td><?= $e($r['tgl_mulai']??'') ?></td><td><?= $e($r['tgl_selesai']??'') ?></td><td><?= $e($r['wkt_ambil']??'') ?></td><td><?= (int)($r['jumlah_kendaraan']??0) ?></td><td><?= $e($r['status_sewa']??'') ?></td><td class="text-right"><?= $fmt($r['total_pembayaran_valid']??0) ?></td><td class="text-right"><?= $fmt($r['total_denda']??0) ?></td></tr><?php endforeach; ?>
</tbody></table></div>
<div class="text-center" style="margin-top:30px"><button class="btn btn-primary" onclick="window.print()"><i class="fa fa-print"></i> Cetak / Simpan sebagai PDF</button> <a class="btn btn-default" href="<?= $e(site_url('admin/laporan/sewa')) ?>?tanggal_mulai=<?= $e(urlencode($filter['tanggal_mulai']??'')) ?>&tanggal_selesai=<?= $e(urlencode($filter['tanggal_selesai']??'')) ?>"><i class="fa fa-arrow-left"></i> Kembali ke Laporan</a></div>
</div></section></div>
<style>@media print{.main-header,.main-sidebar,.main-footer,.control-sidebar,.content-header,button,a.btn{display:none!important}.content-wrapper{margin-left:0!important;background:#fff!important}.box{border:0!important;box-shadow:none!important}.content{padding:0!important}.small-box{page-break-inside:avoid}table{width:100%!important}}</style>
<?php require APPPATH . '/views/templates/footer.php'; ?>
