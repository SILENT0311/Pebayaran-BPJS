<?php

namespace App\Controllers;

use App\Models\TpembayaranModel;
use App\Models\TransaksiModel;

class Pembayaran extends BaseController
{
    protected $Bayar, $Trans;
    public function __construct()
    {
        $this->Bayar = new TpembayaranModel();
        $this->Trans = new TransaksiModel();
    }
    public function index()
    {
        echo view('Layout/header');
        echo view('pembayaran/index');
        echo view('Layout/footer');
    }
    public function isipembayaran()
    {
        $Bayar = $this->Bayar->findAll();
        $data = [
            'title' => 'Data Pembayaran',
            'bayar' => $Bayar
        ];
        echo view('Layout/header', $data);
        echo view('pembayaran/bayar');
        echo view('Layout/footer');
    }
    public function tambahpembayaran()
    {
        session(); //boleh di letakan pada BaseController
        $data = [
            'title' => 'Formulir Tambah Data Pembayaran',
            'validation' => \Config\Services::validation()
        ];
        echo view('Layout/header', $data);
        echo view('pembayaran/tambahpembayaran');
        echo view('Layout/footer');
    }
    public function savepembayaran()
    {
        if (!$this->validate([
            'kode' => [
                'rules' => 'required|is_unique[tpembayaran.kode]',
                'errors' => [
                    'required' => 'Kode Pembayaran Harus diisi',
                    'is_unique' => '{field} Kode Pembayaran Sudah Terdaftar'
                ]
            ],
            'nama' => [
                'rules' => 'required[tpembayaran.nama]',
                'errors' => [
                    'required' => 'Nama Pembayaran Harus diisi',
                ]
            ],
            'nobpjs' => [
                'rules' => 'required[tpembayaran.nobpjs]',
                'errors' => [
                    'required' => 'Nomor BPJS Harus diisi',
                ]
            ],
            'harga' => [
                'rules' => 'required[tpembayaran.harga]',
                'errors' => [
                    'required' => 'Harga Pembayaran Harus diisi'
                ]
            ]
        ])) {
            $validation = \Config\Services::validation();
            return redirect()->to('/Pembayaran/tambahpembayaran')->withInput()->with('validation', $validation);
        }
        $this->Bayar->save([
            'kode' => $this->request->getVar('kode'),
            'nama' => $this->request->getVar('nama'),
            'nobpjs' => $this->request->getVar('nobpjs'),
            'harga' => $this->request->getVar('harga')
        ]);
        session()->setFlashdata('pesan', 'Data Telah Berhasil di Simpan');
        return redirect()->to('/Pembayaran/isipembayaran');
    }
    public function detail($kode)
    {
        $Bayar = $this->Bayar->getBayar($kode);
        $data['title'] = 'Detail Pakaian ' . $kode;
        $data2['bayar'] = $Bayar;
        echo view('Layout/header', $data);
        echo view('pembayaran/detailpembayaran', $data2);
        echo view('Layout/footer');
    }
    public function delete($kode)
    {
        $this->Bayar->delete($kode);
        session()->setFlashdata('hapus', 'Data Telah Berhasil di Hapus');
        return redirect()->to('/Pembayaran/isipembayaran');
    }
    public function edit($kode)
    {
        $Bayar = $this->Bayar->getBayar($kode);
        $data = [
            'title' => 'Edit Data Pembayaran ' . $Bayar['kode'],
            'bayar' => $Bayar,
        ];
        echo view('Layout/header', $data);
        echo view('pembayaran/editpembayaran');
        echo view('Layout/footer');
    }
    public function editpembayaran($kode)
    {
        $this->Bayar->save([
            'kode' => $this->request->getVar('kode'),
            'nama' => $this->request->getVar('nama'),
            'nobpjs' => $this->request->getVar('nobpjs'),
            'harga' => $this->request->getVar('harga')
        ]);
        session()->setFlashdata('pesan', 'Data Telah Berhasil di Perbaiki');
        return redirect()->to('/Pembayaran/isipembayaran');
    }
    public function tlaptrans()
    {
        $Bayar = $this->Bayar->laprelasi()->getResult();
        $data = [
            'title' => 'Tampil Transaksi',
            'bayar' => $Bayar,
        ];
        echo view('Layout/header', $data);
        echo view('pembayaran/transaksi');
        echo view('Layout/footer');
    }
    public function tambahtrans()
    {
        session(); //boleh di letakan pada BaseController
        $data = [
            'title' => 'Formulir Tambah Transaksi Pembayaran',
            'validation' => \Config\Services::validation()
        ];
        echo view('Layout/header', $data);
        echo view('pembayaran/tambahtransaksi');
        echo view('Layout/footer');
    }
    public function savetransaksi()
    {
        if (!$this->validate([
            'nofak' => [
                'rules' => 'required|is_unique[transaksi.nofak]',
                'errors' => [
                    'required' => 'No Faktur Harus diisi',
                    'is_unique' => '{field} No Faktur Sudah Terdaftar'
                ]
            ],
            'kode' => [
                'rules' => 'required[transaksi.kode]',
                'errors' => [
                    'required' => 'Kode Pembayaran Harus diisi',
                ]
            ],
            'bayar' => [
                'rules' => 'required[transaksi.bayar]',
                'errors' => [
                    'required' => 'Jumlah Bayar Harus diisi',
                ]
            ]
        ])) {
            $validation = \Config\Services::validation();
            return redirect()->to('/Pembayaran/tambahtrans')->withInput()->with('validation', $validation);
        }
        $this->Trans->save([
            'nofak' => $this->request->getVar('nofak'),
            'kode' => $this->request->getVar('kode'),
            'bayar' => $this->request->getVar('bayar')
        ]);
        session()->setFlashdata('pesan', 'Data Telah Berhasil di Simpan');
        return redirect()->to('/Pembayaran/tlaptrans');
    }
    public function detailtrans($nofak)
    {
        $Trans = $this->Trans->gettrans($nofak);
        $data['title'] = 'Detail Transaksi Pembayaran ' . $nofak;
        $data2['trans'] = $Trans;
        echo view('Layout/header', $data);
        echo view('pembayaran/detailtransaksi', $data2);
        echo view('Layout/footer');
    }
    public function deletetrans($nofak)
    {
        $this->Trans->delete($nofak);
        session()->setFlashdata('hapus', 'Data Telah Berhasil di Hapus');
        return redirect()->to('/Pembayaran/tlaptrans');
    }
    public function edittransaksi($nofak)
    {
        $Trans = $this->Trans->gettrans($nofak);
        $data = [
            'title' => 'Edit Data Pembayaran ' . $Trans['nofak'],
            'trans' => $Trans,
        ];
        echo view('Layout/header', $data);
        echo view('Pembayaran/editdatatransaksi');
        echo view('Layout/footer');
    }
    public function editdatatransaksi($nofak)
    {
        $this->Trans->save([
            'nofak' => $this->request->getVar('nofak'),
            'kode' => $this->request->getVar('kode'),
            'bayar' => $this->request->getVar('bayar')
        ]);
        session()->setFlashdata('pesan', 'Data Telah Berhasil di Perbaiki');
        return redirect()->to('/Pembayaran/tlaptrans');
    }
}
