<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Services\ProductService;
use App\Libraries\ApiResponse;
/**
 * ProductController
 *
 * REST API Controller for managing products.
 *
 * Features:
 * - Create product
 * - Get all products
 * - Get product by ID
 * - Update product (partial update)
 * - Delete product
 *
 * Security:
 * - Protected using API Key authentication (X-API-KEY header)
 * - Input validation enabled
 * - Payload size protection
 *
 * Storage:
 * - Uses JSON file via ProductService (no database)
 *
 * Routes:
 * - GET    /api/v1/products
 * - GET    /api/v1/products/{id}
 * - POST   /api/v1/products
 * - PUT    /api/v1/products/{id}
 * - DELETE /api/v1/products/{id}
 */
class ProductController extends ResourceController
{
    protected $format = 'json';
    private $service;

    public function __construct()
    {
        $this->service = new ProductService();
    }

    // GET /products
    public function index()
    {
        return ApiResponse::success(
            $this->service->getAll(),
            'Products fetched successfully',
            200
        );
    }

    // GET /products/{id}
    public function show($id = null)
    {
        if (!$id) {
            return ApiResponse::error('ID is required', 400);
        }

        $product = $this->service->getById($id);

        if (!$product) {
            return ApiResponse::error('Product not found', 404);
        }

        return ApiResponse::success(
            $product,
            'Product fetched successfully',
            200,
            $product['id']
        );
    }

    // POST /products (CREATE)
    public function create()
    {
        if (strlen($this->request->getBody()) > 100000) {
            return ApiResponse::error('Payload too large', 413);
        }

        $data = $this->request->getJSON(true);

        if (!$data) {
            return ApiResponse::error('Invalid JSON body', 400);
        }

        $rules = [
            'name' => 'required|max_length[255]',
            'price' => 'required|decimal|greater_than[0]',
            'quantity' => 'required|integer|greater_than_equal_to[0]',
            'description' => 'permit_empty|max_length[500]',
        ];

        $validation = \Config\Services::validation();
        $validation->setRules($rules);

        if (!$validation->run($data)) {
            return ApiResponse::error('Validation failed', 422, $validation->getErrors());
        }

        $data = $this->sanitize($data);

        $product = $this->service->create($data);

        return ApiResponse::success(
            $product,
            'Product created successfully',
            201,
            $product['id']
        );
    }

    // PUT /products/{id}
    public function update($id = null)
    {
        if (!$id) {
            return ApiResponse::error('ID is required', 400);
        }

        $data = $this->request->getJSON(true);

        if (!$data) {
            return ApiResponse::error('Invalid JSON body', 400);
        }

        $rules = [
            'name' => 'if_exist|max_length[255]',
            'price' => 'if_exist|decimal|greater_than[0]',
            'quantity' => 'if_exist|integer|greater_than_equal_to[0]',
            'description' => 'if_exist|max_length[500]',
        ];

        $validation = \Config\Services::validation();
        $validation->setRules($rules);

        if (!$validation->run($data)) {
            return ApiResponse::error('Validation failed', 422, $validation->getErrors());
        }

        $data = $this->sanitize($data);

        $product = $this->service->update($id, $data);

        if (!$product) {
            return ApiResponse::error('Product not found', 404);
        }

        return ApiResponse::success(
            $product,
            'Product updated successfully',
            200,
            $product['id']
        );
    }

    // DELETE /products/{id}
    public function delete($id = null)
    {
        if (!$id) {
            return ApiResponse::error('ID is required', 400);
        }

        $deleted = $this->service->delete($id);

        if (!$deleted) {
            return ApiResponse::error('Product not found', 404);
        }

        return ApiResponse::success(
            null,
            'Product deleted successfully',
            200,
            $id
        );
    }

    // Sanitization
    private function sanitize(array $data): array
    {
        return [
            'name' => isset($data['name']) ? esc(trim($data['name'])) : null,
            'description' => isset($data['description']) ? esc(trim($data['description'])) : '',
            'price' => isset($data['price']) ? (float) $data['price'] : null,
            'quantity' => isset($data['quantity']) ? (int) $data['quantity'] : null,
        ];
    }
}