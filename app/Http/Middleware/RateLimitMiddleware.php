<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Cache\RateLimiter;
use Illuminate\Support\Facades\Response;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class RateLimitMiddleware
{
    protected $limiter;

    public function __construct(RateLimiter $limiter)
    {
        $this->limiter = $limiter;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string  $limit
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, string $limit = '60,1')
    {
        [$maxAttempts, $decayMinutes] = $this->parseLimit($limit);
        
        $key = $this->resolveRequestSignature($request);

        if ($this->limiter->tooManyAttempts($key, $maxAttempts)) {
            return $this->buildResponse($request, $key, $maxAttempts);
        }

        $this->limiter->hit($key, $decayMinutes * 60);

        $response = $next($request);

        // Add rate limit headers
        $response->headers->set('X-RateLimit-Limit', $maxAttempts);
        $response->headers->set('X-RateLimit-Remaining', 
            max(0, $maxAttempts - $this->limiter->attempts($key))
        );

        return $response;
    }

    /**
     * Parse the rate limit string.
     *
     * @param  string  $limit
     * @return array
     */
    protected function parseLimit(string $limit): array
    {
        [$maxAttempts, $decayMinutes] = explode(',', $limit);
        
        return [
            (int) $maxAttempts,
            (int) $decayMinutes
        ];
    }

    /**
     * Resolve the request signature.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string
     */
    protected function resolveRequestSignature(Request $request): string
    {
        return sha1(
            $request->method() . '|' . 
            $request->server('SERVER_NAME') . '|' . 
            $request->ip() . '|' . 
            $request->path()
        );
    }

    /**
     * Create a 'too many attempts' response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $key
     * @param  int  $maxAttempts
     * @return \Illuminate\Http\Response
     */
    protected function buildResponse(Request $request, string $key, int $maxAttempts): SymfonyResponse
    {
        $retryAfter = $this->limiter->availableIn($key);

        return Response::json([
            'error' => 'Too Many Requests',
            'message' => 'Rate limit exceeded. Please try again later.',
            'retry_after' => $retryAfter
        ], 429)->header('Retry-After', $retryAfter);
    }
}
