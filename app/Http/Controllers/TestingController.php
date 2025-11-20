<?php

namespace App\Http\Controllers;

class TestingController extends Controller
{
    public function index()
    {
        $users = app('GetUserService')->execute([])['data'];
        $wallets = app('GetWalletService')->execute([])['data'];

        return view('testing.index', [
            'users' => $users,
            'wallets' => $wallets
        ]);
    }

    public function storeUser()
    {
        return $result = app('CreateUserService')->execute([
            'email' => 'dimasaung@gmail.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'name' => 'Dimas',
            'phone_number' => '081223244279'
        ]);
    }

    public function storeWallet()
    {
        return $result = app('StoreWalletService')->execute([
            'name' => 'Wallet 1',
            'code' => 'W1',
            'description' => 'Desc1',
        ]);
    }
}
