<?php

namespace App\Controllers;

use App\Models\DisciplinesModel;

class DisciplinesController extends BaseController
{
    private const VIEWS_DIRECTORY = 'Disciplines/';

    private DisciplinesModel $disciplinesModel;

    public function __construct()
    {
        $this->disciplinesModel = new DisciplinesModel();
    }

    public function index(): string
    {
        $this->dataToView['title'] = 'Disciplinas';
        $this->dataToView['disciplines'] = $this->disciplinesModel->orderBy('id', 'DESC')->findAll();

        return view(self::VIEWS_DIRECTORY . 'index', $this->dataToView);
    }

    public function create(): string
    {
        $this->dataToView['title'] = 'Nova Disciplina';

        return view(self::VIEWS_DIRECTORY . 'create', $this->dataToView);
    }

    public function store()
    {
        $requestData = $this->request->getPost();

        if (! $this->validate($this->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->normalizeData($requestData);
        $uniqueErrors = $this->getUniqueNameErrors($data['name']);

        if ($uniqueErrors !== []) {
            return redirect()->back()->withInput()->with('errors', $uniqueErrors);
        }

        if (! $this->disciplinesModel->insert($data, true)) {
            return redirect()->back()->withInput()->with('error', 'Nao foi possivel cadastrar a disciplina.');
        }

        return redirect()->route('disciplines.index')->with('success', 'Disciplina cadastrada com sucesso.');
    }

    public function edit(int $id)
    {
        $discipline = $this->disciplinesModel->find($id);

        if (! $discipline) {
            return redirect()->route('disciplines.index')->with('error', 'Disciplina nao encontrada.');
        }

        $this->dataToView['title'] = 'Editar Disciplina';
        $this->dataToView['discipline'] = $discipline;

        return view(self::VIEWS_DIRECTORY . 'edit', $this->dataToView);
    }

    public function update(int $id)
    {
        $discipline = $this->disciplinesModel->find($id);

        if (! $discipline) {
            return redirect()->route('disciplines.index')->with('error', 'Disciplina nao encontrada.');
        }

        $requestData = $this->request->getPost();

        if (! $this->validate($this->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->normalizeData($requestData);
        $uniqueErrors = $this->getUniqueNameErrors($data['name'], $id);

        if ($uniqueErrors !== []) {
            return redirect()->back()->withInput()->with('errors', $uniqueErrors);
        }

        if (! $this->disciplinesModel->update($id, $data)) {
            return redirect()->back()->withInput()->with('error', 'Nao foi possivel atualizar a disciplina.');
        }

        return redirect()->route('disciplines.index')->with('success', 'Disciplina atualizada com sucesso.');
    }

    public function delete(int $id)
    {
        $discipline = $this->disciplinesModel->find($id);

        if (! $discipline) {
            return redirect()->route('disciplines.index')->with('error', 'Disciplina nao encontrada.');
        }

        if (! $this->disciplinesModel->delete($id)) {
            return redirect()->route('disciplines.index')->with('error', 'Nao foi possivel excluir a disciplina.');
        }

        return redirect()->route('disciplines.index')->with('success', 'Disciplina excluida com sucesso.');
    }

    private function getValidationRules(): array
    {
        return [
            'name' => 'required|min_length[2]|max_length[120]',
            'workload' => 'required|integer|greater_than[0]|less_than_equal_to[1000]',
        ];
    }

    private function normalizeData(array $data): array
    {
        return [
            'name' => trim((string) ($data['name'] ?? '')),
            'workload' => (int) ($data['workload'] ?? 0),
        ];
    }

    private function getUniqueNameErrors(string $name, ?int $ignoreId = null): array
    {
        $query = $this->disciplinesModel->where('name', $name);

        if ($ignoreId !== null) {
            $query = $query->where('id !=', $ignoreId);
        }

        if (! $query->first()) {
            return [];
        }

        return ['name' => 'Esta disciplina ja esta cadastrada.'];
    }
}
