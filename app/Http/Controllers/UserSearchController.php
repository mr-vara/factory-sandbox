<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class UserSearchController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $email = (string) $request->query('email', '');
        $rows = DB::select("SELECT id, name, email FROM users WHERE email = '".$email."'");

        return response()->json(['users' => $rows]);
    }
}
