<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\CompanyModel;
use App\Services\TenantContext;
use Config\Services;

class Companies extends BaseController
{
    private CompanyModel $companies;

    private TenantContext $tenant;

    public function __construct()
    {
        $this->companies = model(CompanyModel::class);
        $this->tenant    = service('tenant');
    }

    public function index()
    {
        $company = $this->companies->findForTenant($this->tenant->getCompanyId());

        return $this->jsonSuccess(['companies' => $company ? [$company] : []]);
    }

    public function create()
    {
        $validation = Services::validation();

        $input = $this->requestData();

        if (! $validation->setRules(config('Validation')->company)->run($input)) {
            return $this->jsonError('Validation failed', 422, $validation->getErrors());
        }

        $id = $this->companies->insert([
            'company_name' => $input['company_name'] ?? '',
        ]);

        $company = $this->companies->find($id);

        return $this->jsonSuccess(['company' => $company], 'Company created', 201);
    }

    public function update($id = null)
    {
        $id = (int) $id;

        if (! $this->belongsToTenant($id)) {
            return $this->jsonError('Company not found or access denied', 404);
        }

        $validation = Services::validation();

        $input = $this->requestData();

        if (! $validation->setRules(config('Validation')->company)->run($input)) {
            return $this->jsonError('Validation failed', 422, $validation->getErrors());
        }

        $this->companies->update($id, [
            'company_name' => $input['company_name'] ?? '',
        ]);

        return $this->jsonSuccess(['company' => $this->companies->find($id)], 'Company updated');
    }

    public function delete($id = null)
    {
        $id = (int) $id;

        if (! $this->belongsToTenant($id)) {
            return $this->jsonError('Company not found or access denied', 404);
        }

        $this->companies->delete($id);

        return $this->jsonSuccess(null, 'Company deleted');
    }

    private function belongsToTenant(int $companyId): bool
    {
        return $companyId === $this->tenant->getCompanyId();
    }
}
