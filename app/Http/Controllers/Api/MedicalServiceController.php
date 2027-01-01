<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMedicalServiceRequest;
use App\Http\Requests\UpdateMedicalServiceRequest;
use App\Http\Resources\MedicalServiceResource;
use App\Models\MedicalService;
use Illuminate\Http\Request;

class MedicalServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $services = MedicalService::all();
        return successResponse(
            MedicalServiceResource::collection($services),
            'Medical services retrieved successfully'
        ); 
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMedicalServiceRequest $request)
    {
        $service = MedicalService::create($request->validated());
        return successResponse(
            new MedicalServiceResource($service),
            'Medical service created successfully',
            201
        );
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(MedicalService $medicalService)

    {
      return successResponse(

            new MedicalServiceResource($medicalService),
            'Medical service retrieved successfully'
        );  
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMedicalServiceRequest $request, MedicalService $medicalService)
    {
        $medicalService->update($request->validated());
        return successResponse(
            new MedicalServiceResource($medicalService),
            'Medical service updated successfully'
        );
    }

    /**
     * Remove the specified resource from storage.
     */
        // 1. الحذف المؤقت (Soft Delete)
    public function destroy(MedicalService $medicalService)
    {
        $medicalService->delete();
        return successResponse(null, 'Medical service moved to trash successfully');
    }

    // 2. عرض سلة المهملات (Trashed)
    public function trashed()
    {
        $trashedServices = MedicalService::onlyTrashed()->get();
        return successResponse(
            MedicalServiceResource::collection($trashedServices),
            'Trashed medical services retrieved successfully'
        );
    }

    // 3. استرجاع خدمة محذوفة (Restore)
    public function restore($id)
    {
        $service = MedicalService::onlyTrashed()->find($id);

        if (!$service) {
            return errorResponse('Trashed medical service not found', 404);
        }

        $service->restore();
        return successResponse(
            new MedicalServiceResource($service),
            'Medical service restored successfully'
        );
    }

    // 4. الحذف النهائي من قاعدة البيانات (Force Delete)
    public function forceDelete($id)
    {
        $service = MedicalService::withTrashed()->find($id);

        if (!$service) {
            return errorResponse('Medical service not found', 404);
        }

        $service->forceDelete();
        return successResponse(null, 'Medical service permanently deleted');
    }
        //
    }
        //
