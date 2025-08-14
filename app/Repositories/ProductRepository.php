<?php

namespace App\Repositories;

use App\Models\Product;

class ProductRepository implements ProductRepositoryInterface
{
    public function getAll()
    {
        return Product::all();
    }

    public function findById($id)
    {
        return Product::find($id);
    }
    public function create($data)
    {
        return Product::create($data);
    }
    public function update($id, $data)
    {
        $product = Product::find($id);
        $product->update($data);
        return $product;
    }
    public function delete($id)
    {
        return Product::destroy($id);
    }

}
