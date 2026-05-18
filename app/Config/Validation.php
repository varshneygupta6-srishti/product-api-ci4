<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Validation\StrictRules\CreditCardRules;
use CodeIgniter\Validation\StrictRules\FileRules;
use CodeIgniter\Validation\StrictRules\FormatRules;
use CodeIgniter\Validation\StrictRules\Rules;

class Validation extends BaseConfig
{
    public array $ruleSets = [
        Rules::class,
        FormatRules::class,
        FileRules::class,
        CreditCardRules::class,
    ];

    public array $templates = [
        'list'   => 'CodeIgniter\Validation\Views\list',
        'single' => 'CodeIgniter\Validation\Views\single',
    ];

    // Product validation rules
    public array $product = [
        'name' => 'required|min_length[2]|max_length[255]',
        'price' => 'required|decimal|greater_than[0]',
        'quantity' => 'required|integer|greater_than_equal_to[0]',
        'description' => 'permit_empty|max_length[500]',
    ];

    //  Custom error messages
    public array $product_errors = [
        'name' => [
            'required' => 'Product name is required',
            'min_length' => 'Product name must be at least 2 characters',
            'max_length' => 'Max 255 characters allowed',
        ],
        'price' => [
            'required' => 'Price is required',
            'decimal' => 'Price must be a valid number',
            'greater_than' => 'Price must be greater than 0',
        ],
        'quantity' => [
            'required' => 'Quantity is required',
            'integer' => 'Quantity must be an integer',
            'greater_than_equal_to' => 'Quantity cannot be negative',
        ],
        'description' => [
            'max_length' => 'Description cannot exceed 500 characters',
        ],
    ];
}