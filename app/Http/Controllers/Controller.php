<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}


// namespace App\Http\Controllers;

// use App\Models\Employee;
// use Yajra\DataTables\DataTables;

// class EmployeeController extends Controller
// {
//     public function index()
//     {
//         return view('employees.index');
//     }

//     public function data()
//     {
//         return DataTables::of(Employee::query())
//             ->addColumn('action', function ($row) {
//                 return '<button class="btn btn-sm btn-primary">Edit</button>
//                         <button class="btn btn-sm btn-danger">Delete</button>';
//             })
//             ->rawColumns(['action'])
//             ->make(true);
//     }
// }
