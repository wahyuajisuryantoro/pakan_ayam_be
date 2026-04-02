<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Obat;
use App\Models\Pakan;
use App\Models\Vaksin;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class MasterDataController extends Controller
{
    public function getPakan(): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user || !$user->is_admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access'
                ], 403);
            }

            $pakan = Pakan::all();

            return response()->json([
                'success' => true,
                'message' => 'Data pakan berhasil diambil',
                'data' => $pakan
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get pakan data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getObat(): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user || !$user->is_admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access'
                ], 403);
            }

            $obat = Obat::all();

            return response()->json([
                'success' => true,
                'message' => 'Data obat berhasil diambil',
                'data' => $obat
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get obat data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getVaksin(): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user || !$user->is_admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access'
                ], 403);
            }

            $vaksin = Vaksin::all();

            return response()->json([
                'success' => true,
                'message' => 'Data vaksin berhasil diambil',
                'data' => $vaksin
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get vaksin data',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function storePakan(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user || !$user->is_admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access'
                ], 403);
            }

            $validator = Validator::make($request->all(), [
                'jenis_pakan' => 'required|string|max:255',
                'nama_pakan' => 'required|string|max:255',
                'satuan' => 'required|string|max:50',
                'deskripsi_pakan' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $pakan = Pakan::create([
                'jenis_pakan' => $request->jenis_pakan,
                'nama_pakan' => $request->nama_pakan,
                'stok' => 0,
                'satuan' => $request->satuan,
                'deskripsi_pakan' => $request->deskripsi_pakan ?? '',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Data pakan berhasil disimpan',
                'data' => $pakan
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to store pakan data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function storeObat(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user || !$user->is_admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access'
                ], 403);
            }

            $validator = Validator::make($request->all(), [
                'jenis_obat' => 'required|string|max:255',
                'nama_obat' => 'required|string|max:255',
                'satuan' => 'required|string|max:50',
                'deskripsi_obat' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $obat = Obat::create([
                'jenis_obat' => $request->jenis_obat,
                'nama_obat' => $request->nama_obat,
                'stok' => 0,
                'satuan' => $request->satuan,
                'deskripsi_obat' => $request->deskripsi_obat ?? '',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Data obat berhasil disimpan',
                'data' => $obat
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to store obat data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function storeVaksin(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user || !$user->is_admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access'
                ], 403);
            }

            $validator = Validator::make($request->all(), [
                'jenis_vaksin' => 'required|string|max:255',
                'nama_vaksin' => 'required|string|max:255',
                'satuan' => 'required|string|max:50',
                'deskripsi_vaksin' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $vaksin = Vaksin::create([
                'jenis_vaksin' => $request->jenis_vaksin,
                'nama_vaksin' => $request->nama_vaksin,
                'stok' => 0,
                'satuan' => $request->satuan,
                'deskripsi_vaksin' => $request->deskripsi_vaksin ?? '',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Data vaksin berhasil disimpan',
                'data' => $vaksin
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to store vaksin data',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
