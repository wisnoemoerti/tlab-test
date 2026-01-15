<?php

namespace App\Http\Controllers;

use App\Bahan;
use Illuminate\Http\Request;

// Define Module
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\View;

//Define Model
use App\Barang;
use App\Resep;
use Illuminate\Support\Facades\DB;

class ResepController extends Controller
{
    public function index()
    {
        $table = DB::table('reseps');
        $datatable = Datatables::of($table);
        $datatable->addIndexColumn();
        $datatable->addColumn('bahan', function ($value) {
            $bahan = DB::table('resep_bahans')->where('id_resep', $value->id)->get();
            $template = '
            <a href="javascript:void(0);" data-toggle="tooltip" data-placement="top" title="Ubah Resep" class="btn btn-success btn-circle edit-modal" data-table="tableResep" data-jenis="resep" data-id="' . $value->id . '" data-url="' . route('modal') . '"><i class="fa fa-edit"></i></a>
            <a href="javascript:void(0);" data-toggle="tooltip" data-placement="top" title="Hapus Resep" class="btn btn-danger btn-circle delete-modal" data-table="tableResep" data-jenis="resep" data-tbl="tableResep" data-url="' . route('resep_crud') . '" data-id="' . $value->id . '"><i class="fa fa-trash"></i></a>';
            return $bahan;
        });
        $datatable->addColumn('actions', function ($value) {
            $template = '
            <a href="javascript:void(0);" data-toggle="tooltip" data-placement="top" title="Ubah Resep" class="btn btn-success btn-circle edit-modal" data-table="tableResep" data-jenis="resep" data-id="' . $value->id . '" data-url="' . route('modal') . '"><i class="fa fa-edit"></i></a>
            <a href="javascript:void(0);" data-toggle="tooltip" data-placement="top" title="Hapus Resep" class="btn btn-danger btn-circle delete-modal" data-table="tableResep" data-jenis="resep" data-tbl="tableResep" data-url="' . route('resep_crud') . '" data-id="' . $value->id . '"><i class="fa fa-trash"></i></a>';
            return $template;
        });
        $datatable->rawColumns(['actions']);
        return $datatable->make(true);
    }

    public function ResepCrud(Request $request)
    {
        if ($request->isMethod('post')) {
            switch ($request->metode) {
                case 'tambah':
                    return Resep::tambah($request);
                    break;
                case 'edit':
                    return Resep::rubah($request);
                    break;
            }
        } else if ($request->isMethod('delete')) {
            return Bahan::hapus($request);
        }
    }

}
