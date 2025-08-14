<?php

namespace App\Services;

use App\Helpers\ResponseHelper;
use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Repositories\ProductRepositoryInterface;

class ProductService
{
    private ProductRepositoryInterface $productRepository;

    public function __construct(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function AddProduct(ProductRequest $request)
    {
        $validated = $request->validated();
        $product = $this->productRepository->create($validated);

        return (object) [
            'product' => new ProductResource($product),
        ];
    }

    public function RemoveProduct()
    {

    }
}
