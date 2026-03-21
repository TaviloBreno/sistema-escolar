<?php

namespace App\Controllers;

use App\Models\AddressModel;
use App\Models\ParentsModel;
use Config\Database;

class ParentsController extends BaseController
{
    private const VIEWS_DIRECTORY = 'Parents/';

    private ParentsModel $parentsModel;
    private AddressModel $addressModel;

    public function __construct()
    {
        $this->parentsModel = new ParentsModel();
        $this->addressModel = new AddressModel();
    }

    public function index(): string
    {
        $this->dataToView['title'] = 'Responsaveis';
        $this->dataToView['parents'] = $this->parentsModel->findAll();

        return view(self::VIEWS_DIRECTORY . 'index', $this->dataToView);
    }

    public function create(): string
    {
        $this->dataToView['title'] = 'Novo Responsavel';

        return view(self::VIEWS_DIRECTORY . 'create', $this->dataToView);
    }

    public function store()
    {
        $requestData = $this->request->getPost();

        if (! $this->validate($this->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $parentData = $this->normalizeParentData($requestData);

        if (! $this->validateUniqueDocumentAndEmail($parentData)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $addressData = $this->normalizeAddressData($requestData);
        $db = Database::connect();
        $db->transBegin();

        try {
            $addressId = $this->addressModel->insert($addressData, true);

            if (! $addressId) {
                throw new \RuntimeException('Nao foi possivel salvar o endereco.');
            }

            $parentData['address_id'] = $addressId;

            if (! $this->parentsModel->insert($parentData, true)) {
                throw new \RuntimeException('Nao foi possivel salvar o responsavel.');
            }

            $db->transCommit();

            return redirect()->route('parents.index')->with('success', 'Responsavel cadastrado com sucesso.');
        } catch (\Throwable $exception) {
            $db->transRollback();

            return redirect()->back()->withInput()->with('error', $exception->getMessage());
        }
    }

    public function show(int $id)
    {
        $parent = $this->parentsModel->find($id);

        if (! $parent) {
            return redirect()->route('parents.index')->with('error', 'Responsavel nao encontrado.');
        }

        $this->dataToView['title'] = 'Detalhes do Responsavel';
        $this->dataToView['parent'] = $parent;
        $this->dataToView['address'] = $this->addressModel->find($parent->address_id);

        return view(self::VIEWS_DIRECTORY . 'show', $this->dataToView);
    }

    public function edit(int $id)
    {
        $parent = $this->parentsModel->find($id);

        if (! $parent) {
            return redirect()->route('parents.index')->with('error', 'Responsavel nao encontrado.');
        }

        $this->dataToView['title'] = 'Atualizar Responsavel';
        $this->dataToView['parent'] = $parent;
        $this->dataToView['address'] = $this->addressModel->find($parent->address_id);

        return view(self::VIEWS_DIRECTORY . 'edit', $this->dataToView);
    }

    public function update(int $id)
    {
        $parent = $this->parentsModel->find($id);

        if (! $parent) {
            return redirect()->route('parents.index')->with('error', 'Responsavel nao encontrado.');
        }

        $requestData = $this->request->getPost();

        if (! $this->validate($this->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $parentData = $this->normalizeParentData($requestData);

        if (! $this->validateUniqueDocumentAndEmail($parentData, $id)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $addressData = $this->normalizeAddressData($requestData);
        $db = Database::connect();
        $db->transBegin();

        try {
            if (! $this->addressModel->update($parent->address_id, $addressData)) {
                throw new \RuntimeException('Nao foi possivel atualizar o endereco.');
            }

            if (! $this->parentsModel->update($id, $parentData)) {
                throw new \RuntimeException('Nao foi possivel atualizar o responsavel.');
            }

            $db->transCommit();

            return redirect()->route('parents.show', [$id])->with('success', 'Responsavel atualizado com sucesso.');
        } catch (\Throwable $exception) {
            $db->transRollback();

            return redirect()->back()->withInput()->with('error', $exception->getMessage());
        }
    }

    public function delete(int $id)
    {
        $parent = $this->parentsModel->find($id);

        if (! $parent) {
            return redirect()->route('parents.index')->with('error', 'Responsavel nao encontrado.');
        }

        $db = Database::connect();
        $db->transBegin();

        try {
            if (! $this->parentsModel->delete($id, true)) {
                throw new \RuntimeException('Nao foi possivel excluir o responsavel.');
            }

            if ($parent->address_id) {
                $this->addressModel->delete($parent->address_id, true);
            }

            $db->transCommit();

            return redirect()->route('parents.index')->with('success', 'Responsavel excluido com sucesso.');
        } catch (\Throwable $exception) {
            $db->transRollback();

            return redirect()->route('parents.index')->with('error', $exception->getMessage());
        }
    }

    private function getValidationRules(): array
    {
        return [
            'name' => 'required|min_length[3]|max_length[150]',
            'cpf' => 'required|exact_length[14]|valid_cpf',
            'email' => 'required|valid_email|max_length[120]',
            'phone' => 'permit_empty|max_length[20]',
            'profession' => 'permit_empty|max_length[70]',
            'address_street' => 'required|min_length[3]|max_length[70]',
            'address_number' => 'permit_empty|max_length[20]',
            'address_city' => 'required|min_length[2]|max_length[70]',
            'address_district' => 'required|min_length[2]|max_length[70]',
            'address_postal_code' => 'required|regex_match[/^\d{5}-\d{3}$/]',
            'address_state' => 'required|exact_length[2]|alpha',
        ];
    }

    private function validateUniqueDocumentAndEmail(array $data, ?int $ignoreId = null): bool
    {
        $cpf = $data['cpf'];
        $email = $data['email'];

        $cpfQuery = $this->parentsModel->where('cpf', $cpf);
        $emailQuery = $this->parentsModel->where('email', $email);

        if ($ignoreId !== null) {
            $cpfQuery = $cpfQuery->where('id !=', $ignoreId);
            $emailQuery = $emailQuery->where('id !=', $ignoreId);
        }

        $errors = [];

        if ($cpfQuery->first()) {
            $errors['cpf'] = 'Este CPF ja esta cadastrado.';
        }

        if ($emailQuery->first()) {
            $errors['email'] = 'Este e-mail ja esta cadastrado.';
        }

        if ($errors === []) {
            return true;
        }

        $this->validator->setErrors($errors);

        return false;
    }

    private function normalizeParentData(array $data): array
    {
        return [
            'name' => trim((string) ($data['name'] ?? '')),
            'cpf' => $this->formatCpf((string) ($data['cpf'] ?? '')),
            'email' => strtolower(trim((string) ($data['email'] ?? ''))),
            'phone' => trim((string) ($data['phone'] ?? '')),
            'profession' => trim((string) ($data['profession'] ?? '')),
        ];
    }

    private function normalizeAddressData(array $data): array
    {
        return [
            'street' => trim((string) ($data['address_street'] ?? '')),
            'number' => trim((string) ($data['address_number'] ?? '')),
            'city' => trim((string) ($data['address_city'] ?? '')),
            'district' => trim((string) ($data['address_district'] ?? '')),
            'postal_code' => trim((string) ($data['address_postal_code'] ?? '')),
            'state' => strtoupper(trim((string) ($data['address_state'] ?? ''))),
        ];
    }

    private function formatCpf(string $value): string
    {
        $digits = preg_replace('/\D/', '', $value);

        if (strlen($digits) !== 11) {
            return $value;
        }

        return substr($digits, 0, 3) . '.' . substr($digits, 3, 3) . '.' . substr($digits, 6, 3) . '-' . substr($digits, 9, 2);
    }
}
