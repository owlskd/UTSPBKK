<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseController extends Controller
{
    public function index()
    {
        $tables = [];
        $driver = config('database.default');
        
        // Get all tables from database based on driver
        if ($driver === 'sqlite') {
            $tableNames = DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' ORDER BY name");
            foreach ($tableNames as $table) {
                $tableName = $table->name;
                $tables[] = $this->getTableInfo($tableName);
            }
        } elseif ($driver === 'pgsql') {
            // PostgreSQL
            $tableNames = DB::select("SELECT table_name FROM information_schema.tables WHERE table_schema = 'public' AND table_type = 'BASE TABLE' ORDER BY table_name");
            foreach ($tableNames as $table) {
                $tableName = $table->table_name;
                $tables[] = $this->getTableInfo($tableName);
            }
        } else {
            // MySQL/MariaDB
            $tableNames = DB::select('SHOW TABLES');
            $key = 'Tables_in_' . config('database.connections.' . $driver . '.database');
            foreach ($tableNames as $table) {
                $tableName = $table->$key;
                $tables[] = $this->getTableInfo($tableName);
            }
        }
        
        return view('database.tables', compact('tables'));
    }
    
    private function getTableInfo($tableName)
    {
        try {
            return [
                'name' => $tableName,
                'exists' => Schema::hasTable($tableName),
                'columns' => Schema::hasTable($tableName) ? Schema::getColumnListing($tableName) : [],
                'row_count' => Schema::hasTable($tableName) ? DB::table($tableName)->count() : 0,
            ];
        } catch (\Exception $e) {
            return [
                'name' => $tableName,
                'exists' => false,
                'columns' => [],
                'row_count' => 0,
            ];
        }
    }
}

