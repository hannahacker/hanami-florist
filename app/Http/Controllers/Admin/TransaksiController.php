<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaksi;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::latest()->paginate(10);
        return view('admin.transaksi.index', compact('transaksi'));
    }

     public function show($id)
    {
        $transaksi = Transaksi::with('detailTransaksi')->findOrFail($id);
        return view('admin.transaksi.show', compact('transaksi'));
    }
}