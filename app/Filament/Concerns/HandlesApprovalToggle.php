<?php

namespace App\Filament\Concerns;

use App\Filament\Pages\Profile;
use App\Support\EmployeeSignature;
use Filament\Notifications\Actions\Action as NotificationAction;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

trait HandlesApprovalToggle
{
    protected static function handleApprovalToggle($record, $state, $livewire = null)
    {
        if (!$record) {
            return null;
        }

        if ($state) {
            $user = Auth::user();

            // Approval wajib memiliki tanda tangan pada menu Profile
            if (!EmployeeSignature::existsFor($user)) {
                $profileUrl = Profile::getUrl();

                Notification::make()
                    ->title('Tanda tangan belum dibuat')
                    ->body('Silakan buat tanda tangan di menu Profile terlebih dahulu sebelum melakukan approval.')
                    ->danger()
                    ->actions([
                        NotificationAction::make('buatTandaTangan')
                            ->label('Buat Tanda Tangan')
                            ->url($profileUrl)
                            ->button(),
                    ])
                    ->persistent()
                    ->send();

                if ($livewire) {
                    $livewire->redirect($profileUrl);
                }

                return $record->approve;
            }

            $record->update([
                'approve' => true,
                'status' => EmployeeSignature::filenameFor($user->email) ?? ($user->email . '.png'),
                'pengawas' => $user->name,
            ]);

            return true;
        }

        $record->update([
            'approve' => false,
            'status' => null,
            'pengawas' => null,
        ]);

        return false;
    }
}
