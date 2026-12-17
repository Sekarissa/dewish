<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;
use Throwable;

class DatabaseBackupController extends Controller
{
    private function backupDirectory(): string
    {
        return storage_path('app/backups/dewish');
    }

    private function databaseConfig(): array
    {
        $connection = config('database.default');
        $database = config("database.connections.{$connection}");

        if (($database['driver'] ?? null) !== 'mysql') {
            throw new \RuntimeException('Fitur backup ini dikonfigurasi untuk database MySQL.');
        }

        return $database;
    }

    private function mysqlDumpPath(): string
    {
        return 'C:\\laragon\\bin\\mysql\\mysql-8.0.30-winx64\\bin\\mysqldump.exe';
    }

    private function mysqlClientPath(): string
    {
        return dirname($this->mysqlDumpPath()) . DIRECTORY_SEPARATOR . 'mysql.exe';
    }

    private function ensureBackupDirectory(): void
    {
        File::ensureDirectoryExists($this->backupDirectory());
    }

    private function validBackupPath(string $filename): ?string
    {
        if (!preg_match('/^dewish_backup_\d{8}_\d{6}_[a-z0-9]{6}\.sql$/', $filename)) {
            return null;
        }

        $path = $this->backupDirectory() . DIRECTORY_SEPARATOR . $filename;

        return is_file($path) ? $path : null;
    }

    public function index()
    {
        $this->ensureBackupDirectory();

        $backups = collect(File::files($this->backupDirectory()))
            ->filter(function ($file) {
                return preg_match(
                    '/^dewish_backup_\d{8}_\d{6}_[a-z0-9]{6}\.sql$/',
                    $file->getFilename()
                );
            })
            ->map(function ($file) {
                return [
                    'filename' => $file->getFilename(),
                    'size' => $file->getSize(),
                    'date' => date('d M Y, H:i', $file->getMTime()),
                    'timestamp' => $file->getMTime(),
                ];
            })
            ->sortByDesc('timestamp')
            ->values();

        return view('admin.backups.index', compact('backups'));
    }

    public function store()
    {
        $this->ensureBackupDirectory();

        try {
            $database = $this->databaseConfig();
            $dumpPath = $this->mysqlDumpPath();

            if (!is_file($dumpPath)) {
                return back()->with('error', 'mysqldump.exe tidak ditemukan. Periksa lokasi MySQL Laragon.');
            }

            $filename = 'dewish_backup_'
                . now()->format('Ymd_His')
                . '_'
                . Str::lower(Str::random(6))
                . '.sql';

            $filePath = $this->backupDirectory() . DIRECTORY_SEPARATOR . $filename;

            $command = [
                $dumpPath,
                '--protocol=TCP',
                '--host=127.0.0.1',
                '--port=3306',
                '--user=' . ($database['username'] ?? 'root'),
                '--default-character-set=utf8mb4',
                '--single-transaction',
                '--routines',
                '--triggers',
                '--events',
                '--result-file=' . $filePath,
                $database['database'],
            ];

            $process = new Process(
                $command,
                base_path()
            );

            $process->setTimeout(3600);
            $process->run();

            if (!$process->isSuccessful() || !is_file($filePath) || filesize($filePath) === 0) {
                if (is_file($filePath)) {
                    File::delete($filePath);
                }

                $message = trim($process->getErrorOutput());

                return back()->with(
                    'error',
                    'Backup gagal dibuat. ' . ($message ?: 'Periksa konfigurasi database dan MySQL.')
                );
            }

            return back()->with('success', 'Database DEWISH berhasil di-backup.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat membuat backup database.');
        }
    }

    public function download(string $filename)
    {
        $path = $this->validBackupPath($filename);

        abort_unless($path, 404);

        return response()->download($path, $filename);
    }

    public function destroy(string $filename)
    {
        $path = $this->validBackupPath($filename);

        abort_unless($path, 404);

        File::delete($path);

        return redirect()
            ->route('admin.backups.index')
            ->with('success', 'File backup berhasil dihapus.');
    }

    public function restore(string $filename)
    {
        $path = $this->validBackupPath($filename);

        abort_unless($path, 404);

        try {
            $database = $this->databaseConfig();
            $mysqlPath = $this->mysqlClientPath();

            if (!is_file($mysqlPath)) {
                return back()->with('error', 'mysql.exe tidak ditemukan. Periksa instalasi MySQL Laragon.');
            }

            if (filesize($path) === 0) {
                return back()->with('error', 'File backup kosong dan tidak dapat direstore.');
            }

            $command = [
                $mysqlPath,
                '--protocol=TCP',
                '--host=127.0.0.1',
                '--port=3306',
                '--user=' . ($database['username'] ?? 'root'),
                '--default-character-set=utf8mb4',
                $database['database'],
            ];

            $input = fopen($path, 'rb');

            if ($input === false) {
                return back()->with('error', 'File backup tidak dapat dibaca.');
            }

            try {
                $process = new Process(
                    $command,
                    base_path()
                );


                $process->setInput($input);
                $process->setTimeout(3600);
                $process->run();
            } finally {
                fclose($input);
            }

            if (!$process->isSuccessful()) {
                report(new \RuntimeException($process->getErrorOutput()));

                return back()->with(
                    'error',
                    'Restore gagal. Database mungkin belum sepenuhnya dipulihkan. Periksa log aplikasi.'
                );
            }

            return redirect()
                ->route('admin.backups.index')
                ->with('success', 'Database berhasil direstore dari ' . $filename . '.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat melakukan restore database.');
        }
    }
}
