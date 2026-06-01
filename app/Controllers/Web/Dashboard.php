<?php

declare(strict_types=1);

namespace App\Controllers\Web;

use App\Controllers\BaseController;
use App\Models\InventoryModel;
use App\Models\UserModel;
use App\Services\TenantContext;

class Dashboard extends BaseController
{
    public function index()
    {
        $tenant = service('tenant');
        $users  = model(UserModel::class);
        $user   = $users->findWithCompany($tenant->getUserId());
        $inventoryModel = model(InventoryModel::class);
        $items = $inventoryModel->builder()
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();

        $totalQuantity = 0;
        $lowStockCount = 0;

        foreach ($items as $item) {
            $qty = (int) $item['quantity'];
            $totalQuantity += $qty;

            if ($qty > 0 && $qty <= 10) {
                $lowStockCount++;
            }
        }

        return view('dashboard/index', [
            'title'         => 'Dashboard — Mini Inventory',
            'user'          => $user,
            'items'         => $items,
            'companyName'   => $user['company_name'] ?? '',
            'userName'      => esc($tenant->getUserName()),
            'itemCount'     => count($items),
            'totalQuantity' => $totalQuantity,
            'lowStockCount' => $lowStockCount,
        ]);
    }
}
