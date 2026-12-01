<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GameController extends Controller
{
    public function launch()
    {
        $gameDir = public_path('jumpy-game-main');
        $python = $this->findPython();

        if (!$python) {
            return response()->json([
                'error' => 'Python not found. Please install Python and add it to your PATH.'
            ], 500);
        }

        // Launch launcher.py (the Pygame menu) from the game directory
        $cmd = sprintf(
            'cd /d "%s" && start "" "%s" launcher.py',
            $gameDir,
            $python
        );

        exec($cmd, $output, $returnCode);

        if ($returnCode !== 0) {
            return response()->json([
                'error' => 'Failed to launch game. Make sure Python and Pygame are installed.'
            ], 500);
        }

        return response()->json(['success' => true, 'message' => 'Game launched!']);
    }

    private function findPython()
    {
        // Check common Python locations on Windows
        $candidates = [
            'python',
            'python3',
            'py',
            'C:\\Python312\\python.exe',
            'C:\\Python311\\python.exe',
            'C:\\Python310\\python.exe',
            'C:\\Python39\\python.exe',
            getenv('LOCALAPPDATA') . '\\Programs\\Python\\Python312\\python.exe',
            getenv('LOCALAPPDATA') . '\\Programs\\Python\\Python311\\python.exe',
            getenv('LOCALAPPDATA') . '\\Programs\\Python\\Python310\\python.exe',
        ];

        foreach ($candidates as $candidate) {
            $result = shell_exec("where \"{$candidate}\" 2>nul");
            if ($result && trim($result) !== '') {
                return trim(explode("\n", $result)[0]);
            }
        }

        return null;
    }
}
