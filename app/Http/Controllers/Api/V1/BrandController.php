<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBrandRequest;
use App\Http\Requests\UpdateBrandRequest;
use App\Http\Resources\BrandResource;
use App\Models\Brand;
use App\Services\BrandService;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function __construct(
        protected BrandService $brandService
    ) {}

    /**
     * Display all brands.
     */
    public function index(Request $request)
    {
        $query = Brand::query();

        // Search by name
        if ($request->filled('search')) {
            $query->where(
                'name',
                'like',
                '%' . $request->input('search') . '%'
            );
        }

        // Filter by active status
        if ($request->has('is_active')) {
            $query->where(
                'is_active',
                $request->boolean('is_active')
            );
        }

        $brands = $query
            ->latest()
            ->paginate(
                min($request->integer('per_page', 15), 100)
            )
            ->withQueryString();

        return BrandResource::collection($brands);
    }

    /**
     * Store a new brand.
     */
    public function store(StoreBrandRequest $request)
    {
        $brand = $this->brandService->create(
            $request->validated()
        );

        return (new BrandResource($brand))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display a specific brand.
     */
    public function show(Brand $brand)
    {
        return new BrandResource($brand);
    }

    /**
     * Update a specific brand.
     */
    public function update(
        UpdateBrandRequest $request,
        Brand $brand
    ) {
        $brand = $this->brandService->update(
            $brand,
            $request->validated()
        );

        return new BrandResource($brand);
    }

    /**
     * Delete a specific brand.
     */
    public function destroy(Brand $brand)
    {
        $this->brandService->delete($brand);

        return response()->json([
            'success' => true,
            'message' => 'Brand deleted successfully.',
        ]);
    }
}
