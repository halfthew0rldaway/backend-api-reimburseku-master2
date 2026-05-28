<?php 

namespace App\Interfaces;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

interface ApiInterface
{
    public function index(): JsonResponse;                // GET (All)
    public function store(Request $request): JsonResponse; // POST
    public function show(int $id): JsonResponse;          // GET (Single)
    public function update(Request $request, int $id): JsonResponse; // PUT
    public function destroy(int $id): JsonResponse;       // DELETE
}
