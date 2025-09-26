<?php
declare(strict_types=1);

namespace App\Commands;

use App\Core\Cache\FileCache;

/**
 * Cache Clear Command
 * 
 * Clears the application cache.
 */
class CacheClearCommand extends Command
{
    protected string $name = 'cache:clear';
    protected string $description = 'Clear the application cache';

    public function handle(array $args = []): int
    {
        $this->info('Clearing application cache...');
        
        try {
            $cache = FileCache::getInstance();
            $stats = $cache->getStats();
            
            if ($cache->flush()) {
                $this->success("Cache cleared successfully!");
                $this->info("Removed {$stats['total_files']} cache files");
                
                if ($stats['total_size'] > 0) {
                    $sizeFormatted = $this->formatBytes($stats['total_size']);
                    $this->info("Freed {$sizeFormatted} of disk space");
                }
                
                return 0;
            } else {
                $this->error('Failed to clear cache');
                return 1;
            }
        } catch (\Exception $e) {
            $this->error('Error clearing cache: ' . $e->getMessage());
            return 1;
        }
    }

    private function formatBytes(int $size): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $unitIndex = 0;
        
        while ($size >= 1024 && $unitIndex < count($units) - 1) {
            $size /= 1024;
            $unitIndex++;
        }
        
        return round($size, 2) . ' ' . $units[$unitIndex];
    }
}
