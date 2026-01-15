<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Resep extends Model
{
    protected $table = 'reseps';

    public static function tambah($request)
    {
        DB::beginTransaction();
        try {
            $db = new Resep();
            $db->name = $request->name;
            $db->save();
            foreach ($request->id_bahan as $key => $item) {
                    $db2 = new ResepBahan();
                    $db2->id_resep         = $db->id;
                    $db2->id_bahan       = $item;
                    $db2->qty  = $request->qty[$key];
                    $db2->unit   = $request->unit[$key];
                    $db2->save();
                }
            
            DB::commit();

            $responseData = 'Data berhasil disimpan';
            return response()->json(['message' => $responseData, 'data' => $db], 201); // Return saved data
        } catch (\Exception $ex) {
            DB::rollback();
            $responseData = $ex->getMessage();
            return response()->json(['message' => 'failed', 'data' => $responseData], 400);
        }
    }

    public static function rubah($request)
    {
        DB::beginTransaction();
        try {
            $db = Resep::find($request->id);
            $db->name =  $request->name;
            $db->save();
            DB::commit();
            $responseData = 'Data berhasil diubah';
            return response()->json(['message' => $responseData, 'data' => $responseData], 201);
        } catch (\Exception $ex) {
            DB::rollback();
            $responseData = $ex->getMessage();
            return response()->json(['message' => 'failed', 'data' => $responseData], 400);
        }
    }


    public static function hapus($request)
    {
        DB::beginTransaction();
        try {
            $db = Resep::find($request->id);
            $db->delete();
            DB::commit();
            $responseData = 'Data berhasil dihapus';
            return response()->json(['message' => $responseData, 'data' => $responseData], 201);
        } catch (\Exception $ex) {
            DB::rollback();
            $responseData = $ex->getMessage();
            return response()->json(['message' => 'failed', 'data' => $responseData], 400);
        }
    }
}
