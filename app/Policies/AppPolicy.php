<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Order;

class AppPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function Admin(User $user):bool{

    return $user->is_librarian;
    }

    public function WatchingOrder(User $user, Order $order){
        return $order->user()->is($user);
    }
}
