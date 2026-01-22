<?php

namespace App\Jobs;

use App\Models\Product;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class ProcessCSVChunk implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $chunkData;

    public function __construct(array $chunkData)
    {
        $this->chunkData = $chunkData;
    }

    public function handle()
    {
        // Disable query logging for performance
        DB::disableQueryLog();

        $users = collect($this->chunkData)->map(function ($row) {
            
           return[
                'name' => $row[0], 
                'password' =>$row['password'],
                'email'=>$row[1],
                'created_at'=>$row['date'],
                'updated_at'=>$row['date'],
                ];
        })->toArray();

        // Batch insert for maximum performance
        DB::table('users')->insert($users);
    }
}
