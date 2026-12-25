<?php
require_once APPPATH . 'models/Dasbor_model.php';
class Admin extends Controller
{
    private Dasbor_model $dasborModel;
    public function __construct()
    {
        require_once APPPATH . 'helpers/auth_helper.php';
        $this->dasborModel = new Dasbor_model();
    }
    public function index(): void
    {
        require_admin_login();
        $this->wajibMetode('GET');
        $tz = new DateTimeZone('Asia/Jakarta');
        $today = new DateTimeImmutable('today', $tz);
        $first = $today->modify('first day of this month');
        $start = $_GET['tanggal_mulai'] ?? $first->format('Y-m-d');
        $end = $_GET['tanggal_selesai'] ?? $today->format('Y-m-d');
        $filter = ['tanggal_mulai'=>is_string($start)?trim($start):'', 'tanggal_selesai'=>is_string($end)?trim($end):''];
        $errors=[];
        $dateStart=$this->validasiTanggal($filter['tanggal_mulai']);
        $dateEnd=$this->validasiTanggal($filter['tanggal_selesai']);
        if ($dateStart===null) $errors[]='Tanggal mulai tidak valid. Gunakan format YYYY-MM-DD.';
        if ($dateEnd===null) $errors[]='Tanggal selesai tidak valid. Gunakan format YYYY-MM-DD.';
        if ($dateStart!==null && $dateEnd!==null && $dateStart>$dateEnd) $errors[]='Tanggal mulai tidak boleh melebihi tanggal selesai.';
        $data=['username'=>(string)($_SESSION['admin_username']??''),'filter'=>$filter,'errors'=>$errors,'ringkasan'=>[],'transaksiPerStatus'=>[],'transaksiPerPeriode'=>[],'pembayaranPerPeriode'=>[]];
        if (!$errors) {
            try {
                $a=$dateStart->format('Y-m-d'); $b=$dateEnd->format('Y-m-d');
                $data['ringkasan']=$this->dasborModel->getRingkasan($a,$b);
                $data['transaksiPerStatus']=$this->dasborModel->getTransaksiPerStatus($a,$b);
                $data['transaksiPerPeriode']=$this->dasborModel->getTransaksiPerPeriode($a,$b);
                $data['pembayaranPerPeriode']=$this->dasborModel->getPembayaranPerPeriode($a,$b);
            } catch (Throwable $e) { error_log('Dashboard P14: '.$e->getMessage()); $data['errors'][]='Data dasbor gagal diproses. Periksa koneksi dan struktur basis data.'; }
        }
        $this->view('admin/index',$data);
    }
    private function validasiTanggal(string $value): ?DateTimeImmutable
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/',$value)) return null;
        $date=DateTimeImmutable::createFromFormat('!Y-m-d',$value,new DateTimeZone('Asia/Jakarta'));
        $err=DateTimeImmutable::getLastErrors();
        if ($date===false || ($err!==false && ($err['warning_count']>0 || $err['error_count']>0)) || $date->format('Y-m-d')!==$value) return null;
        return $date;
    }
    private function wajibMetode(string $method): void
    {
        if (($_SERVER['REQUEST_METHOD']??'')!==$method) { http_response_code(405); header('Allow: '.$method); exit('Metode permintaan tidak diizinkan.'); }
    }
}
