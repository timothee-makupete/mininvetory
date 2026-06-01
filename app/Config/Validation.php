<?php

declare(strict_types=1);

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

    public array $register = [
        'name' => [
            'label' => 'Name',
            'rules' => 'required|min_length[2]|max_length[100]',
        ],
        'email' => [
            'label' => 'Email',
            'rules' => 'required|valid_email|max_length[255]|is_unique[users.email]',
        ],
        'password' => [
            'label' => 'Password',
            'rules' => 'required|min_length[8]|max_length[72]',
        ],
        'company_id' => [
            'label' => 'Company',
            'rules' => 'required|integer|is_not_unique[companies.id]',
        ],
    ];

    public array $login = [
        'email' => [
            'label' => 'Email',
            'rules' => 'required|valid_email',
        ],
        'password' => [
            'label' => 'Password',
            'rules' => 'required',
        ],
    ];

    public array $company = [
        'company_name' => [
            'label' => 'Company Name',
            'rules' => 'required|min_length[2]|max_length[150]',
        ],
    ];

    public array $inventory = [
        'item_name' => [
            'label' => 'Item Name',
            'rules' => 'required|min_length[1]|max_length[200]',
        ],
        'quantity' => [
            'label' => 'Quantity',
            'rules' => 'required|integer|greater_than_equal_to[0]',
        ],
    ];
}
