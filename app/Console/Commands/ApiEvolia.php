<?php

namespace App\Console\Commands;

use App\Http\Controllers\Api\EvoliaController;
use Illuminate\Console\Command;

class ApiEvolia extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:api-evolia';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'API EVolia';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $evoliaController = new EvoliaController();
        $query = [
            'includeAdmins' => false,           // if true, administrators will be included in the result.
            'includeSupervisors' => false,      // if true, supervisors will be included in the result.
            'includeManagers' => false,         // if true, managers will be included in the result.
            'includeEmployees' => true,         // if true, employees will be included in the result.
            'status' => 'active',               // if specified, only members with this status will be returned (Available values : active, inactive) 
            'includeRelationships' => true,     // if true, entities (locations, skills, teams) related to members will also be returned.
            'skip' => 0,                        // Paging attribute, Skips over the specified number of item.
            'take' => 100                       // Paging attribute, limits the number of item to fetch.
        ];

        // Active members
        $query['status'] = 'active';
        $evoliaController->members($query);

        // Inactive members
        $query['status'] = 'inactive';
        $evoliaController->members($query);
    }
}
