<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms\Components\TextInput;
use App\Rules\EmailOrId;
use App\Support\EmployeeSignature;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Filament\Notifications\Notification;


class Profile extends Page
{
    protected static string $view = 'filament.pages.profile'; // Merujuk ke Blade view

    protected static ?string $navigationGroup = 'Management';

    protected static ?string $navigationIcon = 'heroicon-o-user';

    public $user;

    public $signature_data;

    public $name;

    public $email;

    public function mount()
    {
        $this->user = Auth::user();
        $this->name = $this->user->name;
        $this->email = $this->user->email;
    }


    protected function getFormSchema(): array
    {
        return [
            TextInput::make('name')
                ->label('Name')
                ->default($this->name)
                ->required()
                ->disabled(auth()->user()->role !== 'super_admin'),

            TextInput::make('email')
                ->label('Email / ID')
                ->default($this->email)
                ->rule(new EmailOrId)
                ->required()
                ->disabled(auth()->user()->role !== 'super_admin'),
        ];
    }

    public function save()
    {
        $this->validate([
            'signature_data' => 'required', // Validasi tanda tangan
            'name' => 'required|string|max:255',
            'email' => ['required', 'max:255', new EmailOrId],
        ]);

        // if ($this->signature_data) {
        //     $signatureData = explode(',', $this->signature_data)[1]; // Hapus header Base64
        //     $filePath = 'images/ttd_mh_pw/' . $this->email . '.png';

        //     // Simpan ke disk publik
        //     Storage::disk('public')->put($filePath, base64_decode($signatureData));

        // }

        $this->email = trim((string) $this->email);

        if ($this->signature_data) {
            $signatureData = explode(',', $this->signature_data)[1]; // Hapus header Base64
            $decodedImage = base64_decode($signatureData);
            $filePath = public_path('storage/images/ttd_mh_pw/' . $this->email . '.png');

            // Simpan file menggunakan file_put_contents
            $written = @file_put_contents($filePath, $decodedImage);
            clearstatcache(true, $filePath);

            if ($written === false || ! is_file($filePath) || filesize($filePath) === 0) {
                Notification::make()
                    ->title('Gagal menyimpan tanda tangan!')
                    ->body('File tidak dapat ditulis ke: ' . $filePath)
                    ->danger()
                    ->persistent()
                    ->send();

                return;
            }
        }


        $this->user->update([
            'name' => $this->name,
            'email' => $this->email,
        ]);

        // Kirim notifikasi sukses
        Notification::make()
            ->title('Profile updated successfully!')
            ->success()
            ->send();
    }

    public function deleteSignature()
    {
        if (! EmployeeSignature::existsFor($this->user)) {
            Notification::make()
                ->title('Tanda tangan tidak ditemukan')
                ->danger()
                ->send();

            return;
        }

        $email = trim((string) $this->user->email);
        EmployeeSignature::deleteFor($email);
        clearstatcache();

        if (EmployeeSignature::existsFor($this->user)) {
            Notification::make()
                ->title('Gagal menghapus tanda tangan')
                ->body('File tanda tangan tidak dapat dihapus. Periksa izin file di server.')
                ->danger()
                ->persistent()
                ->send();

            return;
        }

        Notification::make()
            ->title('Tanda tangan berhasil dihapus')
            ->success()
            ->send();

        $this->redirect(static::getUrl());
    }
}

