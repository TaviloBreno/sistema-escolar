<?php

namespace App\Controllers;

use App\Models\AcademicEventsModel;
use App\Models\BooksModel;
use App\Models\EnrollmentsModel;
use App\Models\LoansModel;
use App\Models\ParentsModel;
use App\Models\SchoolClassesModel;
use App\Models\StudentsModel;
use App\Models\TeachersModel;

class HomeController extends BaseController
{
    private const VIEWS_DIRECTORY = 'Home/';

    public function index(): string
    {
        $studentsModel = new StudentsModel();
        $teachersModel = new TeachersModel();
        $classesModel = new SchoolClassesModel();
        $booksModel = new BooksModel();
        $parentsModel = new ParentsModel();
        $eventsModel = new AcademicEventsModel();
        $loansModel = new LoansModel();
        $enrollmentsModel = new EnrollmentsModel();

        $today = date('Y-m-d');

        $this->dataToView['title'] = 'Dashboard Escolar';
        $this->dataToView['totalStudents'] = $studentsModel->countAllResults();
        $this->dataToView['totalParents'] = $parentsModel->countAllResults();
        $this->dataToView['totalTeachers'] = $teachersModel->countAllResults();
        $this->dataToView['totalClasses'] = $classesModel->countAllResults();
        $this->dataToView['totalBooks'] = $booksModel->countAllResults();
        $this->dataToView['openLoans'] = $loansModel->where('status', 'Aberto')->countAllResults();
        $this->dataToView['overdueLoans'] = $loansModel
            ->where('status', 'Aberto')
            ->where('due_date <', $today)
            ->countAllResults();
        $this->dataToView['recentEnrollments'] = $enrollmentsModel->findDetailedAll();
        $this->dataToView['nextEvents'] = $eventsModel
            ->where('event_date >=', $today)
            ->orderBy('event_date', 'ASC')
            ->findAll(5);

        return view(self::VIEWS_DIRECTORY . 'index', $this->dataToView);
    }
}
