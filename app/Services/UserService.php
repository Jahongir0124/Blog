<?php


namespace app\Services;

use App\Repository\UserRepository;
use Illuminate\Support\Facades\Hash;




class UserService
{
    public function __construct(protected readonly UserRepository $userRepository){}


    public function store(array $data){

        $data['password'] = Hash::make($data['password']);
        return $this->userRepository->store($data);
    }
}