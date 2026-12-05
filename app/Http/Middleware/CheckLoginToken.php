<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckLoginToken
{
    public function handle(Request $request, Closure $next)
    {
        if(session()->has('uid'))
        {

            $user = DB::table('users')
                ->where('id', session('uid'))
                ->first();


            if(!$user || $user->login_token != session('login_token'))
            {
                session()->flush();

                return redirect('/login');
            }

        }

        return $next($request);
    }
}