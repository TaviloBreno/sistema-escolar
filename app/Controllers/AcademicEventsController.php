<?php

namespace App\Controllers;

use App\Models\AcademicEventsModel;

class AcademicEventsController extends BaseController
{
    private const VIEWS_DIRECTORY = 'AcademicEvents/';

    private AcademicEventsModel $eventsModel;

    public function __construct()
    {
        $this->eventsModel = new AcademicEventsModel();
    }

    public function index(): string
    {
        return view(self::VIEWS_DIRECTORY . 'index', [
            'title' => 'Calendario Academico',
            'events' => $this->eventsModel->orderBy('event_date', 'ASC')->findAll(),
        ]);
    }

    public function create(): string
    {
        return view(self::VIEWS_DIRECTORY . 'create', [
            'title' => 'Novo Evento',
        ]);
    }

    public function store()
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if (! $this->eventsModel->insert($this->payload(), true)) {
            return redirect()->back()->withInput()->with('error', 'Nao foi possivel cadastrar o evento.');
        }

        return redirect()->route('academicEvents.index')->with('success', 'Evento cadastrado com sucesso.');
    }

    public function edit(int $id)
    {
        $event = $this->eventsModel->find($id);
        if (! $event) {
            return redirect()->route('academicEvents.index')->with('error', 'Evento nao encontrado.');
        }

        return view(self::VIEWS_DIRECTORY . 'edit', [
            'title' => 'Editar Evento',
            'event' => $event,
        ]);
    }

    public function update(int $id)
    {
        if (! $this->eventsModel->find($id)) {
            return redirect()->route('academicEvents.index')->with('error', 'Evento nao encontrado.');
        }

        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if (! $this->eventsModel->update($id, $this->payload())) {
            return redirect()->back()->withInput()->with('error', 'Nao foi possivel atualizar o evento.');
        }

        return redirect()->route('academicEvents.index')->with('success', 'Evento atualizado com sucesso.');
    }

    public function delete(int $id)
    {
        if (! $this->eventsModel->find($id)) {
            return redirect()->route('academicEvents.index')->with('error', 'Evento nao encontrado.');
        }

        $this->eventsModel->delete($id);

        return redirect()->route('academicEvents.index')->with('success', 'Evento excluido com sucesso.');
    }

    private function rules(): array
    {
        return [
            'title' => 'required|min_length[3]|max_length[150]',
            'description' => 'permit_empty|max_length[1000]',
            'event_date' => 'required|valid_date[Y-m-d]',
            'event_type' => 'required|in_list[Geral,Prova,Feriado,Reuniao,Atividade]'
        ];
    }

    private function payload(): array
    {
        return [
            'title' => trim((string) $this->request->getPost('title')),
            'description' => trim((string) $this->request->getPost('description')),
            'event_date' => (string) $this->request->getPost('event_date'),
            'event_type' => trim((string) $this->request->getPost('event_type')),
        ];
    }
}
