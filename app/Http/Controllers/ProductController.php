<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Repositories\ProductRepositoryInterface;
use App\Services\ProductService;
use DB;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private ProductService $productService;
    private ProductRepositoryInterface $productRepository;

    public function __construct(ProductService $productService, ProductRepositoryInterface $productRepository)
    {
        $this->productService = $productService;
        $this->productRepository = $productRepository;
    }

    public function getProduct($id)
    {
        try {
            return ResponseHelper::success(new ProductResource($this->productRepository->findById($id)), 'berhasil mengambil data');
        } catch (\Throwable $thrw) {
            return ResponseHelper::error(null, $thrw->getMessage());
        }
    }

    public function getProducts()
    {
        try {
            return ResponseHelper::success(ProductResource::collection($this->productRepository->getAll()), 'berhasil mengambil semua data');
        } catch (\Throwable $thrw) {
            return ResponseHelper::error(null, $thrw->getMessage());
        }
    }
    public function addProduct(ProductRequest $product)
    {
        DB::beginTransaction();
        try {
            $data = $this->productService->AddProduct($product);

            DB::commit();
            return ResponseHelper::success($data, 'berhasil menambahkan product');
        } catch (\Throwable $thrw) {
            DB::rollBack();
            return ResponseHelper::error(null, $thrw->getMessage());
        }
    }
    public function editProduct($id, ProductRequest $productRequest)
    {
        DB::beginTransaction();
        try {
            $validated = $productRequest->validated();
            $product = $this->productRepository->update($id, $validated);

            DB::commit();
            return ResponseHelper::success(new ProductResource($product), 'berhasil edit product');
        } catch (\Throwable $thrw) {
            DB::rollBack();
            return ResponseHelper::error(null, $thrw);
        }
    }
    public function removeProduct($id)
    {
        try {
            return ResponseHelper::success($this->productRepository->delete($id), 'data berhasil dihapus');
        } catch (\Throwable $thrw) {
            return ResponseHelper::error(null, $thrw->getMessage());
        }

    }

}
