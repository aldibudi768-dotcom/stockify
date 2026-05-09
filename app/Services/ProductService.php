<?php

namespace App\Services;

use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductService
{
    protected $productRepo;

    public function __construct(ProductRepositoryInterface $productRepo)
    {
        $this->productRepo = $productRepo;
    }

    public function getAllProducts()
    {
        return $this->productRepo->getAll();
    }

    public function getProductById($id)
    {
        return $this->productRepo->findById($id);
    }

    public function createProduct(array $data)
    {
        DB::beginTransaction();
        try {
            // Generate SKU otomatis
            $data['sku'] = $this->generateSku($data['name']);
            
            $product = $this->productRepo->create($data);
            
            DB::commit();
            return $product;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateProduct($id, array $data)
    {
        DB::beginTransaction();
        try {
            $product = $this->productRepo->update($id, $data);
            DB::commit();
            return $product;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function deleteProduct($id)
    {
        DB::beginTransaction();
        try {
            $this->productRepo->delete($id);
            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getLowStockProducts()
    {
        return $this->productRepo->getLowStock();
    }

    private function generateSku($name)
    {
        $prefix = strtoupper(substr($name, 0, 3));
        $random = Str::upper(Str::random(5));
        return $prefix . '-' . $random;
    }
}