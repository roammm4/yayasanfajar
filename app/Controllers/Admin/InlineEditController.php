<?php

namespace App\Controllers\Admin;

use App\Services\InlineEditService;
use CodeIgniter\HTTP\ResponseInterface;

class InlineEditController extends BaseAdminController
{
    public function load(): ResponseInterface
    {
        $target = trim((string) ($this->request->getPost('target') ?? $this->request->getVar('target') ?? ''));
        $entityId = $this->request->getPost('entity_id') ?? $this->request->getVar('entity_id');
        $id = $entityId !== null && $entityId !== '' ? (int) $entityId : null;

        try {
            $data = (new InlineEditService())->load($target, $id);

            return $this->response->setJSON(['ok' => true, 'data' => $data]);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(400)->setJSON(['ok' => false, 'message' => $e->getMessage()]);
        }
    }

    public function save(): ResponseInterface
    {
        $target = trim((string) ($this->request->getPost('target') ?? $this->request->getVar('target') ?? ''));
        $entityId = $this->request->getPost('entity_id') ?? $this->request->getVar('entity_id');
        $id = $entityId !== null && $entityId !== '' ? (int) $entityId : null;

        try {
            (new InlineEditService())->save($this->request, $target, $id);

            return $this->response->setJSON(['ok' => true, 'message' => 'Perubahan disimpan.']);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(400)->setJSON(['ok' => false, 'message' => $e->getMessage()]);
        }
    }

    public function delete(): ResponseInterface
    {
        $target = trim((string) ($this->request->getPost('target') ?? $this->request->getVar('target') ?? ''));
        $entityId = (int) ($this->request->getPost('entity_id') ?? $this->request->getVar('entity_id') ?? 0);

        try {
            (new InlineEditService())->delete($target, $entityId);

            return $this->response->setJSON(['ok' => true, 'message' => 'Konten dihapus.', 'reload' => true]);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(400)->setJSON(['ok' => false, 'message' => $e->getMessage()]);
        }
    }
}
