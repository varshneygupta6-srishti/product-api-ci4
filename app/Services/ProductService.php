<?php

namespace App\Services;

/**
 * ProductService
 *
 * Handles all product data operations.
 * Uses JSON file as storage instead of database.
 *
 * Responsibilities:
 * - Read products
 * - Write products
 * - Create product
 * - Update product
 * - Delete product
 */
class ProductService
{
    private string $file;

    public function __construct()
    {
        $this->file = env('PRODUCT_FILE', WRITEPATH . 'products.json');

        if (!file_exists($this->file)) {
            file_put_contents($this->file, json_encode([]), LOCK_EX);
        }
    }

    /**
     * Read all products safely
     */
    private function read(): array
    {
        $data = file_get_contents($this->file);

        return json_decode($data, true) ?? [];
    }

    /**
     * Write safely with file locking
     */
    private function write(array $data): void
    {
        file_put_contents(
            $this->file,
            json_encode($data, JSON_PRETTY_PRINT),
            LOCK_EX
        );
    }

    /**
     * Get all products
     */
    public function getAll(): array
    {
        return $this->read();
    }

    /**
     * Get product by ID
     */
    public function getById(string $id): ?array
    {
        foreach ($this->read() as $product) {
            if ($product['id'] === $id) {
                return $product;
            }
        }

        return null;
    }

    /**
     * Create product
     */
    public function create(array $data): array
    {
        $products = $this->read();

        $product = [
            'id' => bin2hex(random_bytes(8)),
            'name' => $data['name'],
            'description' => $data['description'] ?? '',
            'price' => (float) $data['price'],
            'quantity' => (int) $data['quantity'],
            'created_at' => date('c'),
            'updated_at' => date('c'),
        ];

        $products[] = $product;

        $this->write($products);

        return $product;
    }

    /**
     * Update product (partial update supported)
     */
    public function update(string $id, array $data): ?array
    {
        $products = $this->read();

        foreach ($products as $index => $product) {

            if ($product['id'] === $id) {

                if (isset($data['name'])) {
                    $product['name'] = $data['name'];
                }

                if (isset($data['description'])) {
                    $product['description'] = $data['description'];
                }

                if (isset($data['price'])) {
                    $product['price'] = (float) $data['price'];
                }

                if (isset($data['quantity'])) {
                    $product['quantity'] = (int) $data['quantity'];
                }

                $product['updated_at'] = date('c');

                $products[$index] = $product;

                $this->write($products);

                return $product;
            }
        }

        return null;
    }

    /**
     * Delete product
     */
    public function delete(string $id): bool
    {
        $products = $this->read();

        foreach ($products as $index => $product) {

            if ($product['id'] === $id) {

                unset($products[$index]);

                $this->write(array_values($products));

                return true;
            }
        }

        return false;
    }
}