<?php
require_once APPPATH . 'models/Dasbor_model.php';
class Laporan_controller extends Controller
{
    private Dasbor_model $model;
    public function __construct()
    {
        require_once APPPATH . 'helpers/auth_helper.php';
        $this->model=new Dasbor_model();
    }
    public function sewa(): void
    {
        require_admin_login();
        if (($_SERVER['REQUEST_METHOD']??'')!=='GET') { http_response_code(405); header('Allow: GET'); exit('Metode permintaan tidak diizinkan.'); }
        $tz=new DateTimeZone('Asia/Jakarta'); $today=new DateTimeImmutable('today',$tz); $first=$today->modify('first day of this month');
        $start=$_GET['tanggal_mulai']??$first->format('Y-m-d'); $end=$_GET['tanggal_selesai']??$today->format('Y-m-d');
        $filter=['tanggal_mulai'=>is_string($start)?trim($start):'','tanggal_selesai'=>is_string($end)?trim($end):''];
        $ds=$this->validasiTanggal($filter['tanggal_mulai']); $de=$this->validasiTanggal($filter['tanggal_selesai']); $errors=[];
        if ($ds===null) $errors[]='Tanggal mulai tidak valid. Gunakan format YYYY-MM-DD.';
        if ($de===null) $errors[]='Tanggal selesai tidak valid. Gunakan format YYYY-MM-DD.';
        if ($ds!==null && $de!==null && $ds>$de) $errors[]='Tanggal mulai tidak boleh melebihi tanggal selesai.';
        $laporan=[];
        if (!$errors) { try { $laporan=$this->model->getLaporanTransaksi($ds->format('Y-m-d'),$de->format('Y-m-d')); } catch (Throwable $e) { error_log('Laporan sewa P14: '.$e->getMessage()); $errors[]='Laporan sewa gagal diproses. Periksa koneksi dan struktur basis data.'; } }
        $totalBayar=0.0; $totalDenda=0.0;
        if (!$errors) foreach ($laporan as $row) { $totalBayar+=(float)($row['total_pembayaran_valid']??0); $totalDenda+=(float)($row['total_denda']??0); }
        $this->view('admin/laporan_sewa',['username'=>(string)($_SESSION['admin_username']??''),'filter'=>$filter,'errors'=>$errors,'laporan'=>$laporan,'total_pembayaran_sewa'=>$totalBayar,'total_denda'=>$totalDenda]);
    }

    public function cetak(): void
    {
        require_admin_login();
        $start=$_GET['tanggal_mulai']??date('Y-m-01');
        $end=$_GET['tanggal_selesai']??date('Y-m-d');
        $filter=['tanggal_mulai'=>is_string($start)?trim($start):'','tanggal_selesai'=>is_string($end)?trim($end):''];
        $ds=$this->validasiTanggal($filter['tanggal_mulai']); $de=$this->validasiTanggal($filter['tanggal_selesai']); $errors=[];
        if ($ds===null) $errors[]='Tanggal mulai tidak valid.';
        if ($de===null) $errors[]='Tanggal selesai tidak valid.';
        if ($ds!==null && $de!==null && $ds>$de) $errors[]='Tanggal mulai tidak boleh melebihi tanggal selesai.';
        $laporan=[];
        if (!$errors) { try { $laporan=$this->model->getLaporanTransaksi($ds->format('Y-m-d'),$de->format('Y-m-d')); } catch (Throwable $e) { error_log('Cetak laporan sewa: '.$e->getMessage()); $errors[]='Laporan sewa gagal diproses. Periksa koneksi dan struktur basis data.'; } }
        $totalBayar=0.0; $totalDenda=0.0;
        if (!$errors) foreach ($laporan as $row) { $totalBayar+=(float)($row['total_pembayaran_valid']??0); $totalDenda+=(float)($row['total_denda']??0); }
        $this->view('admin/laporan_sewa_cetak',['username'=>(string)($_SESSION['admin_username']??''),'filter'=>$filter,'errors'=>$errors,'laporan'=>$laporan,'total_pembayaran_sewa'=>$totalBayar,'total_denda'=>$totalDenda]);
    }
    private function validasiTanggal(string $value): ?DateTimeImmutable
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/',$value)) return null;
        $date=DateTimeImmutable::createFromFormat('!Y-m-d',$value,new DateTimeZone('Asia/Jakarta')); $err=DateTimeImmutable::getLastErrors();
        if ($date===false || ($err!==false && ($err['warning_count']>0 || $err['error_count']>0)) || $date->format('Y-m-d')!==$value) return null;
        return $date;
    }
}
