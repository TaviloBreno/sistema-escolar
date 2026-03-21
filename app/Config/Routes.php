<?php

use App\Controllers\HomeController;
use App\Controllers\ParentsController;
use App\Controllers\StudentsController;
use App\Controllers\TeachersController;
use App\Controllers\SchoolClassesController;
use App\Controllers\DisciplinesController;
use App\Controllers\ClassSchedulesController;
use App\Controllers\EnrollmentsController;
use App\Controllers\AttendancesController;
use App\Controllers\GradesController;
use App\Controllers\ReportCardsController;
use App\Controllers\AcademicEventsController;
use App\Controllers\BooksController;
use App\Controllers\StudentCardsController;
use App\Controllers\LoansController;
use App\Controllers\SettingsController;
use CodeIgniter\Shield\Controllers\MagicLinkController;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', [HomeController::class , 'index'], ['as' => 'home', 'filter' => 'session']);

service('auth')->routes($routes);
$routes->get('esqueci-senha', [MagicLinkController::class , 'loginView'], ['as' => 'password.forgot']);
$routes->post('esqueci-senha', [MagicLinkController::class , 'loginAction'], ['as' => 'password.forgot.send']);

$routes->group('parents', ['filter' => 'session'], static function ($routes) {
	$routes->get('/', [ParentsController::class , 'index'], ['as' => 'parents.index']);
	$routes->get('new', [ParentsController::class , 'create'], ['as' => 'parents.create']);
	$routes->post('create', [ParentsController::class , 'store'], ['as' => 'parents.store']);
	$routes->get('show/(:num)', [ParentsController::class , 'show'], ['as' => 'parents.show']);
	$routes->get('edit/(:num)', [ParentsController::class , 'edit'], ['as' => 'parents.edit']);
	$routes->post('update/(:num)', [ParentsController::class , 'update'], ['as' => 'parents.update']);
	$routes->post('delete/(:num)', [ParentsController::class , 'delete'], ['as' => 'parents.delete']);
});

$routes->group('students', ['filter' => 'session'], static function ($routes) {
	$routes->get('/', [StudentsController::class , 'index'], ['as' => 'students.index']);
	$routes->get('new', [StudentsController::class , 'create'], ['as' => 'students.create']);
	$routes->post('create', [StudentsController::class , 'store'], ['as' => 'students.store']);
	$routes->get('edit/(:num)', [StudentsController::class , 'edit'], ['as' => 'students.edit']);
	$routes->post('update/(:num)', [StudentsController::class , 'update'], ['as' => 'students.update']);
	$routes->post('delete/(:num)', [StudentsController::class , 'delete'], ['as' => 'students.delete']);
	$routes->get('search-parent', [StudentsController::class , 'searchParent'], ['as' => 'students.searchParent']);
});

$routes->group('teachers', ['filter' => 'session'], static function ($routes) {
	$routes->get('/', [TeachersController::class , 'index'], ['as' => 'teachers.index']);
	$routes->get('new', [TeachersController::class , 'create'], ['as' => 'teachers.create']);
	$routes->post('create', [TeachersController::class , 'store'], ['as' => 'teachers.store']);
	$routes->get('edit/(:num)', [TeachersController::class , 'edit'], ['as' => 'teachers.edit']);
	$routes->post('update/(:num)', [TeachersController::class , 'update'], ['as' => 'teachers.update']);
	$routes->post('delete/(:num)', [TeachersController::class , 'delete'], ['as' => 'teachers.delete']);
});

$routes->group('classes', ['filter' => 'session'], static function ($routes) {
	$routes->get('/', [SchoolClassesController::class , 'index'], ['as' => 'classes.index']);
	$routes->get('new', [SchoolClassesController::class , 'create'], ['as' => 'classes.create']);
	$routes->post('create', [SchoolClassesController::class , 'store'], ['as' => 'classes.store']);
	$routes->get('show/(:num)', [SchoolClassesController::class , 'show'], ['as' => 'classes.show']);
	$routes->get('edit/(:num)', [SchoolClassesController::class , 'edit'], ['as' => 'classes.edit']);
	$routes->post('update/(:num)', [SchoolClassesController::class , 'update'], ['as' => 'classes.update']);
	$routes->post('delete/(:num)', [SchoolClassesController::class , 'delete'], ['as' => 'classes.delete']);
});

$routes->group('disciplines', ['filter' => 'session'], static function ($routes) {
	$routes->get('/', [DisciplinesController::class , 'index'], ['as' => 'disciplines.index']);
	$routes->get('new', [DisciplinesController::class , 'create'], ['as' => 'disciplines.create']);
	$routes->post('create', [DisciplinesController::class , 'store'], ['as' => 'disciplines.store']);
	$routes->get('edit/(:num)', [DisciplinesController::class , 'edit'], ['as' => 'disciplines.edit']);
	$routes->post('update/(:num)', [DisciplinesController::class , 'update'], ['as' => 'disciplines.update']);
	$routes->post('delete/(:num)', [DisciplinesController::class , 'delete'], ['as' => 'disciplines.delete']);
});

$routes->group('class-schedules', ['filter' => 'session'], static function ($routes) {
	$routes->get('class/(:num)', [ClassSchedulesController::class , 'index'], ['as' => 'classSchedules.index']);
	$routes->post('class/(:num)/create', [ClassSchedulesController::class , 'store'], ['as' => 'classSchedules.store']);
	$routes->post('delete/(:num)', [ClassSchedulesController::class , 'delete'], ['as' => 'classSchedules.delete']);
});

$routes->group('enrollments', ['filter' => 'session'], static function ($routes) {
	$routes->get('/', [EnrollmentsController::class , 'index'], ['as' => 'enrollments.index']);
	$routes->get('new', [EnrollmentsController::class , 'create'], ['as' => 'enrollments.create']);
	$routes->post('create', [EnrollmentsController::class , 'store'], ['as' => 'enrollments.store']);
	$routes->get('show/(:num)', [EnrollmentsController::class , 'show'], ['as' => 'enrollments.show']);
	$routes->post('renew/(:num)', [EnrollmentsController::class , 'renew'], ['as' => 'enrollments.renew']);
});

$routes->group('attendances', ['filter' => 'session'], static function ($routes) {
	$routes->get('/', [AttendancesController::class , 'index'], ['as' => 'attendances.index']);
	$routes->get('students-by-class', [AttendancesController::class , 'studentsByClass'], ['as' => 'attendances.studentsByClass']);
	$routes->post('generate', [AttendancesController::class , 'generate'], ['as' => 'attendances.generate']);
	$routes->post('update/(:num)', [AttendancesController::class , 'update'], ['as' => 'attendances.update']);
	$routes->get('pdf', [AttendancesController::class , 'pdf'], ['as' => 'attendances.pdf']);
});

$routes->group('grades', ['filter' => 'session'], static function ($routes) {
	$routes->get('/', [GradesController::class , 'index'], ['as' => 'grades.index']);
	$routes->get('students-by-class', [GradesController::class , 'studentsByClass'], ['as' => 'grades.studentsByClass']);
	$routes->post('save', [GradesController::class , 'save'], ['as' => 'grades.save']);
});

$routes->group('report-cards', ['filter' => 'session'], static function ($routes) {
	$routes->get('/', [ReportCardsController::class , 'index'], ['as' => 'reportCards.index']);
	$routes->get('pdf', [ReportCardsController::class , 'pdf'], ['as' => 'reportCards.pdf']);
	$routes->get('students-by-class', [ReportCardsController::class , 'studentsByClass'], ['as' => 'reportCards.studentsByClass']);
});

$routes->group('academic-events', ['filter' => 'session'], static function ($routes) {
	$routes->get('/', [AcademicEventsController::class , 'index'], ['as' => 'academicEvents.index']);
	$routes->get('new', [AcademicEventsController::class , 'create'], ['as' => 'academicEvents.create']);
	$routes->post('create', [AcademicEventsController::class , 'store'], ['as' => 'academicEvents.store']);
	$routes->get('edit/(:num)', [AcademicEventsController::class , 'edit'], ['as' => 'academicEvents.edit']);
	$routes->post('update/(:num)', [AcademicEventsController::class , 'update'], ['as' => 'academicEvents.update']);
	$routes->post('delete/(:num)', [AcademicEventsController::class , 'delete'], ['as' => 'academicEvents.delete']);
});

$routes->group('books', ['filter' => 'session'], static function ($routes) {
	$routes->get('/', [BooksController::class , 'index'], ['as' => 'books.index']);
	$routes->get('new', [BooksController::class , 'create'], ['as' => 'books.create']);
	$routes->post('create', [BooksController::class , 'store'], ['as' => 'books.store']);
	$routes->get('edit/(:num)', [BooksController::class , 'edit'], ['as' => 'books.edit']);
	$routes->post('update/(:num)', [BooksController::class , 'update'], ['as' => 'books.update']);
	$routes->post('delete/(:num)', [BooksController::class , 'delete'], ['as' => 'books.delete']);
});

$routes->group('student-cards', ['filter' => 'session'], static function ($routes) {
	$routes->get('/', [StudentCardsController::class , 'index'], ['as' => 'studentCards.index']);
	$routes->get('new', [StudentCardsController::class , 'create'], ['as' => 'studentCards.create']);
	$routes->post('create', [StudentCardsController::class , 'store'], ['as' => 'studentCards.store']);
	$routes->get('edit/(:num)', [StudentCardsController::class , 'edit'], ['as' => 'studentCards.edit']);
	$routes->post('update/(:num)', [StudentCardsController::class , 'update'], ['as' => 'studentCards.update']);
	$routes->post('delete/(:num)', [StudentCardsController::class , 'delete'], ['as' => 'studentCards.delete']);
});

$routes->group('loans', ['filter' => 'session'], static function ($routes) {
	$routes->get('/', [LoansController::class , 'index'], ['as' => 'loans.index']);
	$routes->get('new', [LoansController::class , 'create'], ['as' => 'loans.create']);
	$routes->post('create', [LoansController::class , 'store'], ['as' => 'loans.store']);
	$routes->post('return/(:num)', [LoansController::class , 'returnBook'], ['as' => 'loans.returnBook']);
	$routes->post('pay-fine/(:num)', [LoansController::class , 'payFine'], ['as' => 'loans.payFine']);
});

$routes->get('settings', [SettingsController::class , 'index'], ['as' => 'settings.index', 'filter' => 'session']);
