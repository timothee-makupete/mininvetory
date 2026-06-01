<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\InventoryModel;
use Config\Services;
use Throwable;

class Inventory extends BaseController
{
    private InventoryModel $inventory;

    public function __construct()
    {
        $this->inventory = model(InventoryModel::class);
    }

    public function index()
    {
        $items = $this->inventory->findAll();

        return $this->jsonSuccess(['items' => $items]);
    }

    public function create()
    {
        $validation = Services::validation();

        if (! $validation->setRules(config('Validation')->inventory)->run($this->request->getJSON(true) ?? [])) {
            return $this->jsonError('Validation failed', 422, $validation->getErrors());
        }

        $id = $this->inventory->insert([
            'item_name' => $this->request->getVar('item_name'),
            'quantity'  => (int) $this->request->getVar('quantity'),
        ]);

        return $this->jsonSuccess(
            ['item' => $this->inventory->find($id)],
            'Item created',
            201,
        );
    }

    public function update($id = null)
    {
        $id = (int) $id;

        try {
            $this->inventory->assertBelongsToTenant($id);
        } catch (Throwable) {
            return $this->jsonError('Item not found or access denied', 404);
        }

        $rules = config('Validation')->inventory;

        if (! Services::validation()->setRules($rules)->run($this->request->getJSON(true) ?? [])) {
            return $this->jsonError('Validation failed', 422, Services::validation()->getErrors());
        }

        $this->inventory->update($id, [
            'item_name' => $this->request->getVar('item_name'),
            'quantity'  => (int) $this->request->getVar('quantity'),
        ]);

        return $this->jsonSuccess(['item' => $this->inventory->find($id)], 'Item updated');
    }

    public function delete($id = null)
    {
        $id = (int) $id;

        try {
            $this->inventory->delete($id);
        } catch (Throwable) {
            return $this->jsonError('Item not found or access denied', 404);
        }

        return $this->jsonSuccess(null, 'Item deleted');
    }
}
