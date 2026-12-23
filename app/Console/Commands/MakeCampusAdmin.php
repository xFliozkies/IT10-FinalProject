<?php

namespace App\Console\Commands;

use Filament\Commands\MakeUserCommand;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class MakeCampusAdmin extends MakeUserCommand
{
    protected $name = 'campus:make-admin';

    protected $description = 'Create an administrator for the Campus Clubs panel';

    protected $aliases = [];

    protected function createUser(): Model&Authenticatable
    {
        return DB::transaction(function (): Model&Authenticatable {
            $user = parent::createUser();
            $user->forceFill(['is_admin' => true])->save();

            return $user;
        });
    }
}
