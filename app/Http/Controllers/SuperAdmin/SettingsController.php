<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Artisan;

class SettingsController extends Controller
{
    /**
     * Display system settings page.
     */
    public function index(): View
    {
        return view('super-admin.settings.index');
    }

    /**
     * Update system settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'app_name' => 'required|string|max:255',
            'app_url' => 'required|url',
            'app_env' => 'required|in:local,staging,production',
            'app_debug' => 'required|in:true,false',
        ]);

        // Update .env file
        $this->setEnvironmentValue([
            'APP_NAME' => '"' . $request->app_name . '"',
            'APP_URL' => $request->app_url,
            'APP_ENV' => $request->app_env,
            'APP_DEBUG' => $request->app_debug,
        ]);

        // Clear config cache
        Artisan::call('config:clear');

        return redirect()->route('super-admin.settings.index')
            ->with('success', 'Settings updated successfully. Please refresh the page to see changes.');
    }

    /**
     * Set environment value in .env file
     */
    private function setEnvironmentValue(array $values): void
    {
        $envFile = app()->environmentFilePath();
        $str = file_get_contents($envFile);

        foreach ($values as $envKey => $envValue) {
            $str .= "\n"; // In case the searched variable is in the last line without \n
            $keyPosition = strpos($str, "{$envKey}=");
            $endOfLinePosition = strpos($str, "\n", $keyPosition);
            $oldLine = substr($str, $keyPosition, $endOfLinePosition - $keyPosition);

            // If key exists, replace it
            if ($keyPosition !== false && $endOfLinePosition !== false) {
                $str = str_replace($oldLine, "{$envKey}={$envValue}", $str);
            } else {
                // If key does not exist, add it
                $str .= "{$envKey}={$envValue}\n";
            }
        }

        $str = substr($str, 0, -1);
        file_put_contents($envFile, $str);
    }
}
