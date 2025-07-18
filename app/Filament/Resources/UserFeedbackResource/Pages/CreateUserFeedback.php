<?php

namespace App\Filament\Resources\UserFeedbackResource\Pages;

use App\Filament\Resources\UserFeedbackResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateUserFeedback extends CreateRecord
{
    protected static string $resource = UserFeedbackResource::class;
}
