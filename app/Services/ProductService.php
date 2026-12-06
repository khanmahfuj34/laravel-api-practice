<?php
namespace App\Services;
use App\Models\Product;

class ProductService
{
    /**
     * Get all products with pagination.
     */
    public function getAllProducts(int $perPage = 15)
    {
        return Product::query()
        ->latest()
        ->paginate($perPage);
    }
    /**
     * Get single products.
     */
    public function getProductById(int $id): ?Product
    {
        return Product::find($id);
    }
    //create new product
    public function createProduct(array $data): Product{
        return Product::create($data);
    }

    //Update an existing product

    public function updateProduct(int $id, array $data): ?Product
    {
        $product = Product::find($id);
        if (!$product) {
            return null;
        }

        $product->update($data);
        return $product->fresh();
    }

    //delete a product
    public function deleteProduct(int $id): bool
    {
        $product = Product::find($id);
        if(!$product){
            return false;
        }
        return (bool) $product->delete();
    }
}
