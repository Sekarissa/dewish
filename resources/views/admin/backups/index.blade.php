@extends('layouts.admin')

@section('title', 'Database Backup — DEWISH')
@section('page-title', 'Database Backup')

@section('content')

    <div class="backup-page">

        <div class="backup-intro">
            <div>
                <span class="backup-eyebrow">SYSTEM MANAGEMENT</span>
                <h2>Database Backup & Restore</h2>
                <p>
                    Protect your DEWISH marketplace data with secure database backups.
                </p>
            </div>

            <div class="backup-database-label">
                <span class="backup-status-dot"></span>
                <span>dewish_db</span>
            </div>
        </div>

        @if (session('success'))
            <div class="backup-alert backup-alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="backup-alert backup-alert-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="backup-create-card">
            <div class="backup-create-icon">✧</div>

            <div class="backup-create-info">
                <h3>Create New Backup</h3>
                <p>
                    Create a complete SQL backup of your DEWISH database.
                    You can download the file and open it using HeidiSQL.
                </p>
            </div>

            <form action="{{ route('admin.backups.store') }}" method="POST">
                @csrf

                <button type="submit" class="backup-primary-button">
                    <span>＋</span>
                    Create Backup
                </button>
            </form>
        </div>

        <div class="backup-list-heading">
            <div>
                <span class="backup-eyebrow">YOUR DATABASE FILES</span>
                <h3>Backup History</h3>
            </div>

            <span class="backup-count">
                {{ $backups->count() }} {{ Str::plural('file', $backups->count()) }}
            </span>
        </div>

        <div class="backup-table-wrapper">
            @if ($backups->isEmpty())

                <div class="backup-empty">
                    <div class="backup-empty-icon">▧</div>
                    <h3>No backups yet</h3>
                    <p>Your database backup files will appear here.</p>
                </div>
            @else
                <div class="backup-table-scroll">
                    <table class="backup-table">
                        <thead>
                            <tr>
                                <th>BACKUP FILE</th>
                                <th>DATE CREATED</th>
                                <th>FILE SIZE</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($backups as $backup)
                                <tr>
                                    <td>
                                        <div class="backup-file-cell">
                                            <span class="backup-file-icon">SQL</span>

                                            <div>
                                                <strong>{{ $backup['filename'] }}</strong>
                                                <small>MySQL Database Backup</small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>{{ $backup['date'] }}</td>

                                    <td>
                                        {{ number_format($backup['size'] / 1024 / 1024, 2) }} MB
                                    </td>

                                    <td>
                                        <div class="backup-actions">

                                            <a href="{{ route('admin.backups.download', $backup['filename']) }}"
                                                class="backup-action-button backup-download-button">
                                                Download
                                            </a>

                                            <form action="{{ route('admin.backups.restore', $backup['filename']) }}"
                                                method="POST"
                                                onsubmit="return confirm('PERINGATAN: Restore akan menimpa data database DEWISH saat ini dengan isi backup ini. Pastikan lo sudah punya backup terbaru. Lanjutkan restore?');">
                                                @csrf

                                                <button type="submit" class="backup-action-button backup-restore-button">
                                                    Restore
                                                </button>
                                            </form>

                                            <form action="{{ route('admin.backups.destroy', $backup['filename']) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus file backup ini secara permanen?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="backup-action-button backup-delete-button">
                                                    Delete
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @endif
        </div>

        <div class="backup-notice">
            <span class="backup-notice-icon">ⓘ</span>

            <div>
                <strong>Important: Database Restore</strong>
                <p>
                    Restoring a backup replaces the current database contents with
                    the contents of the selected SQL file. This action can affect
                    recent users, products, orders, and other marketplace data.
                </p>
            </div>
        </div>

    </div>

@endsection
