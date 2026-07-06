<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Models\User;
use App\Models\Login;
use App\Models\Register;
use App\Services\AuthService;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;
use PHPUnit\Framework\MockObject\MockObject;

class TestAuth extends TestCase
{
    private $authService;
    private $user;
    private $login;
    private $register;

    protected function setUp(): void
    {
        $this->user = new User();
        $this->login = new Login();
        $this->register = new Register();
        $this->authService = new AuthService($this->user, $this->login, $this->register);
    }

    public function testLoginSuccess()
    {
        $mockUser = $this->createMock(User::class);
        $mockUser->method('login')->willReturn(true);

        $mockLogin = $this->createMock(Login::class);
        $mockLogin->method('checkCredentials')->willReturn(true);

        $this->authService->setUser($mockUser);
        $this->authService->setLogin($mockLogin);

        $result = $this->authService->login('username', 'password');

        $this->assertTrue($result);
    }

    public function testLoginFailure()
    {
        $mockUser = $this->createMock(User::class);
        $mockUser->method('login')->willReturn(false);

        $mockLogin = $this->createMock(Login::class);
        $mockLogin->method('checkCredentials')->willReturn(false);

        $this->authService->setUser($mockUser);
        $this->authService->setLogin($mockLogin);

        $result = $this->authService->login('username', 'password');

        $this->assertFalse($result);
    }

    public function testRegisterSuccess()
    {
        $mockUser = $this->createMock(User::class);
        $mockUser->method('register')->willReturn(true);

        $mockRegister = $this->createMock(Register::class);
        $mockRegister->method('checkCredentials')->willReturn(true);

        $this->authService->setUser($mockUser);
        $this->authService->setRegister($mockRegister);

        $result = $this->authService->register('username', 'email', 'password');

        $this->assertTrue($result);
    }

    public function testRegisterFailure()
    {
        $mockUser = $this->createMock(User::class);
        $mockUser->method('register')->willReturn(false);

        $mockRegister = $this->createMock(Register::class);
        $mockRegister->method('checkCredentials')->willReturn(false);

        $this->authService->setUser($mockUser);
        $this->authService->setRegister($mockRegister);

        $result = $this->authService->register('username', 'email', 'password');

        $this->assertFalse($result);
    }
}


This test file covers the following scenarios:

1. Successful login with valid credentials.
2. Failed login with invalid credentials.
3. Successful registration with valid credentials.
4. Failed registration with invalid credentials.

Each test method uses PHPUnit's mocking functionality to isolate the dependencies of the `AuthService` class and focus on the behavior of the login and register methods. The `assertEquals` and `assertTrue` assertions are used to verify the expected outcomes of each test scenario.