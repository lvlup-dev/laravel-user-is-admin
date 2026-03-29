<?php

namespace LvlupDev\UserIsAdmin\Tests\Fixtures\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use LvlupDev\UserIsAdmin\Tests\Fixtures\Factories\UserFactory;

/**
 * Factice : sert uniquement à booter l’auth dans Testbench. Ce n’est pas le User de l’application.
 */
class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected static function newFactory(): UserFactory
    {
        return UserFactory::new();
    }
}
