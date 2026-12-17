<?php
require APPPATH . '/views/templates/header.php';
$adminlte_url = $adminlte_url ?? base_url('../template/AdminLTE-2.4.18/');
?>
<script src="<?= htmlspecialchars($adminlte_url . 'bower_components/chart.js/Chart.js', ENT_QUOTES, 'UTF-8') ?>"></script>
<?php
require APPPATH . '/views/templates/sidebar.php';
$ringkasan=$ringkasan??[]; $errors=$errors??[]; $filter=$filter??['tanggal_mulai'=>'','tanggal_selesai'=>'']; $transaksiPerStatus=$transaksiPerStatus??[];
$labels=array_map(static fn($r)=>(string)($r['status_sewa']??'-'),$transaksiPerStatus);
$values=array_map(static fn($r)=>(int)($r['jumlah']??0),$transaksiPerStatus);
$e=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
$cards=[
 ['Total Transaksi',(int)($ringkasan['total_transaksi']??0),'fa-file-text-o','bg-aqua'],
 ['Kendaraan Disewa',(int)($ringkasan['total_kendaraan_disewa']??0),'fa-car','bg-green'],
 ['Pembayaran Terverifikasi',(int)($ringkasan['total_pembayaran_valid']??0),'fa-check-circle','bg-yellow'],
 ['Nominal Pembayaran Valid','Rp '.number_format((float)($ringkasan['nominal_pembayaran_valid']??0),0,',','.'),'fa-money','bg-red'],
 ['Transaksi Selesai',(int)($ringkasan['total_transaksi_selesai']??0),'fa-flag-checkered','bg-purple'],
 ['Denda Tercatat',(int)($ringkasan['total_denda']??0),'fa-exclamation-triangle','bg-maroon']
];
$colors=['#00a65a','#f39c12','#dd4b39','#605ca8','#00c0ef','#d81b60','#777777','#3c8dbc'];
?>
<div class="content-wrapper">
<section class="content-header"><h1>Dasbor Analitik <small>Ringkasan operasional penyewaan kendaraan</small></h1><ol class="breadcrumb"><li><a href="<?= $e(site_url('admin')) ?>"><i class="fa fa-dashboard"></i> Admin</a></li><li class="active">Dasbor Analitik</li></ol></section>
<section class="content">
<div class="box box-primary"><div class="box-header with-border"><h3 class="box-title"><i class="fa fa-filter"></i> Filter Periode Dasbor</h3></div>
<form method="get" action="<?= $e(site_url('admin')) ?>"><div class="box-body"><div class="row">
<div class="col-md-4"><div class="form-group"><label for="tanggal_mulai">Tanggal Mulai</label><input class="form-control" type="date" id="tanggal_mulai" name="tanggal_mulai" value="<?= $e($filter['tanggal_mulai']) ?>" required></div></div>
<div class="col-md-4"><div class="form-group"><label for="tanggal_selesai">Tanggal Selesai</label><input class="form-control" type="date" id="tanggal_selesai" name="tanggal_selesai" value="<?= $e($filter['tanggal_selesai']) ?>" required></div></div>
<div class="col-md-4"><div class="form-group"><label>&nbsp;</label><div><button class="btn btn-primary" type="submit"><i class="fa fa-search"></i> Terapkan Filter</button> <a class="btn btn-default" href="<?= $e(site_url('admin')) ?>">Periode Bulan Ini</a></div></div></div>
</div></div></form></div>
<?php if ($errors): ?><div class="alert alert-danger"><strong>Data belum dapat ditampilkan.</strong><ul><?php foreach($errors as $msg): ?><li><?= $e($msg) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="row">
<?php foreach($cards as [$label,$value,$icon,$color]): ?><div class="col-lg-4 col-md-4 col-sm-6 col-xs-12"><div class="small-box <?= $e($color) ?>"><div class="inner"><h3><?= is_numeric($value)?number_format((float)$value,0,',','.'): $e($value) ?></h3><p><?= $e($label) ?></p></div><div class="icon"><i class="fa <?= $e($icon) ?>"></i></div></div></div><?php endforeach; ?>
</div>
<div class="box box-info"><div class="box-header with-border"><h3 class="box-title">Transaksi Berdasarkan Status</h3></div><div class="box-body">
<?php if ($labels): ?><div class="row"><div class="col-md-8" style="height:340px;position:relative"><canvas id="grafikStatus" style="width:100%;height:100%"></canvas></div><div class="col-md-4"><h4>Keterangan Status</h4><?php foreach($labels as $i=>$label): ?><p><span style="display:inline-block;width:12px;height:12px;background:<?= $e($colors[$i%count($colors)]) ?>;margin-right:8px"></span><?= $e($label) ?> <strong class="pull-right"><?= number_format($values[$i],0,',','.') ?></strong></p><?php endforeach; ?></div></div><?php else: ?><div class="alert alert-info">Tidak terdapat transaksi pada periode yang dipilih.</div><?php endif; ?>
</div></div>
</section></div>
<?php if ($labels): ?><script>
(function(){var canvas=document.getElementById('grafikStatus'); if(!canvas)return; var labels=<?= json_encode($labels,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT) ?>; var values=<?= json_encode($values) ?>; var colors=<?= json_encode($colors) ?>; if(typeof Chart==='undefined'){var p=document.createElement('p');p.className='text-warning';p.textContent='Grafik tidak dapat ditampilkan. Pustaka Chart.js lokal tidak ditemukan.';canvas.parentNode.replaceChild(p,canvas);return;} var data=labels.map(function(label,i){return {value:Number(values[i])||0,color:colors[i%colors.length],highlight:colors[i%colors.length],label:label};}); try{new Chart(canvas.getContext('2d')).Doughnut(data,{responsive:true,maintainAspectRatio:false,segmentShowStroke:true,segmentStrokeColor:'#fff',segmentStrokeWidth:2});}catch(e){console.error(e);}})();
</script><?php endif; ?>
<?php require APPPATH . '/views/templates/footer.php'; ?>
