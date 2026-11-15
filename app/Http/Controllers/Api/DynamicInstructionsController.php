<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DynamicEndpoint;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DynamicInstructionsController extends Controller
{
    public function __invoke(Request $request, string $endpointUuid): JsonResponse
    {
        $input = $request->validate(['job_id' => ['required', 'string'], 'worker_id' => ['required', 'string'], 'task_id' => ['required', 'string'], 'ip' => ['nullable', 'ip'], 'country' => ['nullable', 'string', 'size:2'], 'test' => ['nullable', 'boolean']]);
        $endpoint = DynamicEndpoint::where('uuid', $endpointUuid)->where('active', true)->firstOrFail();
        $poolValue = null;

        if (! ($input['test'] ?? false)) {
            $poolValue = DB::transaction(function () use ($endpoint, $input): ?string {
                $item = $endpoint->poolItems()->whereNull('consumed_at')->whereNull('task_id')->lockForUpdate()->first();
                $item?->update(['task_id' => $input['task_id'], 'reserved_at' => now()]);

                return $item?->value;
            });
        }

        $replacements = ['{{JOB_ID}}' => $input['job_id'], '{{WORKER_ID}}' => $input['worker_id'], '{{TASK_ID}}' => $input['task_id'], '{{POOL_ITEM}}' => $poolValue ?? '[test-pool-item]'];
        $steps = array_map(fn (string $step): string => strtr($step, $replacements), $endpoint->steps);

        if ($endpoint->pcode_secret) {
            $steps[] = 'PCODE: '.hash_hmac('sha256', "{$input['job_id']}:{$input['worker_id']}", $endpoint->pcode_secret);
        }

        return response()->json(['steps' => $steps]);
    }
}
