<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TableController extends Controller
{
    public function index()
    {
        $tables = DB::select('SHOW TABLES');
        $dbName = env('DB_DATABASE'); // get database name from .env

        // Convert object to array of table names
        $tableKey = 'Tables_in_' . $dbName;
        $tableNames = collect($tables)->pluck($tableKey)->toArray();

        return view('truncate.index', ['tables' => $tableNames]);
        // return view('truncate.index', compact('tables'));
    }

    public function truncate(Request $request)
    {
        $request->validate([
            'table' => 'required|string|in:customers,products,orders,order_items',
        ]);

        $table = $request->table;

        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            DB::table($table)->truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            return back()->with('success', "All data from '{$table}' table has been deleted!");
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
