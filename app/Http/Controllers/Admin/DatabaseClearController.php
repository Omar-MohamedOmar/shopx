<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class DatabaseClearController extends Controller
{
    public function index(): View
    {
        return view('admin.database-clear.index');
    }

    public function clearDatabase()
    {
        try {
            Artisan::call('migrate:fresh', ['--seed' => true]);

            // clean public/uploads
            $publicUploads = public_path('uploads');
            // if (!File::exists($publicUploads)) {
            //     File::makeDirectory($publicUploads, 0755, true);
            // } else {
            //     File::cleanDirectory($publicUploads);
            // }
            File::ensureDirectoryExists($publicUploads);
            File::cleanDirectory($publicUploads);

            File::put($publicUploads . DIRECTORY_SEPARATOR . '.gitkeep', '');

            // clean storage/app/private/uploads
            $privateUploads = storage_path('app/private/uploads');
            // if (!File::exists($privateUploads)) {
            //     File::makeDirectory($privateUploads, 0755, true);
            // } else {
            //     File::cleanDirectory($privateUploads);
            // }
            File::ensureDirectoryExists($privateUploads);
            File::cleanDirectory($privateUploads);

            File::put($privateUploads . DIRECTORY_SEPARATOR . '.gitignore', '');

            return response()->json(['success' => true, 'message' => 'Database cleared successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
