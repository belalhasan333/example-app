<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use Yajra\DataTables\DataTables;

class EmployeeController extends Controller
{
    /**
     * Show index page
     */
    public function index()
    {
        return view('index');
    }

    /**
     * Return all employees (AJAX GET)
     */
public function getEmployees(Request $request)
{
    $query = Employee::query();

    return DataTables::of($query)
        ->addColumn('action', function ($row) {
            return '<button class="btn btn-info btn-sm editBtn" data-id="'.$row->id.'">Edit</button> '
                 . '<button class="btn btn-danger btn-sm deleteBtn" data-id="'.$row->id.'">Delete</button>';
        })
        ->rawColumns(['action'])
        ->make(true);
}


    /**
     * Store / Update Employee (AJAX POST)
     */
    public function store(Request $request)
    {
        $employeeId = $request->id;

        $employee = Employee::updateOrCreate(
            ['id' => $employeeId],
            [
                'name' => $request->name,
                'email' => $request->email,
                'address' => $request->address,
            ]
        );

        return response()->json([
            'success' => true,
            'data' => $employee
        ]);
    }

    /**
     * Edit Employee for AJAX fetch
     */
    public function edit($id)
    {
        $employee = Employee::find($id);
        return response()->json($employee);
    }

    /**
     * Delete Employee
     */
    public function destroy($id)
    {
        Employee::find($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Employee deleted successfully'
        ]);
    }
}
