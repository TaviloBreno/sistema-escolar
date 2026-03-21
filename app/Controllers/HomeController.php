<?php

namespace App\Controllers;

use App\Models\BooksModel;
use App\Models\SchoolClassesModel;
use App\Models\StudentsModel;
use App\Models\TeachersModel;

class HomeController extends BaseController
{
    private const VIEWS_DIRECTORY = 'Home/';

    public function index(): string
    {
        $this->dataToView['title'] = 'Bem Vindo ao Sistema Escolar';
        $this->dataToView['totalStudents'] = (new StudentsModel())->countAllResults();
        $this->dataToView['totalTeachers'] = (new TeachersModel())->countAllResults();
        $this->dataToView['totalClasses'] = (new SchoolClassesModel())->countAllResults();
        $this->dataToView['totalBooks'] = (new BooksModel())->countAllResults();

        return view(self::VIEWS_DIRECTORY . 'index', $this->dataToView);
    }
}
