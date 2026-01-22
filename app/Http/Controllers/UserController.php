<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use App\Jobs\ProcessCSVChunk;
use App\Models\User;

class UserController extends Controller
{ 
    public function index(){
 
        $users = User::orderBy("id")->paginate(10);
        return view('import',compact('users'));
    } 

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv|max:51200' // 50MB max
        ]);

        $csvFile = $request->file('file');

         $filePath = addslashes(
                str_replace('\\', '/', $request->file('file')->getRealPath())
            );
        $batchJobs = [];

        // Read CSV and create chunks
        $handle = fopen($filePath, 'r');
        $header = fgetcsv($handle); // Skip header row
        $chunkSize = 1000;
        $chunkData = [];
        $password = bcrypt('password1234');
        $date = now()->format('Y-m-d H:i:s');
        

        while (($row = fgetcsv($handle, 1000, ',')) !== false) {

            $row['password']  = $password;
            $row['date']  = $date;
            $chunkData[] = $row;

            if (count($chunkData) === $chunkSize) {
                $batchJobs[] = new ProcessCSVChunk($chunkData);
                $chunkData = [];
            }
        }

        // Process remaining data
        if (!empty($chunkData)) { 
            $batchJobs[] = new ProcessCSVChunk($chunkData);
        }

        fclose($handle);

        // Dispatch batch with callbacks
        $batch = Bus::batch($batchJobs)
            ->then(function (){
                Log::info('CSV import batch completed successfully');
            })
            ->catch(function ($batch, $e) {
                Log::error('CSV import batch failed: ' . $e->getMessage());
            })
            ->dispatch();

        session()->flash('success', 'CSV Import added on queue. will update you once done! Batch ID: ' . $batch->id);

        return redirect()->route('users.index');
    }
    
   
}