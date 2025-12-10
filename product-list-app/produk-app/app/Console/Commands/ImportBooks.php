<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Buku;

class ImportBooks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:books';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import all 375 books from import_books.sql file';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting book import...');
        
        // Clear existing data
        DB::table('buku')->truncate();
        $this->info('Cleared existing books');
        
        // Read and execute SQL file
        $sqlFile = base_path('../../import_books.sql');
        
        if (!file_exists($sqlFile)) {
            $this->error('SQL file not found at: ' . $sqlFile);
            return 1;
        }
        
        $sql = file_get_contents($sqlFile);
        
        // Remove TRUNCATE line since we already did it
        $sql = preg_replace('/TRUNCATE TABLE.*?;/', '', $sql);
        
        // Replace MySQL backticks with SQLite compatible syntax
        $sql = str_replace('`buku`', 'buku', $sql);
        
        try {
            DB::unprepared($sql);
            
            $count = Buku::count();
            $this->info("Successfully imported {$count} books!");
            
            return 0;
        } catch (\Exception $e) {
            $this->error('Error importing books: ' . $e->getMessage());
            return 1;
        }
    }
}
