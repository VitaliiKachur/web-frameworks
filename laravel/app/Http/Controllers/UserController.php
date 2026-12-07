<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserController extends Controller
{

    /**
     * @var UserService
     */
    private UserService $userService;

    /**
     * @param UserService $userService
     */
    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getUsers(Request $request): JsonResponse
    {
        $users = $this->getItems(User::query(), $request->query(), User::FIELDS);

        return response()->json($users, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    public function getUserById(string $id): JsonResponse
    {
        $user = $this->checkIfObjectExist(User::class, $id, 'User not found');

        return response()->json($user, Response::HTTP_OK);
    }

    /**
     * Admin can create a user with any role: {"name": "...", "email": "...", "password": "...", "role": "manager"}
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function createUser(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        $user = $this->userService->createUser($data, $data['role'] ?? User::ROLE_CLIENT);

        return response()->json($user, Response::HTTP_CREATED);
    }

    /**
     * @param string $id
     * @param Request $request
     * @return JsonResponse
     */
    public function updateUserRole(string $id, Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $this->checkIfObjectExist(User::class, $id, 'User not found');

        $data = json_decode($request->getContent(), true) ?? [];

        $user = $this->userService->changeRole($user, $data['role'] ?? null);

        return response()->json($user, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    public function deleteUserById(string $id): JsonResponse
    {
        $user = $this->checkIfObjectExist(User::class, $id, 'User not found');

        if ($user->id === auth('api')->id()) {
            return response()->json(['message' => 'You can\'t delete yourself'], Response::HTTP_FORBIDDEN);
        }

        $user->delete();

        return response()->json([], Response::HTTP_NO_CONTENT);
    }

}
