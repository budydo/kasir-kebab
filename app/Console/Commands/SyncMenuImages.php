<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Menu;

class SyncMenuImages extends Command
{
    protected $signature = 'menus:sync-images';

    protected $description = 'Sync menus with images in public/build/images by matching slugified names';

    public function handle()
    {
        $extensions = ['.png', '.jpg', '.jpeg', '.webp', '.svg'];
        $count = 0;

        foreach (Menu::all() as $menu) {
            if ($menu->image) continue; // skip if already set

            $slug = \Illuminate\Support\Str::slug($menu->nama_menu);
            foreach ($extensions as $ext) {
                $path = public_path('build/images/' . $slug . $ext);
                if (file_exists($path)) {
                    $menu->image = $slug . $ext; // store filename — accessor will build URL
                    $menu->save();
                    $this->info("Set image for {$menu->nama_menu} => {$menu->image}");
                    $count++;
                    break;
                }
            }
        }

        $this->info("Done. {$count} menus updated.");
        return 0;
    }
}
