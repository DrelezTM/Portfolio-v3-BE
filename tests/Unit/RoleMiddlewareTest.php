<?php

namespace Tests\Unit;

use App\Http\Middleware\RoleMiddleware;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
{
    private function makeUser(string $role): User
    {
        $user = new User();
        $user->forceFill([
            'id' => 1,
            'fullname' => ucfirst($role) . ' User',
            'username' => "{$role}_user",
            'email' => "{$role}@example.test",
            'role' => $role,
        ]);

        return $user;
    }

    public function test_guest_receives_401_unauthenticated(): void
    {
        Auth::logout();
        $middleware = new RoleMiddleware();
        $request = Request::create('/api/v1/users', 'GET');

        $response = $middleware->handle($request, fn () => response()->json(['ok' => true]), 'admin');

        $this->assertEquals(401, $response->getStatusCode());
        $this->assertEquals(['message' => 'Unauthenticated'], json_decode($response->getContent(), true));
    }

    public function test_wrong_role_receives_403_forbidden(): void
    {
        $this->actingAs($this->makeUser('author'));

        $middleware = new RoleMiddleware();
        $request = Request::create('/api/v1/users', 'GET');

        $response = $middleware->handle($request, fn () => response()->json(['ok' => true]), 'admin');

        $this->assertEquals(403, $response->getStatusCode());
        $this->assertEquals(['message' => 'Forbidden'], json_decode($response->getContent(), true));
    }

    public function test_matching_role_passes_middleware(): void
    {
        $this->actingAs($this->makeUser('admin'));

        $middleware = new RoleMiddleware();
        $request = Request::create('/api/v1/users', 'GET');

        $response = $middleware->handle(
            $request,
            fn () => response()->json(['ok' => true], Response::HTTP_OK),
            'admin',
            'author'
        );

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(['ok' => true], json_decode($response->getContent(), true));
    }
}
