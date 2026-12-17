<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService $productService
    ) {}

    public function index(Request $request)
    {
        $query = Product::query()
            ->with(['category', 'brand', 'variants', 'images']);

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->integer('brand_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }

        $allowedSorts = ['name', 'created_at', 'id'];

        $sortBy = $request->input('sort_by', 'created_at');

        if (!in_array($sortBy, $allowedSorts, true)) {
            $sortBy = 'created_at';
        }

        $direction = $request->input('direction', 'desc');

        if (!in_array($direction, ['asc', 'desc'], true)) {
            $direction = 'desc';
        }

        $products = $query
            ->orderBy($sortBy, $direction)
            ->paginate(min($request->integer('per_page', 15), 100))
            ->withQueryString();

        return ProductResource::collection($products);
    }

    public function store(StoreProductRequest $request)
    {
        $product = $this->productService->create(
            $request->validated()
        );

        return (new ProductResource($product))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Product $product)
    {
        $product->load([
            'category',
            'brand',
            'variants.attributeValues.attribute',
            'images',
        ]);

        return new ProductResource($product);
    }

    public function update(
        UpdateProductRequest $request,
        Product $product
    ) {
        $product = $this->productService->update(
            $product,
            $request->validated()
        );

        return new ProductResource($product);
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully.',
        ]);
    }


    public function publicIndex(Request $request)
    {
        $products = Product::query()
            ->where('status', 'published')
            ->with([
                'category',
                'brand',
                'images',
                'variants' => fn($query) =>
                $query->where('is_active', true),
            ])
            ->paginate(15);

        return ProductResource::collection($products);
    }

    public function publicShow(Product $product)
    {
        abort_unless(
            $product->status === 'published',
            404
        );

        $product->load([
            'category',
            'brand',
            'images',
            'variants' => fn($query) =>
            $query->where('is_active', true)
                ->with('attributeValues.attribute'),
        ]);

        return new ProductResource($product);
    }
}
