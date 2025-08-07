<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    #Landing Page desa
    public function index()
    {
        return view('layout.desa');
    }

    public function visimisi()
    {
        return view('layout.visimisi');
    }
    
    public function berita1()
    {
        return view('layout.DetailBerita1');
    }
    #End Landing Page desa

    #Controller Admin Desa
    #DASHBOARD
    public function indexDesa()
    {
        return view('backend.dashboard');
    }
    #END DASHBOARD

    #BERITA
    public function indexBerita()
    {
        return view('backend.admin.beritaDesa.index');
    }

    public function tambahBerita()
    {
        return view('backend.admin.beritaDesa.tambah');
    }

    public function updateBerita()
    {
        return view('backend.admin.beritaDesa.update');
    }
    #END BERITA

    #Tentang DESA
    public function indexTentang()
    {
        return view('backend.admin.tentangDesa.index');
    }
    public function tambahTentang()
    {
        return view('backend.admin.tentangDesa.tambah');
    }

    public function updateTentang()
    {
        return view('backend.admin.informasiDesa.edit');
    }
    #END Tentang DESA

    #INFORMASI DESA
    public function indexInformasi()
    {
        return view('backend.admin.informasiDesa.index');
    }
    public function tambahInformasi()
    {
        return view('backend.admin.informasiDesa.tambah');
    }
    public function updateInformasi()
    {
        return view('backend.admin.tentangDesa.edit');
    }
    #END INFORMASI DESA
     
    #APARATUR DESA
     public function indexAparatur()
    {
        return view('backend.admin.aparaturDesa.index');
    }
    public function tambahAparatur()
    {
        return view('backend.admin.aparaturDesa.tambah');
    }
    public function updateAparatur()
    {
        return view('backend.admin.aparaturDesa.edit');
    }
    #END APARATUR DESA
    
    #End Controller Admin Desa
}
