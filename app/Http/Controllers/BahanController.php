<?php

namespace App\Http\Controllers;

use App\Bahan;
use Illuminate\Http\Request;

// Define Module
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\View;

//Define Model
use App\Barang;
use Illuminate\Support\Facades\DB;

class BahanController extends Controller
{
    public function index()
    {
        $table = DB::table('bahans');
        $datatable = Datatables::of($table);
        $datatable->addIndexColumn();
        $datatable->addColumn('actions', function ($value) {
            $template = '
            <a href="javascript:void(0);" data-toggle="tooltip" data-placement="top" title="Ubah Barang" class="btn btn-success btn-circle edit-modal" data-table="tableBahan" data-jenis="bahan" data-id="' . $value->id . '" data-url="' . route('modal') . '"><i class="fa fa-edit"></i></a>
            <a href="javascript:void(0);" data-toggle="tooltip" data-placement="top" title="Hapus Barang" class="btn btn-danger btn-circle delete-modal" data-table="tableBahan" data-jenis="bahan" data-tbl="tableBahan" data-url="' . route('bahan_crud') . '" data-id="' . $value->id . '"><i class="fa fa-trash"></i></a>';
            return $template;
        });
        $datatable->rawColumns(['actions']);
        return $datatable->make(true);
    }

    public function BahanCrud(Request $request)
    {
        if ($request->isMethod('post')) {
            switch ($request->metode) {
                case 'tambah':
                    return Bahan::tambah($request);
                    break;
                case 'edit':
                    return Bahan::rubah($request);
                    break;
            }
        } else if ($request->isMethod('delete')) {
            return Bahan::hapus($request);
        }
    }

    public function getBahan(Request $request)
    {

        $bahan = Bahan::select('id','name')->get();

        $html = '';
        foreach ($bahan as $key => $value) {
            $html .= '
            <option value="'. $value->id .'">'. $value->name .'</option>
        ';
        }
        return response()->json($html);
    }
}
