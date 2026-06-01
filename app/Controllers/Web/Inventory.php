<?php

declare(strict_types=1);

namespace App\Controllers\Web;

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

    public function store()
    {
        $validation = Services::validation();

        if (! $validation->setRules(config('Validation')->inventory)->run($this->request->getPost())) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $this->inventory->insert([
            'item_name' => $this->request->getPost('item_name'),
            'quantity'  => (int) $this->request->getPost('quantity'),
        ]);

        return redirect()->to('/dashboard')->with('success', 'Item added successfully.');
    }

    public function update($id = null)
    {
        $id = (int) $id;

        try {
            $this->inventory->assertBelongsToTenant($id);
        } catch (Throwable) {
            return redirect()->back()->with('error', 'Item not found or access denied.');
        }

        $validation = Services::validation();

        if (! $validation->setRules(config('Validation')->inventory)->run($this->request->getPost())) {
            return redirect()->back()->with('errors', $validation->getErrors());
        }

        $this->inventory->update($id, [
            'item_name' => $this->request->getPost('item_name'),
            'quantity'  => (int) $this->request->getPost('quantity'),
        ]);

        return redirect()->to('/dashboard')->with('success', 'Item updated successfully.');
    }

    public function delete($id = null)
    {
        $id = (int) $id;

        try {
            $this->inventory->delete($id);
        } catch (Throwable) {
            return redirect()->back()->with('error', 'Item not found or access denied.');
        }

        return redirect()->to('/dashboard')->with('success', 'Item deleted successfully.');
    }
}
