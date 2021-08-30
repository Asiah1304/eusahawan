<?php

namespace App\Traits;

trait LockableTrait
{
    public function getLockoutTime()
    {
        return $this->lockout_time;
    }

    public function hasLockoutTime()
    {
        return 'hi';
        //$this->getLockoutTime() > 0;
    }
}