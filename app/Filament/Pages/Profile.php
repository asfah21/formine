<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms\Components\TextInput;
use App\Rules\EmailOrId;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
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

    public function save($signatureData = null)
    {
        if (is_string($signatureData) && $signatureData !== '') {
            $this->signature_data = $signatureData;
        }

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
            $parts = explode(',', $this->signature_data, 2);
            $encodedImage = $parts[1] ?? null;
            $decodedImage = $encodedImage !== null ? base64_decode($encodedImage) : false;

            if ($decodedImage === false || $decodedImage === '') {
                Notification::make()
                    ->title('Gagal menyimpan tanda tangan')
                    ->body('Data tanda tangan tidak valid. Silakan coba buat ulang tanda tangan Anda.')
                    ->danger()
                    ->send();

                return;
            }

            // Gunakan path relatif seperti sebelumnya bila foldernya memang ada
            // (CWD = public), fallback ke public_path agar tetap aman.
            $relativePath = 'storage/images/ttd_mh_pw/' . $this->email . '.png';
            $filePath = is_dir(dirname($relativePath))
                ? $relativePath
                : public_path($relativePath);

            File::ensureDirectoryExists(dirname($filePath));

            if (file_put_contents($filePath, $decodedImage) === false) {
                Notification::make()
                    ->title('Gagal menyimpan tanda tangan')
                    ->body('File tanda tangan tidak dapat ditulis ke server. Silakan hubungi admin.')
                    ->danger()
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
}

